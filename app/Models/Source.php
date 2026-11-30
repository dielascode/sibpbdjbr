<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Source extends Model
{
    use HasFactory;

    protected $table = 'sources';

    protected $fillable = [
        'name',
    ];

    /**
     * Cache daftar tabel dan kolom foreign key yang mereferensikan tabel sources.
     *
     * @var array<int, array{table: string, column: string}>|null
     */
    protected static ?array $resolvedChildReferences = null;

    /**
     * Menemukan semua tabel & kolom foreign key yang terhubung ke tabel sources.
     *
     * @return array<int, array{table: string, column: string}>
     */
    public static function getChildReferences(): array
    {
        if (static::$resolvedChildReferences !== null) {
            return static::$resolvedChildReferences;
        }

        $references = [];

        try {
            $fkRows = DB::table('information_schema.KEY_COLUMN_USAGE')
                ->select('TABLE_NAME as table_name', 'COLUMN_NAME as column_name')
                ->whereRaw('REFERENCED_TABLE_SCHEMA = DATABASE()')
                ->where('REFERENCED_TABLE_NAME', 'sources')
                ->where('REFERENCED_COLUMN_NAME', 'id')
                ->get();

            foreach ($fkRows as $row) {
                $references[] = [
                    'table' => $row->table_name,
                    'column' => $row->column_name,
                ];
            }
        } catch (\Throwable $e) {
            // Abaikan jika driver database tidak mendukung information_schema
        }

        // Fallback jika relasi dibuat tanpa constraint foreign key eksplisit
        if (empty($references)) {
            $candidates = [
                'items' => ['source_id', 'sources_id'],
                'incoming_items' => ['source_id', 'sources_id'],
                'logistic_items' => ['source_id', 'sources_id'],
                'stock_ins' => ['source_id', 'sources_id'],
                'item_entries' => ['source_id', 'sources_id'],
                'logistic_transactions' => ['source_id', 'sources_id'],
            ];

            foreach ($candidates as $table => $columns) {
                if (!Schema::hasTable($table)) {
                    continue;
                }

                foreach ($columns as $column) {
                    if (Schema::hasColumn($table, $column)) {
                        $references[] = [
                            'table' => $table,
                            'column' => $column,
                        ];
                    }
                }
            }
        }

        return static::$resolvedChildReferences = $references;
    }

    /**
     * Menyematkan atribut logistic_usage_count ke koleksi/paginator Source secara efisien.
     */
    public static function attachUsageCounts(iterable $sources): iterable
    {
        $collection = collect($sources);

        if ($collection->isEmpty()) {
            return $sources;
        }

        $ids = $collection->pluck('id')->all();
        $countsById = array_fill_keys($ids, 0);

        foreach (static::getChildReferences() as $ref) {
            $grouped = DB::table($ref['table'])
                ->select($ref['column'] . ' as ref_id', DB::raw('COUNT(*) as total'))
                ->whereIn($ref['column'], $ids)
                ->groupBy($ref['column'])
                ->pluck('total', 'ref_id');

            foreach ($grouped as $refId => $total) {
                $countsById[$refId] = ($countsById[$refId] ?? 0) + (int) $total;
            }
        }

        $collection->each(function (self $source) use ($countsById) {
            $source->setAttribute('logistic_usage_count', $countsById[$source->id] ?? 0);
        });

        return $sources;
    }

    /**
     * Menghitung jumlah pemakaian satu sumber barang di modul logistik.
     */
    public function getLogisticUsageCount(): int
    {
        $total = 0;

        foreach (static::getChildReferences() as $ref) {
            $total += DB::table($ref['table'])
                ->where($ref['column'], $this->id)
                ->count();
        }

        return $total;
    }
}

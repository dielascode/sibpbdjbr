<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Storage extends Model
{
    use HasFactory;

    protected $table = 'storages';

    protected $fillable = [
        'name',
        'position',
        'desc',
    ];

    /**
     * Cache daftar tabel & kolom yang mereferensikan tabel storages.
     *
     * @var array<string, array{table: string, column: string}>|null
     */
    protected static ?array $resolvedReferences = null;

    /**
     * Label tampilan gabungan Nama Gudang dan Posisi Rak (jika ada).
     */
    public function getDisplayLabelAttribute(): string
    {
        return filled($this->position)
            ? "{$this->name} ({$this->position})"
            : (string) $this->name;
    }

    /**
     * Mendeteksi seluruh tabel dan kolom yang memiliki relasi ke storages.id
     * (baik melalui Foreign Key eksplisit maupun kolom storage_id/storages_id).
     *
     * @return array<string, array{table: string, column: string}>
     */
    public static function getReferencingColumns(): array
    {
        if (static::$resolvedReferences !== null) {
            return static::$resolvedReferences;
        }

        $references = [];

        try {
            // 1. Ambil semua relasi Foreign Key eksplisit yang mengarah ke storages.id
            $fkRows = DB::table('information_schema.KEY_COLUMN_USAGE')
                ->select('TABLE_NAME', 'COLUMN_NAME')
                ->whereRaw('REFERENCED_TABLE_SCHEMA = DATABASE()')
                ->where('REFERENCED_TABLE_NAME', 'storages')
                ->where('REFERENCED_COLUMN_NAME', 'id')
                ->get();

            foreach ($fkRows as $row) {
                $data = array_change_key_case((array) $row, CASE_LOWER);
                $table = $data['table_name'] ?? null;
                $column = $data['column_name'] ?? null;

                if ($table && $column && $table !== 'storages') {
                    $references[$table . '.' . $column] = [
                        'table' => $table,
                        'column' => $column,
                    ];
                }
            }

            // 2. Ambil kolom storage_id / storages_id di tabel lain yang belum memakai constraint FK
            $columnRows = DB::table('information_schema.COLUMNS')
                ->select('TABLE_NAME', 'COLUMN_NAME')
                ->whereRaw('TABLE_SCHEMA = DATABASE()')
                ->where('TABLE_NAME', '!=', 'storages')
                ->whereIn('COLUMN_NAME', ['storage_id', 'storages_id'])
                ->get();

            foreach ($columnRows as $row) {
                $data = array_change_key_case((array) $row, CASE_LOWER);
                $table = $data['table_name'] ?? null;
                $column = $data['column_name'] ?? null;

                if ($table && $column) {
                    $references[$table . '.' . $column] = [
                        'table' => $table,
                        'column' => $column,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Fallback untuk driver non-MySQL (misalnya SQLite)
            $candidates = [
                'batch_stocks',
                'items',
                'receipt_history_details',
                'delivery_history_details',
                'incoming_items',
                'outgoing_items',
                'logistic_items',
                'logistic_transactions',
                'stock_ins',
                'stock_outs',
            ];

            foreach ($candidates as $table) {
                if (!Schema::hasTable($table)) {
                    continue;
                }

                foreach (['storage_id', 'storages_id'] as $column) {
                    if (Schema::hasColumn($table, $column)) {
                        $references[$table . '.' . $column] = [
                            'table' => $table,
                            'column' => $column,
                        ];
                    }
                }
            }
        }

        return static::$resolvedReferences = $references;
    }

    /**
     * Menghitung total pemakaian tiap Gudang/Rak di seluruh tabel terkait dalam 1 query per tabel,
     * lalu menyematkannya ke atribut logistic_usage_count.
     */
    public static function attachUsageCounts(iterable $storages): iterable
    {
        $collection = $storages instanceof AbstractPaginator
            ? $storages->getCollection()
            : collect($storages);

        if ($collection->isEmpty()) {
            return $storages;
        }

        $ids = $collection->pluck('id')->filter()->values()->all();

        if (empty($ids)) {
            return $storages;
        }

        $countsById = array_fill_keys($ids, 0);

        foreach (static::getReferencingColumns() as $ref) {
            $grouped = DB::table($ref['table'])
                ->select($ref['column'] . ' as ref_id', DB::raw('COUNT(*) as total'))
                ->whereIn($ref['column'], $ids)
                ->groupBy($ref['column'])
                ->pluck('total', 'ref_id');

            foreach ($grouped as $refId => $total) {
                $idKey = (int) $refId;
                $countsById[$idKey] = ($countsById[$idKey] ?? 0) + (int) $total;
            }
        }

        $collection->each(function ($storage) use ($countsById) {
            if ($storage instanceof self) {
                $storage->setAttribute('logistic_usage_count', $countsById[(int) $storage->id] ?? 0);
            }
        });

        return $storages;
    }

    /**
     * Menghitung total pemakaian satu gudang/rak di seluruh tabel terkait.
     */
    public function getTotalUsageCount(): int
    {
        $total = 0;

        foreach (static::getReferencingColumns() as $ref) {
            $total += DB::table($ref['table'])
                ->where($ref['column'], $this->id)
                ->count();
        }

        return $total;
    }
}

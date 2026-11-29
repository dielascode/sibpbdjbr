<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TypeOfSpots extends Model
{
    use HasFactory;

    protected $table = 'type_of_spots';

    protected $fillable = [
        'incident_id',
        'name',
    ];

    /**
     * Cache daftar tabel dan kolom foreign key yang mereferensikan type_of_spots.
     */
    protected static ?array $resolvedChildReferences = null;

    public function incident(): BelongsTo
    {
        return $this->belongsTo(TypeOfIncident::class, 'incident_id');
    }

    /**
     * Menemukan semua tabel & kolom foreign key yang terhubung ke tabel type_of_spots.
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
                ->where('REFERENCED_TABLE_NAME', 'type_of_spots')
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

        // Fallback jika relasi dibuat tanpa constraint eksplisit di database
        if (empty($references)) {
            $candidates = [
                'incident_reports' => ['spot_id', 'type_of_spot_id', 'type_of_spots_id'],
                'incident_report_spots' => ['spot_id', 'type_of_spot_id', 'type_of_spots_id'],
                'spot_impacts' => ['spot_id', 'type_of_spot_id', 'type_of_spots_id'],
                'incident_spots' => ['spot_id', 'type_of_spot_id', 'type_of_spots_id'],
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
     * Menyematkan atribut pusdalops_usage_count ke koleksi TypeOfSpots secara efisien (tanpa N+1 query).
     */
    public static function attachUsageCounts(Collection $spots): Collection
    {
        if ($spots->isEmpty()) {
            return $spots;
        }

        $ids = $spots->pluck('id')->all();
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

        return $spots->each(function (self $spot) use ($countsById) {
            $spot->setAttribute('pusdalops_usage_count', $countsById[$spot->id] ?? 0);
        });
    }

    /**
     * Menghitung jumlah pemakaian satu data lokasi titik di tabel kejadian Pusdalops.
     */
    public function getPusdalopsUsageCount(): int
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
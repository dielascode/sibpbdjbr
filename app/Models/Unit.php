<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Unit extends Model
{
    use HasFactory;

    protected $table = 'units';

    protected $fillable = [
        'name',
    ];

    /**
     * Cache daftar tabel & kolom yang mereferensikan tabel units.
     *
     * @var array<string, array{table: string, column: string}>|null
     */
    protected static ?array $resolvedReferences = null;

    /**
     * Relasi ke data barang (tabel items) yang memakai satuan ini.
     */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'unit_id');
    }

    /**
     * Mendeteksi seluruh tabel dan kolom yang memiliki relasi ke units.id
     * (baik melalui Foreign Key eksplisit maupun kolom unit_id/units_id).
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
            // 1. Ambil semua relasi Foreign Key eksplisit yang mengarah ke units.id
            $fkRows = DB::table('information_schema.KEY_COLUMN_USAGE')
                ->select('TABLE_NAME', 'COLUMN_NAME')
                ->whereRaw('REFERENCED_TABLE_SCHEMA = DATABASE()')
                ->where('REFERENCED_TABLE_NAME', 'units')
                ->where('REFERENCED_COLUMN_NAME', 'id')
                ->get();

            foreach ($fkRows as $row) {
                $data = array_change_key_case((array) $row, CASE_LOWER);
                $table = $data['table_name'] ?? null;
                $column = $data['column_name'] ?? null;

                if ($table && $column && $table !== 'units') {
                    $references[$table . '.' . $column] = [
                        'table' => $table,
                        'column' => $column,
                    ];
                }
            }

            // 2. Ambil kolom unit_id / units_id di tabel lain yang belum memakai constraint FK
            $columnRows = DB::table('information_schema.COLUMNS')
                ->select('TABLE_NAME', 'COLUMN_NAME')
                ->whereRaw('TABLE_SCHEMA = DATABASE()')
                ->where('TABLE_NAME', '!=', 'units')
                ->whereIn('COLUMN_NAME', ['unit_id', 'units_id'])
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
                'items',
                'batch_stocks',
                'receipt_history_details',
                'delivery_history_details',
                'incoming_items',
                'outgoing_items',
                'logistic_items',
                'logistic_transactions',
            ];

            foreach ($candidates as $table) {
                if (!Schema::hasTable($table)) {
                    continue;
                }

                foreach (['unit_id', 'units_id'] as $column) {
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
     * Menghitung total pemakaian tiap Unit di seluruh tabel terkait dalam 1 query per tabel,
     * lalu menyematkannya ke atribut items_count agar langsung terbaca oleh Blade view.
     */
    public static function attachUsageCounts(iterable $units): iterable
    {
        $collection = $units instanceof AbstractPaginator
            ? $units->getCollection()
            : collect($units);

        if ($collection->isEmpty()) {
            return $units;
        }

        $ids = $collection->pluck('id')->filter()->values()->all();

        if (empty($ids)) {
            return $units;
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

        $collection->each(function ($unit) use ($countsById) {
            if ($unit instanceof self) {
                $unit->setAttribute('items_count', $countsById[(int) $unit->id] ?? 0);
            }
        });

        return $units;
    }

    /**
     * Menghitung total pemakaian satu satuan di seluruh tabel terkait.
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

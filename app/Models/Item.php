<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Item extends Model
{
    use HasFactory;

    protected $table = 'items';

    protected $fillable = [
        'item_code',
        'category_id',
        'unit_id',
        'name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Cache daftar tabel & kolom yang mereferensikan tabel items.
     *
     * @var array<string, array{table: string, column: string}>|null
     */
    protected static ?array $resolvedReferences = null;

    /**
     * Isi kode barang otomatis saat data baru dibuat.
     */
    protected static function booted(): void
    {
        static::creating(function (Item $item) {
            if (empty($item->item_code)) {
                $item->item_code = static::generateItemCode();
            }
        });
    }

    /**
     * Buat kode barang: awalan BR + 6 digit angka acak, dicek agar tidak ada yang sama.
     */
    public static function generateItemCode(): string
    {
        do {
            $code = 'BR' . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (static::where('item_code', $code)->exists());

        return $code;
    }

    /**
     * Relasi ke kategori barang (tabel category_items).
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CategoryItem::class, 'category_id');
    }

    /**
     * Relasi ke satuan barang (tabel units).
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    /**
     * Mendeteksi seluruh tabel dan kolom yang memiliki relasi ke items.id
     * (baik melalui Foreign Key eksplisit maupun kolom item_id/items_id).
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
            // 1. Ambil semua relasi Foreign Key eksplisit yang mengarah ke items.id
            $fkRows = DB::table('information_schema.KEY_COLUMN_USAGE')
                ->select('TABLE_NAME', 'COLUMN_NAME')
                ->whereRaw('REFERENCED_TABLE_SCHEMA = DATABASE()')
                ->where('REFERENCED_TABLE_NAME', 'items')
                ->where('REFERENCED_COLUMN_NAME', 'id')
                ->get();

            foreach ($fkRows as $row) {
                $data = array_change_key_case((array) $row, CASE_LOWER);
                $table = $data['table_name'] ?? null;
                $column = $data['column_name'] ?? null;

                if ($table && $column && $table !== 'items') {
                    $references[$table . '.' . $column] = [
                        'table' => $table,
                        'column' => $column,
                    ];
                }
            }

            // 2. Ambil kolom item_id / items_id di tabel lain yang belum memakai constraint FK
            $columnRows = DB::table('information_schema.COLUMNS')
                ->select('TABLE_NAME', 'COLUMN_NAME')
                ->whereRaw('TABLE_SCHEMA = DATABASE()')
                ->where('TABLE_NAME', '!=', 'items')
                ->whereIn('COLUMN_NAME', ['item_id', 'items_id'])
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

                foreach (['item_id', 'items_id'] as $column) {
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
     * Menghitung total keterkaitan tiap Barang pada stok/transaksi logistik
     * dalam 1 query per tabel, lalu menyematkannya ke atribut logistic_usage_count.
     */
    public static function attachUsageCounts(iterable $items): iterable
    {
        $collection = $items instanceof AbstractPaginator
            ? $items->getCollection()
            : collect($items);

        if ($collection->isEmpty()) {
            return $items;
        }

        $ids = $collection->pluck('id')->filter()->values()->all();

        if (empty($ids)) {
            return $items;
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

        $collection->each(function ($item) use ($countsById) {
            if ($item instanceof self) {
                $item->setAttribute('logistic_usage_count', $countsById[(int) $item->id] ?? 0);
            }
        });

        return $items;
    }
}

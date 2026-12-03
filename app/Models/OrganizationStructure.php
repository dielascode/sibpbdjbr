<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationStructure extends Model
{
    use HasFactory;

    public const TIER_HEAD = 1;
    public const TIER_DIVISION = 2;

    protected $fillable = [
        'tier',
        'unit_name',
        'position_title',
        'official_name',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'tier' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('tier', 'asc')
                     ->orderBy('sort_order', 'asc')
                     ->orderBy('id', 'asc');
    }
}

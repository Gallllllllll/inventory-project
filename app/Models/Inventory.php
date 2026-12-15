<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    protected $fillable = [
        'code', 'name', 'category_id', 'location_id', 'description',
        'quantity', 'available_quantity', 'condition', 'photo', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public const CONDITIONS = [
        'baik' => 'Baik',
        'rusak_ringan' => 'Rusak Ringan',
        'rusak_berat' => 'Rusak Berat',
        'dalam_perbaikan' => 'Dalam Perbaikan',
    ];

    public function getConditionLabelAttribute(): string
    {
        return self::CONDITIONS[$this->condition] ?? $this->condition;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    // alat yang boleh dipinjam guest
    public function scopeBorrowable($query)
    {
        return $query->where('is_active', true)
            ->where('condition', 'baik')
            ->where('available_quantity', '>', 0);
    }
}
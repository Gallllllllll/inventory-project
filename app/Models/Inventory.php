<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
    protected $fillable = [
        'code', 'name', 'category_id', 'location_id', 'description',
        'quantity', 'available_quantity', 'damaged_quantity','condition', 'photo', 'is_active',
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

    public function logs(): HasMany
    {
        return $this->hasMany(InventoryLog::class);
    }

    public function getBorrowedQuantityAttribute(): int
    {
        // unit yang sedang dipinjam: transaksi disetujui, belum dikembalikan
        return (int) LoanItem::where('inventory_id', $this->id)
            ->whereHas('loan', fn ($q) => $q->where('status', 'approved'))
            ->selectRaw('COALESCE(SUM(quantity - returned_quantity), 0) as total')
            ->value('total');
    }

    public function getIsBorrowableAttribute(): bool
    {
        return $this->is_active
            && $this->condition === 'baik'
            && $this->available_quantity > 0;
    }
}
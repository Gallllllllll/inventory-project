<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryLog extends Model
{
    protected $fillable = ['inventory_id', 'type', 'quantity', 'note', 'loan_id', 'user_id'];

    public const TYPES = [
        'damaged'     => ['label' => 'Rusak saat dikembalikan', 'color' => 'danger'],
        'fixed'       => ['label' => 'Selesai diperbaiki',      'color' => 'success'],
        'written_off' => ['label' => 'Dihapus dari aset',       'color' => 'secondary'],
    ];

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type]['label'] ?? $this->type;
    }

    public function getTypeColorAttribute(): string
    {
        return self::TYPES[$this->type]['color'] ?? 'light';
    }

    public function inventory(): BelongsTo { return $this->belongsTo(Inventory::class); }
    public function loan(): BelongsTo      { return $this->belongsTo(Loan::class); }
    public function user(): BelongsTo      { return $this->belongsTo(User::class); }
}
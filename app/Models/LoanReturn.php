<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanReturn extends Model
{
    protected $fillable = [
        'loan_id', 'loan_item_id', 'quantity', 'condition',
        'damage_note', 'returned_at', 'received_by',
    ];

    protected $casts = [
        'returned_at' => 'datetime',
    ];

    public function getConditionLabelAttribute(): string
    {
        return Inventory::CONDITIONS[$this->condition] ?? $this->condition;
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function loanItem(): BelongsTo
    {
        return $this->belongsTo(LoanItem::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
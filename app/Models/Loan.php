<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $fillable = [
        'transaction_code',
        'borrower_name',
        'nim',
        'study_program',
        'phone',
        'email',
        'loan_date',
        'planned_return_date',
        'purpose',
        'status',
        'rejection_reason'
    ];

    protected $casts = [
        'loan_date' => 'date',
        'planned_return_date' => 'date',
    ];

    public const STATUSES = [
    'pending'   => 'Menunggu',
    'approved'  => 'Disetujui',
    'rejected'  => 'Ditolak',
    'completed' => 'Selesai',
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'warning',
            'approved'  => 'success',
            'rejected'  => 'danger',
            'completed' => 'secondary',
            default     => 'light',
        };
    }

    public function loanItems(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }

    public function loanReturns(): HasMany
    {
        return $this->hasMany(LoanReturn::class);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status === 'approved' && $this->planned_return_date->lt(today());
    }
}

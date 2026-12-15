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

    public function loanItems(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }
}

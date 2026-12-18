<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClearanceRequest extends Model
{
    protected $fillable = [
        'request_code', 'nim', 'student_name', 'study_program', 'phone', 'email',
        'status', 'rejection_reason', 'letter_number', 'sequence', 'verification_code',
        'issued_at', 'issued_by', 'signer_name', 'signer_nip',
    ];

    protected $casts = ['issued_at' => 'datetime'];

    public const STATUSES = [
        'pending'  => ['label' => 'Menunggu',   'color' => 'warning'],
        'issued'   => ['label' => 'Diterbitkan', 'color' => 'success'],
        'rejected' => ['label' => 'Ditolak',     'color' => 'danger'],
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUSES[$this->status]['color'] ?? 'light';
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
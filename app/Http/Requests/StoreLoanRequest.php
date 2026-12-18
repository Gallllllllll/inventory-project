<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // guest boleh mengajukan
    }

    public function rules(): array
    {
        return [
            'borrower_name'       => ['required', 'string', 'max:255'],
            'nim'                 => ['required', 'string', 'max:30'],
            'study_program'       => ['required', 'string', 'max:255'],
            'phone'               => ['required', 'string', 'max:20'],
            'email'               => ['required', 'email', 'max:255'],
            'loan_date'           => ['required', 'date', 'after_or_equal:today'],
            'planned_return_date' => ['required', 'date', 'after_or_equal:loan_date'],
            'purpose'             => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'borrower_name.required'       => 'Nama peminjam wajib diisi.',
            'nim.required'                 => 'NIM wajib diisi.',
            'study_program.required'       => 'Program studi wajib diisi.',
            'phone.required'               => 'Nomor telepon wajib diisi.',
            'phone.integer'                => 'Nomor telepon harus berupa angka.',
            'email.required'               => 'Email wajib diisi.',
            'email.email'                  => 'Format email tidak valid.',
            'loan_date.required'           => 'Tanggal peminjaman wajib diisi.',
            'loan_date.date'               => 'Tanggal peminjaman tidak valid.',
            'loan_date.after_or_equal'     => 'Tanggal peminjaman tidak boleh sebelum hari ini.',
            'planned_return_date.required' => 'Rencana tanggal pengembalian wajib diisi.',
            'planned_return_date.date'     => 'Tanggal pengembalian tidak valid.',
            'planned_return_date.after_or_equal' => 'Tanggal pengembalian tidak boleh sebelum tanggal peminjaman.',
            'purpose.required'             => 'Tujuan peminjaman wajib diisi.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['nim' => strtoupper(trim((string) $this->nim))]);
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLoanReturnRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'returned_at'            => ['required', 'date', 'before_or_equal:now'],
            'items'                  => ['required', 'array'],
            'items.*.quantity'       => ['required', 'integer', 'min:0'],
            'items.*.condition'      => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat'])],
            'items.*.damage_note'    => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'returned_at.required'         => 'Tanggal dan waktu pengembalian wajib diisi.',
            'returned_at.date'             => 'Tanggal dan waktu pengembalian tidak valid.',
            'returned_at.before_or_equal'  => 'Waktu pengembalian tidak boleh di masa depan.',
            'items.required'               => 'Data alat tidak ditemukan.',
            'items.*.quantity.required'    => 'Jumlah wajib diisi.',
            'items.*.quantity.integer'     => 'Jumlah harus berupa angka.',
            'items.*.quantity.min'         => 'Jumlah tidak boleh negatif.',
            'items.*.condition.required'   => 'Kondisi alat wajib dipilih.',
            'items.*.condition.in'         => 'Kondisi alat tidak valid.',
            'items.*.damage_note.max'      => 'Keterangan kerusakan maksimal 500 karakter.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $filled = collect($this->input('items', []))
                ->filter(fn ($row) => (int) ($row['quantity'] ?? 0) > 0);

            if ($filled->isEmpty()) {
                $validator->errors()->add('items', 'Isi jumlah pengembalian minimal untuk satu alat.');
                return;
            }

            foreach ($filled as $id => $row) {
                $condition = $row['condition'] ?? 'baik';

                if ($condition !== 'baik' && blank($row['damage_note'] ?? null)) {
                    $validator->errors()->add(
                        "items.$id.damage_note",
                        'Keterangan kerusakan wajib diisi jika kondisi tidak baik.'
                    );
                }
            }
        });
    }
}

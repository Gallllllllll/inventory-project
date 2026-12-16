<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('inventories', 'code')->ignore($this->route('inventory')),
            ],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'quantity' => ['required', 'integer', 'min:1'],
            'condition' => ['required', 'string', 'in:baik,rusak_ringan,rusak_berat,dalam_perbaikan'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode alat wajib diisi.',
            'code.string' => 'Kode alat harus berupa teks.',
            'code.max' => 'Kode alat maksimal 50 karakter.',
            'code.unique' => 'Kode alat sudah digunakan.',

            'name.required' => 'Nama alat wajib diisi.',
            'name.string' => 'Nama alat harus berupa teks.',
            'name.max' => 'Nama alat maksimal 255 karakter.',

            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.integer' => 'Kategori tidak valid.',
            'category_id.exists' => 'Kategori tidak ditemukan.',

            'location_id.required' => 'Lokasi wajib dipilih.',
            'location_id.integer' => 'Lokasi tidak valid.',
            'location_id.exists' => 'Lokasi tidak ditemukan.',

            'description.string' => 'Deskripsi harus berupa teks.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',

            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.integer' => 'Jumlah harus berupa bilangan bulat.',
            'quantity.min' => 'Jumlah minimal 1.',

            'condition.required' => 'Kondisi wajib dipilih.',
            'condition.string' => 'Kondisi tidak valid.',
            'condition.in' => 'Kondisi tidak valid.',

            'photo.image' => 'File yang diunggah harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}

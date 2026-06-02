<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEquipmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nama_alat'  => ['required', 'string', 'max:255'],
            'kode_alat'  => ['required', 'string', 'max:50', 'unique:equipments,kode_alat'],
            'stok'       => ['required', 'integer', 'min:0'],
            'deskripsi'  => ['nullable', 'string'],
            'gambar'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'kode_alat.required' => 'Kode alat wajib diisi.',
            'kode_alat.unique'   => 'Kode alat sudah digunakan.',
            'stok.required'      => 'Stok wajib diisi.',
            'stok.min'           => 'Stok tidak boleh negatif.',
            'gambar.image'       => 'File harus berupa gambar.',
            'gambar.max'         => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}

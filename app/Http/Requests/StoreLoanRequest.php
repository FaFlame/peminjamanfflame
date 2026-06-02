<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'user_id'        => ['required', 'exists:users,id'],
            'equipment_id'   => ['required', 'exists:equipments,id'],
            'tanggal_pinjam' => ['required', 'date', 'before_or_equal:today'],
            'tanggal_kembali'=> ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'jumlah'         => ['required', 'integer', 'min:1'],
            'keterangan'     => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required'           => 'Peminjam wajib dipilih.',
            'user_id.exists'             => 'Peminjam tidak ditemukan.',
            'equipment_id.required'      => 'Peralatan wajib dipilih.',
            'equipment_id.exists'        => 'Peralatan tidak ditemukan.',
            'tanggal_pinjam.required'    => 'Tanggal pinjam wajib diisi.',
            'tanggal_pinjam.before_or_equal' => 'Tanggal pinjam tidak boleh melebihi hari ini.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus setelah tanggal pinjam.',
            'jumlah.required'            => 'Jumlah wajib diisi.',
            'jumlah.min'                 => 'Jumlah minimal 1.',
        ];
    }
}

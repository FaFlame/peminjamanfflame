<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLoanRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'user_id'         => ['required', 'exists:users,id'],
            'equipment_id'    => ['required', 'exists:equipments,id'],
            'tanggal_pinjam'  => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'jumlah'          => ['required', 'integer', 'min:1'],
            'status'          => ['required', 'in:dipinjam,dikembalikan'],
            'keterangan'      => ['nullable', 'string', 'max:500'],
        ];
    }
}

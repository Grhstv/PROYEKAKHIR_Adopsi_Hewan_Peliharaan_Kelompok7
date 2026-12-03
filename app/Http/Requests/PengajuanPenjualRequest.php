<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengajuanPenjualRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('mengajukan jadi penjual') ?? false;
    }

    public function rules(): array
    {
        return [
            'alasan' => ['required', 'string', 'min:50', 'max:1000'],
            'pengalaman' => ['required', 'string', 'min:50', 'max:1000'],
            'rencana_perawatan' => ['required', 'string', 'min:80', 'max:2000'],
            'jumlah_hewan' => ['required', 'integer', 'min:1', 'max:30'],
            'persetujuan_pemilik' => ['accepted'],
            'setuju_syarat' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'min' => ':attribute minimal :min karakter.',
            'max' => ':attribute maksimal :max.',
            'integer' => ':attribute harus berupa angka bulat.',
            'accepted' => ':attribute wajib disetujui.',
        ];
    }

    public function attributes(): array
    {
        return [
            'alasan' => 'Alasan menjadi penjual',
            'pengalaman' => 'Pengalaman merawat hewan',
            'rencana_perawatan' => 'Rencana perawatan dan penyerahan',
            'jumlah_hewan' => 'Perkiraan jumlah hewan',
            'persetujuan_pemilik' => 'Pernyataan kepemilikan dan kejujuran data',
            'setuju_syarat' => 'Syarat dan ketentuan penjual',
        ];
    }
}

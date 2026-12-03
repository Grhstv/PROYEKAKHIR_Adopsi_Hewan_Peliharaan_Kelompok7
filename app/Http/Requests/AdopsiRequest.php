<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdopsiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi di route (can:mengajukan adopsi)
    }

    public function rules(): array
    {
        return [
            'alasan' => ['required', 'string', 'min:20', 'max:1000'],
            'tempat_tinggal' => ['required', Rule::in(['rumah_sendiri', 'kontrakan', 'kos', 'apartemen'])],
            'pengalaman' => ['required', Rule::in(['belum_pernah', 'pernah', 'berpengalaman'])],
            'no_telepon' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'setuju' => ['accepted'],
            'setuju_syarat_ketentuan' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'min' => ':attribute minimal :min karakter.',
            'max' => ':attribute maksimal :max karakter.',
            'in' => ':attribute tidak valid.',
            'regex' => ':attribute harus 8-20 karakter berisi angka, spasi, + atau -.',
            'setuju.accepted' => 'Anda harus menyetujui pernyataan kesanggupan merawat.',
            'setuju_syarat_ketentuan.accepted' => 'Anda harus menyetujui Syarat & Ketentuan PetHaven.',
        ];
    }

    public function attributes(): array
    {
        return [
            'alasan' => 'Alasan adopsi',
            'tempat_tinggal' => 'Tempat tinggal',
            'pengalaman' => 'Pengalaman memelihara',
            'no_telepon' => 'Nomor telepon',
            'setuju_syarat_ketentuan' => 'Syarat & Ketentuan',
        ];
    }
}

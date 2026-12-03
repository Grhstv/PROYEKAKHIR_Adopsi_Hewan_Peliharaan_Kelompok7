<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdopsiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('mengajukan adopsi') ?? false;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'min:3', 'max:150'],
            'no_telepon' => ['required', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'alamat' => ['required', 'string', 'min:10', 'max:1000'],
            'tempat_tinggal' => ['required', Rule::in(['rumah_sendiri', 'kontrakan', 'kos', 'apartemen'])],
            'pengalaman' => ['required', Rule::in(['belum_pernah', 'pernah', 'berpengalaman'])],
            'alasan' => ['required', 'string', 'min:20', 'max:2000'],
            'jumlah_anggota_keluarga' => ['required', 'integer', 'min:1', 'max:30'],
            'persetujuan_keluarga' => ['accepted'],
            'jumlah_hewan_dipelihara' => ['required', 'integer', 'min:0', 'max:50'],
            'kesiapan_kebutuhan' => ['required', 'string', 'min:60', 'max:2000'],
            'setuju' => ['accepted'],
            'setuju_syarat' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'min' => ':attribute minimal :min karakter.',
            'max' => ':attribute maksimal :max.',
            'accepted' => ':attribute harus disetujui.',
            'regex' => ':attribute harus berupa nomor WhatsApp yang valid.',
            'in' => ':attribute tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_lengkap' => 'Nama lengkap',
            'no_telepon' => 'Nomor WhatsApp',
            'alamat' => 'Alamat',
            'tempat_tinggal' => 'Jenis tempat tinggal',
            'pengalaman' => 'Pengalaman memelihara hewan',
            'alasan' => 'Alasan pengajuan',
            'jumlah_anggota_keluarga' => 'Jumlah penghuni rumah',
            'persetujuan_keluarga' => 'Persetujuan penghuni rumah',
            'jumlah_hewan_dipelihara' => 'Jumlah hewan yang dipelihara saat ini',
            'kesiapan_kebutuhan' => 'Rencana perawatan',
            'setuju' => 'Pernyataan tanggung jawab',
            'setuju_syarat' => 'Syarat dan ketentuan',
        ];
    }
}

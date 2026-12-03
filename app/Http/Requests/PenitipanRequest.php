<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PenitipanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi di route (can:menitipkan hewan)
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sudah_vaksin' => $this->boolean('sudah_vaksin'),
            'sudah_steril' => $this->boolean('sudah_steril'),
        ]);
    }

    public function rules(): array
    {
        return [
            'kategori_id'   => ['required', 'integer', 'exists:kategoris,id'],
            'nama'          => ['required', 'string', 'min:2', 'max:100'],
            'ras'           => ['nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['jantan', 'betina'])],
            'umur_bulan'    => ['required', 'integer', 'min:0', 'max:360'],
            'warna'         => ['nullable', 'string', 'max:50'],
            'deskripsi'     => ['required', 'string', 'min:20', 'max:2000'],
            'kesehatan'     => ['nullable', 'string', 'max:500'],
            'sudah_vaksin'  => ['boolean'],
            'sudah_steril'  => ['boolean'],
            'alasan_titip'  => ['required', 'string', 'min:10', 'max:1000'],
            'foto'          => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'setuju'        => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'min'      => ':attribute minimal :min karakter/nilai.',
            'max'      => ':attribute maksimal :max.',
            'in'       => ':attribute tidak valid.',
            'exists'   => ':attribute tidak ditemukan.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'accepted' => ':attribute wajib disetujui.',
        ];
    }

    public function attributes(): array
    {
        return [
            'kategori_id'   => 'Kategori',
            'nama'          => 'Nama hewan',
            'ras'           => 'Ras',
            'jenis_kelamin' => 'Jenis kelamin',
            'umur_bulan'    => 'Umur (bulan)',
            'warna'         => 'Warna',
            'deskripsi'     => 'Deskripsi',
            'kesehatan'     => 'Kondisi kesehatan',
            'alasan_titip'  => 'Alasan menitipkan',
            'foto'          => 'Foto hewan',
            'setuju'        => 'Pernyataan kepemilikan',
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Models\Hewan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PenjualHewanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('menjual hewan') ?? false;
    }

    public function rules(): array
    {
        return [
            'kategori_id' => ['required', 'integer', 'exists:kategoris,id'],
            'nama' => ['required', 'string', 'min:2', 'max:100'],
            'ras' => ['nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['required', Rule::in(['jantan', 'betina'])],
            'umur_bulan' => ['required', 'integer', 'min:0', 'max:360'],
            'warna' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['required', 'string', 'min:20', 'max:2000'],
            'kesehatan' => ['nullable', 'string', 'max:500'],
            'sudah_vaksin' => ['nullable', 'boolean'],
            'sudah_steril' => ['nullable', 'boolean'],
            'tipe_iklan' => ['required', Rule::in([Hewan::GRATIS, Hewan::BERBAYAR])],
            'harga' => [
                'nullable',
                'integer',
                'min:1',
                'max:999999999999',
                Rule::requiredIf($this->input('tipe_iklan') === Hewan::BERBAYAR),
            ],
            'lokasi' => ['required', 'string', 'min:3', 'max:150'],
            'kontak_wa' => ['nullable', 'string', 'regex:/^\+?[0-9\s()-]{8,20}$/'],
            'foto' => [
                Rule::requiredIf($this->route('hewan') === null),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ];
    }

    public function dataHewan(): array
    {
        $data = $this->safe()->except('foto');
        $data['sudah_vaksin'] = $this->boolean('sudah_vaksin');
        $data['sudah_steril'] = $this->boolean('sudah_steril');
        $data['harga'] = $data['tipe_iklan'] === Hewan::BERBAYAR ? ($data['harga'] ?? null) : null;

        return $data;
    }
}

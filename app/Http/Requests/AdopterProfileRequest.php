<?php

namespace App\Http\Requests;

use App\Models\AdopterProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdopterProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi di route (can:mengajukan adopsi)
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'persetujuan_keluarga' => $this->boolean('persetujuan_keluarga'),
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_lengkap'            => ['required', 'string', 'min:3', 'max:150'],
            'no_telepon'              => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'tanggal_lahir'           => ['required', 'date', 'before_or_equal:'.now()->subYears(17)->toDateString(), 'after:1900-01-01'],
            'pekerjaan'               => ['required', 'string', 'max:100'],
            'alamat'                  => ['required', 'string', 'min:10', 'max:500'],
            'provinsi'                => ['required', 'string', 'max:100'],
            'kabupaten_kota'          => ['required', 'string', 'max:100'],
            'kecamatan'               => ['required', 'string', 'max:100'],
            'kode_pos'                => ['required', 'digits:5'],
            'jenis_tempat_tinggal'    => ['required', Rule::in(array_keys(AdopterProfile::TEMPAT_TINGGAL))],
            'status_kepemilikan'      => ['required', Rule::in(array_keys(AdopterProfile::STATUS_KEPEMILIKAN))],
            'jumlah_anggota_keluarga' => ['required', 'integer', 'min:1', 'max:50'],
            'persetujuan_keluarga'    => ['accepted'],
            'pengalaman'              => ['required', Rule::in(array_keys(AdopterProfile::PENGALAMAN))],
            'jumlah_hewan_dipelihara' => ['required', 'integer', 'min:0', 'max:100'],
            'alasan_adopsi'           => ['required', 'string', 'min:20', 'max:1000'],
            'kesiapan_kebutuhan'      => ['required', 'string', 'min:20', 'max:1000'],
            'foto_lingkungan'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'                    => ':attribute wajib diisi.',
            'min'                         => ':attribute minimal :min karakter.',
            'max'                         => ':attribute terlalu panjang / besar (maksimal :max).',
            'in'                          => ':attribute tidak valid.',
            'regex'                       => ':attribute harus 8-20 karakter berisi angka, spasi, + atau -.',
            'digits'                      => ':attribute harus :digits digit angka.',
            'integer'                     => ':attribute harus berupa angka.',
            'date'                        => ':attribute bukan tanggal yang valid.',
            'tanggal_lahir.before_or_equal' => 'Adopter minimal berusia 17 tahun.',
            'persetujuan_keluarga.accepted' => 'Persetujuan anggota keluarga wajib dicentang.',
            'image'                       => ':attribute harus berupa gambar.',
            'mimes'                       => ':attribute harus berformat jpg, jpeg, png, atau webp.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_lengkap'            => 'Nama lengkap',
            'no_telepon'              => 'Nomor telepon',
            'tanggal_lahir'           => 'Tanggal lahir',
            'pekerjaan'               => 'Pekerjaan',
            'alamat'                  => 'Alamat lengkap',
            'provinsi'                => 'Provinsi',
            'kabupaten_kota'          => 'Kabupaten/kota',
            'kecamatan'               => 'Kecamatan',
            'kode_pos'                => 'Kode pos',
            'jenis_tempat_tinggal'    => 'Jenis tempat tinggal',
            'status_kepemilikan'      => 'Status kepemilikan tempat tinggal',
            'jumlah_anggota_keluarga' => 'Jumlah anggota keluarga',
            'pengalaman'              => 'Pengalaman memelihara hewan',
            'jumlah_hewan_dipelihara' => 'Jumlah hewan yang dipelihara',
            'alasan_adopsi'           => 'Alasan adopsi',
            'kesiapan_kebutuhan'      => 'Kesiapan memenuhi kebutuhan hewan',
            'foto_lingkungan'         => 'Foto lingkungan',
        ];
    }
}

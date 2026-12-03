<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdopterProfile extends Model
{
    public const TEMPAT_TINGGAL = [
        'rumah_sendiri' => 'Rumah sendiri',
        'kontrakan'     => 'Kontrakan',
        'kos'           => 'Kos',
        'apartemen'     => 'Apartemen',
    ];

    public const STATUS_KEPEMILIKAN = [
        'milik_sendiri'  => 'Milik sendiri',
        'sewa'           => 'Sewa / kontrak',
        'milik_keluarga' => 'Milik keluarga',
    ];

    public const PENGALAMAN = [
        'belum_pernah' => 'Belum pernah',
        'pernah'       => 'Pernah',
        'berpengalaman' => 'Berpengalaman',
    ];

    /** Kolom yang wajib terisi agar profil dianggap lengkap. */
    public const WAJIB = [
        'nama_lengkap', 'no_telepon', 'tanggal_lahir', 'pekerjaan', 'alamat', 'provinsi',
        'kabupaten_kota', 'kecamatan', 'kode_pos', 'jenis_tempat_tinggal', 'status_kepemilikan',
        'jumlah_anggota_keluarga', 'persetujuan_keluarga', 'pengalaman', 'jumlah_hewan_dipelihara',
        'alasan_adopsi', 'kesiapan_kebutuhan',
    ];

    protected $fillable = [
        'user_id', 'nama_lengkap', 'no_telepon', 'tanggal_lahir', 'pekerjaan', 'alamat', 'provinsi',
        'kabupaten_kota', 'kecamatan', 'kode_pos', 'jenis_tempat_tinggal', 'status_kepemilikan',
        'jumlah_anggota_keluarga', 'persetujuan_keluarga', 'pengalaman', 'jumlah_hewan_dipelihara',
        'alasan_adopsi', 'kesiapan_kebutuhan', 'foto_lingkungan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir'           => 'date',
            'persetujuan_keluarga'    => 'boolean',
            'jumlah_anggota_keluarga' => 'integer',
            'jumlah_hewan_dipelihara' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Daftar kolom wajib yang belum terisi. */
    public function kolomKurang(): array
    {
        return array_values(array_filter(self::WAJIB, function (string $kolom) {
            $nilai = $this->{$kolom};

            if ($kolom === 'persetujuan_keluarga') {
                return $nilai !== true;
            }

            return $nilai === null || $nilai === '';
        }));
    }

    public function isComplete(): bool
    {
        return $this->kolomKurang() === [];
    }

    public function kelengkapanPersen(): int
    {
        $total = count(self::WAJIB);

        return (int) round(($total - count($this->kolomKurang())) / $total * 100);
    }

    public function statusKelengkapan(): string
    {
        return $this->isComplete() ? 'Lengkap' : 'Belum lengkap ('.$this->kelengkapanPersen().'%)';
    }
}

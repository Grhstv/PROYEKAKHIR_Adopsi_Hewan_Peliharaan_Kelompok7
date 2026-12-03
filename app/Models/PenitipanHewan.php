<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/** Data permohonan penitipan lama yang masih dapat ditinjau admin. */
class PenitipanHewan extends Model
{
    public const MENUNGGU = 'menunggu';

    public const DISETUJUI = 'disetujui';

    public const DITOLAK = 'ditolak';

    public const DIBATALKAN = 'dibatalkan';

    protected $table = 'penitipan_hewans';

    protected $fillable = [
        'user_id', 'kategori_id', 'nama', 'ras', 'jenis_kelamin', 'umur_bulan', 'warna', 'deskripsi',
        'kesehatan', 'sudah_vaksin', 'sudah_steril', 'alasan_titip', 'foto', 'status',
        'tipe_iklan', 'harga', 'lokasi', 'kontak_wa', 'catatan_petugas', 'diproses_oleh', 'diproses_at', 'hewan_id',
    ];

    protected $attributes = [
        'tipe_iklan' => Hewan::GRATIS,
        'lokasi' => 'Lokasi belum diatur',
    ];

    protected function casts(): array
    {
        return [
            'sudah_vaksin' => 'boolean',
            'sudah_steril' => 'boolean',
            'umur_bulan' => 'integer',
            'harga' => 'integer',
            'diproses_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }
}

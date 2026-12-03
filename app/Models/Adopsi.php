<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Adopsi extends Model
{
    public const MENUNGGU = 'menunggu';

    public const DISETUJUI = 'disetujui';

    public const DITOLAK = 'ditolak';

    public const DIBATALKAN = 'dibatalkan';

    protected $table = 'adopsis';

    protected $fillable = [
        'user_id', 'hewan_id', 'nama_lengkap', 'pemilik_id', 'alasan', 'tempat_tinggal', 'pengalaman',
        'no_telepon', 'alamat', 'jumlah_anggota_keluarga', 'persetujuan_keluarga',
        'jumlah_hewan_dipelihara', 'kesiapan_kebutuhan', 'status', 'catatan_admin', 'diproses_at',
        'terms_version', 'terms_accepted_at', 'terms_accepted', 'terms_snapshot', 'diproses_oleh',
    ];

    protected function casts(): array
    {
        return [
            'diproses_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'terms_accepted' => 'boolean',
            'persetujuan_keluarga' => 'boolean',
            'jumlah_anggota_keluarga' => 'integer',
            'jumlah_hewan_dipelihara' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class);
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function evaluasis(): HasMany
    {
        return $this->hasMany(AdopsiEvaluasi::class)->orderBy('urutan');
    }

    /** Nomor pengajuan yang tercetak pada bukti dan laporan. */
    public function getNomorAttribute(): string
    {
        return sprintf('ADP/%s/%04d', $this->created_at?->format('Ymd') ?? now()->format('Ymd'), $this->id);
    }

    protected function nomorWhatsapp(): Attribute
    {
        return Attribute::make(get: function (): string {
            $angka = preg_replace('/\D+/', '', $this->no_telepon) ?? '';

            if (str_starts_with($angka, '0')) {
                return '62'.substr($angka, 1);
            }

            return $angka;
        });
    }
}

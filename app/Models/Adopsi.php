<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Adopsi extends Model
{
    public const MENUNGGU = 'menunggu';

    public const DISETUJUI = 'disetujui';

    public const DITOLAK = 'ditolak';

    public const DIBATALKAN = 'dibatalkan';

    protected $table = 'adopsis';

    protected $fillable = [
        'user_id', 'hewan_id', 'nama_lengkap', 'pemilik_id', 'alamat', 'alasan',
        'tempat_tinggal', 'pengalaman', 'jumlah_anggota_keluarga', 'persetujuan_keluarga',
        'jumlah_hewan_dipelihara', 'kesiapan_kebutuhan',
        'no_telepon', 'status', 'catatan_admin', 'diproses_at', 'adoption_fee',
        'fee_status', 'payment_reference', 'referral_code', 'received_at',
        'terms_version', 'terms_accepted', 'terms_accepted_at', 'terms_snapshot', 'diproses_oleh',
    ];

    protected function casts(): array
    {
        return [
            'diproses_at' => 'datetime',
            'received_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'terms_accepted' => 'boolean',
            'jumlah_anggota_keluarga' => 'integer',
            'persetujuan_keluarga' => 'boolean',
            'jumlah_hewan_dipelihara' => 'integer',
            'terms_version' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class);
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function feeDispute(): HasOne
    {
        return $this->hasOne(AdoptionFeeDispute::class);
    }

    public function getNomorAttribute(): string
    {
        return 'ADP-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }
}

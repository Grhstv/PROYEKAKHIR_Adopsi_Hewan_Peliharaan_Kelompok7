<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanPenjual extends Model
{
    public const MENUNGGU = 'menunggu';

    public const DISETUJUI = 'disetujui';

    public const DITOLAK = 'ditolak';

    protected $fillable = [
        'user_id', 'jenis_hewan', 'alasan', 'pengalaman', 'rencana_perawatan', 'jumlah_hewan',
        'konfirmasi_pemilik', 'status', 'catatan_admin', 'terms_version', 'terms_accepted_at',
        'terms_snapshot', 'diproses_oleh', 'diproses_at',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_hewan' => 'integer',
            'konfirmasi_pemilik' => 'boolean',
            'terms_accepted_at' => 'datetime',
            'diproses_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }
}

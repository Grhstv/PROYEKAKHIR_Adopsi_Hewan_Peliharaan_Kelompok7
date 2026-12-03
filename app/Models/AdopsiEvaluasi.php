<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdopsiEvaluasi extends Model
{
    public const DIJADWALKAN = 'dijadwalkan';
    public const MENUNGGU_PETUGAS = 'menunggu_petugas';
    public const PERLU_TINDAK_LANJUT = 'perlu_tindak_lanjut';
    public const SELESAI = 'selesai';

    public const STATUS = [
        self::DIJADWALKAN        => 'Dijadwalkan',
        self::MENUNGGU_PETUGAS   => 'Menunggu tinjauan petugas',
        self::PERLU_TINDAK_LANJUT => 'Perlu tindak lanjut',
        self::SELESAI            => 'Selesai',
    ];

    /** Jarak hari evaluasi setelah persetujuan adopsi. */
    public const JADWAL_HARI = [14, 60];

    protected $table = 'adopsi_evaluasis';

    protected $fillable = [
        'adopsi_id', 'urutan', 'jadwal_at', 'status', 'laporan_adopter', 'dilaporkan_at',
        'catatan_petugas', 'petugas_id', 'dievaluasi_at',
    ];

    protected function casts(): array
    {
        return [
            'jadwal_at'     => 'date',
            'dilaporkan_at' => 'datetime',
            'dievaluasi_at' => 'datetime',
        ];
    }

    public function adopsi(): BelongsTo
    {
        return $this->belongsTo(Adopsi::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }
}

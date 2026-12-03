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
        'user_id', 'hewan_id', 'alasan', 'tempat_tinggal', 'pengalaman',
        'no_telepon', 'status', 'catatan_admin', 'diproses_at', 'adoption_fee',
        'fee_status', 'payment_reference', 'referral_code', 'received_at',
        'terms_accepted_at',
    ];

    protected function casts(): array
    {
        return [
            'diproses_at' => 'datetime',
            'received_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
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

    public function feeDispute(): HasOne
    {
        return $this->hasOne(AdoptionFeeDispute::class);
    }
}

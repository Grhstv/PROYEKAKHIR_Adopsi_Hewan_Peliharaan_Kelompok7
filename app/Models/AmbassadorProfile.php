<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AmbassadorProfile extends Model
{
    protected $fillable = [
        'user_id', 'referral_code', 'payout_method', 'payout_details',
        'social_url', 'status', 'reward_points',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

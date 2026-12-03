<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = ['adopter_id', 'rescuer_id', 'hewan_id', 'is_admin_support', 'last_message_at'];

    protected function casts(): array
    {
        return ['is_admin_support' => 'boolean', 'last_message_at' => 'datetime'];
    }

    public function adopter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adopter_id');
    }

    public function rescuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rescuer_id');
    }

    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function isParticipant(User $user): bool
    {
        return $user->id === $this->adopter_id || $user->id === $this->rescuer_id;
    }
}

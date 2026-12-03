<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    // 'role' sengaja TIDAK ada di fillable: role hanya diberi lewat assignRole()/syncRoles().
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function adopsis(): HasMany
    {
        return $this->hasMany(Adopsi::class);
    }

    public function rescuerApplication(): HasOne
    {
        return $this->hasOne(RescuerApplication::class);
    }

    public function conversationsAsAdopter(): HasMany
    {
        return $this->hasMany(Conversation::class, 'adopter_id');
    }

    public function conversationsAsRescuer(): HasMany
    {
        return $this->hasMany(Conversation::class, 'rescuer_id');
    }

    public function favoriteHewans(): BelongsToMany
    {
        return $this->belongsToMany(Hewan::class, 'favorites')->withTimestamps();
    }

    public function ambassadorProfile(): HasOne
    {
        return $this->hasOne(AmbassadorProfile::class);
    }
}

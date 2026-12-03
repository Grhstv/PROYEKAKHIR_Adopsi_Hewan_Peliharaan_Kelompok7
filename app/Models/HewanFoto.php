<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class HewanFoto extends Model
{
    protected $fillable = ['hewan_id', 'path', 'urutan'];

    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class);
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}

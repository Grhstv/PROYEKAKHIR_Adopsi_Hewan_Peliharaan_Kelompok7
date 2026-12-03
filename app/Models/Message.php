<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    public const TEXT = 'text';

    public const PHOTO = 'photo';

    public const VIDEO = 'video';

    public const PET_CARD = 'pet_card';

    public const ADOPTION_CARD = 'adoption_card';

    public const SYSTEM = 'system';

    public const SECURITY = 'security';

    protected $fillable = [
        'conversation_id', 'sender_id', 'type', 'body', 'attachment_path', 'metadata', 'read_at',
    ];

    protected function casts(): array
    {
        return ['metadata' => 'array', 'read_at' => 'datetime'];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}

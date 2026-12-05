<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'handle',
    'password',
    'avatar_url',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'onboarded' => 'boolean',
        ];
    }

    public function freelancerProfile(): HasOne
    {
        return $this->hasOne(FreelancerProfile::class);
    }

    // =====================================
    // CHAT CONVERSATIONS
    // =====================================

    public function conversationsAsUserOne(): HasMany
    {
        return $this->hasMany(Conversation::class, 'user_one_id');
    }

    public function conversationsAsUserTwo(): HasMany
    {
        return $this->hasMany(Conversation::class, 'user_two_id');
    }

    // =====================================
    // CHAT MESSAGES
    // =====================================

    public function sentChatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'sender_id');
    }

    // =====================================
    // CHAT BLOCKS
    // =====================================

    public function chatBlocksCreated(): HasMany
    {
        return $this->hasMany(ChatBlock::class, 'blocker_id');
    }

    public function chatBlocksReceived(): HasMany
    {
        return $this->hasMany(ChatBlock::class, 'blocked_user_id');
    }

    // =====================================
    // CHAT REPORTS
    // =====================================

    public function chatReports(): HasMany
    {
        return $this->hasMany(ChatReport::class, 'reporter_id');
    }
}

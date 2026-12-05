<?php

use App\Models\ChatBlock;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel(
    'conversation.{conversationId}',
    function (User $user, int $conversationId): bool {

        $conversation = Conversation::query()->find($conversationId);

        if (!$conversation || !$conversation->isParticipant($user)) {
            return false;
        }

        // Jangan izinkan akun mendengarkan percakapan
        // yang sudah disembunyikan dari daftar chat miliknya.
        $hiddenColumn = (int) $conversation->user_one_id === (int) $user->id
            ? 'user_one_hidden_at'
            : 'user_two_hidden_at';

        if ($conversation->{$hiddenColumn} !== null) {
            return false;
        }

        // Percakapan yang diblokir tidak menerima subscription.
        return !ChatBlock::query()
            ->where(function ($query) use ($conversation) {
                $query->where('blocker_id', $conversation->user_one_id)
                    ->where('blocked_user_id', $conversation->user_two_id);
            })
            ->orWhere(function ($query) use ($conversation) {
                $query->where('blocker_id', $conversation->user_two_id)
                    ->where('blocked_user_id', $conversation->user_one_id);
            })
            ->exists();
    }
);

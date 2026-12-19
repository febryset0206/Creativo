<?php

namespace App\Http\Controllers;

use App\Models\ChatBlock;
use App\Models\ChatMessage;
use App\Models\ChatReport;
use App\Models\Conversation;
use App\Models\FreelancerProfile;
use App\Models\User;
use App\Events\ChatMessageSent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ChatController extends Controller
{
    /**
     * Return the signed-in user's conversations for the Chat screen.
     */
    public function conversations(Request $request): JsonResponse
    {
        $user = $request->user();

        // When the recipient's inbox is loaded, incoming messages have reached their account.
        $visibleConversationIds = Conversation::query()
            ->where(function (Builder $query) use ($user) {
                $query->where(function (Builder $participant) use ($user) {
                    $participant->where('user_one_id', $user->id)
                        ->whereNull('user_one_hidden_at');
                })->orWhere(function (Builder $participant) use ($user) {
                    $participant->where('user_two_id', $user->id)
                        ->whereNull('user_two_hidden_at');
                });
            })
            ->select('id');

        ChatMessage::query()
            ->whereIn('conversation_id', $visibleConversationIds)
            ->where('sender_id', '!=', $user->id)
            ->whereNull('delivered_at')
            ->update(['delivered_at' => now()]);

        $conversations = Conversation::query()
            ->where(function (Builder $query) use ($user) {
                $query->where(function (Builder $participant) use ($user) {
                    $participant->where('user_one_id', $user->id)
                        ->whereNull('user_one_hidden_at');
                })->orWhere(function (Builder $participant) use ($user) {
                    $participant->where('user_two_id', $user->id)
                        ->whereNull('user_two_hidden_at');
                });
            })
            ->with([
                'userOne:id,name,handle,avatar_url,account_type',
                'userTwo:id,name,handle,avatar_url,account_type',
                'userOne.freelancerProfile:id,user_id,is_published',
                'userTwo.freelancerProfile:id,user_id,is_published',
                'latestMessage.sender:id,name,avatar_url',
            ])
            ->where(function (Builder $query) use ($user) {
                $query->where('user_one_id', $user->id)
                    ->orWhere('user_two_id', $user->id);
            })
            ->orderByRaw('COALESCE(last_message_at, created_at) DESC')
            ->get();

        $items = $conversations
            ->map(fn (Conversation $conversation) => $this->conversationPayload($conversation, $user, $request))
            ->values();

        return response()->json([
            'conversations' => $items,
            'totalUnread' => (int) $items->sum('unreadCount'),
        ]);
    }

    /**
     * Open a conversation from a freelancer's public profile.
     * This GET route is protected by auth, so guests are sent to login and
     * returned here through Laravel's intended URL after signing in.
     */
    public function openFreelancer(Request $request, FreelancerProfile $freelancer): RedirectResponse
    {
        $profile = FreelancerProfile::query()
            ->with('user')
            ->whereKey($freelancer->getKey())
            ->where('is_published', true)
            ->whereHas('user', fn (Builder $query) => $query->where('account_type', 'freelancer'))
            ->firstOrFail();

        $peer = $profile->user;
        $user = $request->user();

        abort_unless($peer, 404);

        if ((int) $peer->id === (int) $user->id) {
            return redirect()
                ->route('freelancer.public-profile', ['handle' => $peer->handle])
                ->with('error', 'Kamu tidak bisa memulai chat dengan akun sendiri.');
        }

        if ($this->isBlockedBetween((int) $user->id, (int) $peer->id)) {
            return redirect()
                ->route('freelancer.public-profile', ['handle' => $peer->handle])
                ->with('error', 'Chat tidak dapat dimulai karena salah satu akun memblokir akun lainnya.');
        }

        [$userOneId, $userTwoId] = $this->orderedPair((int) $user->id, (int) $peer->id);

        $conversation = Conversation::query()->firstOrCreate([
            'user_one_id' => $userOneId,
            'user_two_id' => $userTwoId,
        ]);
        $this->restoreConversationFor($conversation, $user);

        return redirect()->route('chat', [
            'conversation' => $conversation->id,
        ]);
    }

    /**
     * Start or retrieve a one-to-one conversation.
     * Accepts targetUserId or targetFreelancerId.
     */
    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'targetUserId' => ['nullable', 'integer', 'required_without:targetFreelancerId'],
            'targetFreelancerId' => ['nullable', 'integer', 'required_without:targetUserId'],
        ]);

        if (!empty($validated['targetFreelancerId'])) {
            $profile = FreelancerProfile::query()
                ->with('user')
                ->whereKey($validated['targetFreelancerId'])
                ->where('is_published', true)
                ->whereHas('user', fn (Builder $query) => $query->where('account_type', 'freelancer'))
                ->firstOrFail();

            $peer = $profile->user;
        } else {
            $peer = User::query()->findOrFail($validated['targetUserId']);
        }

        $user = $request->user();

        abort_if((int) $peer->id === (int) $user->id, 422, 'Kamu tidak bisa memulai chat dengan akun sendiri.');
        abort_if(
            $this->isBlockedBetween((int) $user->id, (int) $peer->id),
            403,
            'Percakapan tidak dapat dimulai karena salah satu akun memblokir akun lainnya.'
        );

        [$userOneId, $userTwoId] = $this->orderedPair((int) $user->id, (int) $peer->id);

        $conversation = Conversation::query()->firstOrCreate([
            'user_one_id' => $userOneId,
            'user_two_id' => $userTwoId,
        ]);
        $this->restoreConversationFor($conversation, $user);

        // Broadcast pesan baru kepada kedua peserta percakapan.
        event(new ChatMessageSent(
            (int) $conversation->id,
            (int) $message->id,
            (int) $user->id
        ));

        $conversation->load([
            'userOne:id,name,handle,avatar_url,account_type',
            'userTwo:id,name,handle,avatar_url,account_type',
            'userOne.freelancerProfile:id,user_id,is_published',
            'userTwo.freelancerProfile:id,user_id,is_published',
            'latestMessage.sender:id,name,avatar_url',
        ]);

        return response()->json([
            'conversation' => $this->conversationPayload($conversation, $user, $request),
        ], 201);
    }

    /**
     * Load a conversation and mark incoming messages as read.
     */
    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();
        $this->ensureParticipant($conversation, $user);
        $this->ensureVisibleFor($conversation, $user);

        ChatMessage::query()
            ->where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update([
                'delivered_at' => now(),
                'read_at' => now(),
            ]);

        $conversation->load([
            'userOne:id,name,handle,avatar_url,account_type',
            'userTwo:id,name,handle,avatar_url,account_type',
            'userOne.freelancerProfile:id,user_id,is_published',
            'userTwo.freelancerProfile:id,user_id,is_published',
            'latestMessage.sender:id,name,avatar_url',
        ]);

        return response()->json([
            'conversation' => $this->conversationPayload($conversation, $user, $request),
            'messages' => $this->messagePayload($conversation, $request),
        ]);
    }

    /**
     * Send a text message and/or one supported creative-work attachment.
     * New files are stored on the private local disk and served through an
     * authenticated route, rather than exposing private chat files in /storage.
     */
    public function send(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();
        $this->ensureParticipant($conversation, $user);
        $this->ensureVisibleFor($conversation, $user);

        $peer = $conversation->otherParticipant($user);
        abort_unless($peer, 403, 'Kamu bukan bagian dari percakapan ini.');
        abort_if(
            $this->isBlockedBetween((int) $user->id, (int) $peer->id),
            403,
            'Pesan tidak dapat dikirim karena salah satu akun memblokir akun lainnya.'
        );

        $validated = $request->validate([
            'body' => ['nullable', 'string', 'max:5000'],
            'attachment' => [
                'nullable',
                'file',
                'max:153600', // 150 MB; PHP post_max_size must be higher than this.
                function (string $attribute, mixed $file, \Closure $fail): void {
                    if (!$file) {
                        return;
                    }

                    if (!$file instanceof \Illuminate\Http\UploadedFile) {
                        $fail('Lampiran harus berupa file yang valid.');
                        return;
                    }

                    $extension = strtolower($file->getClientOriginalExtension());
                    $mime = strtolower((string) $file->getMimeType());
                    $allowed = $this->attachmentMimeAllowlist();

                    if (!isset($allowed[$extension])) {
                        $fail('Format file tersebut belum didukung Creativo Chat.');
                        return;
                    }

                    if (!in_array($mime, $allowed[$extension], true)) {
                        $fail('Isi file tidak cocok dengan format atau ekstensi yang diizinkan.');
                    }
                },
            ],
        ]);

        $body = isset($validated['body']) ? trim($validated['body']) : '';
        $file = $request->file('attachment');

        if ($body === '' && !$file) {
            return response()->json([
                'message' => 'Tulis pesan atau lampirkan file terlebih dahulu.',
                'errors' => ['body' => ['Pesan atau lampiran wajib diisi.']],
            ], 422);
        }

        $attachmentPath = null;
        $attachmentDisk = null;

        if ($file) {
            $attachmentDisk = 'local';
            $attachmentPath = $file->store('chat-attachments', $attachmentDisk);

            if (!is_string($attachmentPath) || $attachmentPath === '') {
                return response()->json([
                    'message' => 'File gagal disimpan. Coba lagi.',
                ], 500);
            }
        }

        try {
            $message = DB::transaction(function () use (
                $conversation,
                $user,
                $body,
                $file,
                $attachmentPath,
                $attachmentDisk
            ) {
                $originalName = $file
                    ? basename((string) $file->getClientOriginalName())
                    : null;
                $originalName = $originalName
                    ? preg_replace('/[\\x00-\\x1F\\x7F]/u', '', $originalName)
                    : null;

                $message = $conversation->messages()->create([
                    'sender_id' => $user->id,
                    'body' => $body !== '' ? $body : null,
                    'attachment_path' => $attachmentPath,
                    'attachment_disk' => $attachmentDisk ?? 'public',
                    'attachment_mime' => $file?->getMimeType(),
                    'attachment_original_name' => $originalName
                        ? Str::limit($originalName, 255, '')
                        : null,
                    'attachment_size' => $file?->getSize(),
                ]);

                $conversation->forceFill([
                    'last_message_at' => $message->created_at,
                    // A new message makes the conversation visible to both participants again.
                    'user_one_hidden_at' => null,
                    'user_two_hidden_at' => null,
                ])->save();

                return $message;
            });
        } catch (Throwable $exception) {
            if ($attachmentPath && $attachmentDisk) {
                Storage::disk($attachmentDisk)->delete($attachmentPath);
            }

            throw $exception;
        }

        $conversation->load([
            'userOne:id,name,handle,avatar_url,account_type',
            'userTwo:id,name,handle,avatar_url,account_type',
            'userOne.freelancerProfile:id,user_id,is_published',
            'userTwo.freelancerProfile:id,user_id,is_published',
            'latestMessage.sender:id,name,avatar_url',
        ]);

        return response()->json([
            'conversation' => $this->conversationPayload($conversation, $user, $request),
            'messages' => $this->messagePayload($conversation, $request),
            'sentMessageId' => (string) $message->id,
        ], 201);
    }

    /** Edit the text body of one message sent by the current user. */
    public function updateMessage(
        Request $request,
        Conversation $conversation,
        ChatMessage $message
    ): JsonResponse {
        $user = $request->user();
        $this->ensureMessageBelongsToConversation($conversation, $message, $user);

        abort_unless((int) $message->sender_id === (int) $user->id, 403, 'Kamu hanya bisa mengedit pesanmu sendiri.');
        abort_if($message->deleted_at !== null, 422, 'Pesan yang sudah dihapus tidak bisa diedit.');

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);
        $body = trim($validated['body']);

        abort_if($body === '', 422, 'Pesan tidak boleh kosong.');

        $message->forceFill([
            'body' => $body,
            'edited_at' => now(),
        ])->save();

        return response()->json([
            'message' => $this->singleMessagePayload($message->fresh()->load('sender:id,name,avatar_url'), $request),
        ]);
    }

    /** Delete one message for both participants while keeping its timeline marker. */
    public function destroyMessage(
        Request $request,
        Conversation $conversation,
        ChatMessage $message
    ): JsonResponse {
        $user = $request->user();
        $this->ensureMessageBelongsToConversation($conversation, $message, $user);

        abort_unless((int) $message->sender_id === (int) $user->id, 403, 'Kamu hanya bisa menghapus pesanmu sendiri.');
        abort_if($message->deleted_at !== null, 422, 'Pesan ini sudah dihapus.');

        $diskName = $message->attachment_disk ?: 'public';
        $path = $message->attachment_path;

        $message->forceFill([
            'body' => null,
            'attachment_path' => null,

            // Pertahankan nilai disk yang valid.
            'attachment_disk' => $diskName,

            'attachment_mime' => null,
            'attachment_original_name' => null,
            'attachment_size' => null,

            'delivered_at' => $message->delivered_at ?? now(),
            'read_at' => $message->read_at ?? now(),
            'deleted_at' => now(),
        ])->save();

        if ($path) {
            Storage::disk($diskName)->delete($path);
        }

        return response()->json([
            'deleted' => true,
            'message' => $this->singleMessagePayload($message->fresh()->load('sender:id,name,avatar_url'), $request),
        ]);
    }

    /** Hide one message only for the signed-in participant. */
    public function hideMessage(
        Request $request,
        Conversation $conversation,
        ChatMessage $message
    ): JsonResponse {
        $user = $request->user();
        $this->ensureMessageBelongsToConversation($conversation, $message, $user);

        DB::table('chat_message_hides')->updateOrInsert(
            [
                'chat_message_id' => $message->id,
                'user_id' => $user->id,
            ],
            [
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        return response()->json([
            'hidden' => true,
            'scope' => 'current_user',
            'messageId' => (string) $message->id,
        ]);
    }

    /** Report a specific message sent by the other participant. */
    public function reportMessage(
        Request $request,
        Conversation $conversation,
        ChatMessage $message
    ): JsonResponse {
        $user = $request->user();
        $this->ensureMessageBelongsToConversation($conversation, $message, $user);

        abort_unless((int) $message->sender_id !== (int) $user->id, 422, 'Kamu tidak bisa melaporkan pesan sendiri.');

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $report = ChatReport::query()->create([
            'conversation_id' => $conversation->id,
            'chat_message_id' => $message->id,
            'reporter_id' => $user->id,
            'reported_user_id' => $message->sender_id,
            'reason' => trim($validated['reason']),
            'status' => 'open',
        ]);

        return response()->json([
            'ok' => true,
            'id' => (string) $report->id,
            'messageId' => (string) $message->id,
            'status' => $report->status,
        ], 201);
    }

    /** Stream an attachment only to a participant of its conversation. */
    public function attachment(
        Request $request,
        Conversation $conversation,
        ChatMessage $message
    ) {
        $user = $request->user();
        $this->ensureMessageBelongsToConversation($conversation, $message, $user);

        abort_if($message->deleted_at !== null || !$message->attachment_path, 404);

        $diskName = in_array($message->attachment_disk, ['local', 'public'], true)
            ? $message->attachment_disk
            : 'public';
        $disk = Storage::disk($diskName);
        abort_unless($disk->exists($message->attachment_path), 404, 'Lampiran tidak ditemukan.');

        $mime = strtolower((string) ($message->attachment_mime ?: 'application/octet-stream'));
        $rawName = str_replace('\\', '/', (string) ($message->attachment_original_name ?: 'lampiran'));
        $name = preg_replace('/[\x00-\x1F\x7F]/u', '', basename($rawName)) ?: 'lampiran';
        $safeAsciiName = preg_replace('/[^A-Za-z0-9._-]/', '_', $name) ?: 'lampiran';
        $canPreview = $this->isPreviewableMime($mime);

        $headers = [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ];

        if ($request->boolean('download') || !$canPreview) {
            return $disk->download($message->attachment_path, $name, $headers);
        }

        $headers['Content-Disposition'] = 'inline; filename="'.$safeAsciiName.'"; filename*=UTF-8\'\''.rawurlencode($name);

        return response()->file($disk->path($message->attachment_path), $headers);
    }

    /**
     * Hide a conversation from the signed-in user's own chat list.
     * The other participant keeps their copy and message history.
     */
    public function destroy(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();
        $this->ensureParticipant($conversation, $user);

        $column = (int) $conversation->user_one_id === (int) $user->id
            ? 'user_one_hidden_at'
            : 'user_two_hidden_at';

        $conversation->forceFill([$column => now()])->save();

        return response()->json([
            'deleted' => true,
            'scope' => 'current_user',
            'conversationId' => (string) $conversation->id,
        ]);
    }

    /** Block the other user in a chat. */
    public function block(Request $request, User $targetUser): JsonResponse
    {
        $user = $request->user();

        abort_if((int) $targetUser->id === (int) $user->id, 422, 'Kamu tidak bisa memblokir akun sendiri.');

        ChatBlock::query()->firstOrCreate([
            'blocker_id' => $user->id,
            'blocked_user_id' => $targetUser->id,
        ]);

        return response()->json([
            'blocked' => true,
            'peerUserId' => (string) $targetUser->id,
        ]);
    }

    /** Remove a block created by the signed-in user. */
    public function unblock(Request $request, User $targetUser): JsonResponse
    {
        $user = $request->user();

        ChatBlock::query()
            ->where('blocker_id', $user->id)
            ->where('blocked_user_id', $targetUser->id)
            ->delete();

        return response()->json([
            'blocked' => false,
            'peerUserId' => (string) $targetUser->id,
        ]);
    }

    /** File a report about the other participant in a conversation. */
    public function report(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();
        $this->ensureParticipant($conversation, $user);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $peer = $conversation->otherParticipant($user);
        abort_unless($peer, 403, 'Kamu bukan bagian dari percakapan ini.');

        $report = ChatReport::query()->create([
            'conversation_id' => $conversation->id,
            'reporter_id' => $user->id,
            'reported_user_id' => $peer->id,
            'reason' => trim($validated['reason']),
            'status' => 'open',
        ]);

        return response()->json([
            'ok' => true,
            'id' => (string) $report->id,
            'status' => $report->status,
        ], 201);
    }

    private function conversationPayload(Conversation $conversation, User $viewer, Request $request): array
    {
        $peer = $conversation->otherParticipant($viewer);

        abort_unless($peer, 403, 'Kamu bukan bagian dari percakapan ini.');

        $latestMessage = ChatMessage::query()
            ->where('conversation_id', $conversation->id)
            ->whereNotExists(function ($query) use ($viewer) {
                $query->selectRaw('1')
                    ->from('chat_message_hides')
                    ->whereColumn('chat_message_hides.chat_message_id', 'chat_messages.id')
                    ->where('chat_message_hides.user_id', $viewer->id);
            })
            ->orderByDesc('id')
            ->first();

        $lastMessageText = trim((string) ($latestMessage?->body ?? ''));

        if ($latestMessage?->deleted_at !== null) {
            $lastMessageText = 'Pesan dihapus';
        } elseif ($lastMessageText === '') {
            $lastMessageText = $latestMessage?->attachment_path
                ? 'Lampiran: '.($latestMessage->attachment_original_name ?: 'File')
                : 'Mulai percakapan';
        }

        $peerFreelancerId = null;
        if (($peer->account_type ?? null) === 'freelancer'
            && $peer->freelancerProfile?->is_published) {
            $peerFreelancerId = (string) $peer->freelancerProfile->id;
        }

        $unreadCount = ChatMessage::query()
            ->where('conversation_id', $conversation->id)
            ->where('sender_id', $peer->id)
            ->whereNull('read_at')
            ->whereNotExists(function ($query) use ($viewer) {
                $query->selectRaw('1')
                    ->from('chat_message_hides')
                    ->whereColumn('chat_message_hides.chat_message_id', 'chat_messages.id')
                    ->where('chat_message_hides.user_id', $viewer->id);
            })
            ->count();

        return [
            'id' => (string) $conversation->id,
            'peerUserId' => (string) $peer->id,
            'peerName' => $peer->name,
            'peerHandle' => (string) ($peer->handle ?? ''),
            'peerAvatarUrl' => $this->assetUrl($peer->avatar_url, $request),
            'peerAccountType' => $peer->account_type ?? 'normal',
            'peerFreelancerId' => $peerFreelancerId,
            'lastMessageText' => $lastMessageText,
            'lastMessageAt' => ($latestMessage?->created_at ?? $conversation->last_message_at ?? $conversation->created_at)?->toISOString(),
            'unreadCount' => $unreadCount,
            'isBlockedByMe' => ChatBlock::query()
                ->where('blocker_id', $viewer->id)
                ->where('blocked_user_id', $peer->id)
                ->exists(),
            'isBlockedByPeer' => ChatBlock::query()
                ->where('blocker_id', $peer->id)
                ->where('blocked_user_id', $viewer->id)
                ->exists(),
            // Belum dihubungkan karena sistem komisi/pesanan belum tersedia di basis Laravel.
            'pinnedCommissions' => [],
        ];
    }

    private function messagePayload(Conversation $conversation, Request $request): array
    {
        return ChatMessage::query()
            ->with('sender:id,name,avatar_url')
            ->where('conversation_id', $conversation->id)
            ->whereNotExists(function ($query) use ($request) {
                $query->selectRaw('1')
                    ->from('chat_message_hides')
                    ->whereColumn('chat_message_hides.chat_message_id', 'chat_messages.id')
                    ->where('chat_message_hides.user_id', $request->user()->id);
            })
            ->orderByDesc('id')
            ->limit(100)
            ->get()
            ->reverse()
            ->values()
            ->map(fn (ChatMessage $message) => $this->singleMessagePayload($message, $request))
            ->all();
    }

    private function singleMessagePayload(ChatMessage $message, Request $request): array
    {
        $hasAttachment = $message->deleted_at === null && is_string($message->attachment_path)
            && $message->attachment_path !== '';
        $mime = $hasAttachment ? strtolower((string) $message->attachment_mime) : null;
        $category = $this->attachmentCategory($mime, $message->attachment_original_name);
        $attachmentUrl = $hasAttachment ? $this->attachmentRouteUrl($message, $request, false) : null;

        return [
            'id' => (string) $message->id,
            'conversationId' => (string) $message->conversation_id,
            'senderId' => (string) $message->sender_id,
            'senderName' => $message->sender?->name ?? 'Pengguna',
            'senderAvatar' => $this->assetUrl($message->sender?->avatar_url, $request),
            'body' => $message->deleted_at === null ? ($message->body ?? '') : '',
            'isDeleted' => $message->deleted_at !== null,
            'editedAt' => $message->edited_at?->toISOString(),
            'attachmentUrl' => $attachmentUrl,
            'attachmentDownloadUrl' => $hasAttachment ? $this->attachmentRouteUrl($message, $request, true) : null,
            'attachmentName' => $hasAttachment ? ($message->attachment_original_name ?: 'Lampiran') : null,
            'attachmentMime' => $mime,
            'attachmentCategory' => $hasAttachment ? $category : null,
            'attachmentSize' => $hasAttachment ? (int) ($message->attachment_size ?? 0) : null,
            'createdAt' => $message->created_at?->toISOString(),
            'deliveredAt' => $message->delivered_at?->toISOString(),
            'readAt' => $message->read_at?->toISOString(),
        ];
    }

    private function attachmentRouteUrl(ChatMessage $message, Request $request, bool $download): string
    {
        $url = $request->getSchemeAndHttpHost()
            .'/chat/conversations/'.$message->conversation_id
            .'/messages/'.$message->id.'/attachment';

        return $download ? $url.'?download=1' : $url;
    }

    private function ensureMessageBelongsToConversation(
        Conversation $conversation,
        ChatMessage $message,
        User $user
    ): void {
        $this->ensureParticipant($conversation, $user);
        $this->ensureVisibleFor($conversation, $user);

        abort_unless((int) $message->conversation_id === (int) $conversation->id, 404);
    }

    private function attachmentMimeAllowlist(): array
    {
        return [
            // Images and animation.
            'jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'],
            'png' => ['image/png'], 'webp' => ['image/webp'], 'gif' => ['image/gif'],
            'avif' => ['image/avif'], 'tif' => ['image/tiff'], 'tiff' => ['image/tiff'],
            'heic' => ['image/heic', 'image/heif', 'application/octet-stream'],

            // Video.
            'mp4' => ['video/mp4', 'application/mp4'],
            'm4v' => ['video/mp4', 'video/x-m4v', 'application/mp4'],
            'mov' => ['video/quicktime'], 'webm' => ['video/webm'],
            'mkv' => ['video/x-matroska', 'application/octet-stream'],

            // Audio and music.
            'mp3' => ['audio/mpeg'], 'wav' => ['audio/wav', 'audio/x-wav', 'audio/vnd.wave'],
            'ogg' => ['audio/ogg', 'application/ogg'], 'm4a' => ['audio/mp4', 'audio/x-m4a'],
            'aac' => ['audio/aac', 'audio/x-aac'], 'flac' => ['audio/flac', 'audio/x-flac'],
            'opus' => ['audio/opus', 'audio/ogg'], 'mid' => ['audio/midi', 'audio/x-midi', 'application/octet-stream'],
            'midi' => ['audio/midi', 'audio/x-midi', 'application/octet-stream'],

            // Documents, scripts, subtitles, scores and work files.
            'pdf' => ['application/pdf'],
            'doc' => ['application/msword', 'application/x-ole-storage', 'application/octet-stream'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
            'txt' => ['text/plain'], 'md' => ['text/markdown', 'text/plain'], 'lrc' => ['text/plain'],
            'markdown' => ['text/markdown', 'text/plain'], 'fountain' => ['text/plain'],
            'rtf' => ['application/rtf', 'text/rtf', 'application/octet-stream'],
            'odt' => ['application/vnd.oasis.opendocument.text', 'application/zip', 'application/octet-stream'],
            'xls' => ['application/vnd.ms-excel', 'application/x-ole-storage', 'application/octet-stream'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
            'csv' => ['text/plain', 'text/csv', 'application/csv', 'application/vnd.ms-excel'],
            'ppt' => ['application/vnd.ms-powerpoint', 'application/x-ole-storage', 'application/octet-stream'],
            'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip', 'application/octet-stream'],
            'srt' => ['text/plain', 'application/x-subrip'],
            'ass' => ['text/plain', 'application/octet-stream'],
            'ssa' => ['text/plain', 'application/octet-stream'],
            'vtt' => ['text/vtt', 'text/plain'],
            'xml' => ['application/xml', 'text/xml', 'text/plain', 'application/octet-stream'],
            'musicxml' => ['application/vnd.recordare.musicxml+xml', 'application/xml', 'text/xml', 'application/octet-stream'],
            'mxl' => ['application/zip', 'application/vnd.recordare.musicxml', 'application/octet-stream'],
            'mscx' => ['application/xml', 'text/xml', 'text/plain', 'application/octet-stream'],
            'mscz' => ['application/zip', 'application/octet-stream'],
            'gp' => ['application/octet-stream'], 'gpx' => ['application/zip', 'application/xml', 'text/xml', 'application/octet-stream'],
            'sib' => ['application/octet-stream'], 'musx' => ['application/zip', 'application/octet-stream'],
            'psd' => ['image/vnd.adobe.photoshop', 'image/x-photoshop', 'application/octet-stream'],
            'ai' => ['application/postscript', 'application/pdf', 'application/octet-stream'],
            'blend' => ['application/octet-stream', 'application/x-blender'], 'ase' => ['application/octet-stream'], 'aseprite' => ['application/octet-stream'],
            'aep' => ['application/octet-stream'], 'prproj' => ['application/octet-stream', 'application/zip'],
            'aup3' => ['application/octet-stream', 'application/x-sqlite3'],
            'flp' => ['application/octet-stream'], 'als' => ['application/octet-stream', 'application/zip'],
            'logicx' => ['application/octet-stream', 'application/zip'], 'band' => ['application/octet-stream', 'application/zip'],
            'drp' => ['application/octet-stream'], 'kdenlive' => ['application/octet-stream', 'application/zip'], 'mlt' => ['application/xml', 'text/xml', 'application/octet-stream'], 'fcpxml' => ['application/xml', 'text/xml', 'application/octet-stream'],
            'fdx' => ['application/xml', 'text/xml', 'application/octet-stream'],
            'indd' => ['application/octet-stream'], 'idml' => ['application/zip', 'application/octet-stream'],
            'xcf' => ['application/octet-stream', 'application/gzip'], 'kra' => ['application/zip', 'application/octet-stream'],
            'afdesign' => ['application/octet-stream'], 'afphoto' => ['application/octet-stream'],
            'otf' => ['font/otf', 'application/vnd.ms-opentype', 'application/octet-stream'],
            'ttf' => ['font/ttf', 'application/x-font-ttf', 'application/octet-stream'],
            'woff' => ['font/woff', 'application/font-woff', 'application/octet-stream'],
            'woff2' => ['font/woff2', 'application/octet-stream'],
            'stl' => ['model/stl', 'application/sla', 'text/plain', 'application/octet-stream'],
            'c4d' => ['application/octet-stream'], 'fbx' => ['application/octet-stream', 'application/vnd.autodesk.fbx'],
            'obj' => ['text/plain', 'application/octet-stream'],
            'gltf' => ['model/gltf+json', 'application/json', 'text/plain'],
            'glb' => ['model/gltf-binary', 'application/octet-stream'],
            'zip' => ['application/zip', 'application/x-zip-compressed'],
            '7z' => ['application/x-7z-compressed', 'application/octet-stream'],
            'rar' => ['application/vnd.rar', 'application/x-rar-compressed', 'application/octet-stream'],
        ];
    }

    private function attachmentCategory(?string $mime, ?string $originalName): string
    {
        $mime = strtolower((string) $mime);
        $extension = strtolower(pathinfo((string) $originalName, PATHINFO_EXTENSION));

        if (in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif'], true)) return 'image';
        if (in_array($mime, ['video/mp4', 'application/mp4', 'video/quicktime', 'video/x-m4v', 'video/webm', 'video/x-matroska'], true)) return 'video';
        if (in_array($mime, ['audio/mpeg', 'audio/wav', 'audio/x-wav', 'audio/vnd.wave', 'audio/ogg', 'application/ogg', 'audio/mp4', 'audio/x-m4a', 'audio/aac', 'audio/x-aac', 'audio/flac', 'audio/x-flac', 'audio/opus'], true)) return 'audio';
        if ($mime === 'application/pdf' || $extension === 'pdf') return 'pdf';
        if (in_array($mime, ['text/plain', 'text/markdown', 'text/csv', 'text/vtt'], true)) return 'text';
        return 'file';
    }

    private function isPreviewableMime(string $mime): bool
    {
        return in_array($mime, [
            'image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif',
            'video/mp4', 'application/mp4', 'video/quicktime', 'video/x-m4v', 'video/webm', 'video/x-matroska',
            'audio/mpeg', 'audio/wav', 'audio/x-wav', 'audio/vnd.wave', 'audio/ogg', 'application/ogg',
            'audio/mp4', 'audio/x-m4a', 'audio/aac', 'audio/x-aac', 'audio/flac', 'audio/x-flac', 'audio/opus',
            'application/pdf', 'text/plain', 'text/markdown', 'text/vtt', 'text/csv',
        ], true);
    }

    private function restoreConversationFor(Conversation $conversation, User $user): void
    {
        $column = (int) $conversation->user_one_id === (int) $user->id
            ? 'user_one_hidden_at'
            : 'user_two_hidden_at';

        if ($conversation->{$column} !== null) {
            $conversation->forceFill([$column => null])->save();
        }
    }

    private function ensureVisibleFor(Conversation $conversation, User $user): void
    {
        $column = (int) $conversation->user_one_id === (int) $user->id
            ? 'user_one_hidden_at'
            : 'user_two_hidden_at';

        abort_if($conversation->{$column} !== null, 404, 'Percakapan ini sudah dihapus dari daftar chat kamu.');
    }

    private function ensureParticipant(Conversation $conversation, User $user): void
    {
        abort_unless($conversation->isParticipant($user), 403, 'Kamu tidak memiliki akses ke percakapan ini.');
    }

    private function isBlockedBetween(int $firstUserId, int $secondUserId): bool
    {
        return ChatBlock::query()
            ->where(function (Builder $query) use ($firstUserId, $secondUserId) {
                $query->where('blocker_id', $firstUserId)
                    ->where('blocked_user_id', $secondUserId);
            })
            ->orWhere(function (Builder $query) use ($firstUserId, $secondUserId) {
                $query->where('blocker_id', $secondUserId)
                    ->where('blocked_user_id', $firstUserId);
            })
            ->exists();
    }

    private function orderedPair(int $firstUserId, int $secondUserId): array
    {
        return $firstUserId < $secondUserId
            ? [$firstUserId, $secondUserId]
            : [$secondUserId, $firstUserId];
    }

    private function assetUrl(?string $path, Request $request): ?string
    {
        if (!is_string($path) || trim($path) === '') {
            return null;
        }

        $path = trim($path);

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return $request->getSchemeAndHttpHost().'/storage/'.ltrim($path, '/');
    }
}

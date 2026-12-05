<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =====================================
        // CONVERSATIONS
        // =====================================

        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            // ID pengguna selalu diurutkan oleh controller.
            $table->foreignId('user_one_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('user_two_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['user_one_id', 'user_two_id'],
                'conversations_user_pair_unique'
            );

            $table->index('last_message_at');
        });

        // =====================================
        // CHAT MESSAGES
        // =====================================

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('conversation_id')
                ->constrained('conversations')
                ->cascadeOnDelete();

            $table->foreignId('sender_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Pesan boleh hanya berupa lampiran.
            $table->text('body')->nullable();

            $table->string('attachment_path', 255)->nullable();
            $table->string('attachment_mime', 127)->nullable();
            $table->string('attachment_original_name', 255)->nullable();

            // Waktu pesan dibaca penerima.
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            $table->index(
                ['conversation_id', 'created_at'],
                'chat_messages_conversation_created_index'
            );

            $table->index(
                ['conversation_id', 'sender_id', 'read_at'],
                'chat_messages_unread_lookup_index'
            );
        });

        // =====================================
        // CHAT BLOCKS
        // =====================================

        Schema::create('chat_blocks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('blocker_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('blocked_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['blocker_id', 'blocked_user_id'],
                'chat_blocks_pair_unique'
            );
        });

        // =====================================
        // CHAT REPORTS
        // =====================================

        Schema::create('chat_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('conversation_id')
                ->constrained('conversations')
                ->cascadeOnDelete();

            $table->foreignId('reporter_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('reported_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('reason');
            $table->string('status', 20)->default('open');

            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_reports');
        Schema::dropIfExists('chat_blocks');
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('conversations');
    }
};

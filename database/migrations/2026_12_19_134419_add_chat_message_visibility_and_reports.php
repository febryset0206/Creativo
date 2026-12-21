<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('chat_message_hides')) {
            Schema::create('chat_message_hides', function (Blueprint $table) {
                $table->id();

                $table->foreignId('chat_message_id')
                    ->constrained('chat_messages')
                    ->cascadeOnDelete();

                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->timestamps();

                $table->unique(
                    ['chat_message_id', 'user_id'],
                    'chat_message_hides_message_user_unique'
                );

                $table->index(['user_id', 'created_at']);
            });
        }

        if (
            Schema::hasTable('chat_reports') &&
            !Schema::hasColumn('chat_reports', 'chat_message_id')
        ) {
            Schema::table('chat_reports', function (Blueprint $table) {
                $table->foreignId('chat_message_id')
                    ->nullable()
                    ->after('conversation_id')
                    ->constrained('chat_messages')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasTable('chat_reports') &&
            Schema::hasColumn('chat_reports', 'chat_message_id')
        ) {
            Schema::table('chat_reports', function (Blueprint $table) {
                $table->dropConstrainedForeignId('chat_message_id');
            });
        }

        Schema::dropIfExists('chat_message_hides');
    }
};
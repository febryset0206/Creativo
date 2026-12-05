<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            // Hides this conversation only from the participant who deleted it.
            $table->timestamp('user_one_hidden_at')->nullable();
            $table->timestamp('user_two_hidden_at')->nullable();
        });

        Schema::table('chat_messages', function (Blueprint $table) {
            // Set when the recipient's inbox has received this message.
            $table->timestamp('delivered_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('chat_messages', function (Blueprint $table) {
            $table->dropColumn('delivered_at');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn([
                'user_one_hidden_at',
                'user_two_hidden_at',
            ]);
        });
    }
};

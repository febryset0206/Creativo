<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('chat_messages', 'attachment_disk')) {
            Schema::table('chat_messages', function (Blueprint $table) {
                // Existing attachments were stored on the public disk.
                // New chat attachments will use the private local disk.
                $table->string('attachment_disk', 20)->default('public')->after('attachment_path');
            });
        }

        if (!Schema::hasColumn('chat_messages', 'attachment_size')) {
            Schema::table('chat_messages', function (Blueprint $table) {
                $table->unsignedBigInteger('attachment_size')->nullable()->after('attachment_original_name');
            });
        }

        if (!Schema::hasColumn('chat_messages', 'edited_at')) {
            Schema::table('chat_messages', function (Blueprint $table) {
                $table->timestamp('edited_at')->nullable()->after('read_at');
            });
        }

        if (!Schema::hasColumn('chat_messages', 'deleted_at')) {
            Schema::table('chat_messages', function (Blueprint $table) {
                $table->timestamp('deleted_at')->nullable()->after('edited_at');
            });
        }
    }

    public function down(): void
    {
        $columns = ['attachment_disk', 'attachment_size', 'edited_at', 'deleted_at'];
        $existing = array_values(array_filter(
            $columns,
            fn (string $column): bool => Schema::hasColumn('chat_messages', $column)
        ));

        if ($existing !== []) {
            Schema::table('chat_messages', function (Blueprint $table) use ($existing) {
                $table->dropColumn($existing);
            });
        }
    }
};

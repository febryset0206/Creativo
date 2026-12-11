<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_item_id')
                ->constrained('freelancer_portfolio_items')
                ->cascadeOnDelete();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('type', 16);
            $table->timestamps();
            $table->unique(
                ['portfolio_item_id', 'user_id', 'type'],
                'portfolio_interactions_unique'
            );
            $table->index(['user_id', 'type']);
            $table->index(['portfolio_item_id', 'type']);
        });

        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('portfolio_item_id')
                ->nullable()
                ->constrained('freelancer_portfolio_items')
                ->nullOnDelete();
            $table->string('media_path')->nullable();
            $table->string('media_type', 20)->default('text');
            $table->string('mime_type', 127)->nullable();
            $table->string('original_filename', 255)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->text('caption')->nullable();
            $table->string('background_color', 7)->default('#5865F2');
            $table->unsignedSmallInteger('duration_seconds')->nullable();
            $table->timestamp('expires_at')->index();
            $table->timestamps();
            $table->index(['user_id', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stories');
        Schema::dropIfExists('portfolio_interactions');
    }
};

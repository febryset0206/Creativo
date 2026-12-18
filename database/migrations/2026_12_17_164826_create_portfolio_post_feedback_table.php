<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('portfolio_post_feedback')) {
            return;
        }

        Schema::create('portfolio_post_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('portfolio_item_id')->constrained('freelancer_portfolio_items')->cascadeOnDelete();
            $table->string('type', 24);
            $table->string('reason', 40)->nullable();
            $table->text('details')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'portfolio_item_id', 'type'], 'portfolio_post_feedback_user_item_type_unique');
            $table->index(['portfolio_item_id', 'type'], 'portfolio_post_feedback_item_type_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_post_feedback');
    }
};

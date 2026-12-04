<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('freelancer_portfolio_items', function (Blueprint $table) {
            $table->string('processing_status', 20)
                ->default('ready');

            $table->text('processing_error')->nullable();

            $table->timestamp('optimized_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('freelancer_portfolio_items', function (Blueprint $table) {
            $table->dropColumn([
                'processing_status',
                'processing_error',
                'optimized_at',
            ]);
        });
    }
};

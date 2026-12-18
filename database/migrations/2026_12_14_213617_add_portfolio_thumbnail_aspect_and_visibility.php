<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('freelancer_portfolio_items', function (Blueprint $table) {
            $table->string('thumbnail_path')->nullable()->after('media_path');
            $table->decimal('media_aspect_ratio', 8, 4)->nullable()->after('thumbnail_path');
            $table->string('visibility', 20)->default('public')->after('is_sensitive');
            $table->index(['visibility', 'processing_status'], 'portfolio_visibility_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('freelancer_portfolio_items', function (Blueprint $table) {
            $table->dropIndex('portfolio_visibility_status_index');
            $table->dropColumn(['thumbnail_path', 'media_aspect_ratio', 'visibility']);
        });
    }
};

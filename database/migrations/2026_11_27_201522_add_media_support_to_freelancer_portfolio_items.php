<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('freelancer_portfolio_items', function (Blueprint $table) {
            $table->renameColumn('image_path', 'media_path');
        });

        Schema::table('freelancer_portfolio_items', function (Blueprint $table) {
            $table->string('media_type', 20)->default('image');
            $table->string('original_filename', 255)->nullable();
            $table->string('mime_type', 127)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('freelancer_portfolio_items', function (Blueprint $table) {
            $table->dropColumn([
                'media_type',
                'original_filename',
                'mime_type',
                'file_size',
            ]);
        });

        Schema::table('freelancer_portfolio_items', function (Blueprint $table) {
            $table->renameColumn('media_path', 'image_path');
        });
    }
};

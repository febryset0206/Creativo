<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =====================================
        // PORTFOLIO
        // =====================================

        Schema::create('freelancer_portfolio_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('freelancer_id')
                ->constrained('freelancer_profiles')
                ->cascadeOnDelete();

            $table->foreignId('main_category_id')
                ->constrained('main_categories')
                ->restrictOnDelete();

            $table->foreignId('sub_category_id')
                ->constrained('sub_categories')
                ->restrictOnDelete();

            $table->string('title', 120);
            $table->text('description')->nullable();

            $table->string('image_path');

            $table->boolean('is_sensitive')->default(false);

            $table->timestamps();

            $table->index(
                ['freelancer_id', 'created_at'],
                'portfolio_freelancer_created_index'
            );
        });

        // =====================================
        // PRICING PACKAGES
        // =====================================

        Schema::create('pricing_packages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('freelancer_id')
                ->constrained('freelancer_profiles')
                ->cascadeOnDelete();

            $table->foreignId('main_category_id')
                ->constrained('main_categories')
                ->restrictOnDelete();

            $table->foreignId('sub_category_id')
                ->constrained('sub_categories')
                ->restrictOnDelete();

            $table->string('title', 120);
            $table->text('description');

            $table->unsignedBigInteger('base_price_idr');

            $table->unsignedSmallInteger('estimated_days')
                ->default(5);

            $table->unsignedSmallInteger('max_revisions')
                ->default(2);

            $table->string('sample_image_path')->nullable();

            $table->timestamps();

            $table->index(
                ['freelancer_id', 'created_at'],
                'pricing_freelancer_created_index'
            );
        });

        // =====================================
        // PRICING ADDONS
        // =====================================

        Schema::create('pricing_addons', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pricing_package_id')
                ->constrained('pricing_packages')
                ->cascadeOnDelete();

            $table->string('name', 100);

            $table->unsignedBigInteger('price_idr');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_addons');
        Schema::dropIfExists('pricing_packages');
        Schema::dropIfExists('freelancer_portfolio_items');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commission_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('freelancer_id')->constrained('freelancer_profiles')->cascadeOnDelete();
            $table->foreignId('pricing_package_id')->nullable()->constrained('pricing_packages')->nullOnDelete();
            $table->string('package_title', 120);
            $table->text('package_description')->nullable();
            $table->unsignedBigInteger('package_base_price_idr');
            $table->json('addons_snapshot')->nullable();
            $table->unsignedBigInteger('total_price_idr');
            $table->unsignedSmallInteger('estimated_days')->default(1);
            $table->unsignedSmallInteger('max_revisions')->default(0);
            $table->longText('brief');
            $table->longText('terms_snapshot')->nullable();
            $table->timestamp('terms_accepted_at')->nullable();
            $table->string('status', 24)->default('pending');
            $table->text('freelancer_response')->nullable();
            $table->timestamps();

            $table->index(['client_id', 'created_at'], 'commission_requests_client_created_index');
            $table->index(['freelancer_id', 'status'], 'commission_requests_freelancer_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_requests');
    }
};

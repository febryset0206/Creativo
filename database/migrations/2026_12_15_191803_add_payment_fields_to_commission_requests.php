<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commission_requests', function (Blueprint $table) {
            $table->string('payment_method', 32)->nullable()->after('total_price_idr');
            $table->string('payment_status', 16)->default('pending')->after('payment_method');
            $table->string('payment_reference', 40)->nullable()->unique()->after('payment_status');
            $table->timestamp('payment_paid_at')->nullable()->after('payment_reference');
        });
    }

    public function down(): void
    {
        Schema::table('commission_requests', function (Blueprint $table) {
            $table->dropUnique(['payment_reference']);
            $table->dropColumn([
                'payment_method',
                'payment_status',
                'payment_reference',
                'payment_paid_at',
            ]);
        });
    }
};
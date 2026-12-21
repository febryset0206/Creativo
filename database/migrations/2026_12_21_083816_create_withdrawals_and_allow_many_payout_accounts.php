<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sebelumnya 1 freelancer = 1 jalur. Sekarang boleh banyak, jadi unique diganti index biasa.
        // Index biasa dibuat dulu karena foreign key membutuhkan index pada freelancer_id.
        Schema::table('payout_accounts', function (Blueprint $table) {
            $table->index('freelancer_id');
        });

        Schema::table('payout_accounts', function (Blueprint $table) {
            $table->dropUnique(['freelancer_id']);
        });

        // Penarikan dummy: tidak ada transfer nyata, hanya catatan yang mengurangi saldo wallet.
        // Label jalur disalin (snapshot) agar riwayat tetap utuh walau jalur dihapus.
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('freelancer_id')->constrained('freelancer_profiles')->cascadeOnDelete();
            $table->foreignId('payout_account_id')->nullable()->constrained('payout_accounts')->nullOnDelete();
            $table->string('reference', 40)->unique();
            $table->unsignedBigInteger('amount_idr');
            $table->string('provider_label', 100);
            $table->string('holder_name', 120);
            $table->char('account_last4', 4);
            $table->timestamps();

            $table->index(['freelancer_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawals');

        // Gagal bila sudah ada freelancer dengan lebih dari satu jalur; hapus yang berlebih dulu.
        Schema::table('payout_accounts', function (Blueprint $table) {
            $table->unique('freelancer_id');
        });

        Schema::table('payout_accounts', function (Blueprint $table) {
            $table->dropIndex(['freelancer_id']);
        });
    }
};

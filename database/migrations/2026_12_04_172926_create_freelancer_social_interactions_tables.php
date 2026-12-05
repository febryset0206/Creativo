<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('freelancer_follows', function (Blueprint $table) {
            $table->id();

            $table->foreignId('freelancer_id')
                ->constrained('freelancer_profiles')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            // Satu pengguna hanya bisa mengikuti satu profil satu kali.
            $table->unique(
                ['user_id', 'freelancer_id'],
                'freelancer_follows_user_profile_unique'
            );

            // Mendukung penghitungan / pencarian daftar follower per profil.
            $table->index('freelancer_id', 'freelancer_follows_profile_index');
        });

        Schema::create('freelancer_recommendations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('freelancer_id')
                ->constrained('freelancer_profiles')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            // Satu pengguna hanya bisa merekomendasikan satu profil satu kali.
            $table->unique(
                ['user_id', 'freelancer_id'],
                'freelancer_recommendations_user_profile_unique'
            );

            $table->index('freelancer_id', 'freelancer_recommendations_profile_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('freelancer_recommendations');
        Schema::dropIfExists('freelancer_follows');
    }
};

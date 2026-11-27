
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahan data akun
        Schema::table('users', function (Blueprint $table) {
            $table->string('handle', 40)->nullable()->unique();
            $table->string('role', 20)->default('user');
            $table->string('avatar_url')->nullable();
            $table->string('account_type', 20)->default('normal');
            $table->string('active_mode', 20)->default('client');
            $table->boolean('onboarded')->default(false);
        });

        // Kategori utama
        Schema::create('main_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('color', 7)->default('#8B5CF6');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Subkategori
        Schema::create('sub_categories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('main_category_id')
                ->constrained('main_categories')
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);

            $table->unique(
                ['main_category_id', 'name'],
                'sub_categories_main_name_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_categories');
        Schema::dropIfExists('main_categories');

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_handle_unique');

            $table->dropColumn([
                'handle',
                'role',
                'avatar_url',
                'account_type',
                'active_mode',
                'onboarded',
            ]);
        });
    }
};

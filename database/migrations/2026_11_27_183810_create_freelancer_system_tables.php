<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =====================================
        // TAG DO / WON'T DO
        // =====================================

        Schema::create('tags', function (Blueprint $table) {
            $table->id();

            $table->string('name', 100);
            $table->string('type', 20);

            $table->boolean('is_system')->default(false);

            $table->unique(
                ['name', 'type'],
                'tags_name_type_unique'
            );

            $table->timestamps();
        });

        // =====================================
        // FREELANCER PROFILES
        // =====================================

        Schema::create('freelancer_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('banner_url')->nullable();

            $table->longText('bio')->nullable();

            $table->string('role_color', 7)
                ->default('#5DADE2');

            $table->boolean('is_verified')
                ->default(false);

            $table->boolean('is_published')
                ->default(false);

            $table->timestamps();
        });

        // =====================================
        // FREELANCER CATEGORY PAIRS
        // =====================================

        Schema::create('profile_categories', function (Blueprint $table) {
            $table->foreignId('freelancer_id')
                ->constrained('freelancer_profiles')
                ->cascadeOnDelete();

            $table->foreignId('main_category_id')
                ->constrained('main_categories')
                ->cascadeOnDelete();

            $table->foreignId('sub_category_id')
                ->constrained('sub_categories')
                ->cascadeOnDelete();

            $table->primary([
                'freelancer_id',
                'main_category_id',
                'sub_category_id',
            ], 'profile_categories_primary');
        });

        // =====================================
        // FREELANCER TAGS
        // =====================================

        Schema::create('profile_tags', function (Blueprint $table) {
            $table->foreignId('freelancer_id')
                ->constrained('freelancer_profiles')
                ->cascadeOnDelete();

            $table->foreignId('tag_id')
                ->constrained('tags')
                ->cascadeOnDelete();

            $table->primary([
                'freelancer_id',
                'tag_id',
            ], 'profile_tags_primary');
        });

        // =====================================
        // UPGRADE DRAFTS
        // =====================================

        Schema::create('freelancer_upgrade_drafts', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->primary()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->json('draft_json');

            $table->timestamps();
        });

        // =====================================
        // PAYOUT ACCOUNTS
        // =====================================

        Schema::create('payout_accounts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('freelancer_id')
                ->unique()
                ->constrained('freelancer_profiles')
                ->cascadeOnDelete();

            $table->string('provider_code', 30);
            $table->string('provider_label', 100);

            $table->string('account_type', 20);

            $table->string('holder_name', 120);

            // Menyimpan ciphertext, bukan nomor rekening asli.
            $table->longText('account_number_encrypted');

            $table->char('account_last4', 4);

            $table->timestamps();
        });

        // =====================================
        // COMMISSION SETTINGS
        // =====================================

        Schema::create('commission_settings', function (Blueprint $table) {
            $table->foreignId('freelancer_id')
                ->primary()
                ->constrained('freelancer_profiles')
                ->cascadeOnDelete();

            $table->boolean('is_open')->default(true);

            $table->text('closed_reason')->nullable();

            $table->string('work_status', 30)
                ->default('free');

            $table->text('status_note')->nullable();

            $table->boolean('auto_sync_work_status')
                ->default(true);

            $table->longText('tos_text')->nullable();

            $table->longText('brief_template')->nullable();

            $table->unsignedSmallInteger('max_slots')
                ->default(5);

            $table->string('chat_policy', 30)
                ->default('all');

            $table->timestamps();
        });

        // =====================================
        // VISIBILITY SETTINGS
        // =====================================

        Schema::create('visibility_settings', function (Blueprint $table) {
            $table->foreignId('freelancer_id')
                ->primary()
                ->constrained('freelancer_profiles')
                ->cascadeOnDelete();

            $table->boolean('show_open_status')->default(true);

            $table->boolean('show_work_status')->default(true);

            $table->boolean('show_commission_list')->default(false);

            $table->boolean('show_tab_belum_diacc')->default(false);

            $table->boolean('show_tab_pending')->default(true);

            $table->boolean('show_tab_sedang_dikerjakan')->default(true);

            $table->boolean('show_tab_selesai')->default(true);

            $table->boolean('show_completed_count')->default(true);

            $table->boolean('show_pricing')->default(true);

            $table->boolean('mask_client_names')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visibility_settings');
        Schema::dropIfExists('commission_settings');
        Schema::dropIfExists('payout_accounts');
        Schema::dropIfExists('freelancer_upgrade_drafts');
        Schema::dropIfExists('profile_tags');
        Schema::dropIfExists('profile_categories');
        Schema::dropIfExists('freelancer_profiles');
        Schema::dropIfExists('tags');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commission_settings', function (Blueprint $table) {
            // cancellation_policy may already exist in an earlier local schema.
            if (!Schema::hasColumn('commission_settings', 'cancellation_policy')) {
                $table->string('cancellation_policy', 24)
                    ->default('before_accepted')
                    ->after('max_slots');
            }

            if (!Schema::hasColumn('commission_settings', 'portfolio_license_price_idr')) {
                $table->unsignedBigInteger('portfolio_license_price_idr')
                    ->default(0)
                    ->after('cancellation_policy');
            }
        });

        Schema::table('commission_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('commission_requests', 'main_category_id')) {
                $table->foreignId('main_category_id')->nullable()
                    ->after('pricing_package_id')
                    ->constrained('main_categories')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('commission_requests', 'sub_category_id')) {
                $table->foreignId('sub_category_id')->nullable()
                    ->after('main_category_id')
                    ->constrained('sub_categories')
                    ->nullOnDelete();
            }

            $columns = [
                'accepted_at' => fn () => $table->timestamp('accepted_at')->nullable()->after('status'),
                'work_started_at' => fn () => $table->timestamp('work_started_at')->nullable()->after('accepted_at'),
                'sample_accepted_at' => fn () => $table->timestamp('sample_accepted_at')->nullable()->after('work_started_at'),
                'final_submitted_at' => fn () => $table->timestamp('final_submitted_at')->nullable()->after('sample_accepted_at'),
                'final_accepted_at' => fn () => $table->timestamp('final_accepted_at')->nullable()->after('final_submitted_at'),
                'completed_at' => fn () => $table->timestamp('completed_at')->nullable()->after('final_accepted_at'),
                'revision_count' => fn () => $table->unsignedSmallInteger('revision_count')->default(0)->after('max_revisions'),
                'platform_fee_idr' => fn () => $table->unsignedBigInteger('platform_fee_idr')->default(0)->after('total_price_idr'),
                'freelancer_net_idr' => fn () => $table->unsignedBigInteger('freelancer_net_idr')->default(0)->after('platform_fee_idr'),
                'client_assets_declared' => fn () => $table->boolean('client_assets_declared')->default(false)->after('terms_accepted_at'),
                'license_purchased' => fn () => $table->boolean('license_purchased')->default(false)->after('client_assets_declared'),
                'license_price_idr' => fn () => $table->unsignedBigInteger('license_price_idr')->default(0)->after('license_purchased'),
                'portfolio_blocked' => fn () => $table->boolean('portfolio_blocked')->default(false)->after('license_price_idr'),
                'publication_terms_snapshot' => fn () => $table->text('publication_terms_snapshot')->nullable()->after('portfolio_blocked'),
                'cancellation_policy_snapshot' => fn () => $table->string('cancellation_policy_snapshot', 24)->default('before_accepted')->after('publication_terms_snapshot'),
                'cancellation_requested_at' => fn () => $table->timestamp('cancellation_requested_at')->nullable()->after('freelancer_response'),
                'cancellation_reason' => fn () => $table->text('cancellation_reason')->nullable()->after('cancellation_requested_at'),
                'cancellation_return_status' => fn () => $table->string('cancellation_return_status', 24)->nullable()->after('cancellation_reason'),
            ];

            foreach ($columns as $column => $definition) {
                if (!Schema::hasColumn('commission_requests', $column)) {
                    $definition();
                }
            }

            if (!Schema::hasColumn('commission_requests', 'portfolio_item_id')) {
                $table->foreignId('portfolio_item_id')->nullable()->unique()
                    ->after('cancellation_return_status')
                    ->constrained('freelancer_portfolio_items')
                    ->nullOnDelete();
            }
        });

        if (!Schema::hasTable('commission_payments')) {
            Schema::create('commission_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commission_request_id')->unique()
                ->constrained('commission_requests')
                ->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('freelancer_id')->constrained('freelancer_profiles')->cascadeOnDelete();
            $table->string('payment_method', 32);
            $table->string('reference', 40)->unique();
            $table->unsignedBigInteger('amount_idr');
            $table->unsignedBigInteger('platform_fee_idr')->default(0);
            $table->unsignedBigInteger('freelancer_net_idr')->default(0);
            $table->string('status', 16)->default('pending');
            $table->json('metadata')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamps();

                $table->index(['client_id', 'created_at']);
                $table->index(['freelancer_id', 'status']);
            });
        }

        if (!Schema::hasTable('commission_submissions')) {
            Schema::create('commission_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commission_request_id')
                ->constrained('commission_requests')
                ->cascadeOnDelete();
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->string('type', 16);
            $table->unsignedSmallInteger('version');
            $table->string('disk', 32)->default('public');
            $table->string('file_path', 1024);
            $table->string('original_filename', 255);
            $table->string('mime_type', 127)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->text('note')->nullable();
            $table->string('review_status', 24)->default('pending');
            $table->text('review_note')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['commission_request_id', 'type', 'version'],
                'commission_submissions_order_type_version_unique'
            );
                $table->index(['commission_request_id', 'type', 'created_at']);
            });
        }

        // Preserve existing requests and adapt the old two-state implementation.
        DB::table('commission_requests')
            ->where('status', 'accepted')
            ->update([
                'status' => 'accepted_waiting_slot',
                'accepted_at' => DB::raw('updated_at'),
            ]);

        DB::table('commission_requests')
            ->where('status', 'completed')
            ->whereNull('completed_at')
            ->update([
                'completed_at' => DB::raw('updated_at'),
                'final_accepted_at' => DB::raw('updated_at'),
            ]);

        DB::table('commission_requests')
            ->whereNotNull('pricing_package_id')
            ->orderBy('id')
            ->chunkById(100, function ($requests) {
                foreach ($requests as $request) {
                    $package = DB::table('pricing_packages')
                        ->select('main_category_id', 'sub_category_id')
                        ->where('id', $request->pricing_package_id)
                        ->first();

                    if ($package) {
                        DB::table('commission_requests')
                            ->where('id', $request->id)
                            ->update([
                                'main_category_id' => $package->main_category_id,
                                'sub_category_id' => $package->sub_category_id,
                            ]);
                    }
                }
            });

        // Backfill one durable payment ledger row for every existing commission.
        DB::table('commission_requests')
            ->orderBy('id')
            ->chunkById(100, function ($requests) {
                foreach ($requests as $request) {
                    $reference = $request->payment_reference ?: 'CR-' . Str::upper(Str::random(16));
                    $gross = (int) $request->total_price_idr;
                    $fee = (int) round($gross * 0.10);
                    $net = max(0, $gross - $fee);
                    $oldStatus = (string) ($request->payment_status ?? 'pending');

                    $paymentStatus = match ($oldStatus) {
                        'paid' => $request->status === 'completed'
                            ? 'released'
                            : (in_array($request->status, ['declined', 'cancelled'], true) ? 'refunded' : 'paid_held'),
                        'refunded' => 'refunded',
                        default => in_array($request->status, ['declined', 'cancelled'], true)
                            ? 'voided'
                            : 'pending',
                    };

                    $now = now();
                    DB::table('commission_payments')->updateOrInsert(
                        ['commission_request_id' => $request->id],
                        [
                        'client_id' => $request->client_id,
                        'freelancer_id' => $request->freelancer_id,
                        'payment_method' => $request->payment_method ?: 'legacy',
                        'reference' => $reference,
                        'amount_idr' => $gross,
                        'platform_fee_idr' => $fee,
                        'freelancer_net_idr' => $net,
                        'status' => $paymentStatus,
                        'metadata' => json_encode(['source' => 'legacy_commission_request']),
                        'paid_at' => in_array($paymentStatus, ['paid_held', 'released', 'refunded'], true)
                            ? ($request->payment_paid_at ?: $now)
                            : null,
                        'released_at' => $paymentStatus === 'released' ? ($request->completed_at ?: $now) : null,
                        'refunded_at' => $paymentStatus === 'refunded' ? $now : null,
                        'created_at' => $request->created_at ?: $now,
                        'updated_at' => $now,
                        ]
                    );

                    DB::table('commission_requests')
                        ->where('id', $request->id)
                        ->update([
                            'payment_reference' => $reference,
                            'payment_status' => $paymentStatus,
                            'platform_fee_idr' => $fee,
                            'freelancer_net_idr' => $net,
                            'cancellation_policy_snapshot' => 'before_accepted',
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_submissions');
        Schema::dropIfExists('commission_payments');

        Schema::table('commission_requests', function (Blueprint $table) {
            $table->dropForeign(['main_category_id']);
            $table->dropForeign(['sub_category_id']);
            $table->dropForeign(['portfolio_item_id']);
            $table->dropUnique(['portfolio_item_id']);
            $table->dropColumn([
                'main_category_id',
                'sub_category_id',
                'accepted_at',
                'work_started_at',
                'sample_accepted_at',
                'final_submitted_at',
                'final_accepted_at',
                'completed_at',
                'revision_count',
                'platform_fee_idr',
                'freelancer_net_idr',
                'client_assets_declared',
                'license_purchased',
                'license_price_idr',
                'portfolio_blocked',
                'publication_terms_snapshot',
                'cancellation_policy_snapshot',
                'cancellation_requested_at',
                'cancellation_reason',
                'cancellation_return_status',
                'portfolio_item_id',
            ]);
        });

        Schema::table('commission_settings', function (Blueprint $table) {
            // cancellation_policy is intentionally retained because it may predate this migration.
            if (Schema::hasColumn('commission_settings', 'portfolio_license_price_idr')) {
                $table->dropColumn('portfolio_license_price_idr');
            }
        });
    }
};

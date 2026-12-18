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
        $this->addMissingColumns('commission_settings', [
            'cancellation_policy' => fn (Blueprint $table) => $table->string('cancellation_policy', 24)->default('before_accepted'),
            'portfolio_license_price_idr' => fn (Blueprint $table) => $table->unsignedBigInteger('portfolio_license_price_idr')->default(0),
        ]);

        $this->addMissingColumns('commission_requests', [
            'main_category_id' => fn (Blueprint $table) => $table->unsignedBigInteger('main_category_id')->nullable(),
            'sub_category_id' => fn (Blueprint $table) => $table->unsignedBigInteger('sub_category_id')->nullable(),
            'accepted_at' => fn (Blueprint $table) => $table->timestamp('accepted_at')->nullable(),
            'work_started_at' => fn (Blueprint $table) => $table->timestamp('work_started_at')->nullable(),
            'sample_accepted_at' => fn (Blueprint $table) => $table->timestamp('sample_accepted_at')->nullable(),
            'final_submitted_at' => fn (Blueprint $table) => $table->timestamp('final_submitted_at')->nullable(),
            'final_accepted_at' => fn (Blueprint $table) => $table->timestamp('final_accepted_at')->nullable(),
            'completed_at' => fn (Blueprint $table) => $table->timestamp('completed_at')->nullable(),
            'revision_count' => fn (Blueprint $table) => $table->unsignedSmallInteger('revision_count')->default(0),
            'platform_fee_idr' => fn (Blueprint $table) => $table->unsignedBigInteger('platform_fee_idr')->default(0),
            'freelancer_net_idr' => fn (Blueprint $table) => $table->unsignedBigInteger('freelancer_net_idr')->default(0),
            'payment_released_at' => fn (Blueprint $table) => $table->timestamp('payment_released_at')->nullable(),
            'payment_refunded_at' => fn (Blueprint $table) => $table->timestamp('payment_refunded_at')->nullable(),
            'payment_voided_at' => fn (Blueprint $table) => $table->timestamp('payment_voided_at')->nullable(),
            'client_assets_declared' => fn (Blueprint $table) => $table->boolean('client_assets_declared')->default(false),
            'license_purchased' => fn (Blueprint $table) => $table->boolean('license_purchased')->default(false),
            'license_price_idr' => fn (Blueprint $table) => $table->unsignedBigInteger('license_price_idr')->default(0),
            'portfolio_blocked' => fn (Blueprint $table) => $table->boolean('portfolio_blocked')->default(false),
            'publication_terms_snapshot' => fn (Blueprint $table) => $table->text('publication_terms_snapshot')->nullable(),
            'cancellation_policy_snapshot' => fn (Blueprint $table) => $table->string('cancellation_policy_snapshot', 24)->default('before_accepted'),
            'cancellation_requested_at' => fn (Blueprint $table) => $table->timestamp('cancellation_requested_at')->nullable(),
            'cancellation_reason' => fn (Blueprint $table) => $table->text('cancellation_reason')->nullable(),
            'cancellation_return_status' => fn (Blueprint $table) => $table->string('cancellation_return_status', 24)->nullable(),
            'portfolio_item_id' => fn (Blueprint $table) => $table->unsignedBigInteger('portfolio_item_id')->nullable(),
        ]);

        if (!Schema::hasTable('commission_payments')) {
            Schema::create('commission_payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('commission_request_id')->unique()
                    ->constrained('commission_requests')->cascadeOnDelete();
                $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('freelancer_id')->constrained('freelancer_profiles')->cascadeOnDelete();
                $table->string('payment_method', 32);
                $table->string('reference', 40)->unique();
                $table->unsignedBigInteger('amount_idr');
                $table->unsignedBigInteger('platform_fee_idr')->default(0);
                $table->unsignedBigInteger('freelancer_net_idr')->default(0);
                $table->string('status', 16)->default('pending');
                $table->json('metadata')->nullable();
                $table->string('checkout_token', 64)->nullable()->unique();
                $table->timestamp('paid_at')->nullable();
                $table->timestamp('released_at')->nullable();
                $table->timestamp('refunded_at')->nullable();
                $table->timestamp('voided_at')->nullable();
                $table->timestamps();
                $table->index(['client_id', 'created_at']);
                $table->index(['freelancer_id', 'status']);
            });
        } else {
            $this->addMissingColumns('commission_payments', [
                'checkout_token' => fn (Blueprint $table) => $table->string('checkout_token', 64)->nullable()->unique(),
                'voided_at' => fn (Blueprint $table) => $table->timestamp('voided_at')->nullable(),
            ]);
        }

        if (!Schema::hasTable('commission_submissions')) {
            Schema::create('commission_submissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('commission_request_id')
                    ->constrained('commission_requests')->cascadeOnDelete();
                $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
                $table->string('type', 16);
                $table->unsignedSmallInteger('version');
                $table->string('disk', 32)->default('local');
                $table->string('file_path', 1024);
                $table->string('original_filename', 255);
                $table->string('mime_type', 127)->nullable();
                $table->unsignedBigInteger('file_size')->default(0);
                $table->text('note')->nullable();
                $table->string('review_status', 24)->default('pending');
                $table->text('review_note')->nullable();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->unique(
                    ['commission_request_id', 'type', 'version'],
                    'commission_submissions_order_type_version_unique'
                );
                $table->index(['commission_request_id', 'type', 'created_at']);
            });
        } elseif (!Schema::hasColumn('commission_submissions', 'reviewed_by')) {
            Schema::table('commission_submissions', function (Blueprint $table) {
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            });
        }

        DB::table('commission_requests')
            ->where('status', 'accepted')
            ->update([
                'status' => 'accepted_waiting_slot',
                'accepted_at' => DB::raw('COALESCE(accepted_at, updated_at, created_at)'),
            ]);

        DB::table('commission_requests')
            ->where('status', 'completed')
            ->update([
                'completed_at' => DB::raw('COALESCE(completed_at, updated_at)'),
                'final_accepted_at' => DB::raw('COALESCE(final_accepted_at, updated_at)'),
            ]);

        if (Schema::hasColumn('commission_requests', 'main_category_id')) {
            DB::table('commission_requests as orders')
                ->join('pricing_packages as packages', 'packages.id', '=', 'orders.pricing_package_id')
                ->whereNull('orders.main_category_id')
                ->update(['orders.main_category_id' => DB::raw('packages.main_category_id')]);

            DB::table('commission_requests as orders')
                ->join('pricing_packages as packages', 'packages.id', '=', 'orders.pricing_package_id')
                ->whereNull('orders.sub_category_id')
                ->update(['orders.sub_category_id' => DB::raw('packages.sub_category_id')]);
        }

        DB::table('commission_requests')->orderBy('id')->chunkById(100, function ($orders) {
            foreach ($orders as $order) {
                $gross = (int) $order->total_price_idr;
                $fee = (int) ($order->platform_fee_idr ?: intdiv($gross, 10));
                $net = (int) ($order->freelancer_net_idr ?: ($gross - $fee));
                $legacyStatus = (string) ($order->payment_status ?? 'pending');

                $paymentStatus = match ($legacyStatus) {
                    'paid' => $order->status === 'completed'
                        ? 'released'
                        : (in_array($order->status, ['declined', 'cancelled'], true) ? 'refunded' : 'paid_held'),
                    'paid_held', 'released', 'refunded', 'voided' => $legacyStatus,
                    default => in_array($order->status, ['declined', 'cancelled'], true) ? 'voided' : 'pending',
                };

                $existingPayment = DB::table('commission_payments')
                    ->where('commission_request_id', $order->id)
                    ->first();

                if (!$existingPayment) {
                    $reference = $order->payment_reference ?: 'CR-' . Str::upper(Str::random(16));
                    $now = now();

                    DB::table('commission_payments')->insert([
                        'commission_request_id' => $order->id,
                        'client_id' => $order->client_id,
                        'freelancer_id' => $order->freelancer_id,
                        'payment_method' => $order->payment_method ?: 'legacy',
                        'reference' => $reference,
                        'amount_idr' => $gross,
                        'platform_fee_idr' => $fee,
                        'freelancer_net_idr' => $net,
                        'status' => $paymentStatus,
                        'metadata' => json_encode(['source' => 'commission_request_snapshot']),
                        'checkout_token' => Str::random(64),
                        'paid_at' => in_array($paymentStatus, ['paid_held', 'released', 'refunded'], true)
                            ? ($order->payment_paid_at ?: $now)
                            : null,
                        'released_at' => $paymentStatus === 'released' ? ($order->completed_at ?: $now) : null,
                        'refunded_at' => $paymentStatus === 'refunded' ? $now : null,
                        'voided_at' => $paymentStatus === 'voided' ? $now : null,
                        'created_at' => $order->created_at ?: $now,
                        'updated_at' => $now,
                    ]);

                    $existingPayment = DB::table('commission_payments')
                        ->where('commission_request_id', $order->id)
                        ->first();
                } elseif (empty($existingPayment->checkout_token)) {
                    DB::table('commission_payments')
                        ->where('id', $existingPayment->id)
                        ->update(['checkout_token' => Str::random(64)]);
                    $existingPayment = DB::table('commission_payments')
                        ->where('id', $existingPayment->id)
                        ->first();
                }

                $paymentStatus = match ((string) ($existingPayment->status ?? '')) {
                    'paid' => $order->status === 'completed'
                        ? 'released'
                        : (in_array($order->status, ['declined', 'cancelled'], true) ? 'refunded' : 'paid_held'),
                    'paid_held', 'released', 'refunded', 'voided' => $existingPayment->status,
                    default => $paymentStatus,
                };

                $paidAt = $existingPayment->paid_at
                    ?: (in_array($paymentStatus, ['paid_held', 'released', 'refunded'], true)
                        ? ($order->payment_paid_at ?: now())
                        : null);
                $releasedAt = $existingPayment->released_at
                    ?: ($paymentStatus === 'released' ? ($order->completed_at ?: now()) : null);
                $refundedAt = $existingPayment->refunded_at
                    ?: ($paymentStatus === 'refunded' ? now() : null);
                $voidedAt = $existingPayment->voided_at
                    ?: ($paymentStatus === 'voided' ? now() : null);

                DB::table('commission_requests')->where('id', $order->id)->update([
                    'payment_reference' => $existingPayment->reference,
                    'payment_status' => $paymentStatus,
                    'payment_paid_at' => $paidAt,
                    'platform_fee_idr' => $fee,
                    'freelancer_net_idr' => $net,
                    'payment_released_at' => $releasedAt,
                    'payment_refunded_at' => $refundedAt,
                    'payment_voided_at' => $voidedAt,
                ]);

                DB::table('commission_payments')->where('id', $existingPayment->id)->update([
                    'status' => $paymentStatus,
                    'platform_fee_idr' => $fee,
                    'freelancer_net_idr' => $net,
                    'amount_idr' => $gross,
                    'paid_at' => $paidAt,
                    'released_at' => $releasedAt,
                    'refunded_at' => $refundedAt,
                    'voided_at' => $voidedAt,
                ]);
            }
        });
    }

    private function addMissingColumns(string $tableName, array $definitions): void
    {
        if (!Schema::hasTable($tableName)) {
            return;
        }

        $missing = [];
        foreach ($definitions as $name => $definition) {
            if (!Schema::hasColumn($tableName, $name)) {
                $missing[$name] = $definition;
            }
        }

        if ($missing === []) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($missing) {
            foreach ($missing as $definition) {
                $definition($table);
            }
        });
    }

    public function down(): void
    {
        // Intentionally non-destructive. Existing orders and payment history must be preserved.
    }
};

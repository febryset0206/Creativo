<?php

namespace App\Http\Controllers;

use App\Models\CommissionRequest;
use App\Models\CommissionPayment;
use App\Models\CommissionSetting;
use App\Models\CommissionSubmission;
use App\Models\FreelancerPortfolioItem;
use App\Models\FreelancerProfile;
use App\Models\PricingPackage;
use App\Models\User;
use App\Notifications\CreativoNotification;
use App\Services\CommissionQueueManager;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CommissionRequestController extends Controller
{
    public function create(Request $request, string $handle): View
    {
        $freelancer = User::query()
            ->where('handle', Str::lower(trim($handle)))
            ->where('account_type', 'freelancer')
            ->firstOrFail();

        $profile = $freelancer->freelancerProfile()->firstOrFail();
        abort_unless($profile->is_published, 404);
        abort_if((int) $request->user()->id === (int) $freelancer->id, 403);

        $profile->load([
            'pricing.mainCategory',
            'pricing.subCategory',
            'pricing.addons',
            'commissionSettings',
            'visibilitySettings',
        ]);

        $settings = $profile->commissionSettings;
        $showPricing = (bool) ($profile->visibilitySettings?->show_pricing ?? true);
        $maxSlots = max(1, (int) ($settings?->max_slots ?? 5));
        $workingCount = CommissionRequest::query()
            ->where('freelancer_id', $profile->id)
            ->where(function ($query) {
                $query->whereIn('status', CommissionRequest::WORK_STATUSES)
                    ->orWhere(function ($cancelQuery) {
                        $cancelQuery->where('status', 'cancellation_requested')
                            ->whereIn('cancellation_return_status', CommissionRequest::WORK_STATUSES);
                    });
            })
            ->count();

        return view('pages.hiring', [
            'freelancer' => $freelancer,
            'profile' => $profile,
            'packages' => $profile->pricing,
            'settings' => $settings,
            'showPricing' => $showPricing,
            'isOpen' => (bool) ($settings?->is_open ?? true),
            'slotsAvailable' => max(0, $maxSlots - $workingCount),
            'canSubmit' => $showPricing && $profile->pricing->isNotEmpty()
                && (bool) ($settings?->is_open ?? true),
        ]);
    }

    public function store(Request $request, string $handle): RedirectResponse
    {
        $validated = $request->validate([
            'pricing_package_id' => ['required', 'integer', 'exists:pricing_packages,id'],
            'addon_ids' => ['nullable', 'array', 'max:20'],
            'addon_ids.*' => ['required', 'integer', 'distinct'],
            'brief' => ['required', 'string', 'min:10', 'max:10000'],
            'terms_accepted' => ['accepted'],
            'client_assets_declared' => ['nullable', 'boolean'],
            'license_purchased' => ['nullable', 'boolean'],
            'portfolio_blocked' => ['nullable', 'boolean'],
        ], [
            'terms_accepted.accepted' => 'Kamu harus menyetujui ketentuan sebelum mengirim permintaan.',
            'brief.min' => 'Brief minimal 10 karakter.',
        ]);

        $freelancer = User::query()
            ->where('handle', Str::lower(trim($handle)))
            ->where('account_type', 'freelancer')
            ->firstOrFail();

        $profile = $freelancer->freelancerProfile()->firstOrFail();
        abort_unless($profile->is_published, 404);
        abort_if((int) $request->user()->id === (int) $freelancer->id, 403);

        $commission = DB::transaction(function () use ($request, $validated, $profile) {
            $lockedProfile = FreelancerProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            $settings = CommissionSetting::query()
                ->where('freelancer_id', $lockedProfile->id)
                ->lockForUpdate()
                ->first();

            if (!(bool) ($settings?->is_open ?? true)) {
                throw ValidationException::withMessages([
                    'pricing_package_id' => 'Komisi freelancer sedang ditutup.',
                ]);
            }

            if (!(bool) ($lockedProfile->visibilitySettings()->value('show_pricing') ?? true)) {
                throw ValidationException::withMessages([
                    'pricing_package_id' => 'Paket harga tidak tersedia untuk pemesanan.',
                ]);
            }

            $package = PricingPackage::query()
                ->with('addons')
                ->where('freelancer_id', $lockedProfile->id)
                ->findOrFail($validated['pricing_package_id']);

            $addonIds = array_values(array_unique(array_map('intval', $validated['addon_ids'] ?? [])));
            $addons = $addonIds
                ? $package->addons->whereIn('id', $addonIds)->values()
                : collect();

            if ($addons->count() !== count($addonIds)) {
                throw ValidationException::withMessages([
                    'addon_ids' => 'Salah satu add-on tidak sesuai dengan paket yang dipilih.',
                ]);
            }

            $clientAssets = $request->boolean('client_assets_declared');
            $licensePurchased = $request->boolean('license_purchased');
            $portfolioBlocked = $request->boolean('portfolio_blocked');
            $licensePrice = (int) ($settings?->portfolio_license_price_idr ?? 0);

            if ($licensePurchased && $licensePrice <= 0) {
                throw ValidationException::withMessages([
                    'license_purchased' => 'Lisensi tidak tersedia untuk komisi ini.',
                ]);
            }

            if ($portfolioBlocked && !$clientAssets && !$licensePurchased) {
                throw ValidationException::withMessages([
                    'portfolio_blocked' => 'Pembatasan publikasi hanya dapat dipilih jika komisi memakai aset klien atau membeli lisensi.',
                ]);
            }

            $addonSnapshot = $addons->map(fn ($addon) => [
                'id' => $addon->id,
                'name' => $addon->name,
                'price_idr' => (int) $addon->price_idr,
            ])->all();

            $addonsTotal = array_sum(array_column($addonSnapshot, 'price_idr'));
            $licenseAmount = $licensePurchased ? $licensePrice : 0;
            $gross = (int) $package->base_price_idr + $addonsTotal + $licenseAmount;
            $fee = intdiv($gross, 10);
            $net = $gross - $fee;

            $policy = (string) ($settings?->cancellation_policy ?? 'before_accepted');
            if (!in_array($policy, ['before_accepted', 'after_accepted', 'work_in_progress'], true)) {
                $policy = 'before_accepted';
            }

            $termsSnapshot = trim((string) ($settings?->tos_text ?? ''));
            $paymentTerms = 'Pembayaran ini adalah simulasi database. Dana dicatat tertahan sampai klien menerima hasil final. Fee platform Creativo 10%; bagian freelancer 90% dari total yang disepakati.';
            $termsSnapshot = $termsSnapshot !== ''
                ? $termsSnapshot . "\n\n" . $paymentTerms
                : $paymentTerms;

            $order = CommissionRequest::create([
                'client_id' => $request->user()->id,
                'freelancer_id' => $lockedProfile->id,
                'pricing_package_id' => $package->id,
                'package_title' => $package->title,
                'package_description' => $package->description,
                'package_base_price_idr' => (int) $package->base_price_idr,
                'addons_snapshot' => $addonSnapshot,
                'total_price_idr' => $gross,
                'estimated_days' => (int) $package->estimated_days,
                'max_revisions' => (int) $package->max_revisions,
                'main_category_id' => $package->main_category_id,
                'sub_category_id' => $package->sub_category_id,
                'brief' => trim($validated['brief']),
                'terms_snapshot' => $termsSnapshot,
                'terms_accepted_at' => now(),
                'status' => 'pending',
                'payment_method' => null,
                'payment_status' => 'pending',
                'payment_reference' => 'CR-' . Str::upper(Str::random(16)),
                'payment_paid_at' => null,
                'platform_fee_idr' => $fee,
                'freelancer_net_idr' => $net,
                'client_assets_declared' => $clientAssets,
                'license_purchased' => $licensePurchased,
                'license_price_idr' => $licenseAmount,
                'portfolio_blocked' => $portfolioBlocked,
                'cancellation_policy_snapshot' => $policy,
                'publication_terms_snapshot' => implode("\n", [
                    'Aset milik klien: ' . ($clientAssets ? 'Ya' : 'Tidak'),
                    'Lisensi dibeli: ' . ($licensePurchased ? 'Ya' : 'Tidak'),
                    'Biaya lisensi saat order: Rp' . number_format($licenseAmount, 0, ',', '.'),
                    'Publikasi portofolio: ' . ($portfolioBlocked ? 'Tidak diizinkan' : 'Diizinkan'),
                ]),
            ]);

            CommissionPayment::create([
                'commission_request_id' => $order->id,
                'client_id' => $order->client_id,
                'freelancer_id' => $order->freelancer_id,
                'payment_method' => 'unselected',
                'reference' => $order->payment_reference,
                'amount_idr' => $gross,
                'platform_fee_idr' => $fee,
                'freelancer_net_idr' => $net,
                'status' => 'pending',
                'metadata' => [
                    'simulation' => true,
                    'fee_rate' => 0.10,
                    'gross_snapshot_idr' => $gross,
                ],
                'checkout_token' => Str::random(64),
                'paid_at' => null,
            ]);

            return $order;
        });

        return redirect()
            ->route('payments.show', $commission)
            ->with('success', 'Pesanan berhasil dikonfirmasi. Silakan pilih metode pembayaran dummy.');
    }

    public function clientIndex(Request $request): View
    {
        $clientId = (int) $request->user()->id;
        $base = CommissionRequest::query()
            ->with(['freelancerProfile.user', 'submissions'])
            ->where('client_id', $clientId);

        $tab = $this->tab($request);
        $data = $this->tabCollections(clone $base, $tab);

        return view('pages.orders', $data + ['tab' => $tab]);
    }

    public function freelancerIndex(Request $request, CommissionQueueManager $queue): View
    {
        abort_unless($request->user()->account_type === 'freelancer', 403);
        $profile = $request->user()->freelancerProfile()->firstOrFail();

        $queue->promoteAvailableSlots((int) $profile->id);

        $base = CommissionRequest::query()
            ->with(['client', 'submissions'])
            ->where('freelancer_id', $profile->id);

        $tab = $this->tab($request);
        $data = $this->tabCollections(clone $base, $tab);

        $settings = $profile->commissionSettings()->first();
        $slotUsage = CommissionRequest::query()
            ->where('freelancer_id', $profile->id)
            ->where(function ($query) {
                $query->whereIn('status', CommissionRequest::WORK_STATUSES)
                    ->orWhere(function ($cancelQuery) {
                        $cancelQuery->where('status', 'cancellation_requested')
                            ->whereIn('cancellation_return_status', CommissionRequest::WORK_STATUSES);
                    });
            })
            ->count();

        return view('pages.incoming-commissions', $data + [
            'tab' => $tab,
            'profile' => $profile,
            'slotUsage' => $slotUsage,
            'maxSlots' => max(1, (int) ($settings?->max_slots ?? 5)),
        ]);
    }

    private function tabCollections($base, string $tab): array
    {
        $working = (clone $base)->where(function ($query) {
            $query->whereIn('status', CommissionRequest::WORK_STATUSES)
                ->orWhere(function ($cancelQuery) {
                    $cancelQuery->where('status', 'cancellation_requested')
                        ->whereIn('cancellation_return_status', CommissionRequest::WORK_STATUSES);
                });
        })->orderBy('work_started_at')->orderBy('accepted_at')->get();

        $queued = (clone $base)->where(function ($query) {
            $query->where('status', 'accepted_waiting_slot')
                ->orWhere(function ($cancelQuery) {
                    $cancelQuery->where('status', 'cancellation_requested')
                        ->where('cancellation_return_status', 'accepted_waiting_slot');
                });
        })->orderByRaw('accepted_at IS NULL')->orderBy('accepted_at')->orderBy('created_at')->get();

        return [
            'pendingRequests' => (clone $base)->where('status', 'pending')->latest()->get(),
            'workingRequests' => $working,
            'queuedRequests' => $queued,
            'completedRequests' => (clone $base)->where('status', 'completed')->latest('completed_at')->get(),
            'closedRequests' => (clone $base)->whereIn('status', ['declined', 'cancelled'])->latest()->get(),
        ];
    }

    private function tab(Request $request): string
    {
        $tab = (string) $request->query('tab', 'pending');

        return in_array($tab, ['pending', 'ongoing', 'completed'], true)
            ? $tab
            : 'pending';
    }

    public function updateStatus(
        Request $request,
        CommissionRequest $commissionRequest,
        CommissionQueueManager $queue
    ): RedirectResponse {
        $profile = $this->freelancerProfile($request);
        abort_unless((int) $commissionRequest->freelancer_id === (int) $profile->id, 404);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['accepted', 'declined'])],
            'freelancer_response' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($profile, $commissionRequest, $validated, $queue) {
            FreelancerProfile::query()->whereKey($profile->id)->lockForUpdate()->firstOrFail();
            $order = CommissionRequest::query()->whereKey($commissionRequest->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Permintaan ini sudah tidak menunggu respons.']);
            }

            $response = trim((string) ($validated['freelancer_response'] ?? ''));

            if ($validated['status'] === 'accepted') {
                if ($order->payment_status !== 'paid_held') {
                    throw ValidationException::withMessages(['status' => 'Klien perlu menyelesaikan pembayaran dummy terlebih dahulu.']);
                }

                $order->update([
                    'status' => 'accepted_waiting_slot',
                    'accepted_at' => now(),
                    'freelancer_response' => $response ?: null,
                ]);

                CreativoNotification::order($order, 'client', 'Permintaan diterima', 'Freelancer menerima permintaanmu dan memasukkannya ke antrean pengerjaan.');

                $queue->promoteAvailableSlots((int) $profile->id);
                return;
            }

            $nextPaymentStatus = $order->payment_status === 'paid_held' ? 'refunded' : 'voided';
            $now = now();
            $order->update([
                'status' => 'declined',
                'freelancer_response' => $response ?: null,
                'payment_status' => $nextPaymentStatus,
                'payment_refunded_at' => $nextPaymentStatus === 'refunded' ? $now : null,
                'payment_voided_at' => $nextPaymentStatus === 'voided' ? $now : null,
            ]);
            $this->syncPaymentStatus($order, $nextPaymentStatus, $now);

            CreativoNotification::order($order, 'client', 'Permintaan ditolak', 'Freelancer menolak permintaanmu.' . ($nextPaymentStatus === 'refunded' ? ' Dana simulasi dikembalikan.' : ''));
        }, 3);

        return back()->with('success', $validated['status'] === 'accepted'
            ? 'Permintaan diterima dan dimasukkan ke antrean FIFO.'
            : 'Permintaan ditolak. Status pembayaran dummy disesuaikan.');
    }

    public function cancel(
        Request $request,
        CommissionRequest $commissionRequest,
        CommissionQueueManager $queue
    ): RedirectResponse {
        abort_unless((int) $commissionRequest->client_id === (int) $request->user()->id, 404);

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($commissionRequest, $validated, $queue) {
            FreelancerProfile::query()
                ->whereKey($commissionRequest->freelancer_id)
                ->lockForUpdate()
                ->firstOrFail();

            $order = CommissionRequest::query()->whereKey($commissionRequest->id)->lockForUpdate()->firstOrFail();
            $policy = $order->cancellation_policy_snapshot ?: 'before_accepted';

            $allowed = match ($policy) {
                'before_accepted' => ['pending'],
                'after_accepted' => ['pending', 'accepted_waiting_slot'],
                'work_in_progress' => array_merge(['pending', 'accepted_waiting_slot'], CommissionRequest::WORK_STATUSES),
                default => ['pending'],
            };

            if (!in_array($order->status, $allowed, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Pembatalan tidak diizinkan pada tahap pesanan saat ini sesuai kesepakatan awal.',
                ]);
            }

            if ($order->status === 'pending') {
                $this->markCancelled($order);
                CreativoNotification::order($order, 'freelancer', 'Permintaan dibatalkan', 'Klien membatalkan permintaan ini sebelum kamu merespons.');
            } else {
                $order->update([
                    'cancellation_return_status' => $order->status,
                    'cancellation_requested_at' => now(),
                    'cancellation_reason' => trim((string) ($validated['reason'] ?? '')) ?: 'Klien meminta pembatalan.',
                    'status' => 'cancellation_requested',
                ]);
                CreativoNotification::order($order, 'freelancer', 'Klien meminta pembatalan', 'Setujui atau tolak pembatalan di Komisi Masuk.');
            }

            $queue->promoteAvailableSlots((int) $order->freelancer_id);
        }, 3);

        return back()->with('success', 'Permintaan pembatalan dicatat. Freelancer perlu menyetujui pembatalan ini.');
    }

    public function cancellationDecision(
        Request $request,
        CommissionRequest $commissionRequest,
        CommissionQueueManager $queue
    ): RedirectResponse {
        $profile = $this->freelancerProfile($request);
        abort_unless((int) $commissionRequest->freelancer_id === (int) $profile->id, 404);

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'reject'])],
            'freelancer_response' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($profile, $commissionRequest, $validated, $queue) {
            FreelancerProfile::query()->whereKey($profile->id)->lockForUpdate()->firstOrFail();
            $order = CommissionRequest::query()->whereKey($commissionRequest->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== 'cancellation_requested') {
                throw ValidationException::withMessages(['status' => 'Tidak ada permintaan pembatalan yang menunggu.']);
            }

            if ($validated['decision'] === 'approve') {
                $this->markCancelled($order);
                CreativoNotification::order($order, 'client', 'Pembatalan disetujui', 'Pesanan dibatalkan dan status dana simulasi diperbarui.');
            } else {
                $returnStatus = $order->cancellation_return_status ?: 'accepted_waiting_slot';
                $order->update([
                    'status' => $returnStatus,
                    'cancellation_return_status' => null,
                    'freelancer_response' => trim((string) ($validated['freelancer_response'] ?? '')) ?: $order->freelancer_response,
                ]);
                CreativoNotification::order($order, 'client', 'Pembatalan ditolak', 'Freelancer menolak pembatalan. Pesanan dilanjutkan.');
            }

            $queue->promoteAvailableSlots((int) $profile->id);
        }, 3);

        return back()->with('success', $validated['decision'] === 'approve'
            ? 'Pembatalan disetujui dan status dana dummy diperbarui.'
            : 'Pembatalan ditolak. Pesanan dikembalikan ke status sebelumnya.');
    }

    private function markCancelled(CommissionRequest $order): void
    {
        $paid = $order->payment_status === 'paid_held';

        $nextPaymentStatus = $paid ? 'refunded' : 'voided';
        $now = now();
        $order->update([
            'status' => 'cancelled',
            'payment_status' => $nextPaymentStatus,
            'payment_refunded_at' => $paid ? $now : null,
            'payment_voided_at' => !$paid ? $now : null,
        ]);
        $this->syncPaymentStatus($order, $nextPaymentStatus, $now);
    }

    private function syncPaymentStatus(CommissionRequest $order, string $status, $timestamp = null): void
    {
        $payment = CommissionPayment::query()
            ->where('commission_request_id', $order->id)
            ->lockForUpdate()
            ->first();

        if (!$payment) {
            throw ValidationException::withMessages([
                'payment' => 'Catatan pembayaran untuk pesanan ini tidak ditemukan.',
            ]);
        }

        $payment->update([
            'status' => $status,
            'refunded_at' => $status === 'refunded' ? ($timestamp ?: now()) : $payment->refunded_at,
            'voided_at' => $status === 'voided' ? ($timestamp ?: now()) : $payment->voided_at,
        ]);
    }

    public function submitSample(Request $request, CommissionRequest $commissionRequest): RedirectResponse
    {
        $profile = $this->freelancerProfile($request);
        abort_unless((int) $commissionRequest->freelancer_id === (int) $profile->id, 404);

        $validated = $request->validate([
            'file' => ['required', 'file', 'max:153600', 'mimes:jpg,jpeg,png,webp,gif,mp4,mov,webm,m4v,mp3,wav,ogg,m4a,aac,flac,pdf,txt,zip,psd,ai,blend'],
            'note' => ['nullable', 'string', 'max:5000'],
        ]);

        return $this->storeSubmission($request, $commissionRequest, 'sample', $validated);
    }

    public function submitFinal(Request $request, CommissionRequest $commissionRequest): RedirectResponse
    {
        $profile = $this->freelancerProfile($request);
        abort_unless((int) $commissionRequest->freelancer_id === (int) $profile->id, 404);

        $validated = $request->validate([
            'file' => ['required', 'file', 'max:153600', 'mimes:jpg,jpeg,png,webp,gif,mp4,mov,webm,m4v,mp3,wav,ogg,m4a,aac,flac,pdf,txt,zip,psd,ai,blend'],
            'note' => ['nullable', 'string', 'max:5000'],
        ]);

        return $this->storeSubmission($request, $commissionRequest, 'final', $validated);
    }

    private function storeSubmission(
        Request $request,
        CommissionRequest $commissionRequest,
        string $kind,
        array $validated
    ): RedirectResponse {
        $file = $request->file('file');
        $path = $file->store('commission-deliveries/' . $commissionRequest->id, 'local');

        try {
            DB::transaction(function () use ($request, $commissionRequest, $kind, $validated, $file, $path) {
                FreelancerProfile::query()
                    ->whereKey($commissionRequest->freelancer_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $order = CommissionRequest::query()->whereKey($commissionRequest->id)->lockForUpdate()->firstOrFail();

                $validStatus = $kind === 'sample'
                    ? in_array($order->status, ['work_in_progress', 'revision_requested'], true)
                    : $order->status === 'awaiting_final';

                if (!$validStatus) {
                    throw ValidationException::withMessages([
                        'file' => $kind === 'sample'
                            ? 'Sample hanya dapat dikirim saat pekerjaan berjalan atau revisi sedang dikerjakan.'
                            : 'Hasil final hanya dapat dikirim setelah sample diterima klien.',
                    ]);
                }

                $version = ((int) CommissionSubmission::query()
                    ->where('commission_request_id', $order->id)
                    ->where('type', $kind)
                    ->max('version')) + 1;

                CommissionSubmission::create([
                    'commission_request_id' => $order->id,
                    'submitted_by' => $request->user()->id,
                    'type' => $kind,
                    'disk' => 'local',
                    'version' => $version,
                    'file_path' => $path,
                    'original_filename' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'note' => trim((string) ($validated['note'] ?? '')) ?: null,
                ]);

                $order->update([
                    'status' => $kind === 'sample' ? 'sample_submitted' : 'final_submitted',
                    'final_submitted_at' => $kind === 'final' ? now() : $order->final_submitted_at,
                ]);

                CreativoNotification::order(
                    $order,
                    'client',
                    $kind === 'sample' ? 'Sample baru dikirim' : 'Hasil final dikirim',
                    $kind === 'sample' ? 'Tinjau sample, lalu terima atau minta revisi.' : 'Tinjau hasil final dan terima agar pesanan selesai.'
                );
            }, 3);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        return back()->with('success', $kind === 'sample'
            ? 'Sample berhasil dikirim untuk ditinjau klien.'
            : 'Hasil final berhasil dikirim. Pesanan menunggu persetujuan akhir klien.');
    }

    public function reviewSample(Request $request, CommissionRequest $commissionRequest): RedirectResponse
    {
        abort_unless((int) $commissionRequest->client_id === (int) $request->user()->id, 404);

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['accept', 'revision'])],
            'review_note' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($commissionRequest, $validated, $request) {
            $order = CommissionRequest::query()->whereKey($commissionRequest->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== 'sample_submitted') {
                throw ValidationException::withMessages(['decision' => 'Tidak ada sample yang sedang menunggu review.']);
            }

            $sample = $order->submissions()
                ->where('type', 'sample')
                ->orderByDesc('version')
                ->lockForUpdate()
                ->first();

            if (!$sample || $sample->review_status !== 'pending') {
                throw ValidationException::withMessages(['decision' => 'Versi sample yang dapat ditinjau tidak ditemukan.']);
            }

            $note = trim((string) ($validated['review_note'] ?? ''));

            if ($validated['decision'] === 'revision') {
                if ((int) $order->revision_count >= (int) $order->max_revisions) {
                    throw ValidationException::withMessages([
                        'decision' => 'Batas revisi paket sudah terpenuhi. Kamu dapat menerima sample atau berdiskusi dengan freelancer.',
                    ]);
                }

                $sample->update([
                    'review_status' => 'revision_requested',
                    'review_note' => $note ?: null,
                    'reviewed_by' => $request->user()->id,
                    'reviewed_at' => now(),
                ]);

                $order->update([
                    'status' => 'revision_requested',
                    'revision_count' => (int) $order->revision_count + 1,
                ]);
                CreativoNotification::order($order, 'freelancer', 'Klien meminta revisi', 'Kirim sample revisi dari Komisi Masuk.');
            } else {
                $sample->update([
                    'review_status' => 'accepted',
                    'review_note' => $note ?: null,
                    'reviewed_by' => $request->user()->id,
                    'reviewed_at' => now(),
                ]);

                $order->update([
                    'status' => 'awaiting_final',
                    'sample_accepted_at' => now(),
                ]);
                CreativoNotification::order($order, 'freelancer', 'Sample diterima', 'Lanjutkan dengan mengirim hasil final.');
            }
        }, 3);

        return back()->with('success', $validated['decision'] === 'accept'
            ? 'Sample diterima. Freelancer sekarang wajib mengirim hasil final.'
            : 'Permintaan revisi dikirim sesuai batas revisi paket.');
    }

    public function acceptFinal(
        Request $request,
        CommissionRequest $commissionRequest,
        CommissionQueueManager $queue
    ): RedirectResponse {
        abort_unless((int) $commissionRequest->client_id === (int) $request->user()->id, 404);

        DB::transaction(function () use ($commissionRequest, $request, $queue) {
            FreelancerProfile::query()
                ->whereKey($commissionRequest->freelancer_id)
                ->lockForUpdate()
                ->firstOrFail();

            $order = CommissionRequest::query()->whereKey($commissionRequest->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== 'final_submitted') {
                throw ValidationException::withMessages(['status' => 'Belum ada hasil final yang menunggu persetujuan.']);
            }

            $final = $order->submissions()
                ->where('type', 'final')
                ->orderByDesc('version')
                ->lockForUpdate()
                ->first();

            if (!$final || $order->payment_status !== 'paid_held') {
                throw ValidationException::withMessages(['status' => 'Hasil final atau pembayaran tertahan tidak ditemukan.']);
            }

            $final->update([
                'review_status' => 'accepted',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            $releasedAt = now();
            $order->update([
                'status' => 'completed',
                'completed_at' => $releasedAt,
                'final_accepted_at' => $releasedAt,
                'payment_status' => 'released',
                'payment_released_at' => $releasedAt,
            ]);

            $payment = CommissionPayment::query()
                ->where('commission_request_id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();
            $payment->update([
                'status' => 'released',
                'released_at' => $releasedAt,
            ]);

            CreativoNotification::send(
                $order->freelancerProfile?->user,
                'Pesanan selesai, saldo masuk wallet',
                '"' . $order->package_title . '" · Rp' . number_format($order->freelancer_net_idr, 0, ',', '.') . ' dilepas ke wallet kamu (simulasi).',
                route('freelancer.earnings', [], false)
            );

            $queue->promoteAvailableSlots((int) $order->freelancer_id);
        }, 3);

        return back()->with('success', 'Hasil final diterima. Pesanan selesai dan pendapatan dummy freelancer dilepas.');
    }

    public function downloadSubmission(
        Request $request,
        CommissionRequest $commissionRequest,
        CommissionSubmission $submission
    ) {
        abort_unless(
            (int) $submission->commission_request_id === (int) $commissionRequest->id
            && (
                (int) $commissionRequest->client_id === (int) $request->user()->id
                || (int) $request->user()->freelancerProfile?->id === (int) $commissionRequest->freelancer_id
            ),
            404
        );

        $disk = $submission->disk ?: 'local';
        abort_unless(Storage::disk($disk)->exists($submission->file_path), 404);

        return Storage::disk($disk)->download(
            $submission->file_path,
            $submission->original_filename
        );
    }

    public function releaseAsPortfolio(
        Request $request,
        CommissionRequest $commissionRequest
    ): RedirectResponse {
        $profile = $this->freelancerProfile($request);
        abort_unless((int) $commissionRequest->freelancer_id === (int) $profile->id, 404);

        $publicPath = null;

        try {
            DB::transaction(function () use ($commissionRequest, $profile, &$publicPath) {
                FreelancerProfile::query()->whereKey($profile->id)->lockForUpdate()->firstOrFail();
                $order = CommissionRequest::query()->whereKey($commissionRequest->id)->lockForUpdate()->firstOrFail();

                if ($order->status !== 'completed' || $order->portfolio_blocked) {
                    throw ValidationException::withMessages(['portfolio' => 'Hasil ini belum boleh dirilis sebagai portofolio berdasarkan kesepakatan pesanan.']);
                }

                if ($order->portfolio_item_id) {
                    throw ValidationException::withMessages(['portfolio' => 'Hasil komisi ini sudah dibuat sebagai item portofolio.']);
                }

                $final = $order->submissions()
                    ->where('type', 'final')
                    ->where('review_status', 'accepted')
                    ->orderByDesc('version')
                    ->first();

                if (!$final || !Storage::disk($final->disk ?: 'local')->exists($final->file_path)) {
                    throw ValidationException::withMessages(['portfolio' => 'File hasil final tidak ditemukan.']);
                }

                $mime = (string) $final->mime_type;
                $mediaType = str_starts_with($mime, 'image/')
                    ? 'image'
                    : (str_starts_with($mime, 'video/')
                        ? 'video'
                        : (str_starts_with($mime, 'audio/') ? 'audio' : null));

                if (!$mediaType) {
                    throw ValidationException::withMessages([
                        'portfolio' => 'Format file ini tidak didukung sebagai kartu portofolio. File final tetap tersimpan pada pesanan.',
                    ]);
                }

                $mainCategoryId = $order->main_category_id ?: $order->pricingPackage?->main_category_id;
                $subCategoryId = $order->sub_category_id ?: $order->pricingPackage?->sub_category_id;

                if (!$mainCategoryId || !$subCategoryId) {
                    throw ValidationException::withMessages(['portfolio' => 'Kategori karya tidak tersedia pada snapshot pesanan.']);
                }

                $extension = pathinfo($final->original_filename, PATHINFO_EXTENSION) ?: 'bin';
                $publicPath = 'freelancers/' . $profile->id . '/portfolio/commission-' . $order->id . '-' . Str::random(8) . '.' . Str::lower($extension);

                $stream = Storage::disk($final->disk ?: 'local')->readStream($final->file_path);
                if (!is_resource($stream)) {
                    throw ValidationException::withMessages(['portfolio' => 'File final tidak dapat dibaca.']);
                }

                try {
                    Storage::disk('public')->writeStream($publicPath, $stream);
                } finally {
                    fclose($stream);
                }

                $item = FreelancerPortfolioItem::create([
                    'freelancer_id' => $profile->id,
                    'main_category_id' => $mainCategoryId,
                    'sub_category_id' => $subCategoryId,
                    'title' => mb_substr($order->package_title . ' — Komisi #' . $order->id, 0, 120),
                    'description' => $final->note ?: 'Hasil final dari komisi #' . $order->id,
                    'media_path' => $publicPath,
                    'thumbnail_path' => $mediaType === 'image' ? $publicPath : null,
                    'media_aspect_ratio' => null,
                    'visibility' => 'private',
                    'media_type' => $mediaType,
                    'original_filename' => $final->original_filename,
                    'mime_type' => $final->mime_type,
                    'file_size' => $final->file_size,
                    'is_sensitive' => false,
                    'processing_status' => 'ready',
                ]);

                $order->update(['portfolio_item_id' => $item->id]);
            }, 3);
        } catch (\Throwable $exception) {
            if ($publicPath) {
                Storage::disk('public')->delete($publicPath);
            }

            throw $exception;
        }

        return back()->with('success', 'Karya disalin ke portofolio sebagai privat. Tinjau dan publikasikan dari Dashboard Freelancer saat siap.');
    }

    private function freelancerProfile(Request $request): FreelancerProfile
    {
        abort_unless($request->user()->account_type === 'freelancer', 403);

        return $request->user()->freelancerProfile()->firstOrFail();
    }
}

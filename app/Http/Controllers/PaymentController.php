<?php

namespace App\Http\Controllers;

use App\Models\CommissionPayment;
use App\Models\CommissionRequest;
use App\Notifications\CreativoNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    private const PAYMENT_METHODS = [
        'gopay' => 'GoPay',
        'dana' => 'DANA',
        'ovo' => 'OVO',
        'shopeepay' => 'ShopeePay',
        'qris' => 'QRIS',
        'bca_va' => 'BCA Virtual Account',
        'bni_va' => 'BNI Virtual Account',
        'bri_va' => 'BRI Virtual Account',
        'mandiri_va' => 'Mandiri Virtual Account',
    ];

    private const INSTANT_METHODS = [
        'gopay', 'dana', 'ovo', 'shopeepay',
    ];

    private const VIRTUAL_ACCOUNT_METHODS = [
        'bca_va', 'bni_va', 'bri_va', 'mandiri_va',
    ];

    public function show(Request $request, CommissionRequest $commissionRequest): View|RedirectResponse
    {
        abort_unless((int) $commissionRequest->client_id === (int) $request->user()->id, 404);

        $payment = $commissionRequest->payment()->firstOrFail();

        if ($payment->status !== 'pending' || $commissionRequest->payment_status !== 'pending') {
            return redirect()->route('orders', ['tab' => 'pending'])
                ->with('success', 'Status pembayaran dummy: ' . $payment->status . '.');
        }

        $checkoutUrl = null;
        $qrImageUrl = null;

        if (in_array($payment->payment_method, ['qris'], true)) {
            abort_unless($payment->checkout_token, 409, 'Token checkout belum tersedia.');

            $checkoutPath = route('payments.checkout', ['token' => $payment->checkout_token], false);
            $checkoutUrl = $request->getSchemeAndHttpHost() . $checkoutPath;
            $qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=320x320&data=' . urlencode($checkoutUrl);
        } elseif (in_array($payment->payment_method, self::VIRTUAL_ACCOUNT_METHODS, true)) {
            // Nomor VA dummy ditampilkan di halaman yang sama.
        } elseif (!in_array($payment->payment_method, ['unselected', 'legacy', null], true)) {
            abort(409, 'Metode pembayaran tidak dikenali.');
        }

        return view('pages.payment', [
            'commissionRequest' => $commissionRequest,
            'payment' => $payment,
            'checkoutUrl' => $checkoutUrl,
            'qrImageUrl' => $qrImageUrl,
            'paymentMethods' => self::PAYMENT_METHODS,
            'instantMethods' => self::INSTANT_METHODS,
            'virtualAccountMethods' => self::VIRTUAL_ACCOUNT_METHODS,
        ]);
    }

    public function selectMethod(Request $request, CommissionRequest $commissionRequest): RedirectResponse
    {
        abort_unless((int) $commissionRequest->client_id === (int) $request->user()->id, 404);

        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(array_keys(self::PAYMENT_METHODS))],
        ]);

        $method = $validated['payment_method'];
        $instant = in_array($method, self::INSTANT_METHODS, true);

        DB::transaction(function () use ($commissionRequest, $request, $method, $instant) {
            $order = CommissionRequest::query()
                ->whereKey($commissionRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless((int) $order->client_id === (int) $request->user()->id, 404);

            $payment = CommissionPayment::query()
                ->where('commission_request_id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $order->status !== 'pending'
                || $order->payment_status !== 'pending'
                || $payment->status !== 'pending'
                || !in_array($payment->payment_method, ['unselected', 'legacy', null], true)
            ) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Metode pembayaran untuk pesanan ini sudah dipilih atau pesanan tidak lagi menunggu pembayaran.',
                ]);
            }

            $paidAt = $instant ? now() : null;
            $nextStatus = $instant ? 'paid_held' : 'pending';

            $payment->update([
                'payment_method' => $method,
                'status' => $nextStatus,
                'paid_at' => $paidAt,
                'metadata' => array_merge($payment->metadata ?? [], [
                    'selected_at' => now()->toISOString(),
                    'simulation' => true,
                ]),
            ]);

            $order->update([
                'payment_method' => $method,
                'payment_status' => $nextStatus,
                'payment_paid_at' => $paidAt,
            ]);

            if ($instant) {
                $this->notifyPaid($order);
            }
        }, 3);

        if ($instant) {
            return redirect()->route('orders', ['tab' => 'pending'])
                ->with('success', 'Pembayaran ' . self::PAYMENT_METHODS[$method] . ' berhasil disimulasikan. Dana tercatat tertahan sampai hasil final diterima.');
        }

        return redirect()->route('payments.show', $commissionRequest)
            ->with('success', 'Metode pembayaran dipilih. Selesaikan langkah simulasi di bawah.');
    }

    public function checkout(string $token): View
    {
        $payment = CommissionPayment::query()
            ->with('commissionRequest')
            ->where('checkout_token', $token)
            ->firstOrFail();

        abort_unless($payment->payment_method === 'qris', 404);

        $commissionRequest = $payment->commissionRequest;

        return view('pages.payment-checkout', compact('commissionRequest', 'payment'));
    }

    public function complete(Request $request, CommissionRequest $commissionRequest): RedirectResponse
    {
        abort_unless((int) $commissionRequest->client_id === (int) $request->user()->id, 404);

        $payment = $commissionRequest->payment()->firstOrFail();
        abort_unless(in_array($payment->payment_method, self::VIRTUAL_ACCOUNT_METHODS, true), 404);

        $this->markPaid((int) $commissionRequest->id);

        return redirect()->route('orders', ['tab' => 'pending'])
            ->with('success', 'Pembayaran Virtual Account dummy berhasil tercatat. Dana simulasi ditahan sampai hasil final diterima.');
    }

    public function completeCheckout(string $token): RedirectResponse
    {
        $payment = CommissionPayment::query()
            ->where('checkout_token', $token)
            ->firstOrFail();

        abort_unless($payment->payment_method === 'qris', 404);

        $this->markPaid((int) $payment->commission_request_id);

        return redirect()->route('payments.checkout', ['token' => $token])
            ->with('success', 'Pembayaran dummy berhasil. Dana simulasi tercatat tertahan sampai hasil final diterima.');
    }

    private function markPaid(int $commissionRequestId): void
    {
        DB::transaction(function () use ($commissionRequestId) {
            $order = CommissionRequest::query()
                ->whereKey($commissionRequestId)
                ->lockForUpdate()
                ->firstOrFail();

            $payment = CommissionPayment::query()
                ->where('commission_request_id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status === 'paid_held' && $order->payment_status === 'paid_held') {
                return;
            }

            if (
                $payment->status !== 'pending'
                || $order->payment_status !== 'pending'
                || !in_array($payment->payment_method, ['qris', ...self::VIRTUAL_ACCOUNT_METHODS], true)
                || in_array($order->status, ['cancelled', 'declined', 'completed'], true)
            ) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah tidak dapat diselesaikan.',
                ]);
            }

            $paidAt = now();

            $payment->update([
                'status' => 'paid_held',
                'paid_at' => $paidAt,
            ]);

            $order->update([
                'payment_status' => 'paid_held',
                'payment_paid_at' => $paidAt,
            ]);

            $this->notifyPaid($order);
        }, 3);
    }

    private function notifyPaid(CommissionRequest $order): void
    {
        CreativoNotification::order($order, 'freelancer', 'Permintaan baru siap ditinjau', 'Klien sudah membayar (dana tertahan, bagianmu Rp' . number_format($order->freelancer_net_idr, 0, ',', '.') . '). Terima atau tolak di Komisi Masuk.');
        CreativoNotification::order($order, 'client', 'Pembayaran berhasil', 'Dana ditahan sampai kamu menerima hasil final. Menunggu freelancer merespons.');
    }
}

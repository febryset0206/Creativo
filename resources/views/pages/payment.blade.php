@extends('layouts.app')

@section('title', 'Pembayaran')
@section('page-title', 'Pembayaran')

@push('styles')
<style>
    .payment-wrap{width:100%;max-width:660px;margin:0 auto;padding:15px 0 40px}
    .payment-card{padding:23px;border:1px solid var(--border);border-radius:17px;background:var(--bg-surface)}
    .payment-title{font-size:21px;font-weight:850;margin:0;text-align:center}
    .payment-copy{color:var(--text-secondary);font-size:11px;line-height:1.7;margin:8px 0 18px;text-align:center}
    .payment-amount{font-size:27px;font-weight:900;margin:10px 0;text-align:center}
    .payment-qr{width:240px;height:240px;max-width:100%;object-fit:contain;padding:10px;border-radius:12px;background:white;margin:15px auto;display:block}
    .payment-reference{padding:12px;border-radius:10px;background:var(--bg-canvas);font-size:11px;overflow-wrap:anywhere;margin-top:15px;text-align:center}
    .payment-button{width:100%;min-height:44px;margin-top:18px;border:0;border-radius:11px;background:#26965b;color:white;font-size:12px;font-weight:850;cursor:pointer}
    .payment-notice{margin-top:15px;color:var(--text-muted);font-size:10px;line-height:1.7;text-align:center}
    .payment-status{display:inline-flex;padding:6px 12px;border-radius:30px;background:rgba(240,178,50,.12);color:#e9bd59;font-size:10px;font-weight:850}
    .payment-status-wrap{text-align:center;margin:12px 0}
    .payment-method-section{margin-top:22px}
    .payment-method-title{margin:0 0 10px;font-size:12px;font-weight:850}
    .payment-method-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
    .payment-method-option{position:relative;display:flex;align-items:center;gap:10px;min-height:58px;padding:12px;border:1px solid var(--border);border-radius:11px;background:var(--bg-canvas);cursor:pointer;transition:border-color .15s,background .15s}
    .payment-method-option:has(input:checked){border-color:var(--primary);background:rgba(88,101,242,.09)}
    .payment-method-option input{accent-color:var(--primary);flex:0 0 auto}
    .payment-method-name{display:block;font-size:11px;font-weight:850;color:var(--text-primary)}
    .payment-method-desc{display:block;margin-top:3px;color:var(--text-muted);font-size:9px;line-height:1.4}
    .payment-group{margin-top:18px}
    .payment-back{display:inline-flex;margin-top:14px;color:var(--text-secondary);font-size:10px;text-decoration:none}
    .payment-alert{margin:12px 0 0;padding:10px 12px;border:1px solid var(--border);border-radius:10px;color:var(--text-secondary);font-size:10px;line-height:1.6}
    @media(max-width:560px){.payment-card{padding:17px}.payment-method-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="payment-wrap">
    <div class="payment-card">
        <h1 class="payment-title">Konfirmasi Pembayaran</h1>
        <p class="payment-copy">
            Pesanan <strong>#{{ $commissionRequest->id }}</strong><br>
            {{ $commissionRequest->package_title }}<br>
            kepada {{ $commissionRequest->freelancerProfile?->user?->name ?? 'Freelancer' }}
        </p>
        <div class="payment-amount">Rp{{ number_format($commissionRequest->total_price_idr, 0, ',', '.') }}</div>

        @if(session('success'))
            <div class="payment-alert" role="status">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="payment-alert" role="alert">{{ $errors->first() }}</div>
        @endif

        @if(in_array($payment->payment_method, ['unselected', 'legacy', null], true))
            <div class="payment-status-wrap">
                <span class="payment-status">Menunggu pilihan metode pembayaran</span>
            </div>
            <p class="payment-copy">Pilih jalur pembayaran untuk melanjutkan pesanan. Semua metode di bawah hanya simulasi demo.</p>

            <form method="POST" action="{{ route('payments.method', $commissionRequest) }}">
                @csrf
                <div class="payment-method-section">
                    <h2 class="payment-method-title">E-Wallet · langsung disimulasikan lunas</h2>
                    <div class="payment-method-grid">
                        @foreach(['gopay' => 'GoPay', 'dana' => 'DANA', 'ovo' => 'OVO', 'shopeepay' => 'ShopeePay'] as $value => $label)
                            <label class="payment-method-option">
                                <input type="radio" name="payment_method" value="{{ $value }}" required>
                                <span><span class="payment-method-name">{{ $label }}</span><span class="payment-method-desc">Lunas otomatis dalam simulasi</span></span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="payment-method-section">
                    <h2 class="payment-method-title">QR Payment</h2>
                    <div class="payment-method-grid">
                        <label class="payment-method-option">
                            <input type="radio" name="payment_method" value="qris" required>
                            <span><span class="payment-method-name">QRIS</span><span class="payment-method-desc">Pindai QR, lalu tekan Bayar Sekarang</span></span>
                        </label>
                    </div>
                </div>

                <div class="payment-method-section">
                    <h2 class="payment-method-title">Virtual Account</h2>
                    <div class="payment-method-grid">
                        @foreach(['bca_va' => 'BCA Virtual Account', 'bni_va' => 'BNI Virtual Account', 'bri_va' => 'BRI Virtual Account', 'mandiri_va' => 'Mandiri Virtual Account'] as $value => $label)
                            <label class="payment-method-option">
                                <input type="radio" name="payment_method" value="{{ $value }}" required>
                                <span><span class="payment-method-name">{{ $label }}</span><span class="payment-method-desc">Nomor VA dummy dan konfirmasi manual</span></span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button class="payment-button" type="submit">Lanjutkan Pembayaran</button>
            </form>
        @elseif($payment->payment_method === 'qris')
            <div class="payment-status-wrap"><span class="payment-status">Menunggu pembayaran dummy QRIS</span></div>
            <p class="payment-copy">Pindai QR ini atau buka halaman checkout dummy. Setelah halaman terbuka, tekan Bayar Sekarang untuk menyelesaikan simulasi.</p>
            <img class="payment-qr" src="{{ $qrImageUrl }}" alt="QR checkout dummy">
            <div class="payment-reference">
                <a href="{{ $checkoutUrl }}" style="color:var(--primary);overflow-wrap:anywhere">{{ $checkoutUrl }}</a>
            </div>
        @elseif(in_array($payment->payment_method, $virtualAccountMethods, true))
            <div class="payment-status-wrap"><span class="payment-status">Menunggu pembayaran Virtual Account dummy</span></div>
            <p class="payment-copy">Gunakan detail VA simulasi berikut, lalu tekan Bayar Sekarang untuk mencatat pembayaran demo.</p>
            <div class="payment-reference">
                <strong style="font-size:15px">{{ $paymentMethods[$payment->payment_method] }}</strong>
                <p style="font-size:20px;font-weight:900;margin:8px 0 0">{{ '880'.str_pad((string) $commissionRequest->id, 12, '0', STR_PAD_LEFT) }}</p>
                <p style="margin:7px 0 0;color:var(--text-muted)">Nomor ini hanya untuk demonstrasi, bukan rekening pembayaran.</p>
            </div>
            <form method="POST" action="{{ route('payments.complete', $commissionRequest) }}">
                @csrf
                <button class="payment-button" type="submit">Bayar Sekarang</button>
            </form>
        @endif

        <p class="payment-notice">
            <strong>Mode demo:</strong> tidak ada uang sungguhan, integrasi provider, atau transfer bank.
            Status pembayaran hanya disimpan di database Creativo. Setelah dibayar, nilai bersih freelancer tetap tertahan sampai hasil final diterima klien.
        </p>
        <div style="text-align:center">
            <a class="payment-back" href="{{ route('orders', ['tab' => 'pending']) }}">Kembali ke Pesanan</a>
        </div>
    </div>
</div>
@endsection

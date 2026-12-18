@extends('layouts.app')

@section('title', 'Checkout Dummy')
@section('page-title', 'Checkout Dummy')

@push('styles')
<style>
    .checkout-wrap{width:100%;max-width:430px;margin:12vh auto 35px;padding:0 14px}
    .checkout-card{padding:24px;border:1px solid var(--border);border-radius:16px;background:var(--bg-surface);text-align:center}
    .checkout-title{margin:0 0 18px;font-size:19px;font-weight:900}
    .checkout-button{width:100%;min-height:48px;border:0;border-radius:11px;background:#26965b;color:#fff;font-size:12px;font-weight:900;cursor:pointer}
    .checkout-alert{padding:11px 12px;margin-bottom:13px;border-radius:10px;background:rgba(38,150,91,.1);color:#65d99a;font-size:11px;line-height:1.6}
    .checkout-demo{margin:14px 0 0;color:var(--text-muted);font-size:10px;line-height:1.6}
</style>
@endpush

@section('content')
<div class="checkout-wrap">
    <div class="checkout-card">
        <h1 class="checkout-title">Checkout Pembayaran Dummy</h1>

        @if(session('success'))
            <div class="checkout-alert">{{ session('success') }}</div>
        @endif

        @if($payment->status === 'pending')
            <form method="POST" action="{{ route('payments.checkout.complete', ['token' => $payment->checkout_token]) }}">
                @csrf
                <button class="checkout-button" type="submit">Bayar Sekarang</button>
            </form>
        @elseif($payment->status === 'paid_held')
            <div class="checkout-alert">Pembayaran sudah tercatat. Dana simulasi masih tertahan sampai hasil final diterima.</div>
        @else
            <div class="checkout-alert">Status transaksi: {{ $payment->status }}.</div>
        @endif

        <p class="checkout-demo">Hanya simulasi demo. Tidak ada uang sungguhan yang diproses.</p>
    </div>
</div>
@endsection

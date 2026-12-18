@extends('layouts.app')

@section('title', 'Pendapatan')
@section('page-title', 'Pendapatan')

@push('styles')
<style>
    .earnings-wrap{width:100%;max-width:1000px;margin:0 auto}
    .earnings-heading{margin-bottom:18px}.earnings-heading h1{margin:0;font-size:22px;font-weight:850}.earnings-heading p{margin:6px 0 0;color:var(--text-secondary);font-size:11px}
    .earnings-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-bottom:18px}
    .earnings-metric{padding:17px;border:1px solid var(--border);border-radius:14px;background:var(--bg-surface)}
    .earnings-metric small{display:block;color:var(--text-muted);font-size:10px;font-weight:750}.earnings-metric strong{display:block;margin-top:8px;font-size:21px;font-weight:900;font-variant-numeric:tabular-nums}
    .earnings-note{padding:12px 14px;margin-bottom:15px;border:1px solid var(--border);border-radius:11px;background:var(--bg-raised);color:var(--text-secondary);font-size:10px;line-height:1.7}
    .earnings-list{display:grid;gap:9px}.earnings-row{display:flex;justify-content:space-between;align-items:center;gap:14px;padding:14px;border:1px solid var(--border);border-radius:12px;background:var(--bg-surface)}
    .earnings-title{font-size:12px;font-weight:850}.earnings-meta{margin-top:4px;color:var(--text-muted);font-size:10px}
    .earnings-amount{text-align:right;font-size:12px;font-weight:850;white-space:nowrap}.earnings-status{display:inline-flex;margin-top:5px;padding:4px 7px;border-radius:20px;background:var(--bg-raised);color:var(--text-secondary);font-size:9px}
    .earnings-empty{padding:35px;text-align:center;border:1px dashed var(--border);border-radius:14px;color:var(--text-secondary);font-size:11px}
    @media(max-width:700px){.earnings-grid{grid-template-columns:1fr}.earnings-metric strong{font-size:18px}}
    @media(max-width:480px){.earnings-row{align-items:flex-start}.earnings-amount{font-size:11px}}
</style>
@endpush

@section('content')
<div class="earnings-wrap">
    <header class="earnings-heading">
        <h1>Pendapatan</h1>
        <p>Ringkasan hasil komisi dan simulasi pembagian pendapatan.</p>
    </header>

    <div class="earnings-grid">
        <article class="earnings-metric">
            <small>Saldo tertahan (simulasi)</small>
            <strong>Rp{{ number_format($heldBalance, 0, ',', '.') }}</strong>
        </article>
        <article class="earnings-metric">
            <small>Pendapatan dilepas (simulasi)</small>
            <strong>Rp{{ number_format($availableBalance, 0, ',', '.') }}</strong>
        </article>
        <article class="earnings-metric">
            <small>Fee platform tercatat</small>
            <strong>Rp{{ number_format($platformFees, 0, ',', '.') }}</strong>
        </article>
    </div>

    <div class="earnings-note">
        Seluruh angka berasal dari database demo. Pendapatan baru berstatus dilepas setelah klien menerima hasil final.
        Halaman ini tidak memproses penarikan atau transfer uang sungguhan.
    </div>

    <div class="earnings-list">
        @forelse($transactions as $transaction)
            <article class="earnings-row">
                <div>
                    <div class="earnings-title">{{ $transaction->commissionRequest?->package_title ?? 'Komisi #' . $transaction->commission_request_id }}</div>
                    <div class="earnings-meta">Komisi #{{ $transaction->commission_request_id }} · {{ $transaction->updated_at?->format('d M Y · H:i') }}</div>
                    <span class="earnings-status">
                        {{ [
                            'pending' => 'Menunggu pembayaran',
                            'paid_held' => 'Tertahan sampai final diterima',
                            'released' => 'Dilepas ke pendapatan',
                            'refunded' => 'Refund simulasi',
                            'voided' => 'Transaksi dibatalkan',
                        ][$transaction->status] ?? $transaction->status }}
                    </span>
                </div>
                <div class="earnings-amount">
                    Rp{{ number_format($transaction->freelancer_net_idr, 0, ',', '.') }}
                    <div class="earnings-meta">Fee 10%: Rp{{ number_format($transaction->platform_fee_idr, 0, ',', '.') }}</div>
                </div>
            </article>
        @empty
            <div class="earnings-empty">Belum ada transaksi komisi.</div>
        @endforelse
    </div>

    @if($transactions->hasPages())
        <div style="margin-top:16px">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection

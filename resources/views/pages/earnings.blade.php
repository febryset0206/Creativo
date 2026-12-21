@extends('layouts.app')

@section('title', 'Wallet')
@section('page-title', 'Wallet')

@push('styles')
<style>
    .earnings-wrap{width:100%;max-width:1000px;margin:0 auto}
    .earnings-heading{margin-bottom:18px}.earnings-heading h1{margin:0;font-size:22px;font-weight:850}.earnings-heading p{margin:6px 0 0;color:var(--text-secondary);font-size:11px}
    .earnings-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-bottom:18px}
    .earnings-metric{padding:17px;border:1px solid var(--border);border-radius:14px;background:var(--bg-surface)}
    .earnings-metric small{display:block;color:var(--text-muted);font-size:10px;font-weight:750}.earnings-metric strong{display:block;margin-top:8px;font-size:21px;font-weight:900;font-variant-numeric:tabular-nums}
    .earnings-note{padding:12px 14px;margin-bottom:15px;border:1px solid var(--border);border-radius:11px;background:var(--bg-raised);color:var(--text-secondary);font-size:10px;line-height:1.7}
    .earnings-note.ok{border-color:rgba(38,150,91,.4);color:#65d99a}.earnings-note.err{border-color:rgba(242,63,66,.4);color:#ff8588}
    .earnings-list{display:grid;gap:9px}.earnings-row{display:flex;justify-content:space-between;align-items:center;gap:14px;padding:14px;border:1px solid var(--border);border-radius:12px;background:var(--bg-surface)}
    .earnings-title{font-size:12px;font-weight:850}.earnings-meta{margin-top:4px;color:var(--text-muted);font-size:10px}
    .earnings-amount{text-align:right;font-size:12px;font-weight:850;white-space:nowrap}.earnings-status{display:inline-flex;margin-top:5px;padding:4px 7px;border-radius:20px;background:var(--bg-raised);color:var(--text-secondary);font-size:9px}
    .earnings-empty{padding:35px;text-align:center;border:1px dashed var(--border);border-radius:14px;color:var(--text-secondary);font-size:11px}
    .earnings-section{margin:24px 0 10px;font-size:13px;font-weight:850}
    .wallet-panels{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,1fr);gap:12px;align-items:start}
    .wallet-panel{padding:17px;border:1px solid var(--border);border-radius:14px;background:var(--bg-surface)}
    .wallet-panel h2{margin:0 0 4px;font-size:13px;font-weight:850}.wallet-panel>p{margin:0 0 12px;color:var(--text-muted);font-size:10px;line-height:1.7}
    .wallet-form{display:grid;gap:7px}.wallet-form label{margin-top:5px;color:var(--text-secondary);font-size:10px;font-weight:750}
    .wallet-input{width:100%;min-height:38px;padding:0 11px;border:1px solid var(--border);border-radius:9px;background:var(--bg-canvas);color:var(--text-primary);font:inherit;font-size:11px}
    .wallet-row{display:flex;gap:7px}
    .wallet-new{display:grid;gap:7px;padding:12px;margin-top:3px;border:1px dashed var(--border);border-radius:10px}.wallet-new[hidden]{display:none}
    .wallet-button{min-height:36px;display:inline-flex;align-items:center;justify-content:center;padding:0 13px;border:1px solid var(--border);border-radius:9px;background:var(--bg-raised);color:var(--text-primary);font:inherit;font-size:10px;font-weight:850;cursor:pointer;white-space:nowrap}
    .wallet-button.primary{margin-top:8px;border-color:#26965b;background:#26965b;color:#fff}.wallet-button.primary:disabled{opacity:.45;cursor:not-allowed}
    .wallet-button.danger{min-height:30px;border-color:rgba(242,63,66,.3);background:rgba(242,63,66,.08);color:#ff8588}
    .wallet-account{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:11px 0;border-top:1px solid var(--border);font-size:12px}.wallet-account:first-of-type{border-top:0}
    @media(max-width:800px){.wallet-panels{grid-template-columns:1fr}}
    @media(max-width:700px){.earnings-grid{grid-template-columns:1fr}.earnings-metric strong{font-size:18px}}
    @media(max-width:480px){.earnings-row{align-items:flex-start}.earnings-amount{font-size:11px}}
</style>
@endpush

@section('content')
@php
    $rp = fn (int $n) => 'Rp' . number_format($n, 0, ',', '.');
    $selected = (string) old('payout_account_id', $accounts->first()?->id ?? 'new');
@endphp

<div class="earnings-wrap">
    <header class="earnings-heading">
        <h1>Wallet</h1>
        <p>Saldo dari komisi yang sudah selesai, jalur penarikan, dan riwayatnya.</p>
    </header>

    @if(session('success'))<div class="earnings-note ok">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="earnings-note err">{{ $errors->first() }}</div>@endif

    <div class="earnings-grid">
        <article class="earnings-metric">
            <small>Saldo wallet (bisa ditarik)</small>
            <strong>{{ $rp($availableBalance) }}</strong>
        </article>
        <article class="earnings-metric">
            <small>Tertahan sampai final diterima</small>
            <strong>{{ $rp($heldBalance) }}</strong>
        </article>
        <article class="earnings-metric">
            <small>Total sudah ditarik</small>
            <strong>{{ $rp($withdrawnTotal) }}</strong>
        </article>
    </div>

    <div class="earnings-note">
        Seluruh angka berasal dari database demo. Pendapatan baru masuk saldo setelah klien menerima hasil final.
        Penarikan hanya mencatat pengurangan saldo; tidak ada transfer uang sungguhan.
        Fee platform tercatat: {{ $rp($platformFees) }}.
    </div>

    <div class="wallet-panels">
        <section class="wallet-panel">
            <h2>Tarik saldo</h2>
            <p>Minimal {{ $rp($minWithdrawal) }}. Pilih jalur yang sudah ada atau tambah jalur baru langsung dari sini.</p>

            <form method="POST" action="{{ route('freelancer.wallet.withdraw') }}" class="wallet-form">
                @csrf

                <label for="wd-amount">Jumlah penarikan (Rp)</label>
                <div class="wallet-row">
                    <input class="wallet-input" id="wd-amount" name="amount" type="text" inputmode="numeric" autocomplete="off" placeholder="Contoh: 50000" value="{{ old('amount') }}" required>
                    <button class="wallet-button" type="button" onclick="document.getElementById('wd-amount').value='{{ $availableBalance }}'">Semua</button>
                </div>

                <label for="wd-account">Tarik ke</label>
                <select class="wallet-input" id="wd-account" name="payout_account_id">
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" @selected($selected === (string) $account->id)>{{ $account->provider_label }} ••••{{ $account->account_last4 }} · {{ $account->holder_name }}</option>
                    @endforeach
                    @if($accounts->count() < $maxAccounts)
                        <option value="new" @selected($selected === 'new')>+ Tambah jalur baru…</option>
                    @endif
                </select>

                <div class="wallet-new" id="wd-new" hidden>
                    <label for="wd-provider">Bank / e-wallet</label>
                    <select class="wallet-input" id="wd-provider" name="provider_code" required>
                        @foreach($providers as $code => $provider)
                            <option value="{{ $code }}" @selected(old('provider_code') === $code)>{{ $provider['label'] }}</option>
                        @endforeach
                    </select>

                    <label for="wd-holder">Nama pemilik</label>
                    <input class="wallet-input" id="wd-holder" name="holder_name" type="text" maxlength="120" value="{{ old('holder_name', auth()->user()->name) }}" required>

                    <label for="wd-number">Nomor rekening / nomor HP e-wallet</label>
                    <input class="wallet-input" id="wd-number" name="account_number" type="text" inputmode="numeric" autocomplete="off" maxlength="50" placeholder="Contoh: 521099881234" value="{{ old('account_number') }}" required>
                </div>

                <button class="wallet-button primary" type="submit" @disabled($availableBalance < $minWithdrawal)>Tarik Saldo</button>
            </form>
        </section>

        <section class="wallet-panel">
            <h2>Jalur penarikan</h2>
            <p>Wajib ada minimal 1 jalur (maksimal {{ $maxAccounts }}). Nomor disimpan terenkripsi dan hanya tampil 4 digit terakhir.</p>

            @forelse($accounts as $account)
                <div class="wallet-account">
                    <div>
                        <strong>{{ $account->provider_label }}</strong> ••••{{ $account->account_last4 }}
                        <div class="earnings-meta">{{ $account->holder_name }} · {{ $account->account_type === 'bank' ? 'Rekening bank' : 'E-wallet' }}</div>
                    </div>

                    @if($accounts->count() > 1)
                        <form method="POST" action="{{ route('freelancer.wallet.accounts.destroy', $account) }}" onsubmit="return confirm('Hapus jalur penarikan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="wallet-button danger" type="submit">Hapus</button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="earnings-empty">Belum ada jalur. Tambahkan saat menarik saldo.</div>
            @endforelse
        </section>
    </div>

    <h2 class="earnings-section">Riwayat penarikan</h2>
    <div class="earnings-list">
        @forelse($withdrawals as $withdrawal)
            <article class="earnings-row">
                <div>
                    <div class="earnings-title">Ke {{ $withdrawal->provider_label }} ••••{{ $withdrawal->account_last4 }}</div>
                    <div class="earnings-meta">{{ $withdrawal->reference }} · {{ $withdrawal->created_at?->format('d M Y · H:i') }}</div>
                    <span class="earnings-status">Berhasil (simulasi)</span>
                </div>
                <div class="earnings-amount">-{{ $rp($withdrawal->amount_idr) }}</div>
            </article>
        @empty
            <div class="earnings-empty">Belum ada penarikan.</div>
        @endforelse
    </div>

    <h2 class="earnings-section">Riwayat pendapatan</h2>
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
                            'released' => 'Dilepas ke wallet',
                            'refunded' => 'Refund simulasi',
                            'voided' => 'Transaksi dibatalkan',
                        ][$transaction->status] ?? $transaction->status }}
                    </span>
                </div>
                <div class="earnings-amount">
                    {{ $rp($transaction->freelancer_net_idr) }}
                    <div class="earnings-meta">Fee 10%: {{ $rp($transaction->platform_fee_idr) }}</div>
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

@push('scripts')
<script>
    (function () {
        var select = document.getElementById('wd-account');
        var box = document.getElementById('wd-new');
        if (!select || !box) return;

        // Field jalur baru hanya tampil (dan ikut terkirim) saat "Tambah jalur baru" dipilih.
        function sync() {
            var on = select.value === 'new';
            box.hidden = !on;
            box.querySelectorAll('input, select').forEach(function (el) { el.disabled = !on; });
        }

        select.addEventListener('change', sync);
        sync();
    })();
</script>
@endpush

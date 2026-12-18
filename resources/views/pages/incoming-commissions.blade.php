@extends('layouts.app')

@section('title', 'Komisi Masuk')
@section('page-title', 'Komisi Masuk')

@push('styles')
<style>
    .incoming-wrap{width:100%;max-width:1050px;margin:0 auto}
    .incoming-heading{margin-bottom:16px}.incoming-heading h1{margin:0;font-size:22px;font-weight:850}.incoming-heading p{margin:6px 0 0;color:var(--text-secondary);font-size:11px}
    .incoming-alert{padding:11px 13px;margin-bottom:14px;border:1px solid var(--border);border-radius:10px;background:var(--bg-raised);color:var(--text-secondary);font-size:11px}
.incoming-tabs{position:sticky;top:66px;z-index:19;display:flex;align-items:stretch;gap:19px;overflow-x:auto;overflow-y:hidden;margin:0 12px 16px;padding:0;border-bottom:1px solid var(--border);background:var(--bg-canvas);scrollbar-width:none;overscroll-behavior-x:contain}
    .incoming-tabs::-webkit-scrollbar{display:none}
    .persistent-tab-indicator{position:absolute;left:0;bottom:0;width:0;height:3px;border-radius:5px;background:var(--primary);transform:translate3d(0,0,0);transition:transform .46s cubic-bezier(.22,.68,0,1),width .46s cubic-bezier(.22,.68,0,1);pointer-events:none;will-change:transform,width}
    .persistent-tab-viewport{width:100%;height:auto;overflow:hidden;position:relative;touch-action:pan-y pinch-zoom;overscroll-behavior-x:contain;transition:height .32s cubic-bezier(.22,.68,0,1)}
    .persistent-tab-track{display:flex;align-items:flex-start;width:100%;transform:translate3d(0,0,0);transition:transform .48s cubic-bezier(.22,.68,0,1);will-change:transform}
    .persistent-tab-panel{flex:0 0 100%;min-width:0;align-self:stretch}
    .persistent-tab-panel[aria-hidden="true"]{pointer-events:none}
    @media(max-width:700px){.incoming-tabs{top:57px}}
    @media(prefers-reduced-motion:reduce){.persistent-tab-indicator,.persistent-tab-track,.incoming-tab{transition:none!important}}
    .incoming-tab{min-height:47px;display:inline-flex;align-items:center;align-self:stretch;flex:0 0 auto;position:relative;padding:0 2px;border:0;border-radius:0;background:transparent;color:var(--text-muted);font:inherit;font-size:12px;font-weight:750;white-space:nowrap;cursor:pointer;transition:color .18s ease}
    .incoming-tab:hover{color:var(--text-primary)}
    .incoming-tab.active{color:var(--text-primary)}
    
    .incoming-tab:focus-visible{outline:2px solid var(--primary);outline-offset:-2px;border-radius:4px}
    .incoming-slot{padding:10px 12px;margin-bottom:14px;border:1px solid var(--border);border-radius:10px;background:var(--bg-raised);font-size:10px;color:var(--text-secondary)}
    .incoming-list{display:grid;gap:11px}
    .incoming-card{padding:16px;border:1px solid var(--border);border-radius:14px;background:var(--bg-surface)}
    .incoming-top{display:flex;align-items:flex-start;justify-content:space-between;gap:13px}
    .incoming-client{font-size:12px;font-weight:850}.incoming-meta{margin-top:4px;color:var(--text-muted);font-size:10px}
    .incoming-status{display:inline-flex;align-items:center;min-height:24px;padding:0 9px;border-radius:20px;background:var(--bg-raised);color:var(--text-secondary);font-size:9px;font-weight:850;white-space:nowrap}
    .incoming-status.pending{background:rgba(240,178,50,.12);color:#e9bd59}.incoming-status.work_in_progress,.incoming-status.completed{background:rgba(38,150,91,.13);color:#65d99a}.incoming-status.declined,.incoming-status.cancelled{background:rgba(242,63,66,.1);color:#ff8588}
    .incoming-package{margin:12px 0 0;font-size:13px;font-weight:850}.incoming-price{margin-top:4px;color:var(--text-secondary);font-size:10px}
    .incoming-brief{padding:10px 11px;margin-top:10px;border-radius:9px;background:var(--bg-canvas);color:var(--text-secondary);font-size:10px;line-height:1.7;white-space:pre-line;overflow-wrap:anywhere}
    .incoming-actions{display:flex;align-items:center;gap:7px;margin-top:11px;flex-wrap:wrap}
    .incoming-button{min-height:34px;display:inline-flex;align-items:center;justify-content:center;padding:0 10px;border:1px solid var(--border);border-radius:8px;background:var(--bg-raised);color:var(--text-primary);font-size:10px;font-weight:850;cursor:pointer;text-decoration:none}
    .incoming-button.primary{border-color:#26965b;background:#26965b;color:#fff}.incoming-button.danger{border-color:rgba(242,63,66,.3);background:rgba(242,63,66,.08);color:#ff8588}
    .incoming-field{width:100%;min-height:58px;margin-top:8px;padding:9px;border:1px solid var(--border);border-radius:9px;background:var(--bg-canvas);color:var(--text-primary);font:inherit;font-size:10px;resize:vertical}
    .incoming-file{display:flex;justify-content:space-between;gap:8px;padding:8px 10px;margin-top:6px;border-radius:8px;background:var(--bg-canvas);font-size:10px}
    .incoming-separator{display:flex;align-items:center;gap:10px;margin:18px 0 10px;color:var(--text-muted);font-size:10px;font-weight:850;text-transform:uppercase;letter-spacing:.05em}
    .incoming-separator:before,.incoming-separator:after{content:"";height:1px;flex:1;background:var(--border)}
    .incoming-section-title{margin:0 0 9px;font-size:12px;font-weight:850}
    .incoming-empty{padding:34px 18px;border:1px dashed var(--border);border-radius:14px;text-align:center;color:var(--text-secondary);font-size:11px;line-height:1.8}
    @media(max-width:560px){.incoming-top{display:block}.incoming-status{margin-top:8px}.incoming-card{padding:13px}}
</style>
@endpush

@section('content')
<div class="incoming-wrap" data-persistent-tab-root>
    <header class="incoming-heading">
        <h1>Komisi Masuk</h1>
        <p>Terima permintaan, kerjakan berdasarkan slot FIFO, kirim sample, lalu hasil final.</p>
    </header>

    @if(session('success'))<div class="incoming-alert">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="incoming-alert">{{ $errors->first() }}</div>@endif

    <div class="incoming-slot">Slot pengerjaan: <strong>{{ $slotUsage }} / {{ $maxSlots }}</strong> sedang digunakan. Pending dan Accepted yang menunggu giliran tidak menggunakan slot.</div>

    <nav class="incoming-tabs creativo-sticky-tabs" data-persistent-tab-group="incoming-commissions" role="tablist" aria-label="Status komisi">
        <button type="button" class="incoming-tab {{ $tab === 'pending' ? 'active' : '' }}" data-persistent-tab="pending" id="incoming-tab-pending" aria-controls="incoming-panel-pending" aria-selected="{{ $tab === 'pending' ? 'true' : 'false' }}" role="tab">Pending</button>
        <button type="button" class="incoming-tab {{ $tab === 'ongoing' ? 'active' : '' }}" data-persistent-tab="ongoing" id="incoming-tab-ongoing" aria-controls="incoming-panel-ongoing" aria-selected="{{ $tab === 'ongoing' ? 'true' : 'false' }}" role="tab">Ongoing</button>
        <button type="button" class="incoming-tab {{ $tab === 'completed' ? 'active' : '' }}" data-persistent-tab="completed" id="incoming-tab-completed" aria-controls="incoming-panel-completed" aria-selected="{{ $tab === 'completed' ? 'true' : 'false' }}" role="tab">Completed</button>
        <span class="persistent-tab-indicator" data-persistent-indicator aria-hidden="true"></span>
    </nav>

    <div class="persistent-tab-viewport" data-persistent-viewport>
        <div class="persistent-tab-track" data-persistent-track style="transform:translate3d(-{{ ['pending'=>0,'ongoing'=>100,'completed'=>200][$tab] ?? 0 }}%,0,0)">
    <section class="persistent-tab-panel" data-persistent-panel="pending" id="incoming-panel-pending" aria-labelledby="incoming-tab-pending" role="tabpanel" aria-hidden="{{ $tab === 'pending' ? 'false' : 'true' }}" @if($tab !== 'pending') inert @endif>
        <div class="incoming-list">
            @forelse($pendingRequests as $commissionRequest)
                <article class="incoming-card">
                    <div class="incoming-top">
                        <div>
                            <div class="incoming-client">{{ $commissionRequest->client?->name ?? 'Klien tidak tersedia' }}</div>
                            <div class="incoming-meta">Dikirim {{ $commissionRequest->created_at->format('d M Y · H:i') }} · #{{ $commissionRequest->id }}</div>
                        </div>
                        <span class="incoming-status pending">Menunggu keputusanmu</span>
                    </div>
                    <h2 class="incoming-package">{{ $commissionRequest->package_title }}</h2>
                    <div class="incoming-price">
                        Total Rp{{ number_format($commissionRequest->total_price_idr, 0, ',', '.') }}
                        · Estimasi {{ $commissionRequest->estimated_days }} hari
                        · {{ $commissionRequest->max_revisions }} revisi
                        · Pembayaran {{ $commissionRequest->payment_status === 'paid_held' ? 'sudah diterima (simulasi tertahan)' : 'belum selesai' }}
                    </div>
                    <div class="incoming-brief">{{ $commissionRequest->brief }}</div>
                    @if($commissionRequest->terms_snapshot)
                        <details style="margin-top:9px;color:var(--text-muted);font-size:10px">
                            <summary>Ketentuan yang disetujui klien</summary>
                            <p style="white-space:pre-line;line-height:1.7">{{ $commissionRequest->terms_snapshot }}</p>
                        </details>
                    @endif
                    <div class="incoming-brief">
                        <strong>Ketentuan publikasi:</strong> {{ $commissionRequest->portfolio_blocked ? 'Tidak boleh dipublikasikan' : 'Boleh dipertimbangkan sebagai portofolio' }}.
                        Aset klien: {{ $commissionRequest->client_assets_declared ? 'Ya' : 'Tidak' }} · Lisensi: {{ $commissionRequest->license_purchased ? 'Dibeli' : 'Tidak dibeli' }}.
                    </div>
                    <form method="POST" action="{{ route('freelancer.commissions.status', $commissionRequest) }}">
                        @csrf @method('PATCH')
                        <textarea class="incoming-field" name="freelancer_response" maxlength="2000" placeholder="Catatan untuk klien (opsional)..."></textarea>
                        <div class="incoming-actions">
                            @if($commissionRequest->payment_status === 'paid_held')
                                <button class="incoming-button primary" type="submit" name="status" value="accepted">Terima Permintaan</button>
                            @else
                                <span class="incoming-meta">Klien harus menyelesaikan pembayaran dummy sebelum kamu dapat menerima.</span>
                            @endif
                            <button class="incoming-button danger" type="submit" name="status" value="declined" onclick="return confirm('Tolak permintaan ini?')">Tolak</button>
                        </div>
                    </form>
                </article>
            @empty
                <div class="incoming-empty">Tidak ada permintaan Pending.</div>
            @endforelse
        </div>
    </section>
<section class="persistent-tab-panel" data-persistent-panel="ongoing" id="incoming-panel-ongoing" aria-labelledby="incoming-tab-ongoing" role="tabpanel" aria-hidden="{{ $tab === 'ongoing' ? 'false' : 'true' }}" @if($tab !== 'ongoing') inert @endif>
        <h2 class="incoming-section-title">Work in Progress</h2>
        <div class="incoming-list">
            @forelse($workingRequests as $commissionRequest)
                <article class="incoming-card">
                    <div class="incoming-top">
                        <div>
                            <div class="incoming-client">{{ $commissionRequest->client?->name ?? 'Klien' }}</div>
                            <div class="incoming-meta">Mulai {{ $commissionRequest->work_started_at?->format('d M Y · H:i') ?? '—' }} · #{{ $commissionRequest->id }}</div>
                        </div>
                        <span class="incoming-status work_in_progress">
                            {{ [
                                'work_in_progress' => 'Sedang dikerjakan',
                                'sample_submitted' => 'Sample menunggu klien',
                                'revision_requested' => 'Revisi diminta',
                                'awaiting_final' => 'Wajib mengirim hasil final',
                                'final_submitted' => 'Final menunggu klien',
                                'cancellation_requested' => 'Pembatalan diminta',
                            ][$commissionRequest->status] ?? $commissionRequest->status }}
                        </span>
                    </div>
                    <h2 class="incoming-package">{{ $commissionRequest->package_title }}</h2>
                    <div class="incoming-price">
                        Rp{{ number_format($commissionRequest->total_price_idr, 0, ',', '.') }}
                        · Revisi {{ $commissionRequest->revision_count }}/{{ $commissionRequest->max_revisions }}
                        · Fee 10% Rp{{ number_format($commissionRequest->platform_fee_idr, 0, ',', '.') }}
                    </div>
                    <div class="incoming-brief">{{ $commissionRequest->brief }}</div>

                    @if($commissionRequest->submissions->isNotEmpty())
                        <div style="margin-top:10px">
                            @foreach($commissionRequest->submissions as $submission)
                                <div class="incoming-file">
                                    <span>{{ strtoupper($submission->type) }} v{{ $submission->version }} · {{ $submission->original_filename }} · {{ $submission->review_status }}</span>
                                    <a href="{{ route('orders.submissions.download', [$commissionRequest, $submission]) }}">Unduh</a>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if(in_array($commissionRequest->status, ['work_in_progress', 'revision_requested'], true))
                        <form method="POST" action="{{ route('freelancer.commissions.sample.store', $commissionRequest) }}" enctype="multipart/form-data">
                            @csrf
                            <textarea class="incoming-field" name="note" maxlength="5000" placeholder="Catatan untuk sample (opsional)..."></textarea>
                            <input class="incoming-field" style="min-height:auto" type="file" name="file" required accept="image/*,video/*,audio/*,.pdf,.txt,.zip,.psd,.ai,.blend">
                            <div class="incoming-actions">
                                <button class="incoming-button primary" type="submit">Kirim Sample / Revisi</button>
                            </div>
                        </form>
                    @elseif($commissionRequest->status === 'awaiting_final')
                        <div class="incoming-brief">Klien sudah menerima sample. Kamu wajib mengirim file hasil final, bukan sample.</div>
                        <form method="POST" action="{{ route('freelancer.commissions.final.store', $commissionRequest) }}" enctype="multipart/form-data">
                            @csrf
                            <textarea class="incoming-field" name="note" maxlength="5000" placeholder="Catatan pengiriman hasil final (opsional)..."></textarea>
                            <input class="incoming-field" style="min-height:auto" type="file" name="file" required accept="image/*,video/*,audio/*,.pdf,.txt,.zip,.psd,.ai,.blend">
                            <div class="incoming-actions">
                                <button class="incoming-button primary" type="submit">Kirim Hasil Final</button>
                            </div>
                        </form>
                    @elseif($commissionRequest->status === 'cancellation_requested')
                        <div class="incoming-brief">Alasan klien: {{ $commissionRequest->cancellation_reason }}</div>
                        <form method="POST" action="{{ route('freelancer.commissions.cancellation.decision', $commissionRequest) }}" class="incoming-actions">
                            @csrf @method('PATCH')
                            <button class="incoming-button danger" type="submit" name="decision" value="approve">Setujui Pembatalan</button>
                            <button class="incoming-button primary" type="submit" name="decision" value="reject">Tolak Pembatalan</button>
                        </form>
                    @endif
                </article>
            @empty
                <div class="incoming-empty">Belum ada komisi yang sedang dikerjakan.</div>
            @endforelse
        </div>

        <div class="incoming-separator">Accepted · Menunggu Slot FIFO</div>
        <div class="incoming-list">
            @forelse($queuedRequests as $commissionRequest)
                <article class="incoming-card">
                    <div class="incoming-top">
                        <div>
                            <div class="incoming-client">{{ $commissionRequest->client?->name ?? 'Klien' }}</div>
                            <div class="incoming-meta">Diterima {{ $commissionRequest->accepted_at?->format('d M Y · H:i') ?? '—' }} · #{{ $commissionRequest->id }}</div>
                        </div>
                        <span class="incoming-status pending">{{ $commissionRequest->status === 'cancellation_requested' ? 'Pembatalan diminta' : 'Menunggu slot' }}</span>
                    </div>
                    <h2 class="incoming-package">{{ $commissionRequest->package_title }}</h2>
                    <div class="incoming-price">Pesanan akan otomatis masuk Work in Progress saat slot tersedia.</div>
                    <div class="incoming-brief">{{ $commissionRequest->brief }}</div>
                    @if($commissionRequest->status === 'cancellation_requested')
                        <div class="incoming-brief">Alasan klien: {{ $commissionRequest->cancellation_reason }}</div>
                        <form method="POST" action="{{ route('freelancer.commissions.cancellation.decision', $commissionRequest) }}" class="incoming-actions">
                            @csrf @method('PATCH')
                            <button class="incoming-button danger" type="submit" name="decision" value="approve">Setujui Pembatalan</button>
                            <button class="incoming-button primary" type="submit" name="decision" value="reject">Tolak Pembatalan</button>
                        </form>
                    @endif
                </article>
            @empty
                <div class="incoming-empty">Tidak ada antrean Accepted yang menunggu slot.</div>
            @endforelse
        </div>
    </section>
<section class="persistent-tab-panel" data-persistent-panel="completed" id="incoming-panel-completed" aria-labelledby="incoming-tab-completed" role="tabpanel" aria-hidden="{{ $tab === 'completed' ? 'false' : 'true' }}" @if($tab !== 'completed') inert @endif>
        <h2 class="incoming-section-title">Completed</h2>
        <div class="incoming-list">
            @forelse($completedRequests as $commissionRequest)
                <article class="incoming-card">
                    <div class="incoming-top">
                        <div>
                            <div class="incoming-client">{{ $commissionRequest->client?->name ?? 'Klien' }}</div>
                            <div class="incoming-meta">Selesai {{ $commissionRequest->completed_at?->format('d M Y · H:i') ?? '—' }} · #{{ $commissionRequest->id }}</div>
                        </div>
                        <span class="incoming-status completed">Selesai</span>
                    </div>
                    <h2 class="incoming-package">{{ $commissionRequest->package_title }}</h2>
                    <div class="incoming-price">
                        Nilai order Rp{{ number_format($commissionRequest->total_price_idr, 0, ',', '.') }}
                        · Fee Creativo 10% Rp{{ number_format($commissionRequest->platform_fee_idr, 0, ',', '.') }}
                        · Pendapatan bersih Rp{{ number_format($commissionRequest->freelancer_net_idr, 0, ',', '.') }}
                    </div>
                    @if($commissionRequest->portfolio_blocked)
                        <div class="incoming-brief">Portofolio dibatasi sesuai kesepakatan awal.</div>
                    @elseif($commissionRequest->portfolio_item_id)
                        <div class="incoming-brief">Sudah disalin ke portofolio sebagai privat untuk ditinjau.</div>
                    @else
                        <form method="POST" action="{{ route('freelancer.commissions.portfolio.release', $commissionRequest) }}" class="incoming-actions">
                            @csrf
                            <button class="incoming-button primary" type="submit">Release as Portfolio</button>
                        </form>
                        <div class="incoming-meta">File akan disalin sebagai item privat; file final pada pesanan tetap disimpan.</div>
                    @endif
                </article>
            @empty
                <div class="incoming-empty">Belum ada komisi yang selesai.</div>
            @endforelse
        </div>

        @if($closedRequests->isNotEmpty())
            <div class="incoming-separator">Riwayat Ditutup</div>
            <div class="incoming-list">
                @foreach($closedRequests as $commissionRequest)
                    <article class="incoming-card">
                        <div class="incoming-top">
                            <strong class="incoming-client">{{ $commissionRequest->client?->name ?? 'Klien' }}</strong>
                            <span class="incoming-status {{ $commissionRequest->status }}">{{ ucfirst($commissionRequest->status) }}</span>
                        </div>
                        <h2 class="incoming-package">{{ $commissionRequest->package_title }}</h2>
                        <div class="incoming-meta">Komisi #{{ $commissionRequest->id }} · Pembayaran: {{ $commissionRequest->payment_status }}</div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('partials.persistent-horizontal-tabs')
@endpush

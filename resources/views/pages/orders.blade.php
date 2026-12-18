@extends('layouts.app')

@section('title', 'Pesanan Saya')
@section('page-title', 'Pesanan Saya')

@push('styles')
<style>
    .orders-wrap{width:100%;max-width:1000px;margin:0 auto}
    .orders-heading{margin-bottom:17px}.orders-heading h1{margin:0;font-size:22px;font-weight:850}.orders-heading p{margin:6px 0 0;color:var(--text-secondary);font-size:11px}
    .orders-alert{padding:11px 13px;margin-bottom:14px;border:1px solid var(--border);border-radius:10px;background:var(--bg-raised);font-size:11px;color:var(--text-secondary)}
.orders-tabs{position:sticky;top:66px;z-index:19;display:flex;align-items:stretch;gap:19px;overflow-x:auto;overflow-y:hidden;margin:0 12px 16px;padding:0;border-bottom:1px solid var(--border);background:var(--bg-canvas);scrollbar-width:none;overscroll-behavior-x:contain}
    .orders-tabs::-webkit-scrollbar{display:none}
    .persistent-tab-indicator{position:absolute;left:0;bottom:0;width:0;height:3px;border-radius:5px;background:var(--primary);transform:translate3d(0,0,0);transition:transform .46s cubic-bezier(.22,.68,0,1),width .46s cubic-bezier(.22,.68,0,1);pointer-events:none;will-change:transform,width}
    .persistent-tab-viewport{width:100%;height:auto;overflow:hidden;position:relative;touch-action:pan-y pinch-zoom;overscroll-behavior-x:contain;transition:height .32s cubic-bezier(.22,.68,0,1)}
    .persistent-tab-track{display:flex;align-items:flex-start;width:100%;transform:translate3d(0,0,0);transition:transform .48s cubic-bezier(.22,.68,0,1);will-change:transform}
    .persistent-tab-panel{flex:0 0 100%;min-width:0;align-self:stretch}
    .persistent-tab-panel[aria-hidden="true"]{pointer-events:none}
    @media(max-width:700px){.orders-tabs{top:57px}}
    @media(prefers-reduced-motion:reduce){.persistent-tab-indicator,.persistent-tab-track,.orders-tab{transition:none!important}}
    .orders-tab{min-height:47px;display:inline-flex;align-items:center;align-self:stretch;flex:0 0 auto;position:relative;padding:0 2px;border:0;border-radius:0;background:transparent;color:var(--text-muted);font:inherit;font-size:12px;font-weight:750;white-space:nowrap;cursor:pointer;transition:color .18s ease}
    .orders-tab:hover{color:var(--text-primary)}
    .orders-tab.active{color:var(--text-primary)}
    
    .orders-tab:focus-visible{outline:2px solid var(--primary);outline-offset:-2px;border-radius:4px}
    .orders-list{display:grid;gap:11px}
    .orders-card{padding:16px;border:1px solid var(--border);border-radius:14px;background:var(--bg-surface)}
    .orders-top{display:flex;align-items:flex-start;justify-content:space-between;gap:13px}
    .orders-person{font-size:12px;font-weight:850}.orders-meta{margin-top:4px;color:var(--text-muted);font-size:10px}
    .orders-status{display:inline-flex;align-items:center;min-height:24px;padding:0 9px;border-radius:20px;background:var(--bg-raised);color:var(--text-secondary);font-size:9px;font-weight:850;white-space:nowrap}
    .orders-status.pending{background:rgba(240,178,50,.12);color:#e9bd59}.orders-status.work_in_progress,.orders-status.completed{background:rgba(38,150,91,.13);color:#65d99a}.orders-status.cancelled,.orders-status.declined{background:rgba(242,63,66,.1);color:#ff8588}
    .orders-package{margin:12px 0 0;font-size:13px;font-weight:850}.orders-price{margin-top:4px;color:var(--text-secondary);font-size:10px}
    .orders-brief{padding:10px 11px;margin-top:10px;border-radius:9px;background:var(--bg-canvas);color:var(--text-secondary);font-size:10px;line-height:1.7;white-space:pre-line;overflow-wrap:anywhere}
    .orders-actions{display:flex;align-items:center;gap:7px;flex-wrap:wrap;margin-top:11px}
    .orders-button{min-height:33px;display:inline-flex;align-items:center;justify-content:center;padding:0 10px;border:1px solid var(--border);border-radius:8px;background:var(--bg-raised);color:var(--text-primary);font-size:10px;font-weight:800;cursor:pointer;text-decoration:none}
    .orders-button.primary{border-color:var(--primary);background:var(--primary);color:#fff}.orders-button.danger{border-color:rgba(242,63,66,.3);color:#ff8588;background:rgba(242,63,66,.07)}
    .orders-field{width:100%;min-height:58px;margin-top:8px;padding:9px;border:1px solid var(--border);border-radius:9px;background:var(--bg-canvas);color:var(--text-primary);font:inherit;font-size:10px;resize:vertical}
    .orders-submissions{display:grid;gap:6px;margin-top:10px}.orders-file{display:flex;justify-content:space-between;gap:8px;padding:8px 10px;border-radius:8px;background:var(--bg-canvas);font-size:10px}
    .orders-separator{display:flex;align-items:center;gap:10px;margin:18px 0 10px;color:var(--text-muted);font-size:10px;font-weight:850;text-transform:uppercase;letter-spacing:.05em}
    .orders-separator:before,.orders-separator:after{content:"";height:1px;flex:1;background:var(--border)}
    .orders-section-title{margin:0 0 9px;font-size:12px;font-weight:850}
    .orders-empty{padding:34px 18px;border:1px dashed var(--border);border-radius:14px;text-align:center;color:var(--text-secondary);font-size:11px;line-height:1.8}
    @media(max-width:560px){.orders-top{display:block}.orders-status{margin-top:8px}.orders-card{padding:13px}}
</style>
@endpush

@section('content')
<div class="orders-wrap" data-persistent-tab-root>
    <header class="orders-heading">
        <h1>Pesanan Saya</h1>
        <p>Kelola komisi yang kamu pesan, review sample, dan terima hasil final.</p>
    </header>

    @if(session('success'))<div class="orders-alert">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="orders-alert">{{ $errors->first() }}</div>@endif

    <nav class="orders-tabs creativo-sticky-tabs" data-persistent-tab-group="orders" role="tablist" aria-label="Status pesanan">
        <button type="button" class="orders-tab {{ $tab === 'pending' ? 'active' : '' }}" data-persistent-tab="pending" id="orders-tab-pending" aria-controls="orders-panel-pending" aria-selected="{{ $tab === 'pending' ? 'true' : 'false' }}" role="tab">Pending</button>
        <button type="button" class="orders-tab {{ $tab === 'ongoing' ? 'active' : '' }}" data-persistent-tab="ongoing" id="orders-tab-ongoing" aria-controls="orders-panel-ongoing" aria-selected="{{ $tab === 'ongoing' ? 'true' : 'false' }}" role="tab">Ongoing</button>
        <button type="button" class="orders-tab {{ $tab === 'completed' ? 'active' : '' }}" data-persistent-tab="completed" id="orders-tab-completed" aria-controls="orders-panel-completed" aria-selected="{{ $tab === 'completed' ? 'true' : 'false' }}" role="tab">Completed</button>
        <span class="persistent-tab-indicator" data-persistent-indicator aria-hidden="true"></span>
    </nav>

    <div class="persistent-tab-viewport" data-persistent-viewport>
        <div class="persistent-tab-track" data-persistent-track style="transform:translate3d(-{{ ['pending'=>0,'ongoing'=>100,'completed'=>200][$tab] ?? 0 }}%,0,0)">
    <section class="persistent-tab-panel" data-persistent-panel="pending" id="orders-panel-pending" aria-labelledby="orders-tab-pending" role="tabpanel" aria-hidden="{{ $tab === 'pending' ? 'false' : 'true' }}" @if($tab !== 'pending') inert @endif>
        <div class="orders-list">
            @forelse($pendingRequests as $commissionRequest)
                @php
                    $freelancer = $commissionRequest->freelancerProfile?->user;
                    $cancelAllowed = in_array($commissionRequest->cancellation_policy_snapshot, ['before_accepted', 'after_accepted', 'work_in_progress'], true);
                @endphp
                <article class="orders-card">
                    <div class="orders-top">
                        <div>
                            <div class="orders-person">{{ $freelancer?->name ?? 'Freelancer tidak tersedia' }}</div>
                            <div class="orders-meta">Dikirim {{ $commissionRequest->created_at->format('d M Y · H:i') }} · #{{ $commissionRequest->id }}</div>
                        </div>
                        <span class="orders-status pending">Menunggu respons freelancer</span>
                    </div>
                    <h2 class="orders-package">{{ $commissionRequest->package_title }}</h2>
                    <div class="orders-price">
                        Total Rp{{ number_format($commissionRequest->total_price_idr, 0, ',', '.') }}
                        · {{ $commissionRequest->estimated_days }} hari · {{ $commissionRequest->max_revisions }} revisi
                        · Pembayaran: {{ $commissionRequest->payment_status === 'paid_held' ? 'Sudah dibayar (tertahan)' : 'Menunggu pembayaran' }}
                    </div>
                    <div class="orders-brief">{{ $commissionRequest->brief }}</div>
                    @if($commissionRequest->freelancer_response)
                        <div class="orders-brief"><strong>Respons freelancer:</strong><br>{{ $commissionRequest->freelancer_response }}</div>
                    @endif
                    <div class="orders-actions">
                        @if($commissionRequest->payment_status === 'pending')
                            <a class="orders-button primary" href="{{ route('payments.show', $commissionRequest) }}">Lanjutkan Pembayaran</a>
                        @endif
                        @if($cancelAllowed)
                            <form method="POST" action="{{ route('orders.cancel', $commissionRequest) }}" onsubmit="return confirm('Batalkan permintaan ini?')">
                                @csrf @method('PATCH')
                                <button class="orders-button danger" type="submit">Batalkan Permintaan</button>
                            </form>
                        @endif
                        @if($freelancer)
                            <a class="orders-button" href="{{ route('chat.open-freelancer', ['freelancer' => $commissionRequest->freelancer_id]) }}">Buka Chat</a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="orders-empty"><strong>Tidak ada pesanan Pending.</strong><br>Permintaan yang menunggu respons freelancer akan muncul di sini.</div>
            @endforelse
        </div>
    </section>
<section class="persistent-tab-panel" data-persistent-panel="ongoing" id="orders-panel-ongoing" aria-labelledby="orders-tab-ongoing" role="tabpanel" aria-hidden="{{ $tab === 'ongoing' ? 'false' : 'true' }}" @if($tab !== 'ongoing') inert @endif>
        <h2 class="orders-section-title">Work in Progress</h2>
        <div class="orders-list">
            @forelse($workingRequests as $commissionRequest)
                @php $freelancer = $commissionRequest->freelancerProfile?->user; @endphp
                <article class="orders-card">
                    <div class="orders-top">
                        <div>
                            <div class="orders-person">{{ $freelancer?->name ?? 'Freelancer' }}</div>
                            <div class="orders-meta">Mulai {{ $commissionRequest->work_started_at?->format('d M Y · H:i') ?? '—' }} · Pesanan #{{ $commissionRequest->id }}</div>
                        </div>
                        <span class="orders-status work_in_progress">
                            {{ [
                                'work_in_progress' => 'Sedang dikerjakan',
                                'sample_submitted' => 'Sample menunggu review',
                                'revision_requested' => 'Revisi dikerjakan',
                                'awaiting_final' => 'Menunggu hasil final',
                                'final_submitted' => 'Final menunggu persetujuan',
                                'cancellation_requested' => 'Pembatalan diminta',
                            ][$commissionRequest->status] ?? $commissionRequest->status }}
                        </span>
                    </div>
                    <h2 class="orders-package">{{ $commissionRequest->package_title }}</h2>
                    <div class="orders-price">Rp{{ number_format($commissionRequest->total_price_idr, 0, ',', '.') }} · Revisi {{ $commissionRequest->revision_count }}/{{ $commissionRequest->max_revisions }} · Pembayaran tertahan di database demo</div>
                    <div class="orders-brief">{{ $commissionRequest->brief }}</div>

                    @if($commissionRequest->cancellation_reason)
                        <div class="orders-brief"><strong>Permintaan pembatalan:</strong><br>{{ $commissionRequest->cancellation_reason }}</div>
                    @endif

                    @if($commissionRequest->submissions->isNotEmpty())
                        <div class="orders-submissions">
                            @foreach($commissionRequest->submissions as $submission)
                                <div class="orders-file">
                                    <span>{{ strtoupper($submission->type) }} v{{ $submission->version }} · {{ $submission->original_filename }}</span>
                                    <a href="{{ route('orders.submissions.download', [$commissionRequest, $submission]) }}">Unduh</a>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($commissionRequest->status === 'sample_submitted')
                        @php $latestSample = $commissionRequest->submissions->where('type', 'sample')->sortByDesc('version')->first(); @endphp
                        <div class="orders-brief">Sample terbaru: {{ $latestSample?->original_filename ?? 'Terkirim' }}. Periksa file sebelum memberi keputusan.</div>
                        <form method="POST" action="{{ route('orders.sample.review', $commissionRequest) }}">
                            @csrf @method('PATCH')
                            <textarea class="orders-field" name="review_note" maxlength="5000" placeholder="Catatan review atau arahan revisi (opsional)..."></textarea>
                            <div class="orders-actions">
                                <button class="orders-button primary" name="decision" value="accept" type="submit">Terima Sample</button>
                                @if($commissionRequest->revision_count < $commissionRequest->max_revisions)
                                    <button class="orders-button" name="decision" value="revision" type="submit">Minta Revisi</button>
                                @endif
                            </div>
                        </form>
                    @elseif($commissionRequest->status === 'final_submitted')
                        <div class="orders-brief">Freelancer sudah mengirim hasil final. Setelah kamu menerimanya, pesanan otomatis selesai dan pendapatan simulasi dilepas.</div>
                        <form method="POST" action="{{ route('orders.final.accept', $commissionRequest) }}" onsubmit="return confirm('Terima hasil final dan selesaikan pesanan?')">
                            @csrf @method('PATCH')
                            <button class="orders-button primary" type="submit">Terima Hasil Final</button>
                        </form>
                    @elseif($commissionRequest->status === 'cancellation_requested')
                        <div class="orders-brief">Permintaan pembatalan sedang menunggu keputusan freelancer.</div>
                    @endif

                    @if($freelancer)
                        <div class="orders-actions">
                            <a class="orders-button" href="{{ route('chat.open-freelancer', ['freelancer' => $commissionRequest->freelancer_id]) }}">Buka Chat</a>
                            @if($commissionRequest->cancellation_policy_snapshot === 'work_in_progress' && $commissionRequest->status !== 'cancellation_requested')
                                <form method="POST" action="{{ route('orders.cancel', $commissionRequest) }}" onsubmit="return confirm('Ajukan pembatalan? Freelancer harus menyetujuinya.')">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="reason" value="Klien meminta pembatalan saat pengerjaan berlangsung.">
                                    <button class="orders-button danger" type="submit">Minta Pembatalan</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </article>
            @empty
                <div class="orders-empty">Belum ada komisi yang sedang dikerjakan.</div>
            @endforelse
        </div>

        <div class="orders-separator">Accepted · Menunggu Slot</div>
        <div class="orders-list">
            @forelse($queuedRequests as $commissionRequest)
                <article class="orders-card">
                    <div class="orders-top">
                        <div>
                            <div class="orders-person">{{ $commissionRequest->freelancerProfile?->user?->name ?? 'Freelancer' }}</div>
                            <div class="orders-meta">Diterima {{ $commissionRequest->accepted_at?->format('d M Y · H:i') ?? '—' }} · #{{ $commissionRequest->id }}</div>
                        </div>
                        <span class="orders-status pending">{{ $commissionRequest->status === 'cancellation_requested' ? 'Pembatalan menunggu persetujuan' : 'Menunggu slot FIFO' }}</span>
                    </div>
                    <h2 class="orders-package">{{ $commissionRequest->package_title }}</h2>
                    <div class="orders-price">Antrean menggunakan waktu saat freelancer menerima pesanan.</div>
                    <div class="orders-brief">{{ $commissionRequest->brief }}</div>
                    @if($commissionRequest->status !== 'cancellation_requested' && in_array($commissionRequest->cancellation_policy_snapshot, ['after_accepted', 'work_in_progress'], true))
                        <form method="POST" action="{{ route('orders.cancel', $commissionRequest) }}" class="orders-actions">
                            @csrf @method('PATCH')
                            <input type="hidden" name="reason" value="Klien meminta pembatalan sebelum pekerjaan dimulai.">
                            <button class="orders-button danger" type="submit">Minta Pembatalan</button>
                        </form>
                    @endif
                </article>
            @empty
                <div class="orders-empty">Tidak ada pesanan yang menunggu slot.</div>
            @endforelse
        </div>
    </section>
<section class="persistent-tab-panel" data-persistent-panel="completed" id="orders-panel-completed" aria-labelledby="orders-tab-completed" role="tabpanel" aria-hidden="{{ $tab === 'completed' ? 'false' : 'true' }}" @if($tab !== 'completed') inert @endif>
        <h2 class="orders-section-title">Selesai</h2>
        <div class="orders-list">
            @forelse($completedRequests as $commissionRequest)
                <article class="orders-card">
                    <div class="orders-top">
                        <div>
                            <div class="orders-person">{{ $commissionRequest->freelancerProfile?->user?->name ?? 'Freelancer' }}</div>
                            <div class="orders-meta">Selesai {{ $commissionRequest->completed_at?->format('d M Y · H:i') ?? '—' }} · #{{ $commissionRequest->id }}</div>
                        </div>
                        <span class="orders-status completed">Completed</span>
                    </div>
                    <h2 class="orders-package">{{ $commissionRequest->package_title }}</h2>
                    <div class="orders-price">Total Rp{{ number_format($commissionRequest->total_price_idr, 0, ',', '.') }} · Fee Creativo 10% Rp{{ number_format($commissionRequest->platform_fee_idr, 0, ',', '.') }}</div>
                    @if($commissionRequest->submissions->where('type', 'final')->isNotEmpty())
                        @php $final = $commissionRequest->submissions->where('type', 'final')->sortByDesc('version')->first(); @endphp
                        <div class="orders-actions">
                            <a class="orders-button" href="{{ route('orders.submissions.download', [$commissionRequest, $final]) }}">Unduh Hasil Final</a>
                        </div>
                    @endif
                </article>
            @empty
                <div class="orders-empty">Belum ada komisi yang selesai.</div>
            @endforelse
        </div>

        @if($closedRequests->isNotEmpty())
            <div class="orders-separator">Riwayat Ditutup</div>
            <div class="orders-list">
                @foreach($closedRequests as $commissionRequest)
                    <article class="orders-card">
                        <div class="orders-top">
                            <strong class="orders-person">{{ $commissionRequest->freelancerProfile?->user?->name ?? 'Freelancer' }}</strong>
                            <span class="orders-status {{ $commissionRequest->status }}">{{ ucfirst($commissionRequest->status) }}</span>
                        </div>
                        <h2 class="orders-package">{{ $commissionRequest->package_title }}</h2>
                        <div class="orders-meta">Komisi #{{ $commissionRequest->id }} · Pembayaran: {{ $commissionRequest->payment_status }}</div>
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

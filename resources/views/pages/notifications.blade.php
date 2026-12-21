@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')

@push('styles')
<style>
    .notif-wrap{width:100%;max-width:760px;margin:0 auto}
    .notif-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:12px;margin-bottom:16px}
    .notif-heading h1{margin:0;font-size:22px;font-weight:850}.notif-heading p{margin:6px 0 0;color:var(--text-secondary);font-size:11px}
    .notif-button{min-height:34px;display:inline-flex;align-items:center;padding:0 12px;border:1px solid var(--border);border-radius:8px;background:var(--bg-raised);color:var(--text-primary);font:inherit;font-size:10px;font-weight:850;cursor:pointer;white-space:nowrap}
    .notif-list{display:grid;gap:8px}
    .notif-item{display:block;position:relative;padding:13px 14px 13px 30px;border:1px solid var(--border);border-radius:12px;background:var(--bg-surface);color:inherit;text-decoration:none}
    .notif-item:hover{background:var(--bg-raised)}
    .notif-item.unread:before{content:"";position:absolute;left:13px;top:18px;width:8px;height:8px;border-radius:50%;background:var(--primary)}
    .notif-title{font-size:12px;font-weight:850}.notif-item:not(.unread) .notif-title{font-weight:700;color:var(--text-secondary)}
    .notif-body{margin-top:4px;color:var(--text-secondary);font-size:11px;line-height:1.6;overflow-wrap:anywhere}
    .notif-time{margin-top:6px;color:var(--text-muted);font-size:9px}
    .notif-empty{padding:35px;text-align:center;border:1px dashed var(--border);border-radius:14px;color:var(--text-secondary);font-size:11px}
    @media(max-width:480px){.notif-heading{align-items:flex-start;flex-direction:column}}
</style>
@endpush

@section('content')
<div class="notif-wrap">
    <header class="notif-heading">
        <div>
            <h1>Notifikasi</h1>
            <p>Aktivitas komisi, pembayaran, dan wallet akunmu.</p>
        </div>

        @if($unread > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button class="notif-button" type="submit">Tandai semua dibaca ({{ $unread }})</button>
            </form>
        @endif
    </header>

    <div class="notif-list">
        @forelse($notifications as $notification)
            <a
                href="{{ route('notifications.open', $notification->id) }}"
                class="notif-item {{ $notification->read_at ? '' : 'unread' }}"
            >
                <div class="notif-title">{{ $notification->data['title'] ?? 'Notifikasi' }}</div>
                <div class="notif-body">{{ $notification->data['body'] ?? '' }}</div>
                <div class="notif-time">{{ $notification->created_at->format('d M Y · H:i') }}</div>
            </a>
        @empty
            <div class="notif-empty">Belum ada notifikasi.</div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div style="margin-top:16px">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection

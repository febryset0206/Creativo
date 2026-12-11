@extends('layouts.app')

@section('title', 'Beranda')
@section('page-title', 'Beranda')

@push('styles')
<style>
    .social-home { width:100%; max-width:980px; margin:0 auto; }
    .social-home-layout { display:grid; grid-template-columns:minmax(0,700px) 235px; gap:22px; align-items:start; justify-content:center; }
    .social-home-main { min-width:0; }
    .social-story-rail { min-width:0; position:sticky; top:18px; }
    .social-home-tabs { display:flex; align-items:center; gap:24px; border-bottom:1px solid var(--border-subtle); margin:0 0 18px; }
    .social-home-tab { min-height:44px; padding:0 3px; color:var(--text-secondary); font-size:13px; font-weight:700; border-bottom:2px solid transparent; }
    .social-home-tab.active { color:var(--text-primary); border-color:var(--primary); }
    .social-story-shell { width:100%; margin:0; padding:13px 12px; border:1px solid var(--border-subtle); border-radius:18px; background:var(--bg-surface); }
    .social-story-track { display:flex; flex-direction:column; align-items:stretch; gap:8px; width:100%; min-width:0; }
    .social-story-scroll { max-height:calc(100dvh - 190px); overflow-x:hidden; overflow-y:auto; scrollbar-width:none; scroll-snap-type:y mandatory; overscroll-behavior:contain; }
    .social-story-scroll::-webkit-scrollbar { display:none; }
    .social-story-item { flex:0 0 auto; width:100%; display:flex; flex-direction:row; align-items:center; gap:12px; padding:5px 3px; scroll-snap-align:start; scroll-snap-stop:always; text-decoration:none; color:var(--text-primary); }
    .social-story-avatar-wrap { position:relative; width:54px; height:54px; flex:0 0 54px; }
    .social-story-ring { display:block; width:54px; height:54px; padding:3px; border-radius:50%; background:conic-gradient(#7856ff,#5865f2,#1d9bf0,#d66bb5,#7856ff); }
    .social-story-ring.seen { background:var(--border-strong); }
    .social-story-avatar { display:block; width:100%; height:100%; padding:2px; border-radius:50%; background:var(--bg-surface); object-fit:cover; }
    .social-story-fallback { display:flex; align-items:center; justify-content:center; width:100%; height:100%; border-radius:50%; color:#fff; background:var(--primary); font-weight:800; font-size:19px; }
    .social-story-plus { position:absolute; right:-2px; bottom:-1px; z-index:3; width:23px; height:23px; display:grid; place-items:center; border:2px solid var(--bg-surface); border-radius:50%; background:var(--primary); color:#fff; font-size:17px; line-height:1; font-weight:500; box-shadow:0 2px 7px #0005; }
    .social-story-name { min-width:0; flex:1; overflow:hidden; text-align:left; text-overflow:ellipsis; white-space:nowrap; color:var(--text-secondary); font-size:12px; line-height:1.3; }
    .social-post { overflow:hidden; margin:0 auto 20px; border:1px solid var(--border-subtle); border-radius:17px; background:var(--bg-surface); }
    .social-post-head { display:flex; align-items:center; gap:10px; padding:13px 15px; }
    .social-post-avatar { width:38px; height:38px; flex:0 0 38px; border-radius:50%; object-fit:cover; background:var(--bg-raised); }
    .social-post-media { display:flex; align-items:center; justify-content:center; width:100%; max-height:680px; overflow:hidden; background:#09090d; }
    .social-post-media img, .social-post-media video { display:block; width:100%; max-height:680px; object-fit:contain; }
    .social-post-audio { width:100%; padding:30px 20px; background:var(--bg-raised); }
    .social-post-actions { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 15px 4px; }
    .social-post-actions-left, .social-post-actions-right { display:flex; align-items:center; gap:18px; min-width:0; }
    .social-post-actions-right { margin-left:auto; }
    .social-post-action { appearance:none; display:inline-flex; align-items:center; justify-content:center; gap:6px; min-height:34px; padding:0; border:0; border-radius:7px; background:transparent; color:var(--text-secondary); font:inherit; font-size:12px; font-weight:700; text-decoration:none; cursor:pointer; transition:color .15s ease,opacity .15s ease; }
    .social-post-action:hover { color:var(--text-primary); }
    .social-post-action:focus-visible { outline:2px solid var(--primary); outline-offset:4px; }
    .social-post-action:disabled { opacity:.55; cursor:wait; }
    .social-post-action[aria-pressed="true"] { color:#f06b89; }
    .social-post-action.recommend[aria-pressed="true"] { color:#8b83ff; }
    .social-post-action.save[aria-pressed="true"] { color:#9b8cff; }
    .social-post-caption { padding:6px 15px 16px; color:var(--text-secondary); font-size:13px; line-height:1.65; overflow-wrap:anywhere; }
    .social-post-caption strong { color:var(--text-primary); }
    .social-post-category { display:inline-flex; align-items:center; gap:5px; margin-top:7px; color:var(--text-muted); font-size:11px; }
    .social-feed-empty { padding:48px 20px; border:1px dashed var(--border-strong); border-radius:16px; text-align:center; color:var(--text-secondary); background:var(--bg-surface); }
    @media (max-width: 1040px) {
        .social-home { max-width:790px; }
        .social-home-layout { grid-template-columns:minmax(0,1fr); gap:0; }
        .social-story-rail { position:static; order:-1; margin-bottom:15px; }
        .social-story-shell { border-radius:15px; padding:10px 12px 12px; }
        .social-story-scroll { max-height:none; overflow-x:auto; overflow-y:hidden; scroll-padding-inline:12px; scroll-snap-type:x mandatory; }
        .social-story-track { flex-direction:row; align-items:flex-start; justify-content:center; gap:15px; width:max-content; min-width:100%; }
        .social-story-item { flex:0 0 68px; width:68px; flex-direction:column; align-items:center; gap:7px; padding:0; }
        .social-story-avatar-wrap { width:62px; height:62px; flex-basis:62px; }
        .social-story-ring { width:62px; height:62px; }
        .social-story-name { width:100%; flex:none; text-align:center; font-size:10px; }
    }
    @media (max-width: 700px) {
        .social-home { max-width:100%; }
        .social-story-shell { border-left:0; border-right:0; border-radius:0; margin-bottom:0; padding:10px 12px 12px; }
        .social-post { border-left:0; border-right:0; border-radius:0; margin-bottom:13px; }
        .social-post-head { padding:11px 13px; }
        .social-post-actions { padding-left:13px; padding-right:13px; }
        .social-post-caption { padding-left:13px; padding-right:13px; }
    }
</style>
@endpush

@section('content')
<div class="social-home social-home-layout">
    <main class="social-home-main">
    <div class="social-home-tabs" role="tablist" aria-label="Feed beranda">
        <a href="{{ route('dashboard', ['tab' => 'recommended']) }}" class="social-home-tab {{ $tab === 'recommended' ? 'active' : '' }}" role="tab" aria-selected="{{ $tab === 'recommended' ? 'true' : 'false' }}">Untuk Kamu</a>
        <a href="{{ route('dashboard', ['tab' => 'following']) }}" class="social-home-tab {{ $tab === 'following' ? 'active' : '' }}" role="tab" aria-selected="{{ $tab === 'following' ? 'true' : 'false' }}">Mengikuti</a>
    </div>

    @if($tab === 'following' && !auth()->check())
        <div class="social-feed-empty">
            <h2 style="margin:0 0 8px;color:var(--text-primary);font-size:18px">Masuk untuk melihat feed Mengikuti</h2>
            <p style="margin:0 0 16px">Ikuti kreator untuk melihat karya terbaru mereka di sini.</p>
            <a class="primary-button" href="{{ route('login') }}">Masuk</a>
        </div>
    @elseif($posts->isEmpty())
        <div class="social-feed-empty">
            <h2 style="margin:0 0 8px;color:var(--text-primary);font-size:18px">Belum ada karya untuk ditampilkan</h2>
            <p style="margin:0">Coba kunjungi Jelajah untuk menemukan karya dan kreator baru.</p>
            <a class="primary-button" style="display:inline-flex;margin-top:16px" href="{{ route('explore') }}">Jelajahi karya</a>
        </div>
    @else
        @foreach($posts as $post)
            @php
                $creator = $post->freelancerProfile->user;
                $handle = $creator->handle;
                $profileUrl = $handle ? route('freelancer.public-profile', ['handle' => $handle]) : route('explore');
                $avatarPath = $creator->avatar_url;
                $avatarUrl = $avatarPath
                    ? (str_starts_with($avatarPath, 'http') ? $avatarPath : request()->getSchemeAndHttpHost().'/storage/'.ltrim($avatarPath, '/'))
                    : null;
                $mediaUrl = request()->getSchemeAndHttpHost().'/storage/'.ltrim($post->media_path, '/');
                $mediaKind = $post->media_type === 'mixed'
                    ? (str_starts_with((string) $post->mime_type, 'video/') ? 'video' : 'image')
                    : $post->media_type;
            @endphp
            <article class="social-post" data-post-id="{{ $post->id }}">
                <header class="social-post-head">
                    <a href="{{ $profileUrl }}" aria-label="Lihat profil {{ $creator->name }}">
                        @if($avatarUrl)
                            <img class="social-post-avatar" src="{{ $avatarUrl }}" alt="">
                        @else
                            <span class="social-post-avatar" style="display:grid;place-items:center;color:#fff;background:var(--primary);font-weight:800">{{ mb_substr($creator->name, 0, 1) }}</span>
                        @endif
                    </a>
                    <div style="min-width:0;flex:1">
                        <a href="{{ $profileUrl }}" style="display:block;color:var(--text-primary);font-size:13px;font-weight:800;text-decoration:none">{{ $creator->name }}</a>
                        <div style="color:var(--text-muted);font-size:11px">{{ $handle ? '@'.$handle : 'Kreator' }} · {{ $post->created_at->diffForHumans() }}</div>
                    </div>
                    <a href="{{ route('portfolio.show', ['item' => $post->id, 'from' => 'home']) }}" data-post-modal-open data-post-modal-url="{{ route('portfolio.show', ['item' => $post->id, 'modal' => 1]) }}" class="social-post-open" aria-label="Buka postingan">↗ Lihat postingan</a>
                </header>

                <div class="social-post-media">
                    @if($mediaKind === 'video')
                        <video src="{{ $mediaUrl }}" controls playsinline preload="metadata"></video>
                    @elseif($mediaKind === 'audio')
                        <div class="social-post-audio">
                            <div style="margin-bottom:12px;color:var(--text-primary);font-size:13px;font-weight:800">♫ {{ $post->title }}</div>
                            <audio src="{{ $mediaUrl }}" controls style="width:100%"></audio>
                        </div>
                    @else
                        <a href="{{ route('portfolio.show', ['item' => $post->id, 'from' => 'home']) }}" data-post-modal-open data-post-modal-url="{{ route('portfolio.show', ['item' => $post->id, 'modal' => 1]) }}" class="social-post-media-link" aria-label="Buka postingan {{ $post->title }}">
                            <img src="{{ $mediaUrl }}" alt="{{ $post->title }}" loading="lazy">
                        </a>
                    @endif
                </div>

                <div class="social-post-actions">
                    @include('partials.post-action-bar', ['post' => $post, 'variant' => 'feed'])
                </div>

                <div class="social-post-caption">
                    <strong>{{ $post->title }}</strong>
                    @if($post->description)
                        <span> {{ $post->description }}</span>
                    @endif
                    <div class="social-post-category">{{ $post->mainCategory->name ?? 'Karya' }} @if($post->subCategory) · {{ $post->subCategory->name }} @endif</div>
                </div>
            </article>
        @endforeach
        <div style="padding:8px 0 28px">{{ $posts->links() }}</div>
    @endif
    </main>
    <aside class="social-story-rail">
        @include('partials.social-stories', ['ownStory' => $ownStory, 'stories' => $stories])
    </aside>
</div>
@include('partials.post-viewer-modal')
@endsection

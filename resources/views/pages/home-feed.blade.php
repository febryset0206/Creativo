@extends('layouts.app')

@section('title', 'Beranda')
@section('page-title', 'Beranda')

@push('styles')
<style>
    .social-home { position:relative; width:100%; max-width:1240px; margin:0 auto; }
    .social-home-layout { display:grid; grid-template-columns:minmax(0,calc(50% - 320px)) minmax(0,640px) 270px; column-gap:0; align-items:start; }
    .social-home-main { grid-column:2; width:100%; max-width:640px; min-width:0; margin:0; }
    .social-home-layout.without-stories { display:block; max-width:640px; }
    .social-home-layout.without-stories .social-home-main { grid-column:auto; margin:0 auto; }
    .social-story-rail { grid-column:3; width:270px; min-width:0; margin-left:16px; position:sticky; top:82px; align-self:start; z-index:10; }
    .social-home-tabs { display:flex; align-items:center; gap:24px; border-bottom:1px solid var(--border-subtle); margin:0 0 18px; }
    .social-home-tab { min-height:44px; padding:0 3px; color:var(--text-secondary); font-size:13px; font-weight:700; border-bottom:2px solid transparent; }
    .social-home-tab.active { color:var(--text-primary); border-color:var(--primary); }
    .social-story-shell { box-sizing:border-box; width:100%; min-height:0; margin:0; padding:10px 14px; border:1px solid var(--border-subtle); border-radius:18px; background:var(--bg-surface); }
    .social-story-track { display:flex; flex-direction:column; align-items:stretch; gap:4px; width:100%; min-width:0; }
    .social-story-scroll { max-height:calc(100dvh - 145px); overflow-x:hidden; overflow-y:auto; scrollbar-width:none; scroll-snap-type:y proximity; overscroll-behavior:contain; }
    .social-story-scroll::-webkit-scrollbar { display:none; }
    .social-story-item { box-sizing:border-box; flex:0 0 66px; width:100%; min-height:66px; display:flex; flex-direction:row; align-items:center; gap:12px; padding:5px 3px; scroll-snap-align:start; text-decoration:none; color:var(--text-primary); }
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
    .social-post-media { display:flex; align-items:center; justify-content:center; width:min(100%,620px); height:auto; max-height:none; margin-inline:auto; overflow:hidden; background:#09090d; aspect-ratio:1 / 1; }
    .social-post-media img, .social-post-media video { display:block; width:100%; height:100%; max-width:100%; max-height:100%; aspect-ratio:1 / 1; object-fit:contain; background:#09090d; }
    .social-post-media video { height:100%; }
    .social-post-media-audio { display:block; width:min(100%,620px); height:auto; max-height:none; margin-inline:auto; overflow:visible; aspect-ratio:auto; }
    .social-post-media-link { display:flex; align-items:center; justify-content:center; width:100%; height:100%; max-height:100%; overflow:hidden; background:#09090d; }
    .social-post-media-link img { display:block; width:100%; height:100%; max-width:100%; max-height:100%; object-fit:contain; }
    .social-post-audio { display:block; width:100%; min-width:0; padding:0; background:var(--bg-raised); }

    /* One transparent overlay player shared by Home feed and the Post Viewer. */
    .creativo-media-player {
        position:relative;
        box-sizing:border-box;
        width:100%;
        height:100%;
        min-width:0;
        color:#fff;
        user-select:none;
        -webkit-user-select:none;
    }
    .creativo-media-player--video {
        display:block;
        width:100%;
        height:100%;
        min-height:0;
        overflow:hidden;
        isolation:isolate;
        background:#08090d;
        touch-action:pan-y;
    }
    .creativo-media-player--video .creativo-player-media {
        display:block;
        width:100%;
        height:100%;
        max-width:100%;
        max-height:100%;
        object-fit:contain;
        background:#08090d;
        touch-action:pan-y;
    }
    .creativo-media-player--audio {
        position:absolute;
        inset:0;
        z-index:5;
        display:block;
        width:100%;
        height:100%;
        pointer-events:auto;
        background:transparent;
        touch-action:pan-y;
    }
    .creativo-media-player--audio .creativo-player-media { display:none; }
    .creativo-player-controls {
        position:absolute;
        right:0;
        bottom:0;
        left:0;
        z-index:8;
        box-sizing:border-box;
        display:flex;
        align-items:center;
        gap:12px;
        width:100%;
        min-width:0;
        min-height:54px;
        padding:19px 15px 10px;
        border:0;
        border-radius:0;
        background:transparent;
        color:#fff;
        opacity:1;
        transform:translateY(0);
        pointer-events:auto;
        transition:opacity .22s ease,transform .22s ease;
        text-shadow:0 1px 5px rgba(0,0,0,.85);
    }
    .creativo-player-button {
        appearance:none;
        display:grid;
        place-items:center;
        flex:0 0 27px;
        width:27px;
        height:27px;
        margin:0;
        padding:0;
        border:0 !important;
        border-radius:0;
        outline:0 !important;
        background:transparent !important;
        box-shadow:none !important;
        color:#fff;
        font:inherit;
        font-size:16px;
        font-weight:700;
        line-height:1;
        cursor:pointer;
        text-shadow:0 1px 5px rgba(0,0,0,.9);
        transition:opacity .14s ease;
    }
    .creativo-player-button:hover,
    .creativo-player-button:active { opacity:.72; }
    .creativo-player-button:focus,
    .creativo-player-button:focus-visible { outline:0 !important; box-shadow:none !important; }
    .creativo-player-time {
        flex:0 0 auto;
        min-width:32px;
        color:#fff;
        font-size:10px;
        font-weight:650;
        font-variant-numeric:tabular-nums;
        text-align:center;
        white-space:nowrap;
        text-shadow:0 1px 5px rgba(0,0,0,.95);
    }
    .creativo-player-seek {
        position:absolute;
        top:0;
        right:15px;
        left:15px;
        z-index:10;
        display:flex;
        align-items:center;
        width:auto;
        height:22px;
        margin:0;
        padding:0;
        border:0;
        outline:0;
        background:transparent;
        cursor:pointer;
        touch-action:none;
    }
    .creativo-player-seek-track {
        position:relative;
        display:block;
        width:100%;
        height:3px;
        border:0;
        border-radius:99px;
        background:rgba(255,255,255,.42);
        transition:height .12s ease;
    }
    .creativo-player-seek-progress {
        position:absolute;
        inset:0 auto 0 0;
        width:0;
        border:0;
        border-radius:99px;
        background:#fff;
    }
    .creativo-player-seek-thumb {
        position:absolute;
        top:50%;
        left:0;
        width:9px;
        height:9px;
        border:0;
        border-radius:50%;
        background:#fff;
        opacity:0;
        transform:translate(-50%,-50%);
        transition:opacity .12s ease;
    }
    .creativo-player-seek:hover .creativo-player-seek-track,
    .creativo-media-player.is-seeking .creativo-player-seek-track { height:5px; }
    .creativo-player-seek:hover .creativo-player-seek-thumb,
    .creativo-media-player.is-seeking .creativo-player-seek-thumb { opacity:1; }
    .creativo-player-seek:focus,
    .creativo-player-seek:focus-visible { outline:0; }
    .creativo-player-speed { flex:0 0 auto; min-width:33px; font-size:11px; }

    .creativo-player-volume {
        appearance:none;
        -webkit-appearance:none;
        flex:0 1 70px;
        width:70px;
        min-width:44px;
        max-width:78px;
        height:16px;
        margin:0;
        padding:0;
        border:0;
        border-radius:0;
        outline:0;
        background:transparent;
        cursor:pointer;
        touch-action:pan-y;
    }
    .creativo-player-volume::-webkit-slider-runnable-track {
        height:3px;
        border:0;
        border-radius:99px;
        background:rgba(255,255,255,.48);
    }
    .creativo-player-volume::-webkit-slider-thumb {
        appearance:none;
        -webkit-appearance:none;
        width:9px;
        height:9px;
        margin-top:-3px;
        border:0;
        border-radius:50%;
        background:#fff;
        box-shadow:0 1px 5px rgba(0,0,0,.4);
    }
    .creativo-player-volume::-moz-range-track {
        height:3px;
        border:0;
        border-radius:99px;
        background:rgba(255,255,255,.48);
    }
    .creativo-player-volume::-moz-range-progress {
        height:3px;
        border-radius:99px;
        background:#fff;
    }
    .creativo-player-volume::-moz-range-thumb {
        width:9px;
        height:9px;
        border:0;
        border-radius:50%;
        background:#fff;
        box-shadow:0 1px 5px rgba(0,0,0,.4);
    }
    .creativo-player-volume:focus,
    .creativo-player-volume:focus-visible {
        outline:0;
        box-shadow:none;
    }
    .creativo-player-button svg {
        display:block;
        width:19px;
        height:19px;
        overflow:visible;
        fill:currentColor;
    }
    .creativo-player-center {
        position:absolute;
        inset:0;
        z-index:6;
        display:flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        gap:8px;
        pointer-events:none;
        color:#fff;
        opacity:0;
        transition:opacity .2s ease;
        text-shadow:0 2px 12px rgba(0,0,0,.72);
    }
    .creativo-player-center-icon {
        display:grid;
        place-items:center;
        width:58px;
        height:58px;
        filter:drop-shadow(0 2px 12px rgba(0,0,0,.55));
    }
    .creativo-player-center-icon svg {
        display:block;
        width:100%;
        height:100%;
        fill:currentColor;
    }
    .creativo-player-center-label {
        color:#fff;
        font-size:10px;
        font-weight:850;
        letter-spacing:.18em;
        line-height:1;
        text-shadow:0 2px 8px rgba(0,0,0,.8);
    }
    .creativo-media-player.is-not-started .creativo-player-center,
    .creativo-media-player.is-paused .creativo-player-center { opacity:1; }
    .creativo-media-player.is-playing.is-controls-hidden .creativo-player-center { opacity:0; }
    .creativo-media-player.is-playing.is-controls-hidden .creativo-player-controls {
        opacity:0;
        transform:translateY(8px);
        pointer-events:none;
    }
    .creativo-player-seek-indicator {
        position:absolute;
        top:50%;
        z-index:7;
        display:flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        gap:7px;
        min-width:62px;
        color:#fff;
        opacity:0;
        pointer-events:none;
        transform:translateY(-50%) scale(.82);
        transition:opacity .16s ease,transform .16s ease;
        filter:drop-shadow(0 2px 8px rgba(0,0,0,.72));
    }
    .creativo-player-seek-indicator.is-visible {
        opacity:1;
        transform:translateY(-50%) scale(1);
    }
    .creativo-player-seek-indicator.is-left { left:16%; }
    .creativo-player-seek-indicator.is-right { right:16%; }
    .creativo-player-seek-indicator svg {
        display:block;
        width:43px;
        height:43px;
        fill:none;
        stroke:currentColor;
        stroke-width:2.2;
        stroke-linecap:round;
        stroke-linejoin:round;
    }
    .creativo-player-seek-indicator span {
        color:#fff;
        font-size:13px;
        font-weight:850;
        letter-spacing:.01em;
        line-height:1;
        white-space:nowrap;
    }
    .creativo-media-player--video:fullscreen {
        width:100vw;
        height:100vh;
        max-width:none;
        max-height:none;
        background:#000;
    }
    .creativo-media-player--video:fullscreen .creativo-player-media {
        width:100%;
        height:100%;
        max-width:100vw;
        max-height:100vh;
        object-fit:contain;
    }
    .social-post-audio-artwork > .creativo-media-player--audio { position:absolute; inset:0; }
    @media(max-width:520px) {
        .creativo-player-controls { gap:8px; padding:18px 11px 9px; }
        .creativo-player-button { flex-basis:25px; width:25px; height:25px; }
        .creativo-player-volume { flex-basis:48px; width:48px; min-width:36px; max-width:56px; }
        .creativo-player-time { min-width:28px; font-size:9px; }
        .creativo-player-seek { right:11px; left:11px; }
        .creativo-player-center-icon { width:50px; height:50px; }
        .creativo-player-seek-indicator.is-left { left:13%; }
        .creativo-player-seek-indicator.is-right { right:13%; }
    }
    .social-post-media-audio .social-post-audio-artwork { width:100%; }
    .social-post-audio-artwork { box-sizing:border-box; position:relative; display:flex; align-items:flex-end; width:100%; min-height:0; max-height:none; aspect-ratio:1 / 1; overflow:hidden; padding:20px; isolation:isolate; background:linear-gradient(135deg,#272b48,#11131d); }
    .social-post-audio-artwork::after { content:""; position:absolute; inset:0; z-index:1; background:linear-gradient(180deg,rgba(0,0,0,.04),rgba(0,0,0,.78)); }
    .social-post-audio-artwork img { position:absolute; inset:0; z-index:0; width:100%; height:100%; max-height:none; aspect-ratio:auto; object-fit:contain; background:#09090d; }
    .social-post-audio-fallback { position:absolute; inset:0; z-index:0; display:grid; place-items:center; color:rgba(255,255,255,.2); font-size:74px; font-weight:800; }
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
    .social-post-caption { display:flex; flex-direction:column; align-items:flex-start; padding:6px 15px 16px; color:var(--text-secondary); font-size:13px; line-height:1.65; overflow-wrap:anywhere; }
    .social-post-caption strong { order:0; color:var(--text-primary); }
    .social-post-category { order:1; display:inline-flex; align-items:center; gap:5px; margin-top:5px; color:var(--text-muted); font-size:11px; }
    .social-post-description { order:2; display:block; margin-top:7px; white-space:pre-line; }
    .social-post-time { order:3; margin-top:10px; color:var(--text-muted); font-size:10px; line-height:1.4; }
    .social-feed-empty { padding:48px 20px; border:1px dashed var(--border-strong); border-radius:16px; text-align:center; color:var(--text-secondary); background:var(--bg-surface); }
    @media (max-width: 1140px) {
        .social-home { max-width:740px; }
        .social-home-layout { display:grid; grid-template-columns:minmax(0,1fr); gap:0; }
        .social-home-main { grid-column:auto; width:100%; max-width:640px; margin:0 auto; }
        .social-home-layout.without-stories { max-width:640px; }
        .social-story-rail { grid-column:auto; position:static; order:-1; width:100%; margin:0 0 15px; }
        .social-post-media, .social-post-media-audio { width:min(100%,620px); }
        .social-story-shell { min-height:0; border-radius:15px; padding:10px 12px 12px; }
        .social-story-scroll { max-height:none; overflow-x:auto; overflow-y:hidden; scroll-padding-inline:12px; scroll-snap-type:x mandatory; }
        .social-story-track { flex-direction:row; align-items:flex-start; justify-content:flex-start; gap:15px; width:max-content; min-width:0; }
        .social-story-item { flex:0 0 68px; width:68px; flex-direction:column; align-items:center; gap:7px; padding:0; }
        .social-story-avatar-wrap { width:62px; height:62px; flex-basis:62px; }
        .social-story-ring { width:62px; height:62px; }
        .social-story-name { width:100%; flex:none; text-align:center; font-size:10px; }
    }
    @media (max-width: 700px) {
        .social-home { max-width:100%; }
        .social-story-shell { border-left:0; border-right:0; border-radius:0; margin-bottom:0; padding:10px 12px 12px; }
        .social-post-media { max-height:560px; }
        .social-post-audio-artwork { min-height:0; aspect-ratio:1 / 1; padding:16px; }
        .social-post { border-left:0; border-right:0; border-radius:0; margin-bottom:13px; }
        .social-post-head { padding:11px 13px; }
        .social-post-actions { padding-left:13px; padding-right:13px; }
        .social-post-caption { padding-left:13px; padding-right:13px; }
    }
</style>
@endpush

@section('content')
@php
    $showStoryRail = auth()->check() && (
        $ownStory
        || $stories->isNotEmpty()
        || (auth()->user()->account_type === 'freelancer' && auth()->user()->freelancerProfile !== null)
    );
@endphp
<div class="social-home social-home-layout {{ $showStoryRail ? 'has-stories' : 'without-stories' }}">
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
                    ? (str_starts_with((string) $post->mime_type, 'video/')
                        ? 'video'
                        : (str_starts_with((string) $post->mime_type, 'audio/') ? 'audio' : 'image'))
                    : $post->media_type;
                $thumbnailPath = $post->thumbnail_path ?: ($mediaKind === 'image' ? $post->media_path : null);
                $thumbnailUrl = $thumbnailPath
                    ? request()->getSchemeAndHttpHost().'/storage/'.ltrim($thumbnailPath, '/')
                    : null;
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
                        <div style="color:var(--text-muted);font-size:11px">{{ $handle ? '@'.$handle : 'Kreator' }}</div>
                    </div>
                    @include('partials.post-context-menu', [
                        'post' => $post,
                        'isOwner' => auth()->check() && (int) auth()->id() === (int) $creator->id,
                    ])
                </header>

                <div class="social-post-media {{ $mediaKind === 'audio' ? 'social-post-media-audio' : '' }}">
                    @if($mediaKind === 'video')
                        <video
                            src="{{ $mediaUrl }}"
                            @if($thumbnailUrl) poster="{{ $thumbnailUrl }}" @endif
                            controls
                            playsinline
                            preload="metadata"
                            aria-label="Putar {{ $post->title }}"
                        ></video>
                    @elseif($mediaKind === 'audio')
                        <div class="social-post-audio">
                            <div class="social-post-audio-artwork">
                                @if($thumbnailUrl)
                                    <img src="{{ $thumbnailUrl }}" alt="" loading="lazy">
                                @else
                                    <span class="social-post-audio-fallback" aria-hidden="true">♫</span>
                                @endif
                                <audio src="{{ $mediaUrl }}" controls preload="metadata" aria-label="Putar {{ $post->title }}"></audio>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('portfolio.show', ['item' => $post->id, 'from' => 'home']) }}" data-post-modal-open data-post-modal-url="{{ route('portfolio.show', ['item' => $post->id, 'modal' => 1]) }}" class="social-post-media-link" aria-label="Buka postingan {{ $post->title }}">
                            <img src="{{ $thumbnailUrl ?: $mediaUrl }}" alt="{{ $post->title }}" loading="lazy">
                        </a>
                    @endif
                </div>

                <div class="social-post-actions">
                    @include('partials.post-action-bar', ['post' => $post, 'variant' => 'feed'])
                </div>

                <div class="social-post-caption">
                    <strong>{{ $post->title }}</strong>
                    <div class="social-post-category">{{ $post->mainCategory->name ?? 'Karya' }} @if($post->subCategory) · {{ $post->subCategory->name }} @endif</div>
                    @if($post->description)
                        <span class="social-post-description">{{ $post->description }}</span>
                    @endif
                    <div class="social-post-time">Dipublikasikan {{ $post->created_at->diffForHumans() }}</div>
                </div>
            </article>
        @endforeach
        <div style="padding:8px 0 28px">{{ $posts->links() }}</div>
    @endif
    </main>
    @if($showStoryRail)
        <aside class="social-story-rail">
            @include('partials.social-stories', ['ownStory' => $ownStory, 'stories' => $stories])
        </aside>
    @endif
</div>
@include('partials.post-viewer-modal')
 

@push('styles')
<style>
    .post-viewer-content .post-detail-info { display:flex; flex-direction:column; }
    .post-viewer-content .post-detail-creator { order:0; }
    .post-viewer-content .post-detail-actions,
    .post-viewer-content .post-detail-private-note { order:1; }
    .post-viewer-content .post-detail-actions { margin-top:15px; padding-top:12px; }
    .post-viewer-content .post-detail-title { order:2; margin-top:16px; }
    .post-viewer-content .post-detail-category { order:3; gap:0; margin-top:7px; }
    .post-viewer-content .post-detail-chip { padding:0; border:0; border-radius:0; color:var(--text-muted); font-size:11px; }
    .post-viewer-content .post-detail-chip + .post-detail-chip::before { content:'·'; margin:0 6px; color:var(--text-muted); }
    .post-viewer-content .post-detail-description { order:4; margin-top:11px; }
    .post-viewer-content .post-detail-time { order:5; margin-top:14px; }
    .post-viewer-content .post-detail-feedback { order:6; }
    .post-viewer-content .post-detail-media-stage .creativo-media-player--video { width:100%; height:100%; min-height:0; }
    .post-viewer-content .post-detail-media-stage .creativo-media-player--video .creativo-player-media { width:100%; height:100%; max-width:100%; max-height:100%; }
    .post-viewer-content .post-detail-audio-card {
        position:relative;
        overflow:hidden;
        isolation:isolate;
    }
    .post-viewer-content .post-detail-audio-title { display:none !important; }
    .post-viewer-content .post-detail-audio-card .creativo-media-player--audio {
        position:absolute;
        inset:0;
        z-index:8;
        width:100%;
        height:100%;
        flex:0 0 auto;
    }
</style>
@endpush

@push('scripts')
<script>
(() => {
    if (window.creativoHomeMediaPlayerReady) return;
    window.creativoHomeMediaPlayerReady = true;

    const DOUBLE_TAP_MS = 320;
    const CONTROL_IDLE_MS = 2200;
    const formatTime = (seconds) => {
        if (!Number.isFinite(seconds) || seconds < 0) return '0:00';
        const total = Math.floor(seconds);
        const hours = Math.floor(total / 3600);
        const minutes = Math.floor((total % 3600) / 60);
        const remainder = total % 60;
        return hours > 0
            ? `${hours}:${String(minutes).padStart(2, '0')}:${String(remainder).padStart(2, '0')}`
            : `${minutes}:${String(remainder).padStart(2, '0')}`;
    };

    const makeSvgIcon = (type, className = '') => {
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('aria-hidden', 'true');
        if (className) svg.setAttribute('class', className);

        if (type === 'pause') {
            const left = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
            left.setAttribute('x', '6');
            left.setAttribute('y', '4.5');
            left.setAttribute('width', '4.2');
            left.setAttribute('height', '15');
            left.setAttribute('rx', '1.25');

            const right = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
            right.setAttribute('x', '13.8');
            right.setAttribute('y', '4.5');
            right.setAttribute('width', '4.2');
            right.setAttribute('height', '15');
            right.setAttribute('rx', '1.25');
            svg.append(left, right);
        } else {
            const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            path.setAttribute('d', 'M8.1 5.35c0-.9.98-1.43 1.74-.93l9.02 5.93a1.97 1.97 0 0 1 0 3.3l-9.02 5.93c-.76.5-1.74-.04-1.74-.93V5.35Z');
            svg.appendChild(path);
        }
        return svg;
    };

    const setButtonIcon = (button, type) => {
        if (!button) return;
        button.replaceChildren(makeSvgIcon(type));
    };

    const makeButton = (action, label, icon, extraClass = '') => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = `creativo-player-button ${extraClass}`.trim();
        button.dataset.playerAction = action;
        button.setAttribute('aria-label', label);
        button.title = label;
        if (icon) button.textContent = icon;
        return button;
    };

    const makeSeekIndicator = (direction) => {
        const indicator = document.createElement('div');
        indicator.className = `creativo-player-seek-indicator is-${direction}`;
        indicator.setAttribute('aria-hidden', 'true');

        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('viewBox', '0 0 24 24');

        const arc = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        const arrow = document.createElementNS('http://www.w3.org/2000/svg', 'path');

        if (direction === 'left') {
            arc.setAttribute('d', 'M3 12a9 9 0 1 0 2.64-6.36');
            arrow.setAttribute('d', 'M3 3v6h6');
        } else {
            arc.setAttribute('d', 'M21 12a9 9 0 1 1-2.64-6.36');
            arrow.setAttribute('d', 'M21 3v6h-6');
        }

        svg.append(arc, arrow);
        const label = document.createElement('span');
        label.textContent = direction === 'left' ? '−10s' : '+10s';
        indicator.append(svg, label);
        return indicator;
    };

    const initializePlayer = (media) => {
        if (!(media instanceof HTMLMediaElement) || media.dataset.creativoPlayerReady === '1') return;

        const parent = media.parentElement;
        if (!parent) return;

        const isVideo = media instanceof HTMLVideoElement;
        const wrapper = document.createElement('div');
        wrapper.className = `creativo-media-player is-not-started ${isVideo ? 'creativo-media-player--video' : 'creativo-media-player--audio'}`;
        wrapper.setAttribute('role', 'group');
        wrapper.setAttribute('aria-label', isVideo ? 'Pemutar video' : 'Pemutar audio');

        parent.insertBefore(wrapper, media);
        wrapper.appendChild(media);

        media.dataset.creativoPlayerReady = '1';
        media.classList.add('creativo-player-media');
        media.removeAttribute('controls');
        media.controls = false;
        media.setAttribute('preload', media.getAttribute('preload') || 'metadata');

        if (isVideo) {
            media.playsInline = true;
            media.setAttribute('playsinline', '');
        }

        const controls = document.createElement('div');
        controls.className = 'creativo-player-controls';

        const seek = document.createElement('div');
        seek.className = 'creativo-player-seek';
        seek.dataset.playerSeek = 'true';
        seek.tabIndex = 0;
        seek.setAttribute('role', 'slider');
        seek.setAttribute('aria-label', 'Posisi pemutaran');
        seek.setAttribute('aria-valuemin', '0');
        seek.setAttribute('aria-valuemax', '100');

        const seekTrack = document.createElement('span');
        seekTrack.className = 'creativo-player-seek-track';

        const seekProgress = document.createElement('span');
        seekProgress.className = 'creativo-player-seek-progress';

        const seekThumb = document.createElement('span');
        seekThumb.className = 'creativo-player-seek-thumb';

        seekTrack.append(seekProgress, seekThumb);
        seek.appendChild(seekTrack);

        const playButton = makeButton('toggle', 'Putar', '', 'creativo-player-toggle');
        setButtonIcon(playButton, 'play');

        const currentTime = document.createElement('span');
        currentTime.className = 'creativo-player-time';
        currentTime.dataset.playerCurrent = 'true';
        currentTime.textContent = '0:00';

        const duration = document.createElement('span');
        duration.className = 'creativo-player-time';
        duration.dataset.playerDuration = 'true';
        duration.textContent = '0:00';

        const muteButton = makeButton('mute', 'Bisukan suara', '🔊');

        const volumeSlider = document.createElement('input');
        volumeSlider.type = 'range';
        volumeSlider.className = 'creativo-player-volume';
        volumeSlider.min = '0';
        volumeSlider.max = '1';
        volumeSlider.step = '0.01';
        volumeSlider.value = String(media.muted ? 0 : media.volume);
        volumeSlider.setAttribute('aria-label', 'Volume');
        volumeSlider.setAttribute('aria-valuemin', '0');
        volumeSlider.setAttribute('aria-valuemax', '100');
        volumeSlider.setAttribute('aria-valuenow', String(Math.round((media.muted ? 0 : media.volume) * 100)));
        volumeSlider.setAttribute('aria-valuetext', `${Math.round((media.muted ? 0 : media.volume) * 100)}%`);
        volumeSlider.title = 'Volume';

        const speedButton = makeButton('speed', 'Kecepatan 1×', '1×', 'creativo-player-speed');
        const playbackRates = [0.5, 0.75, 1, 1.25, 1.5, 2];
        let playbackRateIndex = playbackRates.indexOf(1);

        const fullscreenButton = isVideo ? makeButton('fullscreen', 'Layar penuh', '⛶') : null;

        controls.append(seek, playButton, currentTime, duration, muteButton, volumeSlider, speedButton);
        if (fullscreenButton) controls.appendChild(fullscreenButton);

        const center = document.createElement('div');
        center.className = 'creativo-player-center';

        const centerIcon = document.createElement('span');
        centerIcon.className = 'creativo-player-center-icon';
        centerIcon.appendChild(makeSvgIcon('play'));

        const centerLabel = document.createElement('span');
        centerLabel.className = 'creativo-player-center-label';
        center.append(centerIcon, centerLabel);

        const rewindIndicator = makeSeekIndicator('left');
        const forwardIndicator = makeSeekIndicator('right');
        wrapper.append(center, rewindIndicator, forwardIndicator, controls);

        let hasStarted = false;
        let seeking = false;
        let seekPointerId = null;
        let scrubTargetTime = 0;
        let pendingSeekTarget = null;
        let seekCommitFallbackTimer = null;
        let pointerStart = null;
        let lastTap = null;
        let pendingTapTimer = null;
        let hideControlsTimer = null;
        let seekIndicatorTimer = null;

        const getDuration = () => (
            Number.isFinite(media.duration) && media.duration > 0 ? media.duration : 0
        );

        const setProgress = (time) => {
            const total = getDuration();
            const progress = total > 0 ? Math.min(1, Math.max(0, time / total)) : 0;
            const percent = progress * 100;
            seekProgress.style.width = `${percent}%`;
            seekThumb.style.left = `${percent}%`;
            seek.setAttribute('aria-valuenow', String(Math.round(percent)));
            seek.setAttribute('aria-valuetext', `${formatTime(time)} dari ${formatTime(total)}`);
        };

        const updateTime = () => {
            const actual = Number.isFinite(media.currentTime) ? media.currentTime : 0;
            const total = getDuration();
            const shownTime = seeking
                ? scrubTargetTime
                : (pendingSeekTarget !== null ? pendingSeekTarget : actual);

            currentTime.textContent = formatTime(shownTime);
            duration.textContent = formatTime(total);
            setProgress(shownTime);
        };

        let lastNonZeroVolume = media.volume > 0 ? media.volume : 1;

        const updateMuteState = () => {
            const muted = media.muted || media.volume === 0;
            const visibleVolume = muted ? 0 : Math.min(1, Math.max(0, media.volume));
            const volumePercent = Math.round(visibleVolume * 100);

            volumeSlider.value = String(visibleVolume);
            volumeSlider.setAttribute('aria-valuenow', String(volumePercent));
            volumeSlider.setAttribute('aria-valuetext', `${volumePercent}%`);

            muteButton.textContent = muted ? '🔇' : '🔊';
            muteButton.setAttribute('aria-label', muted ? 'Aktifkan suara' : 'Bisukan suara');
            muteButton.title = muted ? 'Aktifkan suara' : 'Bisukan suara';
        };

        const changeVolume = () => {
            const nextVolume = Math.min(1, Math.max(0, Number(volumeSlider.value) || 0));

            if (nextVolume > 0) {
                lastNonZeroVolume = nextVolume;
                media.volume = nextVolume;
                media.muted = false;
            } else {
                if (!media.muted && media.volume > 0) {
                    lastNonZeroVolume = media.volume;
                }
                media.muted = true;
            }

            updateMuteState();
            showControls();
        };

        volumeSlider.addEventListener('input', changeVolume);
        volumeSlider.addEventListener('change', changeVolume);

        const clearHideControlsTimer = () => {
            if (hideControlsTimer !== null) {
                window.clearTimeout(hideControlsTimer);
                hideControlsTimer = null;
            }
        };

        const showControls = () => {
            wrapper.classList.remove('is-controls-hidden');
            clearHideControlsTimer();

            if (!media.paused && !media.ended) {
                hideControlsTimer = window.setTimeout(() => {
                    if (!media.paused && !media.ended && !seeking) {
                        wrapper.classList.add('is-controls-hidden');
                    }
                }, CONTROL_IDLE_MS);
            }
        };

        const togglePlayback = () => {
            if (media.paused || media.ended) {
                hasStarted = true;
                const result = media.play();
                if (result && typeof result.catch === 'function') {
                    result.catch(() => {
                        hasStarted = false;
                        updatePlaybackState();
                        wrapper.setAttribute('data-player-error', 'playback-blocked');
                    });
                }
            } else {
                media.pause();
            }
        };

        const commitMediaTime = (time) => {
            const total = getDuration();
            if (!total) return false;

            const nextTime = Math.min(total, Math.max(0, Number(time) || 0));
            if (Math.abs(media.currentTime - nextTime) < 0.08 && !media.seeking) {
                pendingSeekTarget = null;
                updateTime();
                return true;
            }

            pendingSeekTarget = nextTime;
            updateTime();

            try {
                media.currentTime = nextTime;
            } catch (error) {
                pendingSeekTarget = null;
                updateTime();
                return false;
            }

            if (seekCommitFallbackTimer !== null) {
                window.clearTimeout(seekCommitFallbackTimer);
            }
            seekCommitFallbackTimer = window.setTimeout(() => {
                seekCommitFallbackTimer = null;
                if (pendingSeekTarget !== null && !media.seeking) {
                    pendingSeekTarget = null;
                    updateTime();
                }
            }, 3500);

            return true;
        };

        const showSeekIndicator = (direction) => {
            const indicator = direction === 'left' ? rewindIndicator : forwardIndicator;
            rewindIndicator.classList.remove('is-visible');
            forwardIndicator.classList.remove('is-visible');
            if (seekIndicatorTimer !== null) window.clearTimeout(seekIndicatorTimer);

            indicator.classList.remove('is-visible');
            void indicator.offsetWidth;
            indicator.classList.add('is-visible');

            seekIndicatorTimer = window.setTimeout(() => {
                indicator.classList.remove('is-visible');
                seekIndicatorTimer = null;
            }, 780);
        };

        const jump = (amount) => {
            const baseTime = pendingSeekTarget !== null ? pendingSeekTarget : media.currentTime;
            if (!commitMediaTime(baseTime + amount)) return;

            showSeekIndicator(amount < 0 ? 'left' : 'right');
            showControls();
        };

        const updatePlaybackState = () => {
            const playing = !media.paused && !media.ended;
            const pausedByUser = hasStarted && !playing && !media.ended;
            const notStarted = !hasStarted && !playing;

            wrapper.classList.toggle('is-playing', playing);
            wrapper.classList.toggle('is-paused', pausedByUser);
            wrapper.classList.toggle('is-not-started', notStarted);

            setButtonIcon(playButton, playing ? 'pause' : 'play');
            playButton.setAttribute('aria-label', playing ? 'Jeda' : 'Putar');
            playButton.title = playing ? 'Jeda' : 'Putar';

            centerIcon.replaceChildren(makeSvgIcon(pausedByUser ? 'pause' : 'play'));
            centerLabel.textContent = pausedByUser ? 'PAUSED' : '';

            if (playing) {
                showControls();
            } else {
                clearHideControlsTimer();
                wrapper.classList.remove('is-controls-hidden');
            }
        };

        const previewSeekFromClientX = (clientX) => {
            const total = getDuration();
            const bounds = seek.getBoundingClientRect();
            if (!total || bounds.width <= 0) return;

            const ratio = Math.min(1, Math.max(0, (clientX - bounds.left) / bounds.width));
            scrubTargetTime = total * ratio;
            currentTime.textContent = formatTime(scrubTargetTime);
            setProgress(scrubTargetTime);
        };

        seek.addEventListener('pointerdown', (event) => {
            if (event.button !== undefined && event.button !== 0) return;
            if (!getDuration()) return;

            event.preventDefault();
            event.stopPropagation();
            seeking = true;
            seekPointerId = event.pointerId;
            scrubTargetTime = Number.isFinite(media.currentTime) ? media.currentTime : 0;
            wrapper.classList.add('is-seeking');
            showControls();

            try {
                seek.setPointerCapture(event.pointerId);
            } catch (error) {
                // Pointer capture is optional; normal pointer events still work.
            }

            previewSeekFromClientX(event.clientX);
        });

        seek.addEventListener('pointermove', (event) => {
            if (!seeking || event.pointerId !== seekPointerId) return;
            event.preventDefault();
            previewSeekFromClientX(event.clientX);
        });

        const finishSeek = (event) => {
            if (!seeking || (event && event.pointerId !== seekPointerId)) return;

            if (event && Number.isFinite(event.clientX)) {
                previewSeekFromClientX(event.clientX);
            }

            const targetTime = scrubTargetTime;
            seeking = false;
            seekPointerId = null;
            wrapper.classList.remove('is-seeking');
            commitMediaTime(targetTime);
            showControls();
        };

        const cancelSeek = () => {
            if (!seeking) return;
            seeking = false;
            seekPointerId = null;
            wrapper.classList.remove('is-seeking');
            updateTime();
            showControls();
        };

        seek.addEventListener('pointerup', finishSeek);
        seek.addEventListener('pointercancel', cancelSeek);
        seek.addEventListener('lostpointercapture', cancelSeek);

        seek.addEventListener('keydown', (event) => {
            let nextTime = pendingSeekTarget !== null ? pendingSeekTarget : media.currentTime;
            if (event.key === 'ArrowLeft') nextTime -= 5;
            else if (event.key === 'ArrowRight') nextTime += 5;
            else if (event.key === 'Home') nextTime = 0;
            else if (event.key === 'End') nextTime = getDuration();
            else return;

            event.preventDefault();
            commitMediaTime(nextTime);
            showControls();
        });

        controls.addEventListener('click', (event) => {
            const button = event.target.closest('[data-player-action]');
            if (!button) return;

            event.preventDefault();
            event.stopPropagation();
            showControls();

            const action = button.dataset.playerAction;
            if (action === 'toggle') {
                togglePlayback();
            } else if (action === 'mute') {
                const muted = media.muted || media.volume === 0;
                if (muted) {
                    media.muted = false;
                    if (media.volume === 0) {
                        media.volume = lastNonZeroVolume > 0 ? lastNonZeroVolume : 1;
                    }
                } else {
                    if (media.volume > 0) lastNonZeroVolume = media.volume;
                    media.muted = true;
                }
                updateMuteState();
            } else if (action === 'speed') {
                playbackRateIndex = (playbackRateIndex + 1) % playbackRates.length;
                const rate = playbackRates[playbackRateIndex];
                media.playbackRate = rate;
                const label = `${rate}×`;
                speedButton.textContent = label;
                speedButton.title = `Kecepatan ${label}`;
                speedButton.setAttribute('aria-label', `Kecepatan ${label}`);
            } else if (action === 'fullscreen' && isVideo) {
                if (document.fullscreenElement === wrapper) {
                    document.exitFullscreen?.().catch?.(() => {});
                } else if (wrapper.requestFullscreen) {
                    wrapper.requestFullscreen().catch(() => {
                        wrapper.setAttribute('data-player-error', 'fullscreen-unavailable');
                    });
                } else if (typeof media.webkitEnterFullscreen === 'function') {
                    media.webkitEnterFullscreen();
                }
            }
        });

        const runSingleTap = (wasHidden) => {
            if (!media.paused && wasHidden) {
                showControls();
                return;
            }
            togglePlayback();
            showControls();
        };

        wrapper.addEventListener('pointerdown', (event) => {
            if (event.target.closest('.creativo-player-controls')) {
                showControls();
                return;
            }
            if (event.pointerType === 'mouse' && event.button !== 0) return;

            pointerStart = {
                pointerId: event.pointerId,
                x: event.clientX,
                y: event.clientY,
                wasHidden: wrapper.classList.contains('is-controls-hidden')
            };
            showControls();
        });

        wrapper.addEventListener('pointerup', (event) => {
            if (!pointerStart || event.pointerId !== pointerStart.pointerId) return;
            if (event.target.closest('.creativo-player-controls')) {
                pointerStart = null;
                return;
            }

            const start = pointerStart;
            pointerStart = null;

            const moved = Math.hypot(event.clientX - start.x, event.clientY - start.y);
            if (moved > 18) return;

            event.preventDefault();
            event.stopPropagation();

            const bounds = wrapper.getBoundingClientRect();
            const zone = event.clientX < bounds.left + bounds.width / 2 ? 'left' : 'right';
            const now = Date.now();

            if (lastTap && now - lastTap.time <= DOUBLE_TAP_MS && lastTap.zone === zone) {
                if (pendingTapTimer !== null) window.clearTimeout(pendingTapTimer);
                pendingTapTimer = null;
                lastTap = null;
                jump(zone === 'left' ? -10 : 10);
                return;
            }

            if (pendingTapTimer !== null) {
                window.clearTimeout(pendingTapTimer);
                pendingTapTimer = null;
                if (lastTap) runSingleTap(lastTap.wasHidden);
            }

            lastTap = { time: now, zone, wasHidden: start.wasHidden };
            pendingTapTimer = window.setTimeout(() => {
                pendingTapTimer = null;
                const tap = lastTap;
                lastTap = null;
                if (tap) runSingleTap(tap.wasHidden);
            }, DOUBLE_TAP_MS + 20);
        });

        wrapper.addEventListener('pointercancel', () => {
            pointerStart = null;
        });

        wrapper.addEventListener('pointermove', (event) => {
            if (event.pointerType === 'mouse' || event.pointerType === 'pen') {
                showControls();
            }
        });

        wrapper.addEventListener('pointerleave', () => {
            if (!media.paused && !media.ended) {
                clearHideControlsTimer();
                hideControlsTimer = window.setTimeout(() => {
                    if (!media.paused && !seeking) wrapper.classList.add('is-controls-hidden');
                }, 700);
            }
        });

        wrapper.addEventListener('click', (event) => {
            if (event.target.closest('.creativo-player-controls')) return;
            event.preventDefault();
            event.stopPropagation();
        });

        wrapper.addEventListener('dblclick', (event) => {
            if (event.target.closest('.creativo-player-controls')) return;
            event.preventDefault();
            event.stopPropagation();
        });

        media.addEventListener('loadedmetadata', updateTime);
        media.addEventListener('durationchange', updateTime);
        media.addEventListener('timeupdate', updateTime);
        media.addEventListener('seeking', updateTime);
        media.addEventListener('seeked', () => {
            pendingSeekTarget = null;
            if (seekCommitFallbackTimer !== null) {
                window.clearTimeout(seekCommitFallbackTimer);
                seekCommitFallbackTimer = null;
            }
            updateTime();
        });
        media.addEventListener('play', () => {
            hasStarted = true;
            updatePlaybackState();
        });
        media.addEventListener('pause', updatePlaybackState);
        media.addEventListener('ended', updatePlaybackState);
        media.addEventListener('volumechange', updateMuteState);

        updateTime();
        updatePlaybackState();
        updateMuteState();
    };

    const belongsToPostSurface = (media) => Boolean(
        media.closest('.social-post-media, .social-post-audio, #postViewerModalContent')
    );

    const initializePlayersWithin = (container) => {
        if (!container) return;

        if (container.matches?.('video, audio') && belongsToPostSurface(container)) {
            initializePlayer(container);
        }

        container.querySelectorAll?.('video, audio').forEach((media) => {
            if (belongsToPostSurface(media)) initializePlayer(media);
        });
    };

    initializePlayersWithin(document);

    const modalContent = document.getElementById('postViewerModalContent');
    if (modalContent && 'MutationObserver' in window) {
        const observer = new MutationObserver((records) => {
            records.forEach((record) => {
                record.addedNodes.forEach((node) => {
                    if (node.nodeType === Node.ELEMENT_NODE) initializePlayersWithin(node);
                });
            });
        });
        observer.observe(modalContent, { childList: true, subtree: true });

        // Keep Post Viewer swipe navigation from interpreting player gestures as post swipes.
        modalContent.addEventListener('touchstart', (event) => {
            if (event.target.closest('.creativo-media-player')) {
                event.stopPropagation();
            }
        }, { capture: true, passive: true });
    }

    if (!window.creativoPlayerFullscreenListenerReady) {
        window.creativoPlayerFullscreenListenerReady = true;
        document.addEventListener('fullscreenchange', () => {
            document.querySelectorAll('.creativo-media-player--video').forEach((wrapper) => {
                const active = document.fullscreenElement === wrapper;
                wrapper.classList.toggle('is-fullscreen', active);
                const button = wrapper.querySelector('[data-player-action="fullscreen"]');
                if (button) {
                    button.textContent = active ? '⤢' : '⛶';
                    button.setAttribute('aria-label', active ? 'Keluar dari layar penuh' : 'Layar penuh');
                    button.title = active ? 'Keluar dari layar penuh' : 'Layar penuh';
                }
            });
        });
    }
})();
</script>
@endpush

@endsection

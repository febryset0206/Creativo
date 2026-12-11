@extends('layouts.app')

@section('title', 'Postingan Tersimpan')
@section('page-title', 'Postingan Tersimpan')

@push('styles')
<style>
    .saved-posts-page { width:100%; max-width:1080px; margin:0 auto; }
    .saved-posts-heading { margin-bottom:22px; }
    .saved-posts-heading h1 { margin:0 0 7px; color:var(--text-primary); font-size:22px; font-weight:850; }
    .saved-posts-heading p { margin:0; color:var(--text-secondary); font-size:12px; line-height:1.6; }
    .saved-post-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(245px,1fr)); gap:16px; }
    .saved-post-card { min-width:0; overflow:hidden; border:1px solid var(--border-subtle); border-radius:15px; background:var(--bg-surface); }
    .saved-post-media { position:relative; display:grid; place-items:center; width:100%; aspect-ratio:4/3; overflow:hidden; background:var(--bg-raised); color:var(--text-secondary); text-decoration:none; }
    .saved-post-media img { display:block; width:100%; height:100%; object-fit:cover; }
    .saved-post-media-placeholder { display:flex; flex-direction:column; align-items:center; justify-content:center; gap:8px; color:var(--text-secondary); font-size:12px; font-weight:750; }
    .saved-post-media-placeholder span:first-child { font-size:30px; line-height:1; }
    .saved-post-content { padding:13px; }
    .saved-post-creator { display:block; margin-bottom:6px; color:var(--text-muted); font-size:10px; text-decoration:none; }
    .saved-post-title { display:-webkit-box; overflow:hidden; min-height:40px; -webkit-box-orient:vertical; -webkit-line-clamp:2; color:var(--text-primary); font-size:13px; font-weight:800; line-height:1.5; text-decoration:none; overflow-wrap:anywhere; }
    .saved-post-meta { margin-top:7px; color:var(--text-muted); font-size:10px; }
    .saved-post-footer { display:flex; align-items:center; justify-content:stretch; margin-top:12px; padding-top:10px; border-top:1px solid var(--border-subtle); }
    .saved-post-footer .post-action-bar { gap:0; }
    .saved-post-footer .post-action-button { flex-basis:36px; width:36px; min-width:36px; }
    .saved-post-footer .post-action-count { width:36px; }
    .saved-post-footer .post-action-group { gap:0; }
    .saved-post-remove { appearance:none; display:inline-flex; align-items:center; gap:7px; min-height:32px; padding:0; border:0; background:transparent; color:var(--text-secondary); font:inherit; font-size:11px; font-weight:750; cursor:pointer; }
    .saved-post-remove[aria-pressed="true"] { color:#9b8cff; }
    .saved-post-remove:disabled { opacity:.55; cursor:wait; }
    .saved-post-empty { padding:48px 20px; border:1px dashed var(--border-strong); border-radius:16px; text-align:center; background:var(--bg-surface); }
    .saved-post-empty h2 { margin:0 0 8px; color:var(--text-primary); font-size:17px; }
    .saved-post-empty p { margin:0; color:var(--text-secondary); font-size:12px; }
    @media(max-width:600px) {
        .saved-posts-page { margin:-3px -14px 0; width:calc(100% + 28px); }
        .saved-posts-heading { padding:0 14px; }
        .saved-post-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px; }
        .saved-post-card { border-radius:11px; }
        .saved-post-content { padding:10px; }
        .saved-post-title { font-size:12px; }
        .saved-post-footer { margin-top:9px; }
    }
</style>
@endpush

@section('content')
<div class="saved-posts-page">
    <header class="saved-posts-heading">
        <h1>Postingan Tersimpan</h1>
        <p>Kumpulan karya yang kamu simpan agar mudah ditemukan kembali.</p>
    </header>

    @if($posts->isEmpty())
        <div class="saved-post-empty">
            <h2>Belum ada postingan tersimpan</h2>
            <p>Simpan karya yang kamu suka dari Beranda atau halaman detail postingan.</p>
            <a href="{{ route('explore') }}" class="primary-button" style="display:inline-flex;margin-top:16px">
                Jelajahi karya
            </a>
        </div>
    @else
        <div class="saved-post-grid" data-saved-post-grid>
            @foreach($posts as $post)
                @php
                    $creator = $post->freelancerProfile->user;
                    $handle = $creator->handle;
                    $profileUrl = $handle
                        ? route('freelancer.public-profile', ['handle' => $handle])
                        : route('explore');
                    $mediaUrl = request()->getSchemeAndHttpHost().'/storage/'.ltrim($post->media_path, '/');
                    $mediaKind = $post->media_type === 'mixed'
                        ? (str_starts_with((string) $post->mime_type, 'video/') ? 'video' : 'image')
                        : $post->media_type;
                @endphp

                <article class="saved-post-card" data-saved-post data-post-id="{{ $post->id }}">
                    <a
                        href="{{ route('portfolio.show', ['item' => $post->id]) }}"
                        data-post-modal-open
                        data-post-modal-url="{{ route('portfolio.show', ['item' => $post->id, 'modal' => 1]) }}"
                        class="saved-post-media"
                        aria-label="Buka postingan {{ $post->title }}"
                    >
                        @if($mediaKind === 'image')
                            <img src="{{ $mediaUrl }}" alt="{{ $post->title }}" loading="lazy">
                        @elseif($mediaKind === 'video')
                            <span class="saved-post-media-placeholder">
                                <span aria-hidden="true">▶</span>
                                Video
                            </span>
                        @else
                            <span class="saved-post-media-placeholder">
                                <span aria-hidden="true">♫</span>
                                Audio
                            </span>
                        @endif
                    </a>

                    <div class="saved-post-content">
                        <a href="{{ $profileUrl }}" class="saved-post-creator">
                            {{ $creator->name }}{{ $handle ? ' · @'.$handle : '' }}
                        </a>

                        <a
                            href="{{ route('portfolio.show', ['item' => $post->id]) }}"
                            data-post-modal-open
                            data-post-modal-url="{{ route('portfolio.show', ['item' => $post->id, 'modal' => 1]) }}"
                            class="saved-post-title"
                        >
                            {{ $post->title }}
                        </a>

                        <div class="saved-post-meta">
                            {{ $post->mainCategory->name ?? 'Karya' }}
                            @if($post->subCategory)
                                · {{ $post->subCategory->name }}
                            @endif
                            · Disimpan {{ $post->saved_at ? \Illuminate\Support\Carbon::parse($post->saved_at)->diffForHumans() : '' }}
                        </div>

                        <div class="saved-post-footer">
                            @include('partials.post-action-bar', ['post' => $post, 'variant' => 'saved'])
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div style="padding:18px 0 28px">
            {{ $posts->links() }}
        </div>
    @endif
</div>
@include('partials.post-viewer-modal')
@endsection

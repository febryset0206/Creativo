@php
    $creator = $post->freelancerProfile->user;
    $profileUrl = $creator->handle
        ? route('freelancer.public-profile', ['handle' => $creator->handle])
        : route('explore');
    $avatarPath = $creator->avatar_url;
    $avatarUrl = $avatarPath
        ? (str_starts_with($avatarPath, 'http') ? $avatarPath : request()->getSchemeAndHttpHost().'/storage/'.ltrim($avatarPath, '/'))
        : null;
    $mediaUrl = request()->getSchemeAndHttpHost().'/storage/'.ltrim($post->media_path, '/');
    $thumbnailPath = $post->thumbnail_path ?: ($post->media_type === 'image' ? $post->media_path : null);
    $thumbnailUrl = $thumbnailPath
        ? request()->getSchemeAndHttpHost().'/storage/'.ltrim($thumbnailPath, '/')
        : null;
    $mediaKind = $post->media_type === 'mixed'
        ? (str_starts_with((string) $post->mime_type, 'video/')
            ? 'video'
            : (str_starts_with((string) $post->mime_type, 'audio/') ? 'audio' : 'image'))
        : $post->media_type;
@endphp

<div class="post-detail-layout" data-post-detail-layout data-post-id="{{ $post->id }}" data-media-ratio="{{ $post->media_aspect_ratio ?? 1.5 }}" data-media-kind="{{ $mediaKind }}">
    <main class="post-detail-media-card">
        <div class="post-detail-media-stage">
            @if($mediaKind === 'video')
                <video src="{{ $mediaUrl }}" @if($thumbnailUrl) poster="{{ $thumbnailUrl }}" @endif controls playsinline preload="metadata"></video>
            @elseif($mediaKind === 'audio')
                <div class="post-detail-audio-card" @if($thumbnailUrl) style="background-image:linear-gradient(180deg,rgba(10,11,18,.12),rgba(10,11,18,.72)),url('{{ $thumbnailUrl }}');background-size:cover;background-position:center" @endif>
                    <div class="post-detail-audio-icon" aria-hidden="true">♫</div>
                    <h2 class="post-detail-audio-title">{{ $post->title }}</h2>
                    <audio src="{{ $mediaUrl }}" controls preload="metadata"></audio>
                </div>
            @else
                <button type="button" class="post-detail-image-trigger" id="openPostImageViewer" aria-label="Perbesar gambar {{ $post->title }}">
                    <img src="{{ $mediaUrl }}" alt="{{ $post->title }}" loading="eager">
                    <span class="post-detail-zoom-hint">Klik untuk memperbesar</span>
                </button>
            @endif
        </div>
    </main>

    <aside class="post-detail-info">
        <div class="post-detail-creator">
            <a class="post-detail-avatar" href="{{ $profileUrl }}" aria-label="Lihat profil {{ $creator->name }}">
                @if($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="">
                @else
                    {{ mb_strtoupper(mb_substr($creator->name, 0, 1)) }}
                @endif
            </a>
            <div style="min-width:0;flex:1">
                <a class="post-detail-creator-name" href="{{ $profileUrl }}">{{ $creator->name }}</a>
                <div class="post-detail-handle">{{ $creator->handle ? '@'.$creator->handle : 'Kreator' }}</div>
            </div>
            @if(!($isOwner ?? false) && $creator->handle)
                @auth
                    <button
                        type="button"
                        class="post-detail-follow"
                        data-follow-url="{{ route('freelancer.public-profile.follow', ['handle' => $creator->handle]) }}"
                        data-csrf="{{ csrf_token() }}"
                        aria-pressed="{{ ($isFollowing ?? false) ? 'true' : 'false' }}"
                    >{{ ($isFollowing ?? false) ? '✓ Mengikuti' : '+ Follow' }}</button>
                @else
                    <a class="post-detail-follow" href="{{ route('login') }}" style="display:inline-flex;align-items:center;text-decoration:none">+ Follow</a>
                @endauth
            @endif
            @include('partials.post-context-menu', ['post' => $post, 'isOwner' => (bool) ($isOwner ?? false)])
        </div>

        <h1 class="post-detail-title">{{ $post->title }}</h1>
        @if($post->description)
            <div class="post-detail-description">{{ $post->description }}</div>
        @endif

        <div class="post-detail-category">
            @if($post->mainCategory)
                <span class="post-detail-chip">{{ $post->mainCategory->name }}</span>
            @endif
            @if($post->subCategory)
                <span class="post-detail-chip">{{ $post->subCategory->name }}</span>
            @endif
        </div>

        <div class="post-detail-time">Dipublikasikan {{ $post->created_at->diffForHumans() }}</div>

        @if($isPublicPost ?? true)
            <div class="post-detail-actions">
                @include('partials.post-action-bar', ['post' => $post, 'variant' => 'detail'])
            </div>
        @else
            <div class="post-detail-private-note">Postingan ini {{ ($post->visibility ?? 'public') === 'private' ? 'bersifat pribadi' : 'tidak dipublikasikan ke feed' }}.</div>
        @endif
        <div class="post-detail-feedback" id="postDetailFeedback" aria-live="polite"></div>
    </aside>
</div>

@if($mediaKind === 'image')
    <div class="post-image-viewer" id="postImageViewer" aria-hidden="true">
        <span class="post-image-viewer-hint">Desktop: gulir untuk zoom · Hape: cubit untuk zoom</span>
        <button type="button" class="post-image-viewer-close" id="closePostImageViewer" aria-label="Tutup gambar">×</button>
        <img src="{{ $mediaUrl }}" alt="{{ $post->title }}" id="postViewerImage">
    </div>
@endif

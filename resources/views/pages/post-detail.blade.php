@extends('layouts.app')

@section('title', $post->title.' · Creativo')
@section('page-title', 'Detail Postingan')

@push('styles')
<style>
    .post-detail-wrap { width:100%; max-width:1180px; margin:0 auto; }
    .post-detail-back { display:inline-flex; align-items:center; gap:8px; margin:0 0 16px; color:var(--text-secondary); font-size:12px; font-weight:750; text-decoration:none; }
    .post-detail-back:hover { color:var(--text-primary); }
    .post-detail-layout { display:grid; grid-template-columns:minmax(0,1fr) 330px; gap:22px; align-items:start; }
    .post-detail-media-card, .post-detail-info { min-width:0; overflow:hidden; border:1px solid var(--border-subtle); border-radius:17px; background:var(--bg-surface); }
    .post-detail-media-stage { display:grid; place-items:center; min-height:340px; max-height:calc(100dvh - 150px); overflow:hidden; background:#09090d; }
    .post-detail-media-stage video { display:block; width:100%; max-height:calc(100dvh - 150px); object-fit:contain; background:#09090d; }
    .post-detail-media-stage audio { display:block; width:min(680px,calc(100% - 34px)); margin:30px 17px; }
    .post-detail-audio-card { width:100%; padding:42px 22px; background:linear-gradient(145deg,#252947,#11131f); text-align:center; }
    .post-detail-audio-icon { display:grid; place-items:center; width:66px; height:66px; margin:0 auto 17px; border:1px solid rgba(255,255,255,.16); border-radius:50%; background:rgba(255,255,255,.08); color:#d8d4ff; font-size:30px; }
    .post-detail-audio-title { margin:0 0 18px; color:#fff; font-size:15px; font-weight:800; overflow-wrap:anywhere; }
    .post-detail-audio-card audio { width:min(680px,100%); }
    .post-detail-image-trigger { position:relative; display:grid; place-items:center; width:100%; min-height:340px; max-height:calc(100dvh - 150px); padding:0; overflow:hidden; border:0; background:#09090d; cursor:zoom-in; }
    .post-detail-image-trigger img { display:block; width:100%; max-height:calc(100dvh - 150px); object-fit:contain; }
    .post-detail-zoom-hint { position:absolute; right:13px; bottom:13px; padding:7px 10px; border:1px solid rgba(255,255,255,.16); border-radius:999px; background:rgba(0,0,0,.56); color:#fff; font-size:10px; opacity:0; transition:opacity .18s ease; pointer-events:none; }
    .post-detail-image-trigger:hover .post-detail-zoom-hint, .post-detail-image-trigger:focus-visible .post-detail-zoom-hint { opacity:1; }
    .post-detail-info { padding:19px; }
    .post-detail-creator { display:flex; align-items:center; gap:11px; min-width:0; padding-bottom:16px; border-bottom:1px solid var(--border-subtle); }
    .post-detail-avatar { display:grid; place-items:center; width:46px; height:46px; flex:0 0 46px; overflow:hidden; border-radius:50%; background:var(--primary); color:#fff; font-size:17px; font-weight:850; }
    .post-detail-avatar img { width:100%; height:100%; object-fit:cover; }
    .post-detail-creator-name { display:block; color:var(--text-primary); font-size:13px; font-weight:850; text-decoration:none; overflow-wrap:anywhere; }
    .post-detail-handle { margin-top:4px; color:var(--text-muted); font-size:10px; }
    .post-detail-follow { min-height:34px; margin-left:auto; padding:0 12px; border:1px solid var(--border-strong); border-radius:999px; background:var(--bg-raised); color:var(--text-primary); font-size:11px; font-weight:800; white-space:nowrap; cursor:pointer; }
    .post-detail-follow[aria-pressed="true"] { border-color:rgba(88,101,242,.38); background:rgba(88,101,242,.14); color:#aeb6ff; }
    .post-detail-follow:disabled { opacity:.6; cursor:wait; }
    .post-detail-title { margin:18px 0 8px; color:var(--text-primary); font-size:20px; line-height:1.35; font-weight:850; overflow-wrap:anywhere; }
    .post-detail-description { color:var(--text-secondary); font-size:12px; line-height:1.8; white-space:pre-line; overflow-wrap:anywhere; }
    .post-detail-category { display:flex; flex-wrap:wrap; gap:6px; margin-top:15px; }
    .post-detail-chip { padding:6px 9px; border:1px solid var(--border-subtle); border-radius:999px; color:var(--text-secondary); font-size:10px; }
    .post-detail-time { margin-top:15px; color:var(--text-muted); font-size:10px; }
    .post-detail-actions { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:18px; padding-top:14px; border-top:1px solid var(--border-subtle); }
    .post-detail-actions-left, .post-detail-actions-right { display:flex; align-items:center; gap:17px; min-width:0; }
    .post-detail-actions-right { margin-left:auto; }
    .post-detail-action { appearance:none; display:inline-flex; align-items:center; justify-content:center; gap:7px; min-height:36px; padding:0; border:0; border-radius:8px; background:transparent; color:var(--text-secondary); font:inherit; font-size:12px; font-weight:750; text-decoration:none; cursor:pointer; transition:color .15s ease,opacity .15s ease; }
    .post-detail-action:hover { color:var(--text-primary); }
    .post-detail-action[aria-pressed="true"] { color:#f06b89; }
    .post-detail-action.recommend[aria-pressed="true"] { color:#9b8cff; }
    .post-detail-action.save[aria-pressed="true"] { color:#9b8cff; }
    .post-detail-action:focus-visible { outline:2px solid var(--primary); outline-offset:4px; }
    .post-detail-action:disabled { opacity:.55; cursor:wait; }
    .post-detail-feedback { min-height:17px; margin-top:12px; color:var(--text-muted); font-size:10px; line-height:1.5; }
    .post-image-viewer { position:fixed; inset:0; z-index:10050; display:none; align-items:center; justify-content:center; padding:56px 20px 20px; background:rgba(4,5,10,.96); }
    .post-image-viewer.open { display:flex; }
    .post-image-viewer img { display:block; max-width:94vw; max-height:88dvh; object-fit:contain; transform:scale(1); transform-origin:center center; transition:transform .16s ease; touch-action:none; user-select:none; -webkit-user-drag:none; }
    .post-image-viewer-close { position:absolute; top:calc(env(safe-area-inset-top,0px) + 14px); right:18px; display:grid; place-items:center; width:42px; height:42px; border:1px solid rgba(255,255,255,.2); border-radius:50%; background:rgba(255,255,255,.1); color:#fff; font-size:25px; cursor:pointer; }
    .post-image-viewer-hint { position:absolute; top:calc(env(safe-area-inset-top,0px) + 25px); left:20px; color:rgba(255,255,255,.62); font-size:10px; }
    @media(max-width:850px) {
        .post-detail-layout { grid-template-columns:minmax(0,1fr); gap:12px; }
        .post-detail-media-stage, .post-detail-image-trigger { min-height:260px; max-height:72dvh; }
        .post-detail-media-stage video, .post-detail-image-trigger img { max-height:72dvh; }
        .post-detail-info { padding:16px; }
    }
    @media(max-width:600px) {
        .post-detail-wrap { margin:-4px -14px 0; width:calc(100% + 28px); }
        .post-detail-back { margin:0 14px 12px; }
        .post-detail-media-card, .post-detail-info { border-left:0; border-right:0; border-radius:0; }
        .post-detail-media-stage, .post-detail-image-trigger { min-height:220px; max-height:65dvh; }
        .post-detail-media-stage video, .post-detail-image-trigger img { max-height:65dvh; }
        .post-detail-info { padding:16px 14px 22px; }
        .post-detail-title { font-size:18px; }
        .post-image-viewer { padding:60px 8px 12px; }
        .post-image-viewer img { max-width:100vw; max-height:84dvh; }
        .post-image-viewer-hint { display:none; }
    }
    @media(prefers-reduced-motion:reduce) {
        .post-detail-action, .post-detail-zoom-hint, .post-image-viewer img { transition:none; }
    }
</style>
@endpush

@section('content')
<div class="post-detail-wrap">
    <a class="post-detail-back" href="{{ $backUrl }}">← {{ $backLabel }}</a>
    @include('partials.post-viewer-content')
</div>
@include('partials.post-viewer-modal')
@endsection

@push('scripts')
<script>
(() => {
    const feedback = document.getElementById('postDetailFeedback');
    const notify = (message) => {
        if (feedback) feedback.textContent = message || '';
    };

    document.addEventListener('click', async (event) => {
        const interaction = event.target.closest('[data-post-interaction]');
        if (interaction) {
            if (interaction.disabled) return;
            interaction.disabled = true;

            try {
                const response = await fetch(interaction.dataset.url, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': interaction.dataset.csrf
                    }
                });
                const payload = await response.json().catch(() => ({}));
                if (!response.ok) throw new Error(payload.message || 'Interaksi gagal disimpan.');

                interaction.setAttribute('aria-pressed', payload.active ? 'true' : 'false');
                const count = interaction.querySelector('[data-count]');
                if (count) count.textContent = new Intl.NumberFormat('id-ID').format(Number(payload.count || 0));
                notify(payload.active ? 'Interaksi berhasil ditambahkan.' : 'Interaksi berhasil dibatalkan.');
            } catch (error) {
                notify(error.message || 'Terjadi kesalahan. Coba lagi.');
            } finally {
                interaction.disabled = false;
            }
            return;
        }

        const follow = event.target.closest('[data-follow-url]');
        if (follow) {
            if (follow.disabled) return;
            const wasFollowing = follow.getAttribute('aria-pressed') === 'true';
            follow.disabled = true;

            try {
                const response = await fetch(follow.dataset.followUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': follow.dataset.csrf
                    }
                });
                const payload = await response.json().catch(() => ({}));
                if (!response.ok || !payload.success) throw new Error(payload.message || 'Status Follow gagal diperbarui.');

                follow.setAttribute('aria-pressed', payload.is_following ? 'true' : 'false');
                follow.textContent = payload.is_following ? '✓ Mengikuti' : '+ Follow';
                notify(payload.message || 'Status Follow berhasil diperbarui.');
            } catch (error) {
                follow.setAttribute('aria-pressed', wasFollowing ? 'true' : 'false');
                notify(error.message || 'Terjadi kesalahan. Coba lagi.');
            } finally {
                follow.disabled = false;
            }
            return;
        }

        const share = event.target.closest('[data-share-url]');
        if (share) {
            const url = new URL(share.dataset.shareUrl, window.location.origin).href;
            try {
                if (navigator.share) {
                    await navigator.share({ title: share.dataset.shareTitle, url });
                } else if (navigator.clipboard?.writeText) {
                    await navigator.clipboard.writeText(url);
                    notify('Link postingan berhasil disalin.');
                } else {
                    window.prompt('Salin link postingan ini:', url);
                }
            } catch (error) {
                if (error.name !== 'AbortError') notify('Link belum berhasil dibagikan.');
            }
        }
    });

    const viewer = document.getElementById('postImageViewer');
    const openButton = document.getElementById('openPostImageViewer');
    const closeButton = document.getElementById('closePostImageViewer');
    const viewerImage = document.getElementById('postViewerImage');

    if (viewer && openButton && closeButton && viewerImage) {
        let zoomScale = 1;
        let pinchStartDistance = 0;
        let pinchStartScale = 1;
        let isPinching = false;

        const setZoom = (value, origin = '50% 50%') => {
            zoomScale = Math.min(2.2, Math.max(1, value));
            viewerImage.style.transformOrigin = origin;
            viewerImage.style.transform = `scale(${zoomScale})`;
        };

        const openViewer = () => {
            setZoom(1);
            viewer.classList.add('open');
            viewer.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        };

        const closeViewer = () => {
            viewer.classList.remove('open');
            viewer.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            setZoom(1);
        };

        openButton.addEventListener('click', openViewer);
        closeButton.addEventListener('click', closeViewer);
        viewer.addEventListener('click', (event) => {
            if (event.target === viewer) closeViewer();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && viewer.classList.contains('open')) closeViewer();
        });

        viewer.addEventListener('wheel', (event) => {
            if (!viewer.classList.contains('open')) return;
            event.preventDefault();
            const bounds = viewerImage.getBoundingClientRect();
            const x = ((event.clientX - bounds.left) / Math.max(1, bounds.width)) * 100;
            const y = ((event.clientY - bounds.top) / Math.max(1, bounds.height)) * 100;
            setZoom(zoomScale + (event.deltaY < 0 ? 0.16 : -0.16), `${x}% ${y}%`);
        }, { passive: false });

        viewerImage.addEventListener('dblclick', (event) => {
            event.preventDefault();
            setZoom(zoomScale > 1 ? 1 : 1.8);
        });

        const touchDistance = (touches) => {
            const dx = touches[0].clientX - touches[1].clientX;
            const dy = touches[0].clientY - touches[1].clientY;
            return Math.hypot(dx, dy);
        };

        viewerImage.addEventListener('touchstart', (event) => {
            if (event.touches.length === 2) {
                pinchStartDistance = touchDistance(event.touches);
                pinchStartScale = zoomScale;
                isPinching = true;
                event.preventDefault();
            }
        }, { passive: false });

        viewerImage.addEventListener('touchmove', (event) => {
            if (isPinching && event.touches.length === 2 && pinchStartDistance > 0) {
                event.preventDefault();
                setZoom(pinchStartScale * (touchDistance(event.touches) / pinchStartDistance));
            }
        }, { passive: false });

        viewerImage.addEventListener('touchend', (event) => {
            if (isPinching && event.touches.length < 2) {
                isPinching = false;
                pinchStartDistance = 0;
                setTimeout(() => setZoom(1), 120);
            }
        });
    }
})();
</script>
@endpush

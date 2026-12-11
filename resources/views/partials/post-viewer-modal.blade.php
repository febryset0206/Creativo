@push('styles')
<style>
    .post-viewer-modal { position:fixed; inset:0; z-index:12000; display:none; align-items:center; justify-content:center; padding:3vh 2.5vw; background:rgba(3,4,9,.78); backdrop-filter:blur(9px); }
    .post-viewer-modal.open { display:flex; }
    .post-viewer-dialog { position:relative; width:min(1480px,95vw); height:min(940px,94vh); overflow:hidden; border:1px solid var(--border-strong); border-radius:20px; background:var(--bg-surface); box-shadow:0 30px 110px rgba(0,0,0,.55); }
    .post-viewer-content { width:100%; height:100%; min-height:0; overflow:hidden; }
    .post-viewer-content .post-detail-layout { display:grid; grid-template-columns:minmax(0,1.45fr) minmax(330px,.75fr); gap:0; width:100%; height:100%; min-height:0; align-items:stretch; }
    .post-viewer-content .post-detail-media-card { display:flex; align-items:stretch; justify-content:center; min-width:0; min-height:0; border:0; border-right:1px solid var(--border-subtle); border-radius:0; background:#08090e; }
    .post-viewer-content .post-detail-media-stage { display:grid; place-items:center; width:100%; height:100%; min-height:0; max-height:none; overflow:hidden; background:#08090e; }
    .post-viewer-content .post-detail-media-stage video { display:block; width:100%; height:100%; max-height:none; object-fit:contain; background:#08090e; }
    .post-viewer-content .post-detail-media-stage audio { width:min(680px,calc(100% - 34px)); margin:30px 17px; }
    .post-viewer-content .post-detail-image-trigger { position:relative; display:grid; place-items:center; width:100%; height:100%; min-height:0; max-height:none; padding:16px; overflow:hidden; border:0; background:#08090e; cursor:zoom-in; }
    .post-viewer-content .post-detail-image-trigger img { display:block; max-width:100%; max-height:100%; width:auto; height:auto; object-fit:contain; }
    .post-viewer-content .post-detail-audio-card { width:100%; padding:42px 22px; background:linear-gradient(145deg,#252947,#11131f); text-align:center; }
    .post-viewer-content .post-detail-audio-icon { display:grid; place-items:center; width:66px; height:66px; margin:0 auto 17px; border:1px solid rgba(255,255,255,.16); border-radius:50%; background:rgba(255,255,255,.08); color:#d8d4ff; font-size:30px; }
    .post-viewer-content .post-detail-audio-title { margin:0 0 18px; color:#fff; font-size:15px; font-weight:800; overflow-wrap:anywhere; }
    .post-viewer-content .post-detail-audio-card audio { width:min(680px,100%); }
    .post-viewer-content .post-detail-info { min-width:0; min-height:0; overflow-y:auto; padding:24px; border:0; border-radius:0; background:var(--bg-surface); }
    .post-viewer-content .post-detail-creator { display:flex; align-items:center; gap:11px; min-width:0; padding-bottom:17px; border-bottom:1px solid var(--border-subtle); }
    .post-viewer-content .post-detail-avatar { display:grid; place-items:center; width:46px; height:46px; flex:0 0 46px; overflow:hidden; border-radius:50%; background:var(--primary); color:#fff; font-size:17px; font-weight:850; text-decoration:none; }
    .post-viewer-content .post-detail-avatar img { width:100%; height:100%; object-fit:cover; }
    .post-viewer-content .post-detail-creator-name { display:block; color:var(--text-primary); font-size:13px; font-weight:850; text-decoration:none; overflow-wrap:anywhere; }
    .post-viewer-content .post-detail-handle { margin-top:4px; color:var(--text-muted); font-size:10px; }
    .post-viewer-content .post-detail-follow { min-height:34px; margin-left:auto; padding:0 12px; border:1px solid var(--border-strong); border-radius:999px; background:var(--bg-raised); color:var(--text-primary); font-size:11px; font-weight:800; white-space:nowrap; cursor:pointer; }
    .post-viewer-content .post-detail-follow[aria-pressed="true"] { border-color:rgba(88,101,242,.38); background:rgba(88,101,242,.14); color:#aeb6ff; }
    .post-viewer-content .post-detail-title { margin:20px 0 9px; color:var(--text-primary); font-size:22px; line-height:1.35; font-weight:850; overflow-wrap:anywhere; }
    .post-viewer-content .post-detail-description { color:var(--text-secondary); font-size:13px; line-height:1.85; white-space:pre-line; overflow-wrap:anywhere; }
    .post-viewer-content .post-detail-category { display:flex; flex-wrap:wrap; gap:6px; margin-top:17px; }
    .post-viewer-content .post-detail-chip { padding:6px 9px; border:1px solid var(--border-subtle); border-radius:999px; color:var(--text-secondary); font-size:10px; }
    .post-viewer-content .post-detail-time { margin-top:16px; color:var(--text-muted); font-size:10px; }
    .post-viewer-content .post-detail-actions { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:20px; padding-top:15px; border-top:1px solid var(--border-subtle); }
    .post-viewer-content .post-detail-actions-left, .post-viewer-content .post-detail-actions-right { display:flex; align-items:center; gap:16px; min-width:0; }
    .post-viewer-content .post-detail-actions-right { margin-left:auto; }
    .post-action-bar { display:flex; align-items:center; justify-content:space-between; gap:12px; width:100%; min-width:0; }
    .post-action-group { display:flex; align-items:center; gap:8px; min-width:0; }
    .post-action-group--right { margin-left:auto; }
    .post-action-button { appearance:none; display:flex; flex:0 0 48px; flex-direction:column; align-items:center; justify-content:center; gap:3px; width:48px; min-width:48px; min-height:49px; padding:2px 0; border:0; border-radius:9px; background:transparent; color:var(--text-secondary); font:inherit; text-decoration:none; cursor:pointer; transition:color .15s ease,background .15s ease,opacity .15s ease; }
    .post-action-button:hover { background:var(--bg-raised); color:var(--text-primary); }
    .post-action-button:focus-visible { outline:2px solid var(--primary); outline-offset:3px; }
    .post-action-icon { display:block; width:19px; height:19px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; transition:fill .15s ease,transform .15s ease; }
    .post-action-count { display:block; width:48px; min-height:13px; color:currentColor; font-size:10px; font-weight:750; line-height:13px; letter-spacing:0; text-align:center; white-space:nowrap; font-variant-numeric:tabular-nums; }
    .post-action-button[aria-pressed="true"] .post-action-icon { fill:currentColor; }
    .post-action-button.post-action-like[aria-pressed="true"] { color:#f06b89; }
    .post-action-button.post-action-recommend[aria-pressed="true"], .post-action-button.post-action-save[aria-pressed="true"] { color:#a99aff; }
    .post-action-button.post-action-share .post-action-icon { fill:none !important; }
    .post-action-button:disabled { opacity:.55; cursor:wait; }
    .post-action-bar--overlay { width:max-content; max-width:calc(100vw - 20px); gap:5px; padding:4px 6px; border:1px solid rgba(255,255,255,.16); border-radius:13px; background:rgba(12,13,22,.78); color:#fff; box-shadow:0 8px 24px #0005; backdrop-filter:blur(13px); }
    .post-action-bar--overlay .post-action-group { gap:4px; }
    .post-action-bar--overlay .post-action-button { color:rgba(255,255,255,.86); }
    .post-action-bar--overlay .post-action-button:hover { background:rgba(255,255,255,.12); color:#fff; }
    .post-action-bar--overlay .post-action-button.post-action-like[aria-pressed="true"] { color:#ff8aa4; }
    .post-action-bar--overlay .post-action-button.post-action-recommend[aria-pressed="true"], .post-action-bar--overlay .post-action-button.post-action-save[aria-pressed="true"] { color:#c5baff; }
    .post-action-bar--detail { padding:0; }
    .post-action-bar--saved { justify-content:flex-start; }
    .post-action-bar--saved .post-action-group--right { margin-left:auto; }
    @media(max-width:520px) {
        .post-action-group { gap:4px; }
        .post-action-bar--detail .post-action-button { flex-basis:44px; width:44px; min-width:44px; }
        .post-action-bar--detail .post-action-count { width:44px; }
    }
    .post-viewer-content .post-detail-action { appearance:none; display:inline-flex; align-items:center; justify-content:center; gap:7px; min-height:36px; padding:0; border:0; border-radius:8px; background:transparent; color:var(--text-secondary); font:inherit; font-size:12px; font-weight:750; text-decoration:none; cursor:pointer; }
    .post-viewer-content .post-detail-action:hover { color:var(--text-primary); }
    .post-viewer-content .post-detail-action[aria-pressed="true"] { color:#f06b89; }
    .post-viewer-content .post-detail-action.recommend[aria-pressed="true"], .post-viewer-content .post-detail-action.save[aria-pressed="true"] { color:#9b8cff; }
    .post-viewer-content .post-detail-action:disabled { opacity:.55; cursor:wait; }
    .post-viewer-content .post-detail-feedback { min-height:18px; margin-top:12px; color:var(--text-muted); font-size:10px; line-height:1.5; }
    .post-viewer-close { position:absolute; top:13px; right:13px; z-index:4; display:grid; place-items:center; width:40px; height:40px; border:1px solid rgba(255,255,255,.22); border-radius:50%; background:rgba(10,11,18,.72); color:#fff; font-size:24px; line-height:1; cursor:pointer; box-shadow:0 3px 15px rgba(0,0,0,.25); }
    .post-viewer-close:hover { background:rgba(38,40,54,.95); }
    .post-viewer-loading, .post-viewer-error { display:grid; place-items:center; width:100%; height:100%; padding:30px; color:var(--text-secondary); text-align:center; font-size:13px; }
    .post-viewer-content .post-image-viewer { position:fixed; inset:0; z-index:12020; display:none; align-items:center; justify-content:center; padding:56px 20px 20px; background:rgba(4,5,10,.97); }
    .post-viewer-content .post-image-viewer.open { display:flex; }
    .post-viewer-content .post-image-viewer img { display:block; max-width:94vw; max-height:88dvh; object-fit:contain; transform:scale(1); transform-origin:center center; transition:transform .16s ease; touch-action:none; user-select:none; -webkit-user-drag:none; }
    .post-viewer-content .post-image-viewer-close { position:absolute; top:calc(env(safe-area-inset-top,0px) + 14px); right:18px; display:grid; place-items:center; width:42px; height:42px; border:1px solid rgba(255,255,255,.2); border-radius:50%; background:rgba(255,255,255,.1); color:#fff; font-size:25px; cursor:pointer; }
    .post-viewer-content .post-image-viewer-hint { position:absolute; top:calc(env(safe-area-inset-top,0px) + 25px); left:20px; color:rgba(255,255,255,.62); font-size:10px; }
    .social-post-open, .fpv-post-open { display:inline-flex; align-items:center; gap:6px; color:var(--text-secondary); font-size:11px; font-weight:750; text-decoration:none; }
    .social-post-open:hover, .fpv-post-open:hover { color:var(--text-primary); }
    .social-post-media-link { display:flex; align-items:center; justify-content:center; width:100%; max-height:680px; overflow:hidden; background:#09090d; }
    .social-post-media-link img { display:block; width:100%; max-height:680px; object-fit:contain; }
    .fpv-post-open-overlay { position:absolute; right:10px; top:10px; z-index:2; padding:7px 10px; border:1px solid rgba(255,255,255,.2); border-radius:999px; background:rgba(0,0,0,.68); color:#fff; font-size:10px; font-weight:800; text-decoration:none; backdrop-filter:blur(8px); }
    @media(max-width:850px) {
        .post-viewer-modal { padding:0; }
        .post-viewer-dialog { width:100vw; height:100dvh; max-height:100dvh; border:0; border-radius:0; }
        .post-viewer-content { overflow-y:auto; overscroll-behavior:contain; }
        .post-viewer-content .post-detail-layout { display:flex; flex-direction:column; height:auto; min-height:100%; gap:0; }
        .post-viewer-content .post-detail-media-card { width:100%; height:min(48dvh,520px); min-height:250px; flex:0 0 auto; border:0; border-bottom:1px solid var(--border-subtle); }
        .post-viewer-content .post-detail-media-stage { height:100%; min-height:250px; max-height:48dvh; }
        .post-viewer-content .post-detail-media-stage video { max-height:48dvh; }
        .post-viewer-content .post-detail-image-trigger { min-height:250px; max-height:48dvh; padding:10px; }
        .post-viewer-content .post-detail-info { overflow:visible; padding:19px 18px max(28px,env(safe-area-inset-bottom)); }
        .post-viewer-close { position:fixed; top:calc(env(safe-area-inset-top,0px) + 12px); right:12px; }
    }
    @media(max-width:520px) {
        .post-viewer-content .post-detail-media-card { height:42dvh; min-height:220px; }
        .post-viewer-content .post-detail-media-stage, .post-viewer-content .post-detail-image-trigger { min-height:220px; max-height:42dvh; }
        .post-viewer-content .post-detail-media-stage video { max-height:42dvh; }
        .post-viewer-content .post-detail-info { padding:16px 14px max(26px,env(safe-area-inset-bottom)); }
        .post-viewer-content .post-detail-title { font-size:19px; }
        .post-viewer-content .post-detail-actions-left, .post-viewer-content .post-detail-actions-right { gap:12px; }
        .post-viewer-content .post-detail-action { font-size:11px; }
        .post-viewer-content .post-image-viewer { padding:60px 8px 12px; }
        .post-viewer-content .post-image-viewer img { max-width:100vw; max-height:84dvh; }
        .post-viewer-content .post-image-viewer-hint { display:none; }
    }
    @media(prefers-reduced-motion:reduce) { .post-viewer-content .post-image-viewer img { transition:none; } }
</style>
@endpush

<div class="post-viewer-modal" id="postViewerModal" aria-hidden="true">
    <div class="post-viewer-dialog" role="dialog" aria-modal="true" aria-label="Detail postingan">
        <button type="button" class="post-viewer-close" data-post-modal-close aria-label="Tutup postingan">×</button>
        <div class="post-viewer-content" id="postViewerModalContent">
            <div class="post-viewer-loading">Pilih postingan untuk melihat detailnya.</div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(() => {
    const modal = document.getElementById('postViewerModal');
    const content = document.getElementById('postViewerModalContent');
    if (!modal || !content || modal.dataset.ready === '1') return;
    modal.dataset.ready = '1';

    let savedBodyOverflow = '';
    let previousFocus = null;
    let activeRequest = null;

    const setFeedback = (message) => {
        const feedback = content.querySelector('#postDetailFeedback');
        if (feedback) feedback.textContent = message || '';
    };

    const closeImageViewer = () => {
        const viewer = content.querySelector('#postImageViewer');
        const image = content.querySelector('#postViewerImage');
        if (!viewer) return false;
        viewer.classList.remove('open');
        viewer.setAttribute('aria-hidden', 'true');
        if (image) {
            image.style.transform = 'scale(1)';
            image.style.transformOrigin = '50% 50%';
        }
        return true;
    };

    const closeModal = () => {
        if (!modal.classList.contains('open')) return;
        if (activeRequest) activeRequest.abort();
        content.querySelectorAll('video, audio').forEach((media) => media.pause?.());
        closeImageViewer();
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = savedBodyOverflow;
        content.innerHTML = '<div class="post-viewer-loading">Pilih postingan untuk melihat detailnya.</div>';
        previousFocus?.focus?.();
    };

    const openModal = async (trigger) => {
        const fullUrl = trigger.getAttribute('href');
        const modalUrl = trigger.dataset.postModalUrl;
        if (!fullUrl || !modalUrl) return;

        if (activeRequest) activeRequest.abort();
        activeRequest = new AbortController();
        previousFocus = trigger;
        if (!modal.classList.contains('open')) {
            savedBodyOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
        }
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        content.innerHTML = '<div class="post-viewer-loading">Memuat postingan…</div>';

        try {
            const response = await fetch(modalUrl, {
                method: 'GET',
                credentials: 'same-origin',
                signal: activeRequest.signal,
                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!response.ok) throw new Error('Postingan tidak dapat dibuka.');
            const html = await response.text();
            content.innerHTML = html;
            content.scrollTop = 0;
            content.querySelector('.post-viewer-content')?.focus?.();
        } catch (error) {
            if (error.name === 'AbortError') return;
            closeModal();
            window.location.href = fullUrl;
        }
    };

    const postRequest = async (button, url, method = 'POST') => {
        const response = await fetch(url, {
            method,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': button.dataset.csrf || ''
            }
        });
        const payload = await response.json().catch(() => ({}));
        if (!response.ok || payload.success === false) {
            throw new Error(payload.message || 'Aksi belum berhasil. Coba lagi.');
        }
        return payload;
    };

    const compactCount = (value) => {
        const number = Math.max(0, Number(value) || 0);
        if (number < 1000) return String(Math.floor(number));
        const units = [
            { value: 1_000_000_000, suffix: 'B' },
            { value: 1_000_000, suffix: 'M' },
            { value: 1_000, suffix: 'K' }
        ];
        let unit = units.find((entry) => number >= entry.value) || units[2];
        let scaled = Math.round((number / unit.value) * 10) / 10;
        if (scaled >= 1000) {
            const index = units.indexOf(unit);
            unit = units[Math.max(0, index - 1)];
            scaled = Math.round((number / unit.value) * 10) / 10;
        }
        return `${Number.isInteger(scaled) ? scaled : scaled.toFixed(1)}${unit.suffix}`;
    };

    const postIdFor = (element) => element.closest('[data-post-id]')?.dataset.postId || null;

    const updatePostPeers = (postId, selector, update) => {
        if (!postId) return;
        document.querySelectorAll('[data-post-id]').forEach((container) => {
            if (container.dataset.postId !== String(postId)) return;
            container.querySelectorAll(selector).forEach((peer) => update(peer, container));
        });
    };

    const updateButtonCount = (button, selector, count) => {
        const node = button.querySelector(selector);
        if (node) node.textContent = compactCount(count);
    };

    const feedbackFor = (message) => {
        if (modal.classList.contains('open')) setFeedback(message);
    };

    const setupImageZoom = () => {
        const viewer = content.querySelector('#postImageViewer');
        const openButton = content.querySelector('#openPostImageViewer');
        const closeButton = content.querySelector('#closePostImageViewer');
        const image = content.querySelector('#postViewerImage');
        if (!viewer || !openButton || !closeButton || !image) return;

        let scale = 1;
        let pinchDistance = 0;
        let pinchScale = 1;
        let pinching = false;
        const setScale = (value, origin = '50% 50%') => {
            scale = Math.min(2.4, Math.max(1, value));
            image.style.transformOrigin = origin;
            image.style.transform = `scale(${scale})`;
        };
        const show = () => {
            setScale(1);
            viewer.classList.add('open');
            viewer.setAttribute('aria-hidden', 'false');
        };
        const hide = () => {
            viewer.classList.remove('open');
            viewer.setAttribute('aria-hidden', 'true');
            setScale(1);
        };
        openButton.addEventListener('click', show);
        closeButton.addEventListener('click', hide);
        viewer.addEventListener('click', (event) => { if (event.target === viewer) hide(); });
        viewer.addEventListener('wheel', (event) => {
            if (!viewer.classList.contains('open')) return;
            event.preventDefault();
            const bounds = image.getBoundingClientRect();
            const x = ((event.clientX - bounds.left) / Math.max(1, bounds.width)) * 100;
            const y = ((event.clientY - bounds.top) / Math.max(1, bounds.height)) * 100;
            setScale(scale + (event.deltaY < 0 ? .16 : -.16), `${x}% ${y}%`);
        }, { passive: false });
        image.addEventListener('dblclick', (event) => {
            event.preventDefault();
            setScale(scale > 1 ? 1 : 1.8);
        });
        const distance = (touches) => Math.hypot(
            touches[0].clientX - touches[1].clientX,
            touches[0].clientY - touches[1].clientY
        );
        image.addEventListener('touchstart', (event) => {
            if (event.touches.length === 2) {
                pinchDistance = distance(event.touches);
                pinchScale = scale;
                pinching = true;
                event.preventDefault();
            }
        }, { passive: false });
        image.addEventListener('touchmove', (event) => {
            if (pinching && event.touches.length === 2 && pinchDistance > 0) {
                event.preventDefault();
                setScale(pinchScale * (distance(event.touches) / pinchDistance));
            }
        }, { passive: false });
        image.addEventListener('touchend', (event) => {
            if (pinching && event.touches.length < 2) {
                pinching = false;
                pinchDistance = 0;
                window.setTimeout(() => setScale(1), 120);
            }
        });
    };

    document.addEventListener('click', async (event) => {
        const interaction = event.target.closest('[data-post-interaction]');
        if (interaction) {
            event.preventDefault();
            event.stopImmediatePropagation();
            if (interaction.disabled) return;
            interaction.disabled = true;
            const postId = postIdFor(interaction);
            const type = interaction.dataset.type;
            try {
                const payload = await postRequest(interaction, interaction.dataset.url);
                const selector = `[data-post-interaction][data-type="${type}"]`;
                updatePostPeers(postId, selector, (peer) => {
                    peer.setAttribute('aria-pressed', payload.active ? 'true' : 'false');
                    updateButtonCount(peer, '[data-count]', payload.count);
                });
                feedbackFor(payload.active ? 'Interaksi berhasil ditambahkan.' : 'Interaksi berhasil dibatalkan.');
            } catch (error) {
                feedbackFor(error.message);
                if (!modal.classList.contains('open')) window.alert(error.message);
            } finally {
                interaction.disabled = false;
            }
            return;
        }

        const save = event.target.closest('[data-post-save]');
        if (save) {
            event.preventDefault();
            event.stopImmediatePropagation();
            if (save.disabled) return;
            save.disabled = true;
            const postId = postIdFor(save);
            try {
                const payload = await postRequest(save, save.dataset.saveUrl);
                updatePostPeers(postId, '[data-post-save]', (peer, container) => {
                    peer.setAttribute('aria-pressed', payload.active ? 'true' : 'false');
                    peer.title = payload.active ? 'Hapus dari tersimpan' : 'Simpan';
                    updateButtonCount(peer, '[data-save-count]', payload.count);
                    if (!payload.active && peer.hasAttribute('data-remove-card-on-unsave')) {
                        container.remove();
                    }
                });
                feedbackFor(payload.active ? 'Postingan disimpan.' : 'Postingan dihapus dari koleksi tersimpan.');
            } catch (error) {
                feedbackFor(error.message);
                if (!modal.classList.contains('open')) window.alert(error.message);
            } finally {
                save.disabled = false;
            }
            return;
        }

        const share = event.target.closest('[data-share-url]');
        if (share) {
            event.preventDefault();
            event.stopImmediatePropagation();
            const url = new URL(share.dataset.shareUrl, window.location.origin).href;
            try {
                let shared = false;
                if (navigator.share) {
                    await navigator.share({ title: share.dataset.shareTitle || 'Creativo', url });
                    shared = true;
                } else if (navigator.clipboard?.writeText) {
                    await navigator.clipboard.writeText(url);
                    shared = true;
                    feedbackFor('Link postingan berhasil disalin.');
                } else {
                    window.prompt('Salin link postingan ini:', url);
                }

                if (shared && share.dataset.shareCountUrl) {
                    const payload = await postRequest(share, share.dataset.shareCountUrl);
                    const postId = postIdFor(share);
                    updatePostPeers(postId, '[data-share-url]', (peer) => {
                        updateButtonCount(peer, '[data-share-count]', payload.count);
                    });
                }
            } catch (error) {
                if (error.name !== 'AbortError') {
                    feedbackFor('Link belum berhasil dibagikan.');
                    if (!modal.classList.contains('open')) window.alert('Link belum berhasil dibagikan.');
                }
            }
            return;
        }

        const follow = event.target.closest('[data-follow-url]');
        if (follow && modal.contains(follow)) {
            event.preventDefault();
            event.stopImmediatePropagation();
            if (follow.disabled) return;
            follow.disabled = true;
            try {
                const payload = await postRequest(follow, follow.dataset.followUrl);
                if (!payload.success) throw new Error(payload.message || 'Status Follow gagal diperbarui.');
                follow.setAttribute('aria-pressed', payload.is_following ? 'true' : 'false');
                follow.textContent = payload.is_following ? '✓ Mengikuti' : '+ Follow';
                setFeedback(payload.message || 'Status Follow berhasil diperbarui.');
            } catch (error) {
                setFeedback(error.message);
            } finally {
                follow.disabled = false;
            }
            return;
        }

        const trigger = event.target.closest('[data-post-modal-open]');
        if (trigger) {
            event.preventDefault();
            await openModal(trigger);
            setupImageZoom();
            return;
        }

        if (modal.classList.contains('open') && (event.target.closest('[data-post-modal-close]') || event.target === modal)) {
            event.preventDefault();
            closeModal();
        }
    }, true);

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !modal.classList.contains('open')) return;
        const imageViewer = content.querySelector('#postImageViewer.open');
        if (imageViewer) {
            closeImageViewer();
            return;
        }
        closeModal();
    });
})();
</script>
@endpush

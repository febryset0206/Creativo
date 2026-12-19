@push('styles')
<style>
    .post-viewer-modal { position:fixed; inset:0; z-index:12000; display:none; align-items:center; justify-content:center; padding:3vh 2.5vw; background:rgba(3,4,9,.78); backdrop-filter:blur(9px); }
    .post-viewer-modal.open { display:flex; }
    .post-viewer-dialog { position:relative; width:min(1440px,88vw); height:min(940px,92vh); overflow:visible; border:1px solid var(--border-strong); border-radius:20px; background:var(--bg-surface); box-shadow:0 30px 110px rgba(0,0,0,.55); }
    .post-viewer-content { width:100%; height:100%; min-height:0; overflow:hidden; border-radius:19px; }
    .post-viewer-content .post-detail-layout { display:grid; grid-template-columns:minmax(0,1fr) 390px; gap:0; width:100%; height:100%; min-height:0; align-items:stretch; }
    .post-viewer-content .post-detail-media-card { position:relative; display:flex; align-items:center; justify-content:center; min-width:0; min-height:0; border:0; border-right:1px solid var(--border-subtle); border-radius:0; background:#08090e; }
.post-viewer-content .post-detail-media-stage { display:grid; place-items:center; width:100%; height:100%; min-height:0; max-height:none; padding:24px; overflow:hidden; background:#08090e; }
    .post-viewer-content .post-detail-media-stage video { display:block; width:auto; height:auto; max-width:100%; max-height:100%; object-fit:contain; background:#08090e; }
    .post-viewer-content .post-detail-media-stage audio { width:min(680px,calc(100% - 34px)); margin:30px 17px; }
    .post-viewer-content .post-detail-image-trigger { position:relative; display:grid; place-items:center; width:100%; height:100%; min-height:0; max-height:none; padding:16px; overflow:hidden; border:0; background:#08090e; cursor:zoom-in; }
    .post-viewer-content .post-detail-image-trigger img { display:block; max-width:100%; max-height:100%; width:auto; height:auto; object-fit:contain; }
    .post-viewer-content .post-detail-audio-card { display:flex; flex-direction:column; align-items:center; justify-content:center; gap:16px; width:min(100%,680px); aspect-ratio:1; padding:32px 22px; background:linear-gradient(145deg,#252947,#11131f); text-align:center; }
    .post-viewer-content .post-detail-audio-icon { display:grid; place-items:center; width:66px; height:66px; margin:0 auto 17px; border:1px solid rgba(255,255,255,.16); border-radius:50%; background:rgba(255,255,255,.08); color:#d8d4ff; font-size:30px; }
    .post-viewer-content .post-detail-audio-title { margin:0 0 18px; color:#fff; font-size:15px; font-weight:800; overflow-wrap:anywhere; }
    .post-viewer-content .post-detail-audio-card audio { width:min(680px,100%); flex:0 0 auto; }
    .post-viewer-content .post-detail-info { min-width:0; min-height:0; overflow-y:auto; overscroll-behavior:contain; scrollbar-width:thin; padding:24px; border:0; border-radius:0; background:var(--bg-surface); }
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
    .post-viewer-close { position:absolute; top:-17px; right:-17px; z-index:20; display:grid; place-items:center; width:40px; height:40px; border:1px solid rgba(255,255,255,.22); border-radius:50%; background:rgba(10,11,18,.72); color:#fff; font-size:24px; line-height:1; cursor:pointer; box-shadow:0 3px 15px rgba(0,0,0,.25); }
    .post-viewer-close:hover { background:rgba(38,40,54,.95); }

    .post-context-menu { position:relative; z-index:35; flex:0 0 auto; margin-left:auto; }
    .post-context-menu > summary { display:grid; place-items:center; width:34px; height:34px; border:1px solid var(--border-subtle); border-radius:50%; background:var(--bg-raised); color:var(--text-secondary); cursor:pointer; list-style:none; transition:background .16s ease,color .16s ease,border-color .16s ease; }
    .post-context-menu > summary::-webkit-details-marker { display:none; }
    .post-context-menu > summary:hover,.post-context-menu[open] > summary { background:var(--bg-hover,var(--bg-raised)); color:var(--text-primary); border-color:var(--border-strong); }
    .post-context-menu > summary svg { width:17px; height:17px; fill:currentColor; }
    .post-context-menu-popover { position:absolute; top:calc(100% + 7px); right:0; z-index:60; display:grid; min-width:190px; padding:6px; border:1px solid var(--border-strong); border-radius:12px; background:var(--bg-raised); box-shadow:0 14px 38px #0008; }
    .post-context-menu-popover a,.post-context-menu-popover button { display:flex; align-items:center; gap:10px; width:100%; min-height:38px; padding:8px 10px; border:0; border-radius:8px; background:transparent; color:var(--text-primary); font:inherit; font-size:12px; font-weight:700; text-align:left; text-decoration:none; white-space:nowrap; cursor:pointer; }
    .post-context-menu-popover a:hover,.post-context-menu-popover button:hover { background:var(--bg-hover,rgba(255,255,255,.07)); }
    .post-context-menu-popover [data-post-menu-action="take-down"] { color:#ff9b9b; }
    .fpv-work-card > .post-context-menu { position:absolute; top:9px; right:9px; z-index:12; }
    .fpv-work-card > .post-context-menu > summary { width:32px; height:32px; border-color:rgba(255,255,255,.16); background:rgba(12,13,22,.78); color:#fff; backdrop-filter:blur(12px); }
    .social-post { position:relative; z-index:0; isolation:isolate; }
    .social-post-head { position:relative; z-index:2; }
    .social-post-head > .post-context-menu { margin-left:auto; z-index:35; }
    .social-post-head .post-context-menu-popover { z-index:60; }
    /* Keep the global application header above feed-card menus. */
    .topbar { z-index:1000 !important; }
    .post-detail-creator > .post-context-menu { margin-left:0; }
    .post-report-modal { position:fixed; inset:0; z-index:13050; display:none; align-items:center; justify-content:center; padding:20px; background:rgba(2,3,8,.72); backdrop-filter:blur(7px); }
    .post-report-modal.open { display:flex; }
    .post-report-dialog { width:min(440px,100%); padding:22px; border:1px solid var(--border-strong); border-radius:18px; background:var(--bg-surface); box-shadow:0 24px 80px #0009; }
    .post-report-dialog h2 { margin:0 0 7px; color:var(--text-primary); font-size:18px; }
    .post-report-dialog p { margin:0 0 17px; color:var(--text-secondary); font-size:12px; line-height:1.6; }
    .post-report-dialog label { display:block; margin:12px 0 6px; color:var(--text-secondary); font-size:11px; font-weight:750; }
    .post-report-dialog select,.post-report-dialog textarea { display:block; width:100%; box-sizing:border-box; padding:10px 11px; border:1px solid var(--border-strong); border-radius:9px; background:var(--bg-raised); color:var(--text-primary); font:inherit; font-size:12px; }
    .post-report-dialog textarea { min-height:92px; resize:vertical; }
    .post-report-actions { display:flex; justify-content:flex-end; gap:8px; margin-top:18px; }
    .post-report-actions button { min-height:36px; padding:0 14px; border:1px solid var(--border-strong); border-radius:9px; background:var(--bg-raised); color:var(--text-primary); font:inherit; font-size:12px; font-weight:800; cursor:pointer; }
    .post-report-actions button[type="submit"] { border-color:transparent; background:var(--primary); color:#fff; }
    .post-report-actions button:disabled { opacity:.55; cursor:wait; }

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
    @media(max-width:1100px) and (min-width:851px) {
        .post-viewer-dialog { width:94vw; }
        .post-viewer-content .post-detail-layout { grid-template-columns:minmax(0,1fr) 350px; }
        .post-viewer-content .post-detail-info { padding:20px; }
    }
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
    .creativo-player-gradient {
        position:absolute;
        inset:0;
        z-index:5;
        pointer-events:none;
        opacity:1;
        transition:opacity .22s ease;
        background:linear-gradient(180deg,rgba(0,0,0,.22) 0%,rgba(0,0,0,0) 24%,rgba(0,0,0,0) 58%,rgba(0,0,0,.52) 100%);
    }
    .creativo-media-player.is-playing.is-controls-hidden .creativo-player-gradient { opacity:0; }
    @media (max-width:850px), (pointer:coarse) {
        /* Mobile keeps a subtle lower fade for the caption/context below the media. */
        .creativo-media-player.is-playing.is-controls-hidden .creativo-player-gradient { opacity:.88; }
    }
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

    /* Persistent media viewport: only the media surface slides between posts. */
    .post-viewer-content .post-viewer-media-viewport {
        position:relative;
        grid-column:1;
        width:100%;
        height:100%;
        min-width:0;
        min-height:0;
        overflow:hidden;
        isolation:isolate;
        background:#08090e;
    }
    .post-viewer-content .post-detail-media-card {
        position:absolute !important;
        inset:0 !important;
        width:100% !important;
        height:100% !important;
        min-width:0;
        min-height:0;
        margin:0;
        flex:none !important;
        box-sizing:border-box;
        transform:translate3d(0,0,0);
        backface-visibility:hidden;
        will-change:transform;
    }
    .post-viewer-content .post-detail-media-card.is-entering,
    .post-viewer-content .post-detail-media-card.is-leaving {
        transition:transform .36s cubic-bezier(.22,.61,.36,1),opacity .28s ease;
    }
    .post-viewer-content .post-detail-media-card.is-entering { opacity:1; }
    .post-viewer-content .post-detail-media-card.is-leaving { opacity:.82; }
    .post-viewer-content .post-detail-audio-card {
        position:relative;
        box-sizing:border-box;
        overflow:hidden;
        width:min(100%,680px);
        max-width:100%;
        aspect-ratio:1 / 1;
        padding:0;
        isolation:isolate;
    }
    .post-viewer-content .post-detail-audio-icon,
    .post-viewer-content .post-detail-audio-title {
        display:none !important;
    }
    .post-viewer-content .creativo-media-player {
        color:#fff;
    }
    .post-viewer-content .creativo-media-player--video {
        width:100%;
        height:100%;
        min-height:0;
    }
    .post-viewer-content .creativo-media-player--video .creativo-player-media {
        width:100%;
        height:100%;
        max-width:100%;
        max-height:100%;
        object-fit:contain;
    }
    .post-viewer-content .creativo-media-player--audio {
        position:absolute;
        inset:0;
        width:100%;
        height:100%;
        z-index:5;
        background:transparent;
    }
    .post-viewer-content .creativo-player-controls {
        min-height:54px;
        padding:19px 15px 10px;
        background:transparent;
        border:0;
        border-radius:0;
        box-shadow:none;
    }
    .post-viewer-content .creativo-player-button,
    .post-viewer-content .creativo-player-button:hover,
    .post-viewer-content .creativo-player-button:focus,
    .post-viewer-content .creativo-player-button:focus-visible {
        border:0 !important;
        outline:0 !important;
        background:transparent !important;
        box-shadow:none !important;
    }
    .post-viewer-context-nav {
        position:absolute;
        z-index:18;
        left:50%;
        bottom:18px;
        display:flex;
        align-items:center;
        justify-content:center;
        gap:10px;
        transform:translateX(-50%);
        pointer-events:none;
    }
    .post-viewer-context-nav button {
        appearance:none;
        display:grid;
        place-items:center;
        width:42px;
        height:42px;
        padding:0;
        border:1px solid rgba(255,255,255,.24);
        border-radius:50%;
        background:rgba(10,11,18,.68);
        color:#fff;
        box-shadow:0 5px 18px rgba(0,0,0,.28);
        backdrop-filter:blur(12px);
        cursor:pointer;
        pointer-events:auto;
        transition:background .16s ease,opacity .16s ease,transform .16s ease;
    }
    .post-viewer-context-nav button:hover:not(:disabled) {
        background:rgba(35,37,54,.92);
        transform:scale(1.06);
    }
    .post-viewer-context-nav button:focus-visible {
        outline:2px solid var(--primary);
        outline-offset:3px;
    }
    .post-viewer-context-nav button:disabled {
        opacity:.28;
        cursor:default;
    }
    .post-viewer-context-nav svg {
        display:block;
        width:19px;
        height:19px;
        fill:none;
        stroke:currentColor;
        stroke-width:2.2;
        stroke-linecap:round;
        stroke-linejoin:round;
    }
    /* Landscape and square media keep navigation over the thumbnail. */
    .post-detail-media-card.post-detail-media-card--landscape .post-viewer-context-nav {
        top:50%;
        right:18px;
        bottom:auto;
        left:auto;
        flex-direction:column;
        transform:translateY(-50%);
    }
    .post-detail-media-card.post-detail-media-card--landscape .post-viewer-context-nav button:hover:not(:disabled) {
        transform:scale(1.06);
    }
    @media(max-width:850px) {
        .post-viewer-content .post-viewer-media-viewport {
            width:100%;
            height:min(48dvh,520px);
            min-height:250px;
            flex:0 0 auto;
        }
        .post-viewer-context-nav { display:none !important; }
    }
    @media(max-width:520px) {
        .post-viewer-content .post-viewer-media-viewport {
            height:42dvh;
            min-height:220px;
        }
        .post-viewer-content .creativo-player-controls { gap:8px; padding:18px 11px 9px; }
        .post-viewer-content .creativo-player-button { flex-basis:25px; width:25px; height:25px; }
        .post-viewer-content .creativo-player-volume { flex-basis:48px; width:48px; min-width:36px; max-width:56px; }
        .post-viewer-content .creativo-player-time { min-width:28px; font-size:9px; }
        .post-viewer-content .creativo-player-seek { right:11px; left:11px; }
    }
    @media(prefers-reduced-motion:reduce) {
        .post-viewer-content .post-detail-media-card.is-entering,
        .post-viewer-content .post-detail-media-card.is-leaving { transition:none; }
    }


    .post-viewer-content.is-loading-next-post { cursor:progress; }
    .post-viewer-content.is-loading-next-post .post-viewer-media-viewport { pointer-events:none; }

    .post-viewer-modal.is-suspended {
        visibility: hidden;
        opacity: 0;
        pointer-events: none;
    }
    .creativo-portfolio-edit-overlay {
        position: fixed;
        inset: 0;
        z-index: 16000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
        overflow-y: auto;
        overscroll-behavior: contain;
        background: rgba(5, 6, 11, .84);
        backdrop-filter: blur(11px);
    }
    .creativo-portfolio-edit-dialog {
        display: flex;
        flex-direction: column;
        width: min(700px, 100%);
        max-height: calc(100dvh - 36px);
        min-height: 0;
        overflow: hidden;
        border: 1px solid var(--border-strong);
        border-radius: 19px;
        background: var(--bg-surface);
        color: var(--text-primary);
        box-shadow: 0 28px 90px #000b;
    }
    .creativo-portfolio-edit-header {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 19px 21px 14px;
        border-bottom: 1px solid var(--border-subtle);
    }
    .creativo-portfolio-edit-header h2 {
        margin: 0;
        color: var(--text-primary);
        font-size: 16px;
        font-weight: 850;
    }
    .creativo-portfolio-edit-close {
        display: grid;
        flex: 0 0 auto;
        width: 36px;
        height: 36px;
        place-items: center;
        border: 1px solid var(--border);
        border-radius: 50%;
        background: var(--bg-raised);
        color: var(--text-primary);
        font-size: 22px;
        cursor: pointer;
    }
    .creativo-portfolio-edit-form {
        flex: 1 1 auto;
        min-height: 0;
        overflow-x: hidden;
        overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-gutter: stable;
        padding: 17px 21px 21px;
    }
    .creativo-portfolio-edit-form > * { box-sizing: border-box; min-width: 0; max-width: 100%; }
    .creativo-portfolio-edit-field { margin-bottom: 15px; }
    .creativo-portfolio-edit-field > label {
        display: block;
        margin-bottom: 7px;
        color: var(--text-secondary);
        font-size: 11px;
        font-weight: 750;
    }
    .creativo-portfolio-edit-field input:not([type="checkbox"]),
    .creativo-portfolio-edit-field select,
    .creativo-portfolio-edit-field textarea {
        display: block;
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid var(--border);
        border-radius: 10px;
        outline: none;
        background: var(--bg-raised);
        color: var(--text-primary);
        font: inherit;
        font-size: 12px;
    }
    .creativo-portfolio-edit-field textarea { min-height: 105px; resize: vertical; line-height: 1.65; }
    .creativo-portfolio-edit-field input:focus,
    .creativo-portfolio-edit-field select:focus,
    .creativo-portfolio-edit-field textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(88, 101, 242, .13);
    }
    .creativo-portfolio-edit-note,
    .creativo-portfolio-edit-help {
        color: var(--text-muted);
        font-size: 10px;
        line-height: 1.65;
    }
    .creativo-portfolio-edit-note {
        margin: 0 0 17px;
        padding: 10px 12px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--bg-raised);
    }
    .creativo-portfolio-edit-help { margin: 6px 0 0; }
    .creativo-portfolio-edit-check {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--text-secondary);
        font-size: 11px;
    }
    .creativo-portfolio-edit-check input { width: 16px; height: 16px; accent-color: var(--primary); }
    .creativo-portfolio-edit-music-maker {
        display: grid;
        gap: 12px;
        margin-top: 13px;
        padding: 13px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--bg-raised);
    }
    .creativo-portfolio-edit-music-maker > strong { font-size: 11px; }
    .creativo-portfolio-edit-music-maker .creativo-portfolio-edit-field { margin: 0; }
    .creativo-portfolio-edit-secondary,
    .creativo-portfolio-edit-submit {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        padding: 0 14px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--bg-raised);
        color: var(--text-primary);
        font: inherit;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
    }
    .creativo-portfolio-edit-submit { border-color: var(--primary); background: var(--primary); color: #fff; }
    .creativo-portfolio-edit-secondary:disabled,
    .creativo-portfolio-edit-submit:disabled { opacity: .55; cursor: wait; }
    .creativo-portfolio-edit-preview { display:flex; align-items:center; gap:10px; color:var(--text-muted); font-size:10px; min-width:0; }
    .creativo-portfolio-edit-preview canvas { display:block; flex:0 0 76px; width:76px; height:76px; aspect-ratio:1 / 1; object-fit:cover; border-radius:9px; background:linear-gradient(135deg,#30365f,#10121e); }
    .creativo-portfolio-edit-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        margin-top: 18px;
        padding-top: 15px;
        border-top: 1px solid var(--border-subtle);
    }
    .creativo-portfolio-edit-errors {
        margin: 0 0 14px;
        padding: 10px 12px;
        border: 1px solid rgba(242, 63, 66, .3);
        border-radius: 10px;
        background: rgba(242, 63, 66, .09);
        color: #ff8588;
        font-size: 11px;
        line-height: 1.65;
    }
    .creativo-portfolio-edit-toast {
        position: fixed;
        top: 18px;
        left: 50%;
        z-index: 17000;
        max-width: min(440px, calc(100vw - 32px));
        padding: 11px 16px;
        transform: translateX(-50%);
        border: 1px solid var(--border-strong);
        border-radius: 12px;
        background: var(--bg-raised);
        color: var(--text-primary);
        box-shadow: 0 12px 38px #0008;
        font-size: 12px;
        font-weight: 750;
    }
    @media(max-width:700px) {
        .creativo-portfolio-edit-overlay { align-items: stretch; padding: 10px; }
        .creativo-portfolio-edit-dialog { width: 100%; max-height: calc(100dvh - 20px); border-radius: 15px; }
        .creativo-portfolio-edit-header { padding: 15px 16px 12px; }
        .creativo-portfolio-edit-form { padding: 14px 16px 17px; }
    }

    @media (max-width:850px), (pointer:coarse) and (max-height:600px) {
        #postViewerModal .post-viewer-content { position:relative; overflow:hidden; }
        #postViewerModal .post-viewer-media-viewport { touch-action:none; -webkit-user-select:none; user-select:none; }
        #postViewerModal .post-detail-layout.is-post-dragging,
        #postViewerModal .post-detail-layout.is-post-settling {
            will-change:transform;
            backface-visibility:hidden;
        }
        #postViewerModal .post-detail-layout.is-post-dragging { transition:none!important; }
        #postViewerModal .post-detail-layout.is-post-settling {
            transition:transform .245s cubic-bezier(.22,.61,.36,1);
        }
    }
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

<div class="post-report-modal" id="postReportModal" aria-hidden="true">
    <div class="post-report-dialog" role="dialog" aria-modal="true" aria-labelledby="postReportTitle">
        <h2 id="postReportTitle">Laporkan postingan</h2>
        <p>Pilih alasan yang paling sesuai. Laporan akan ditinjau oleh tim Creativo.</p>
        <form id="postReportForm" method="POST">
            @csrf
            <label for="postReportReason">Alasan laporan</label>
            <select id="postReportReason" name="reason" required>
                <option value="">Pilih alasan</option>
                <option value="spam">Spam atau penipuan</option>
                <option value="inappropriate">Konten tidak pantas</option>
                <option value="harassment">Perundungan atau pelecehan</option>
                <option value="copyright">Pelanggaran hak cipta</option>
                <option value="other">Lainnya</option>
            </select>
            <label for="postReportDetails">Keterangan tambahan (opsional)</label>
            <textarea id="postReportDetails" name="details" maxlength="1500" placeholder="Jelaskan masalahnya secara singkat..."></textarea>
            <div class="post-report-actions">
                <button type="button" data-post-report-close>Batal</button>
                <button type="submit">Kirim laporan</button>
            </div>
        </form>
    </div>
</div>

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
        const gradientLayer = document.createElement('div');
        gradientLayer.className = 'creativo-player-gradient';
        gradientLayer.setAttribute('aria-hidden', 'true');
        wrapper.append(gradientLayer, center, rewindIndicator, forwardIndicator, controls);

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
                playbackCoordinator.beforeManualPlay(media);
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
                playbackCoordinator.beforeManualPause(media);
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

        const clamp01 = (value) => Math.min(1, Math.max(0, value));

        // Return the real painted media rectangle, excluding object-fit:contain letterboxes.
        // This is deliberately based on intrinsic media dimensions, not the phone/modal size.
        const getVisibleMediaRect = () => {
            const wrapperRect = wrapper.getBoundingClientRect();
            if (!isVideo) {
                return {
                    left: wrapperRect.left,
                    top: wrapperRect.top,
                    width: wrapperRect.width,
                    height: wrapperRect.height,
                    right: wrapperRect.right,
                    bottom: wrapperRect.bottom,
                    ratio: wrapperRect.height > 0 ? wrapperRect.width / wrapperRect.height : 1
                };
            }

            const mediaRect = media.getBoundingClientRect();
            const sourceWidth = Number(media.videoWidth || media.naturalWidth || 0);
            const sourceHeight = Number(media.videoHeight || media.naturalHeight || 0);
            if (!sourceWidth || !sourceHeight || !mediaRect.width || !mediaRect.height) {
                return {
                    left: mediaRect.left,
                    top: mediaRect.top,
                    width: mediaRect.width,
                    height: mediaRect.height,
                    right: mediaRect.right,
                    bottom: mediaRect.bottom,
                    ratio: mediaRect.height > 0 ? mediaRect.width / mediaRect.height : 1
                };
            }

            const style = window.getComputedStyle(media);
            const fit = style.objectFit || 'contain';
            if (fit !== 'contain' && fit !== 'scale-down') {
                return {
                    left: mediaRect.left,
                    top: mediaRect.top,
                    width: mediaRect.width,
                    height: mediaRect.height,
                    right: mediaRect.right,
                    bottom: mediaRect.bottom,
                    ratio: sourceWidth / sourceHeight
                };
            }

            const scale = Math.min(mediaRect.width / sourceWidth, mediaRect.height / sourceHeight);
            const paintedWidth = sourceWidth * scale;
            const paintedHeight = sourceHeight * scale;
            const position = (style.objectPosition || '50% 50%').trim().split(/\s+/);
            const positionFraction = (token, axis) => {
                if (!token) return .5;
                if (token === 'left' || token === 'top') return 0;
                if (token === 'right' || token === 'bottom') return 1;
                if (token === 'center') return .5;
                if (token.endsWith('%')) return clamp01(parseFloat(token) / 100);
                const numeric = parseFloat(token);
                return Number.isFinite(numeric) ? .5 : .5;
            };
            const offsetX = (mediaRect.width - paintedWidth) * positionFraction(position[0], 'x');
            const offsetY = (mediaRect.height - paintedHeight) * positionFraction(position[1] || position[0], 'y');
            const left = mediaRect.left + offsetX;
            const top = mediaRect.top + offsetY;

            return {
                left, top,
                width: paintedWidth,
                height: paintedHeight,
                right: left + paintedWidth,
                bottom: top + paintedHeight,
                ratio: sourceWidth / sourceHeight
            };
        };

        // Aspect-aware map:
        // portrait: 25/50/25 columns and shrinking 25%→8% top/bottom strips;
        // square: 25/50/25 columns with <10% top/bottom strips;
        // landscape: 33/33/33 columns, with the centre intentionally inert.
        const getTapZone = (clientX, clientY) => {
            const rect = getVisibleMediaRect();
            if (!rect.width || !rect.height || clientX < rect.left || clientX > rect.right
                || clientY < rect.top || clientY > rect.bottom) return null;

            const x = clamp01((clientX - rect.left) / rect.width);
            const y = clamp01((clientY - rect.top) / rect.height);
            const ratio = rect.ratio || 1;
            const landscape = ratio >= 1.2;

            wrapper.dataset.gestureAspect = ratio < .78 ? 'portrait' : (landscape ? 'landscape' : 'square');
            if (landscape) {
                if (x < 1 / 3) return 'left';
                if (x > 2 / 3) return 'right';
                return 'neutral';
            }

            const verticalEdge = ratio <= .7
                ? .25
                : Math.max(.07, .25 - ((Math.min(1, ratio) - .7) / .3) * .17);

            if (y < verticalEdge || y > 1 - verticalEdge) return 'edge';
            if (x < .25) return 'left';
            if (x > .75) return 'right';
            return 'center';
        };

        const runSingleTap = (tap) => {
            if (!tap) return;
            showControls();

            // Only the central play zone toggles playback. Side zones wait for a double-tap;
            // letterbox areas and the landscape centre never steal play/pause taps.
            if (tap.zone !== 'center') return;
            togglePlayback();
        };

        const clearPendingTap = () => {
            if (pendingTapTimer !== null) window.clearTimeout(pendingTapTimer);
            pendingTapTimer = null;
            lastTap = null;
        };

        wrapper.addEventListener('pointerdown', (event) => {
            if (event.target.closest(
                '.creativo-player-controls, .creativo-player-seek, .creativo-player-volume, ' +
                '.post-viewer-caption, .post-viewer-actions-rail, [data-post-modal-close]'
            )) {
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
            if (event.target.closest(
                '.creativo-player-controls, .creativo-player-seek, .creativo-player-volume, ' +
                '.post-viewer-caption, .post-viewer-actions-rail, [data-post-modal-close]'
            )) {
                pointerStart = null;
                return;
            }

            const start = pointerStart;
            pointerStart = null;
            const moved = Math.hypot(event.clientX - start.x, event.clientY - start.y);
            if (moved > 18) return;

            const zone = getTapZone(event.clientX, event.clientY);
            if (!zone) return; // Letterbox/empty space is not part of the media hit map.

            event.preventDefault();
            event.stopPropagation();

            const now = Date.now();
            const tap = { time: now, zone, wasHidden: start.wasHidden };

            if (lastTap && now - lastTap.time <= DOUBLE_TAP_MS && lastTap.zone === zone) {
                clearPendingTap();
                if (zone === 'left') jump(-10);
                else if (zone === 'right') jump(10);
                else if (zone === 'center') runSingleTap(tap);
                else showControls();
                return;
            }

            if (lastTap) {
                const previous = lastTap;
                clearPendingTap();
                runSingleTap(previous);
            }

            lastTap = tap;
            pendingTapTimer = window.setTimeout(() => {
                pendingTapTimer = null;
                const pending = lastTap;
                lastTap = null;
                if (pending) runSingleTap(pending);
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
        media.addEventListener('ended', () => {
            media.dataset.creativoAutoFinished = '1';
            updatePlaybackState();
            playbackCoordinator.schedule();
        });
        media.addEventListener('volumechange', updateMuteState);

        updateTime();
        updatePlaybackState();
        updateMuteState();
        playbackCoordinator.register(media, wrapper);
    };


    const playbackCoordinator = window.creativoMediaPlaybackCoordinator || (() => {
        const entries = new Map();
        let activeMedia = null;
        let refreshFrame = 0;
        let playToken = 0;

        const modalElement = () => document.getElementById('postViewerModal');
        const modalIsOpen = () => {
            const modal = modalElement();
            return Boolean(modal?.classList.contains('open'));
        };
        const editIsOpen = () => Boolean(document.getElementById('creativoPortfolioEditModal'));

        const visibleRatio = (element) => {
            const rect = element.getBoundingClientRect();
            if (!rect.width || !rect.height) return 0;
            const left = Math.max(0, rect.left);
            const top = Math.max(0, rect.top);
            const right = Math.min(window.innerWidth, rect.right);
            const bottom = Math.min(window.innerHeight, rect.bottom);
            const width = Math.max(0, right - left);
            const height = Math.max(0, bottom - top);
            return Math.min(1, (width * height) / (rect.width * rect.height));
        };

        const pauseEntry = (entry) => {
            if (!entry?.media) return;
            if (!entry.media.paused) entry.media.pause();
        };

        const pauseOthers = (media) => {
            entries.forEach((entry) => {
                if (entry.media !== media) pauseEntry(entry);
            });
        };

        const chooseEntry = () => {
            if (document.visibilityState !== 'visible' || editIsOpen()) return null;

            const all = Array.from(entries.values()).filter((entry) => {
                if (!entry.wrapper.isConnected || !entry.media.isConnected) {
                    intersectionObserver?.unobserve(entry.wrapper);
                    entries.delete(entry.media);
                    return false;
                }
                entry.ratio = visibleRatio(entry.wrapper);
                if (entry.ratio < 0.12) {
                    delete entry.media.dataset.creativoManualPaused;
                    delete entry.media.dataset.creativoAutoFinished;
                }
                return true;
            });

            if (modalIsOpen()) {
                if (modalElement()?.querySelector(
                    '.post-detail-layout.is-post-transitioning, .post-detail-layout.is-post-dragging, .post-detail-layout.is-post-settling'
                )) return null;
                const activeCard = modalElement()?.querySelector('.post-detail-media-card.is-active');
                const candidates = all.filter((entry) => {
                    if (!entry.media.closest('#postViewerModal')) return false;
                    if (activeCard && !activeCard.contains(entry.media)) return false;
                    return entry.ratio > 0.08;
                });
                candidates.sort((a, b) => b.ratio - a.ratio);
                return candidates[0] || null;
            }

            const candidates = all.filter((entry) => {
                if (entry.media.closest('#postViewerModal')) return false;
                if (!entry.media.closest('.social-post')) return false;
                return entry.ratio >= 0.52;
            });

            candidates.sort((a, b) => {
                if (Math.abs(b.ratio - a.ratio) > 0.04) return b.ratio - a.ratio;
                const aRect = a.wrapper.getBoundingClientRect();
                const bRect = b.wrapper.getBoundingClientRect();
                const center = window.innerHeight * 0.48;
                return Math.abs((aRect.top + aRect.bottom) / 2 - center)
                    - Math.abs((bRect.top + bRect.bottom) / 2 - center);
            });
            return candidates[0] || null;
        };

        const attemptPlay = async (entry) => {
            if (!entry || entry.media.dataset.creativoManualPaused === '1'
                || entry.media.dataset.creativoAutoFinished === '1') {
                activeMedia = null;
                return;
            }

            const media = entry.media;
            const token = ++playToken;
            activeMedia = media;
            pauseOthers(media);

            try {
                await media.play();
            } catch (firstError) {
                if (token !== playToken || activeMedia !== media) return;

                // Browsers commonly block audible autoplay. Retry silently for both video and audio;
                // the existing speaker/volume controls let the viewer enable sound explicitly.
                if (!media.muted) {
                    media.muted = true;
                    try {
                        await media.play();
                    } catch (secondError) {
                        if (token === playToken && activeMedia === media) activeMedia = null;
                    }
                } else if (token === playToken && activeMedia === media) {
                    activeMedia = null;
                }
            }

            if (token !== playToken || activeMedia !== media) {
                media.pause();
            }
        };

        const refresh = () => {
            if (refreshFrame) return;
            refreshFrame = window.requestAnimationFrame(() => {
                refreshFrame = 0;
                const selected = chooseEntry();

                if (!selected || selected.media.dataset.creativoManualPaused === '1'
                    || selected.media.dataset.creativoAutoFinished === '1') {
                    ++playToken;
                    activeMedia = null;
                    entries.forEach(pauseEntry);
                    return;
                }

                if (activeMedia === selected.media && !selected.media.paused) {
                    pauseOthers(selected.media);
                    return;
                }

                attemptPlay(selected);
            });
        };

        const schedule = () => refresh();

        let intersectionObserver = null;
        if ('IntersectionObserver' in window) {
            intersectionObserver = new IntersectionObserver((observations) => {
                observations.forEach((observation) => {
                    const entry = Array.from(entries.values()).find(item => item.wrapper === observation.target);
                    if (!entry) return;
                    entry.ratio = observation.intersectionRatio;
                    if (entry.ratio < 0.12) {
                        delete entry.media.dataset.creativoManualPaused;
                        delete entry.media.dataset.creativoAutoFinished;
                    }
                });
                schedule();
            }, { threshold: [0, 0.12, 0.28, 0.45, 0.52, 0.68, 0.85, 1] });
        }

        const api = {
            register(media, wrapper) {
                if (!media || !wrapper || entries.has(media)) return;
                entries.set(media, { media, wrapper, ratio: visibleRatio(wrapper) });
                intersectionObserver?.observe(wrapper);
                schedule();
            },
            beforeManualPlay(media) {
                delete media.dataset.creativoManualPaused;
                delete media.dataset.creativoAutoFinished;
                ++playToken;
                activeMedia = media;
                pauseOthers(media);
            },
            beforeManualPause(media) {
                media.dataset.creativoManualPaused = '1';
                if (activeMedia === media) activeMedia = null;
            },
            schedule,
            pauseAll() {
                ++playToken;
                activeMedia = null;
                entries.forEach(pauseEntry);
            }
        };

        window.addEventListener('scroll', schedule, { passive: true, capture: true });
        window.addEventListener('resize', schedule, { passive: true });
        document.addEventListener('visibilitychange', schedule);

        const observeModal = () => {
            const modal = modalElement();
            if (modal && !modal.dataset.playbackObserverReady) {
                modal.dataset.playbackObserverReady = '1';
                new MutationObserver(schedule).observe(modal, {
                    attributes: true,
                    attributeFilter: ['class']
                });
            }
        };
        observeModal();
        new MutationObserver(() => {
            observeModal();
            schedule();
        }).observe(document.body, { childList: true, subtree: true });

        return api;
    })();
    window.creativoMediaPlaybackCoordinator = playbackCoordinator;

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

(() => {
    const modal = document.getElementById('postViewerModal');
    const content = document.getElementById('postViewerModalContent');
    const reportModal = document.getElementById('postReportModal');
    const reportForm = document.getElementById('postReportForm');
    if (!modal || !content || modal.dataset.ready === '1') return;
    modal.dataset.ready = '1';

    let savedBodyOverflow = '';
    let previousFocus = null;
    let activeRequest = null;
    let activePostDrag = null;
    let contextEntries = [];
    let contextIndex = -1;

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
        activeRequest = null;
        if (activePostDrag) {
            activePostDrag.cancelled = true;
            activePostDrag.incomingLayout?.remove();
            activePostDrag.currentLayout?.classList.remove('is-post-dragging', 'is-post-settling');
            ['position', 'inset', 'width', 'height', 'transform', 'transition', 'z-index'].forEach((property) => {
                activePostDrag.currentLayout?.style.removeProperty(property);
            });
            activePostDrag = null;
        }
        content.querySelectorAll('video, audio').forEach((media) => media.pause?.());
        closeImageViewer();
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = savedBodyOverflow;
        content.innerHTML = '<div class="post-viewer-loading">Pilih postingan untuk melihat detailnya.</div>';
        contextEntries = [];
        contextIndex = -1;
        modal.querySelector('.post-viewer-dialog')?.style.removeProperty('width');
        previousFocus?.focus?.();
    };

    const buildPostContext = (trigger) => {
        const candidates = Array.from(document.querySelectorAll('[data-post-modal-open][data-post-modal-url]'));
        const entries = [];
        const seen = new Set();

        const identify = (node, fullUrl) => {
            let id = node.closest('[data-post-id]')?.dataset.postId || '';
            if (!id && fullUrl) {
                try {
                    id = new URL(fullUrl, window.location.origin).pathname.match(/\/postingan\/(\d+)(?:\/|$)/)?.[1] || '';
                } catch (error) {
                    id = '';
                }
            }
            return id;
        };

        candidates.forEach((node) => {
            const fullUrl = node.href || node.getAttribute('href');
            const modalUrl = node.dataset.postModalUrl;
            if (!fullUrl || !modalUrl) return;

            const id = identify(node, fullUrl);
            if (!id || seen.has(String(id))) return;

            seen.add(String(id));
            entries.push({ id: String(id), fullUrl, modalUrl, trigger: node });
        });

        const fullUrl = trigger.href || trigger.getAttribute('href');
        const selectedId = identify(trigger, fullUrl);

        if (selectedId && !seen.has(String(selectedId)) && fullUrl && trigger.dataset.postModalUrl) {
            entries.push({
                id: String(selectedId),
                fullUrl,
                modalUrl: trigger.dataset.postModalUrl,
                trigger
            });
        }

        contextEntries = entries;
        contextIndex = contextEntries.findIndex((entry) => entry.id === String(selectedId));

        if (contextIndex < 0 && fullUrl && trigger.dataset.postModalUrl) {
            contextEntries = [{
                id: String(selectedId || 'current'),
                fullUrl,
                modalUrl: trigger.dataset.postModalUrl,
                trigger
            }];
            contextIndex = 0;
        }
    };

    const ensureMediaViewport = (layout) => {
        if (!layout) return null;

        let viewport = layout.querySelector(':scope > .post-viewer-media-viewport');
        if (viewport) return viewport;

        const mediaCard = layout.querySelector(':scope > .post-detail-media-card');
        if (!mediaCard) return null;

        viewport = document.createElement('div');
        viewport.className = 'post-viewer-media-viewport';
        layout.insertBefore(viewport, mediaCard);
        viewport.appendChild(mediaCard);
        mediaCard.classList.add('is-active');
        return viewport;
    };

    const ensurePostContextNavigation = (mediaCard) => {
        if (!mediaCard || mediaCard.querySelector('.post-viewer-context-nav')) return;

        const navigation = document.createElement('div');
        navigation.className = 'post-viewer-context-nav';
        navigation.setAttribute('role', 'group');
        navigation.setAttribute('aria-label', 'Navigasi postingan');

        const previous = document.createElement('button');
        previous.type = 'button';
        previous.dataset.postContextNav = '-1';
        previous.setAttribute('aria-label', 'Postingan sebelumnya');
        previous.title = 'Postingan sebelumnya';
        previous.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 14 6-6 6 6"/></svg>';

        const next = document.createElement('button');
        next.type = 'button';
        next.dataset.postContextNav = '1';
        next.setAttribute('aria-label', 'Postingan berikutnya');
        next.title = 'Postingan berikutnya';
        next.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 10 6 6 6-6"/></svg>';

        navigation.append(previous, next);
        mediaCard.append(navigation);
    };

    const syncPostContextNavigation = () => {
        const previous = content.querySelectorAll('[data-post-context-nav="-1"]');
        const next = content.querySelectorAll('[data-post-context-nav="1"]');
        const hasContext = contextIndex >= 0 && contextEntries.length > 0;

        previous.forEach((button) => {
            button.disabled = !hasContext || contextIndex <= 0;
        });
        next.forEach((button) => {
            button.disabled = !hasContext || contextIndex >= contextEntries.length - 1;
        });
    };

    const activeMediaCard = (layout = content.querySelector('[data-post-detail-layout]')) => {
        const viewport = layout?.querySelector(':scope > .post-viewer-media-viewport');
        return viewport?.querySelector('.post-detail-media-card.is-active')
            || viewport?.querySelector('.post-detail-media-card:last-child')
            || layout?.querySelector(':scope > .post-detail-media-card')
            || null;
    };

    const setMediaOrientation = (mediaCard, ratio) => {
        if (!mediaCard) return;
        mediaCard.classList.toggle('post-detail-media-card--landscape', ratio >= 1);
    };

    const fitDialogToMedia = () => {
        const dialog = modal.querySelector('.post-viewer-dialog');
        const layout = content.querySelector('[data-post-detail-layout]');
        const mediaCard = activeMediaCard(layout);
        if (!dialog || !layout || !mediaCard) return;

        const mediaKind = layout.dataset.mediaKind || '';
        const fallbackRatio = Math.max(.1, Math.min(10, Number(layout.dataset.mediaRatio) || 1.5));
        const media = mediaCard.querySelector('.post-detail-media-stage video, .post-detail-media-stage img');
        let ratio = mediaKind === 'audio' ? 1 : fallbackRatio;

        if (media instanceof HTMLImageElement && media.naturalWidth && media.naturalHeight) {
            ratio = media.naturalWidth / media.naturalHeight;
        } else if (media instanceof HTMLVideoElement && media.videoWidth && media.videoHeight) {
            ratio = media.videoWidth / media.videoHeight;
        }

        setMediaOrientation(mediaCard, ratio);

        if (window.innerWidth <= 850) {
            dialog.style.removeProperty('width');
            return;
        }

        const maxDialogWidth = Math.min(1440, window.innerWidth * .88);
        const infoWidth = window.innerWidth <= 1100 ? 350 : 390;
        const maxMediaWidth = Math.max(280, maxDialogWidth - infoWidth);
        const dialogHeight = Math.min(940, window.innerHeight * .92);
        const mediaHeight = Math.max(250, dialogHeight - 48);
        const desiredMediaWidth = Math.max(280, Math.min(maxMediaWidth, mediaHeight * ratio));

        dialog.style.width = `${Math.round(desiredMediaWidth + infoWidth)}px`;
    };

    const preparePostLayout = () => {
        const layout = content.querySelector('[data-post-detail-layout]');
        if (!layout) return null;

        const viewport = ensureMediaViewport(layout);
        const mediaCard = activeMediaCard(layout);
        if (mediaCard) {
            mediaCard.classList.add('is-active');
            ensurePostContextNavigation(mediaCard);
        }

        syncPostContextNavigation();
        fitDialogToMedia();
        window.creativoMediaPlaybackCoordinator?.schedule();
        return { layout, viewport, mediaCard };
    };

    const waitForMediaSlide = (incomingCard, reducedMotion) => new Promise((resolve) => {
        if (reducedMotion) {
            resolve();
            return;
        }

        let finished = false;
        const finish = () => {
            if (finished) return;
            finished = true;
            incomingCard.removeEventListener('transitionend', onTransitionEnd);
            window.clearTimeout(fallbackTimer);
            resolve();
        };
        const onTransitionEnd = (event) => {
            if (event.target === incomingCard && event.propertyName === 'transform') finish();
        };
        const fallbackTimer = window.setTimeout(finish, 460);
        incomingCard.addEventListener('transitionend', onTransitionEnd);
    });

    const transitionPostLayout = async (incomingLayout, incomingImageViewer, direction) => {
        const currentLayout = content.querySelector('[data-post-detail-layout]');
        const incomingCard = incomingLayout?.querySelector(':scope > .post-detail-media-card');
        const incomingInfo = incomingLayout?.querySelector(':scope > .post-detail-info');
        if (!currentLayout || !incomingCard || !incomingInfo) return false;

        const viewport = ensureMediaViewport(currentLayout);
        const currentCard = activeMediaCard(currentLayout);
        const currentInfo = currentLayout.querySelector(':scope > .post-detail-info');
        if (!viewport || !currentCard || !currentInfo) return false;

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const sign = direction > 0 ? 1 : -1;

        currentLayout.classList.add('is-post-transitioning');
        window.creativoMediaPlaybackCoordinator?.pauseAll();
        currentCard.querySelectorAll('video, audio').forEach((media) => {
            media.dataset.creativoManualPaused = '1';
            media.pause?.();
        });

        incomingCard.classList.add('is-entering');
        incomingCard.style.position = 'absolute';
        incomingCard.style.inset = '0';
        incomingCard.style.width = '100%';
        incomingCard.style.height = '100%';
        incomingCard.style.transform = `translate3d(0,${sign * 100}%,0)`;
        incomingCard.style.opacity = '1';
        incomingCard.style.transition = reducedMotion
            ? 'none'
            : 'transform .36s cubic-bezier(.22,.61,.36,1),opacity .28s ease';
        ensurePostContextNavigation(incomingCard);

        viewport.appendChild(incomingCard);

        const nextMedia = incomingCard.querySelector('.post-detail-media-stage video, .post-detail-media-stage img');
        if (nextMedia) {
            nextMedia.addEventListener('loadedmetadata', fitDialogToMedia, { once: true });
            nextMedia.addEventListener('load', fitDialogToMedia, { once: true });
        }

        // The text panel is updated in place: it remains normally scrollable and does not snap.
        currentInfo.innerHTML = incomingInfo.innerHTML;
        currentInfo.scrollTop = 0;

        ['postId', 'mediaRatio', 'mediaKind'].forEach((key) => {
            if (incomingLayout.dataset[key] !== undefined) {
                currentLayout.dataset[key] = incomingLayout.dataset[key];
            } else {
                delete currentLayout.dataset[key];
            }
        });

        const oldImageViewer = content.querySelector('.post-image-viewer');
        oldImageViewer?.remove();
        if (incomingImageViewer) content.appendChild(incomingImageViewer);

        const finishTransition = async () => {
            currentCard.querySelectorAll('video, audio').forEach((media) => media.pause?.());
            currentCard.remove();
            incomingCard.classList.remove('is-entering');
            incomingCard.classList.add('is-active');
            currentLayout.classList.remove('is-post-transitioning');
            incomingCard.style.removeProperty('position');
            incomingCard.style.removeProperty('inset');
            incomingCard.style.removeProperty('width');
            incomingCard.style.removeProperty('height');
            incomingCard.style.removeProperty('transform');
            incomingCard.style.removeProperty('opacity');
            incomingCard.style.removeProperty('transition');
            currentLayout.dataset.postId = incomingLayout.dataset.postId || '';
            setupImageZoom();
            syncPostContextNavigation();
            fitDialogToMedia();
            content.scrollTop = 0;
            window.creativoMediaPlaybackCoordinator?.schedule();
        };

        if (reducedMotion) {
            await finishTransition();
            return true;
        }

        currentCard.classList.add('is-leaving');
        currentCard.style.transition = 'transform .36s cubic-bezier(.22,.61,.36,1),opacity .28s ease';
        currentCard.style.transform = `translate3d(0,${-sign * 100}%,0)`;
        currentCard.style.opacity = '.82';

        // Force layout before starting the incoming panel's movement, like the persistent tab track.
        void incomingCard.offsetHeight;
        requestAnimationFrame(() => {
            incomingCard.style.transform = 'translate3d(0,0,0)';
        });

        await waitForMediaSlide(incomingCard, false);
        await finishTransition();
        return true;
    };


    const contextMarkupCache = new Map();
    const contextMarkupPending = new Map();

    const contextMarkupKey = (entry) => `${entry?.id || ''}::${entry?.modalUrl || ''}`;

    const fetchContextMarkup = (entry, signal = null) => {
        if (!entry?.modalUrl) return Promise.reject(new Error('Postingan tidak tersedia.'));
        const key = contextMarkupKey(entry);

        if (contextMarkupCache.has(key)) {
            return Promise.resolve(contextMarkupCache.get(key));
        }
        if (contextMarkupPending.has(key)) {
            return contextMarkupPending.get(key);
        }

        const requestOptions = {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'text/html',
                'X-Requested-With': 'XMLHttpRequest'
            }
        };
        if (signal) requestOptions.signal = signal;

        const request = fetch(entry.modalUrl, requestOptions)
            .then((response) => {
                if (!response.ok) throw new Error('Postingan tidak dapat dibuka.');
                return response.text();
            })
            .then((html) => {
                contextMarkupCache.set(key, html);
                while (contextMarkupCache.size > 8) {
                    const oldestKey = contextMarkupCache.keys().next().value;
                    if (oldestKey === key) break;
                    contextMarkupCache.delete(oldestKey);
                }
                return html;
            })
            .finally(() => {
                contextMarkupPending.delete(key);
            });

        contextMarkupPending.set(key, request);
        return request;
    };

    const prefetchContextNeighbors = () => {
        if (contextIndex < 0) return;
        [-1, 1].forEach((offset) => {
            const entry = contextEntries[contextIndex + offset];
            if (!entry) return;
            fetchContextMarkup(entry).catch(() => {});
        });
    };

    const loadContextEntry = async (entry, fallbackToPage = false, direction = 0) => {
        if (!entry?.modalUrl || !entry?.fullUrl) return false;

        if (activeRequest) activeRequest.abort();
        const request = new AbortController();
        activeRequest = request;

        const hasCurrentPost = Boolean(content.querySelector('[data-post-detail-layout]'));
        if (!modal.classList.contains('open')) {
            savedBodyOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
        }

        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');

        if (!hasCurrentPost) {
            content.innerHTML = '<div class="post-viewer-loading">Memuat postingan…</div>';
        } else {
            content.classList.add('is-loading-next-post');
        }

        try {
            const html = await fetchContextMarkup(entry, request.signal);
            if (activeRequest !== request) return false;

            const template = document.createElement('template');
            template.innerHTML = html.trim();
            const incomingLayout = template.content.querySelector('[data-post-detail-layout]');
            const incomingImageViewer = template.content.querySelector('.post-image-viewer');

            if (!incomingLayout) throw new Error('Struktur postingan tidak ditemukan.');

            if (!hasCurrentPost || direction === 0) {
                content.innerHTML = html;
                content.scrollTop = 0;
                preparePostLayout();
                setupImageZoom();
                syncPostContextNavigation();
                fitDialogToMedia();

                const mediaCard = activeMediaCard();
                const media = mediaCard?.querySelector('.post-detail-media-stage video, .post-detail-media-stage img');
                if (media) {
                    media.addEventListener('loadedmetadata', fitDialogToMedia, { once: true });
                    media.addEventListener('load', fitDialogToMedia, { once: true });
                }
            } else {
                const transitioned = await transitionPostLayout(incomingLayout, incomingImageViewer, direction);
                if (!transitioned) throw new Error('Postingan tidak dapat ditampilkan.');
            }

            content.classList.remove('is-loading-next-post');
            return true;
        } catch (error) {
            content.classList.remove('is-loading-next-post');
            if (error.name === 'AbortError') return false;

            if (fallbackToPage) {
                closeModal();
                window.location.href = entry.fullUrl;
                return false;
            }

            if (hasCurrentPost) {
                setFeedback(error.message || 'Postingan berikutnya belum dapat dimuat. Coba lagi.');
            } else {
                content.innerHTML = '<div class="post-viewer-error">Postingan tidak dapat dimuat. Coba lagi.</div>';
            }
            return false;
        }
    };

    const openModal = async (trigger) => {
        const fullUrl = trigger.href || trigger.getAttribute('href');
        const modalUrl = trigger.dataset.postModalUrl;
        if (!fullUrl || !modalUrl) return;

        buildPostContext(trigger);
        previousFocus = trigger;

        if (contextIndex < 0) {
            contextEntries = [{ id: 'current', fullUrl, modalUrl, trigger }];
            contextIndex = 0;
        }

        const loaded = await loadContextEntry(contextEntries[contextIndex], true);
        if (loaded) prefetchContextNeighbors();
    };

    const navigatePostContext = async (direction) => {
        if (!modal.classList.contains('open') || contextIndex < 0) return false;

        const nextIndex = contextIndex + direction;
        if (nextIndex < 0 || nextIndex >= contextEntries.length) return false;

        const loaded = await loadContextEntry(contextEntries[nextIndex], false, direction);
        if (loaded) {
            contextIndex = nextIndex;
            syncPostContextNavigation();
            prefetchContextNeighbors();
            return true;
        }

        syncPostContextNavigation();
        return false;
    };


    let postScrollLocked = false;

    const isMobilePostViewer = () => window.matchMedia(
        '(max-width:850px), (pointer:coarse) and (max-height:600px)'
    ).matches;

    const cleanPostLayoutPosition = (layout) => {
        if (!layout) return;
        ['position', 'inset', 'width', 'height', 'transform', 'transition', 'z-index', 'opacity'].forEach((property) => {
            layout.style.removeProperty(property);
        });
        layout.classList.remove('is-post-dragging', 'is-post-settling', 'is-post-drag-neighbor');
    };

    const getNeighborLayout = async (state, direction, requestId) => {
        const nextIndex = contextIndex + direction;
        if (nextIndex < 0 || nextIndex >= contextEntries.length) return null;

        const entry = contextEntries[nextIndex];
        const html = await fetchContextMarkup(entry);
        if (activePostDrag !== state || state.cancelled || state.direction !== direction || state.neighborRequestId !== requestId) return null;

        const template = document.createElement('template');
        template.innerHTML = html.trim();
        const incomingLayout = template.content.querySelector('[data-post-detail-layout]');
        const incomingImageViewer = template.content.querySelector('.post-image-viewer');
        if (!incomingLayout) throw new Error('Struktur postingan berikutnya tidak ditemukan.');

        ensureMediaViewport(incomingLayout);
        const incomingCard = activeMediaCard(incomingLayout);
        if (incomingCard) {
            incomingCard.classList.add('is-active');
            ensurePostContextNavigation(incomingCard);
        }

        incomingLayout.classList.add('is-post-drag-neighbor');
        incomingLayout.style.position = 'absolute';
        incomingLayout.style.inset = '0';
        incomingLayout.style.width = '100%';
        incomingLayout.style.height = '100%';
        incomingLayout.style.zIndex = '2';
        incomingLayout.style.transition = 'none';
        const height = state.height || content.clientHeight || window.innerHeight;
        incomingLayout.style.transform = `translate3d(0,${direction * height + state.deltaY}px,0)`;

        state.nextIndex = nextIndex;
        state.incomingLayout = incomingLayout;
        state.incomingImageViewer = incomingImageViewer;
        content.appendChild(incomingLayout);
        window.creativoPostViewerMobileApply?.();

        return incomingLayout;
    };

    const ensureDragNeighbor = (state, direction) => {
        if (contextIndex + direction < 0 || contextIndex + direction >= contextEntries.length) {
            state.neighborRequestId = (state.neighborRequestId || 0) + 1;
            state.direction = direction;
            state.nextIndex = -1;
            state.incomingLayout?.remove();
            state.incomingLayout = null;
            state.incomingImageViewer = null;
            state.incomingPromise = null;
            return Promise.resolve(null);
        }

        if (state.direction === direction && state.incomingLayout?.isConnected) {
            return Promise.resolve(state.incomingLayout);
        }
        if (state.direction === direction && state.incomingPromise) {
            return state.incomingPromise;
        }

        state.incomingLayout?.remove();
        state.incomingLayout = null;
        state.incomingImageViewer = null;
        state.direction = direction;
        state.nextIndex = contextIndex + direction;
        state.neighborRequestId = (state.neighborRequestId || 0) + 1;
        const requestId = state.neighborRequestId;
        state.incomingPromise = getNeighborLayout(state, direction, requestId)
            .catch((error) => {
                state.loadError = error;
                return null;
            });
        return state.incomingPromise;
    };

    const updatePostDragPosition = (state) => {
        if (!state?.currentLayout?.isConnected) return;
        const height = state.height || content.clientHeight || window.innerHeight;
        const direction = state.direction;
        const hasNeighbor = direction && state.nextIndex >= 0
            && state.nextIndex < contextEntries.length;

        let currentOffset = state.deltaY;
        if (!hasNeighbor) currentOffset *= .22;

        state.currentLayout.style.transform = `translate3d(0,${currentOffset}px,0)`;
        if (state.incomingLayout?.isConnected && hasNeighbor) {
            state.incomingLayout.style.transform = `translate3d(0,${direction * height + state.deltaY}px,0)`;
        }
    };

    const waitForPostDragTransition = (duration = 250) => new Promise((resolve) => {
        window.setTimeout(resolve, duration);
    });

    const settlePostDrag = async (state, commit) => {
        if (!state || activePostDrag !== state) return;
        state.finishing = true;

        if (commit && state.direction && state.nextIndex >= 0) {
            let incomingLayout = state.incomingLayout;
            if (!incomingLayout?.isConnected && state.incomingPromise) {
                incomingLayout = await state.incomingPromise;
            }
            if (activePostDrag !== state || state.cancelled || !incomingLayout?.isConnected) {
                commit = false;
            }
        } else {
            commit = false;
        }

        const currentLayout = state.currentLayout;
        const incomingLayout = state.incomingLayout;
        const direction = state.direction;
        const height = state.height || content.clientHeight || window.innerHeight;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const duration = reducedMotion ? 0 : 245;

        currentLayout?.classList.remove('is-post-dragging');
        currentLayout?.classList.add('is-post-settling');
        if (incomingLayout?.isConnected) incomingLayout.classList.add('is-post-settling');

        if (commit && incomingLayout?.isConnected) {
            currentLayout.style.transform = `translate3d(0,${-direction * height}px,0)`;
            incomingLayout.style.transform = 'translate3d(0,0,0)';
        } else {
            currentLayout.style.transform = 'translate3d(0,0,0)';
            if (incomingLayout?.isConnected) {
                incomingLayout.style.transform = `translate3d(0,${direction * height}px,0)`;
            }
        }

        if (duration) await waitForPostDragTransition(duration);

        if (activePostDrag !== state) return;

        if (commit && incomingLayout?.isConnected) {
            const oldImageViewer = content.querySelector('.post-image-viewer');
            oldImageViewer?.remove();
            if (state.incomingImageViewer) content.appendChild(state.incomingImageViewer);

            currentLayout?.remove();
            cleanPostLayoutPosition(incomingLayout);
            incomingLayout.classList.add('is-active-post');
            incomingLayout.querySelector('.post-detail-media-card')?.classList.add('is-active');
            contextIndex = state.nextIndex;
            content.classList.remove('is-loading-next-post');
            syncPostContextNavigation();
            setupImageZoom();
            fitDialogToMedia();
            window.creativoPostViewerMobileApply?.();
            prefetchContextNeighbors();
        } else {
            incomingLayout?.remove();
            cleanPostLayoutPosition(currentLayout);
            if (state.loadError) {
                setFeedback('Postingan berikutnya belum dapat dimuat. Coba lagi.');
            }
        }

        cleanPostLayoutPosition(currentLayout);
        if (commit && incomingLayout?.isConnected) cleanPostLayoutPosition(incomingLayout);
        activePostDrag = null;
        window.creativoMediaPlaybackCoordinator?.schedule();
    };

    const beginPostDrag = (event) => {
        if (!isMobilePostViewer() || !modal.classList.contains('open')) return;
        if (!event.isPrimary || (event.pointerType !== 'touch' && event.pointerType !== 'pen')) return;
        if (activePostDrag || contextIndex < 0 || contextEntries.length < 2) return;
        if (event.target.closest(
            '.post-detail-info, .post-viewer-mobile-rail, .post-viewer-close, .post-viewer-context-nav, ' +
            '.creativo-player-controls, .creativo-player-seek, .creativo-player-volume, ' +
            '.post-image-viewer, .post-viewer-fullscreen-controls, button, a, input, textarea, select, [contenteditable="true"]'
        )) return;

        const mediaViewport = event.target.closest('.post-viewer-media-viewport');
        const currentLayout = event.target.closest('[data-post-detail-layout]');
        if (!mediaViewport || !currentLayout || currentLayout.classList.contains('is-landscape-fullscreen')) return;

        activePostDrag = {
            pointerId: event.pointerId,
            startX: event.clientX,
            startY: event.clientY,
            lastY: event.clientY,
            lastTime: performance.now(),
            deltaY: 0,
            direction: 0,
            nextIndex: -1,
            height: content.clientHeight || window.innerHeight,
            currentLayout,
            incomingLayout: null,
            incomingImageViewer: null,
            incomingPromise: null,
            neighborRequestId: 0,
            axisLocked: false,
            finishing: false,
            cancelled: false,
            loadError: null
        };
    };

    const movePostDrag = (event) => {
        const state = activePostDrag;
        if (!state || state.pointerId !== event.pointerId || state.finishing) return;

        const deltaX = event.clientX - state.startX;
        const deltaY = event.clientY - state.startY;
        const absX = Math.abs(deltaX);
        const absY = Math.abs(deltaY);

        if (!state.axisLocked) {
            if (absX < 9 && absY < 9) return;
            if (absX > absY * 1.12) {
                state.cancelled = true;
                activePostDrag = null;
                return;
            }
            if (absY <= absX * 1.12) return;

            state.axisLocked = true;
            state.currentLayout.classList.add('is-post-dragging');
            window.creativoMediaPlaybackCoordinator?.pauseAll();
            if (event.cancelable) event.preventDefault();
        }

        if (!state.axisLocked) return;
        if (event.cancelable) event.preventDefault();

        state.deltaY = deltaY;
        state.lastY = event.clientY;
        state.lastTime = performance.now();
        const direction = deltaY < 0 ? 1 : -1;

        if (state.direction !== direction || (!state.incomingLayout && !state.incomingPromise)) {
            ensureDragNeighbor(state, direction);
        }

        updatePostDragPosition(state);
    };

    const endPostDrag = async (event) => {
        const state = activePostDrag;
        if (!state || state.pointerId !== event.pointerId) return;

        if (event.type === 'pointercancel') {
            await settlePostDrag(state, false);
            return;
        }

        if (state.cancelled || !state.axisLocked) {
            activePostDrag = null;
            return;
        }

        if (event.cancelable) event.preventDefault();
        const now = performance.now();
        const elapsed = Math.max(1, now - state.lastTime);
        const velocity = (event.clientY - state.lastY) / elapsed;
        const distance = Math.abs(state.deltaY);
        const minimumDistance = Math.max(62, Math.min(118, state.height * .15));
        const fastSwipe = Math.abs(velocity) > .52 && distance > 46;
        const direction = state.deltaY < 0 ? 1 : -1;
        const hasNeighbor = contextIndex + direction >= 0 && contextIndex + direction < contextEntries.length;
        const commit = hasNeighbor && (distance >= minimumDistance || fastSwipe);

        if (commit && state.direction !== direction) {
            await ensureDragNeighbor(state, direction);
        }
        await settlePostDrag(state, commit);
    };

    content.addEventListener('pointerdown', beginPostDrag, { capture: true, passive: true });
    content.addEventListener('pointermove', movePostDrag, { capture: true, passive: false });
    content.addEventListener('pointerup', endPostDrag, { capture: true, passive: false });
    content.addEventListener('pointercancel', endPostDrag, { capture: true, passive: false });

    content.addEventListener('wheel', (event) => {
        if (!modal.classList.contains('open')) return;
        if (event.target.closest('.post-image-viewer, input, textarea, select, [contenteditable="true"]')) return;
        if (Math.abs(event.deltaY) < 32) return;

        const infoPanel = event.target.closest('.post-detail-info');
        if (infoPanel) {
            const canScrollInfo = infoPanel.scrollHeight > infoPanel.clientHeight + 1
                && (
                    (event.deltaY > 0 && infoPanel.scrollTop + infoPanel.clientHeight < infoPanel.scrollHeight - 1)
                    || (event.deltaY < 0 && infoPanel.scrollTop > 1)
                );

            if (canScrollInfo) return;
        }

        event.preventDefault();
        if (postScrollLocked) return;

        const direction = event.deltaY > 0 ? 1 : -1;
        if (contextIndex < 0 || contextIndex + direction < 0 || contextIndex + direction >= contextEntries.length) return;

        postScrollLocked = true;
        navigatePostContext(direction).finally(() => {
            window.setTimeout(() => { postScrollLocked = false; }, 520);
        });
    }, { passive: false });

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

    const closePostReport = () => {
        if (!reportModal) return;
        reportModal.classList.remove('open');
        reportModal.setAttribute('aria-hidden', 'true');
        reportForm?.reset();
    };

    const hidePostEverywhere = (postId) => {
        document.querySelectorAll('[data-post-id]').forEach((node) => {
            if (String(node.dataset.postId) !== String(postId)) return;
            if (node.closest('#postViewerModal')) return;
            node.style.transition = 'opacity .18s ease, transform .18s ease';
            node.style.opacity = '0';
            node.style.transform = 'translateY(7px)';
            window.setTimeout(() => node.remove(), 190);
        });

        const openPostId = content.querySelector('[data-post-detail-layout]')?.dataset.postId;
        if (modal.classList.contains('open') && String(openPostId) === String(postId)) closeModal();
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


    let activePortfolioEditOverlay = null;

    const showPortfolioEditToast = (message) => {
        let toast = document.getElementById('creativoPortfolioEditToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'creativoPortfolioEditToast';
            toast.className = 'creativo-portfolio-edit-toast';
            toast.setAttribute('role', 'status');
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.hidden = false;
        window.clearTimeout(toast._hideTimer);
        toast._hideTimer = window.setTimeout(() => {
            toast.hidden = true;
        }, 2600);
    };

    const closePortfolioEditOverlay = () => {
        const overlay = activePortfolioEditOverlay || document.getElementById('creativoPortfolioEditModal');
        if (!overlay) return;

        const returnToViewer = overlay.dataset.returnToViewer === '1';
        const previousOverflow = overlay.dataset.previousOverflow ?? '';
        overlay.remove();
        activePortfolioEditOverlay = null;
        document.body.classList.remove('creativo-portfolio-edit-open');
        document.body.style.overflow = previousOverflow;

        if (returnToViewer) {
            modal.classList.remove('is-suspended');
        }
    };

    const applyPortfolioEditToPage = (post) => {
        const postId = String(post.id);
        const title = String(post.title ?? '');
        const description = String(post.description ?? '');
        const mainCategory = String(post.main_category_name ?? 'Karya');
        const subCategory = String(post.sub_category_name ?? '');
        const thumbnailUrl = post.thumbnail_url
            ? `${post.thumbnail_url}${post.thumbnail_url.includes('?') ? '&' : '?'}v=${Date.now()}`
            : '';

        document.querySelectorAll('[data-post-id]').forEach((container) => {
            if (String(container.dataset.postId) !== postId) return;

            container.querySelectorAll('.social-post-caption > strong, .fpv-media-caption > span, .post-detail-title').forEach((node) => {
                node.textContent = title;
            });

            const socialCategory = container.querySelector('.social-post-category');
            if (socialCategory) socialCategory.textContent = subCategory ? `${mainCategory} · ${subCategory}` : mainCategory;

            const detailCategory = container.querySelector('.post-detail-category');
            if (detailCategory) {
                detailCategory.replaceChildren();
                [mainCategory, subCategory].filter(Boolean).forEach((label) => {
                    const chip = document.createElement('span');
                    chip.className = 'post-detail-chip';
                    chip.textContent = label;
                    detailCategory.appendChild(chip);
                });
            }

            const socialCaption = container.querySelector('.social-post-caption');
            if (socialCaption) {
                let descriptionNode = socialCaption.querySelector('.social-post-description');
                if (description.trim()) {
                    if (!descriptionNode) {
                        descriptionNode = document.createElement('span');
                        descriptionNode.className = 'social-post-description';
                        const categoryNode = socialCaption.querySelector('.social-post-category');
                        (categoryNode || socialCaption.querySelector('strong'))?.insertAdjacentElement('afterend', descriptionNode);
                    }
                    if (descriptionNode) descriptionNode.textContent = description;
                } else {
                    descriptionNode?.remove();
                }
            }

            const detailInfo = container.querySelector('.post-detail-info');
            if (detailInfo) {
                let descriptionNode = detailInfo.querySelector('.post-detail-description');
                if (description.trim()) {
                    if (!descriptionNode) {
                        descriptionNode = document.createElement('div');
                        descriptionNode.className = 'post-detail-description';
                        detailInfo.querySelector('.post-detail-title')?.insertAdjacentElement('afterend', descriptionNode);
                    }
                    if (descriptionNode) descriptionNode.textContent = description;
                } else {
                    descriptionNode?.remove();
                }
            }

            if (thumbnailUrl) {
                container.querySelectorAll('.social-post-audio-artwork img, .fpv-media-audio img, .fpv-media-open img').forEach((image) => {
                    image.src = thumbnailUrl;
                });
                container.querySelectorAll('.social-post-media video, .post-detail-media-stage video').forEach((video) => {
                    video.poster = thumbnailUrl;
                });
                const audioCard = container.querySelector('.post-detail-audio-card');
                if (audioCard) {
                    audioCard.style.backgroundImage = `linear-gradient(180deg,rgba(10,11,18,.12),rgba(10,11,18,.72)),url("${thumbnailUrl}")`;
                }
            }
        });

        if (post.visibility !== 'public') {
            document.querySelectorAll(`.social-post[data-post-id="${postId}"]`).forEach((card) => {
                card.style.transition = 'opacity .18s ease, transform .18s ease';
                card.style.opacity = '0';
                card.style.transform = 'translateY(7px)';
                window.setTimeout(() => card.remove(), 190);
            });
        }
    };

    const createPortfolioEditMusicCover = async (overlay) => {
        const fileInput = overlay.querySelector('[data-edit-thumbnail]');
        const styleSelect = overlay.querySelector('[data-edit-music-style]');
        const textInput = overlay.querySelector('[data-edit-music-text]');
        const preview = overlay.querySelector('[data-edit-music-preview]');
        const previewCanvas = overlay.querySelector('[data-edit-music-preview-canvas]');
        if (!fileInput || !preview || !previewCanvas) return;

        const canvas = document.createElement('canvas');
        canvas.width = 900;
        canvas.height = 900;
        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 900, 900);
        gradient.addColorStop(0, '#30365f');
        gradient.addColorStop(.55, '#20243f');
        gradient.addColorStop(1, '#10121e');
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, 900, 900);

        const centerX = 450;
        const centerY = 335;
        const radius = 142;
        const avatarUrl = overlay.dataset.avatarUrl || '';
        if ((styleSelect?.value || 'avatar') === 'avatar' && avatarUrl) {
            try {
                const avatar = new Image();
                avatar.crossOrigin = 'anonymous';
                await new Promise((resolve, reject) => {
                    avatar.onload = resolve;
                    avatar.onerror = reject;
                    avatar.src = avatarUrl;
                });
                ctx.save();
                ctx.beginPath();
                ctx.arc(centerX, centerY, radius, 0, Math.PI * 2);
                ctx.clip();
                const scale = Math.max((radius * 2) / avatar.naturalWidth, (radius * 2) / avatar.naturalHeight);
                const width = avatar.naturalWidth * scale;
                const height = avatar.naturalHeight * scale;
                ctx.drawImage(avatar, centerX - width / 2, centerY - height / 2, width, height);
                ctx.restore();
            } catch (error) {
                ctx.beginPath();
                ctx.arc(centerX, centerY, radius, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(255,255,255,.12)';
                ctx.fill();
                ctx.fillStyle = '#fff';
                ctx.font = 'bold 150px Arial';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(overlay.dataset.avatarInitial || 'C', centerX, centerY);
            }
        } else {
            ctx.beginPath();
            ctx.arc(centerX, centerY, radius, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(255,255,255,.11)';
            ctx.fill();
            ctx.strokeStyle = 'rgba(255,255,255,.25)';
            ctx.lineWidth = 3;
            ctx.stroke();
            ctx.fillStyle = '#f5f3ff';
            ctx.font = '150px Arial';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('♫', centerX, centerY + 7);
        }

        const coverText = (textInput?.value || overlay.querySelector('[name="title"]')?.value || 'CREATIVO MUSIC').trim();
        ctx.fillStyle = '#fff';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.shadowColor = 'rgba(0,0,0,.4)';
        ctx.shadowBlur = 12;
        ctx.font = '800 42px Arial';
        const words = coverText.split(/\s+/);
        const lines = [];
        let currentLine = '';
        words.forEach((word) => {
            const candidate = currentLine ? `${currentLine} ${word}` : word;
            if (ctx.measureText(candidate).width > 740 && currentLine) {
                lines.push(currentLine);
                currentLine = word;
            } else currentLine = candidate;
        });
        if (currentLine) lines.push(currentLine);
        lines.slice(0, 2).forEach((line, index) => ctx.fillText(line, 450, 700 + index * 52));

        const blob = await new Promise((resolve, reject) => {
            canvas.toBlob((result) => result ? resolve(result) : reject(new Error('Thumbnail tidak dapat dibuat.')), 'image/png');
        });
        const file = new File([blob], 'creativo-music-cover.png', { type: 'image/png' });
        const transfer = new DataTransfer();
        transfer.items.add(file);
        fileInput.files = transfer.files;

        // Render the preview directly into a canvas. This avoids broken image previews
        // caused by CSP/data-URL/object-URL handling in dynamically inserted edit overlays.
        previewCanvas.width = 900;
        previewCanvas.height = 900;
        const previewContext = previewCanvas.getContext('2d');
        if (!previewContext) throw new Error('Pratinjau thumbnail tidak dapat ditampilkan.');
        previewContext.clearRect(0, 0, 900, 900);
        previewContext.drawImage(canvas, 0, 0, 900, 900);
        previewCanvas.setAttribute('aria-label', 'Pratinjau cover musik');
        preview.hidden = false;
    };


    const createPortfolioThumbnailCropper = (overlay, fileInput, ratio, aspectInput) => {
        const cropper = overlay.querySelector('[data-edit-cropper]');
        const stage = cropper?.querySelector('[data-edit-crop-stage]');
        const image = cropper?.querySelector('[data-edit-crop-image]');
        const zoomInput = cropper?.querySelector('[data-edit-crop-zoom]');
        const ratioLabel = cropper?.querySelector('[data-edit-crop-ratio]');
        const confirmButton = cropper?.querySelector('[data-edit-crop-confirm]');
        const cancelButton = cropper?.querySelector('[data-edit-crop-cancel]');
        if (!cropper || !stage || !image || !zoomInput || !confirmButton || !cancelButton) return;

        let imageUrl = null;
        let sourceImage = null;
        let cropRatio = Number(ratio) || 1;
        let zoom = 1;
        let left = 0;
        let top = 0;
        let scale = 1;
        let displayWidth = 0;
        let displayHeight = 0;
        let drag = null;

        const close = (clearFile = false) => {
            cropper.hidden = true;
            stage.style.width = '';
            stage.style.height = '';
            if (imageUrl) URL.revokeObjectURL(imageUrl);
            imageUrl = null;
            sourceImage = null;
            drag = null;
            if (clearFile) fileInput.value = '';
        };

        const render = () => {
            if (!sourceImage) return;
            const bounds = stage.getBoundingClientRect();
            const width = Math.max(1, bounds.width);
            const height = Math.max(1, bounds.height);
            const baseScale = Math.max(width / sourceImage.naturalWidth, height / sourceImage.naturalHeight);
            scale = baseScale * zoom;
            displayWidth = sourceImage.naturalWidth * scale;
            displayHeight = sourceImage.naturalHeight * scale;

            const minLeft = width - displayWidth;
            const minTop = height - displayHeight;
            left = Math.min(0, Math.max(minLeft, left));
            top = Math.min(0, Math.max(minTop, top));

            image.style.width = `${displayWidth}px`;
            image.style.height = `${displayHeight}px`;
            image.style.left = `${left}px`;
            image.style.top = `${top}px`;
        };

        const open = (file) => {
            if (!file || !file.type.startsWith('image/')) {
                fileInput.value = '';
                return;
            }
            cropRatio = Math.max(.1, Math.min(10, Number(ratio) || 1));
            const maxWidth = Math.min(520, cropper.parentElement?.clientWidth || 520);
            const maxHeight = Math.min(340, Math.max(210, window.innerHeight * .38));
            let stageWidth;
            let stageHeight;
            if (cropRatio >= 1) {
                stageWidth = Math.min(maxWidth, maxHeight * cropRatio);
                stageHeight = stageWidth / cropRatio;
            } else {
                stageHeight = Math.min(maxHeight, maxWidth / cropRatio);
                stageWidth = stageHeight * cropRatio;
            }
            stage.style.width = `${Math.max(150, stageWidth)}px`;
            stage.style.height = `${Math.max(150, stageHeight)}px`;

            if (imageUrl) URL.revokeObjectURL(imageUrl);
            imageUrl = URL.createObjectURL(file);
            const loaded = new Image();
            cropper.hidden = false;
            loaded.onload = () => {
                sourceImage = loaded;
                image.src = imageUrl;
                zoom = 1;
                zoomInput.value = '1';
                zoomInput.dataset.previousZoom = '1';
                const bounds = stage.getBoundingClientRect();
                const baseScale = Math.max(bounds.width / loaded.naturalWidth, bounds.height / loaded.naturalHeight);
                displayWidth = loaded.naturalWidth * baseScale;
                displayHeight = loaded.naturalHeight * baseScale;
                left = (bounds.width - displayWidth) / 2;
                top = (bounds.height - displayHeight) / 2;
                if (ratioLabel) ratioLabel.textContent = `Rasio ${cropRatio.toFixed(2).replace(/0+$/,'').replace(/\.$/,'')}:1`;
                render();
            };
            loaded.onerror = () => {
                close(true);
                showPortfolioEditToast('Gambar thumbnail tidak dapat dibuka.', 'error');
            };
            loaded.src = imageUrl;
        };

        fileInput.addEventListener('change', () => {
            const file = fileInput.files?.[0];
            if (!file) return;
            open(file);
        });

        zoomInput.addEventListener('input', () => {
            if (!sourceImage) return;
            const oldCenterX = -left + stage.clientWidth / 2;
            const oldCenterY = -top + stage.clientHeight / 2;
            zoom = Math.max(1, Math.min(3, Number(zoomInput.value) || 1));
            const baseScale = Math.max(stage.clientWidth / sourceImage.naturalWidth, stage.clientHeight / sourceImage.naturalHeight);
            scale = baseScale * zoom;
            displayWidth = sourceImage.naturalWidth * scale;
            displayHeight = sourceImage.naturalHeight * scale;
            left = stage.clientWidth / 2 - oldCenterX * (scale / (baseScale * (Number(zoomInput.dataset.previousZoom) || 1)));
            top = stage.clientHeight / 2 - oldCenterY * (scale / (baseScale * (Number(zoomInput.dataset.previousZoom) || 1)));
            zoomInput.dataset.previousZoom = String(zoom);
            render();
        });

        stage.addEventListener('pointerdown', (event) => {
            if (!sourceImage) return;
            drag = { x:event.clientX, y:event.clientY, left, top, pointerId:event.pointerId };
            stage.setPointerCapture?.(event.pointerId);
        });
        stage.addEventListener('pointermove', (event) => {
            if (!drag || event.pointerId !== drag.pointerId) return;
            left = drag.left + event.clientX - drag.x;
            top = drag.top + event.clientY - drag.y;
            render();
        });
        ['pointerup','pointercancel','lostpointercapture'].forEach((type) => {
            stage.addEventListener(type, () => { drag = null; });
        });

        cancelButton.addEventListener('click', () => close(true));
        confirmButton.addEventListener('click', async () => {
            if (!sourceImage) return;
            const width = stage.clientWidth;
            const height = stage.clientHeight;
            const sourceX = Math.max(0, -left) / scale;
            const sourceY = Math.max(0, -top) / scale;
            const sourceWidth = width / scale;
            const sourceHeight = height / scale;

            const longestEdge = 1600;
            const outputWidth = cropRatio >= 1 ? longestEdge : Math.round(longestEdge * cropRatio);
            const outputHeight = cropRatio >= 1 ? Math.round(longestEdge / cropRatio) : longestEdge;
            const canvas = document.createElement('canvas');
            canvas.width = Math.max(1, outputWidth);
            canvas.height = Math.max(1, outputHeight);
            const context = canvas.getContext('2d');
            if (!context) {
                showPortfolioEditToast('Crop tidak dapat diproses.', 'error');
                return;
            }
            context.drawImage(sourceImage, sourceX, sourceY, sourceWidth, sourceHeight, 0, 0, canvas.width, canvas.height);
            const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/webp', .92));
            if (!blob) {
                showPortfolioEditToast('Hasil crop tidak dapat dibuat.', 'error');
                return;
            }
            const file = new File([blob], cropRatio === 1 ? 'creativo-music-thumbnail.webp' : 'creativo-video-thumbnail.webp', { type:'image/webp' });
            const transfer = new DataTransfer();
            transfer.items.add(file);
            fileInput.files = transfer.files;
            if (aspectInput) aspectInput.value = String(cropRatio);
            close(false);
            showPortfolioEditToast('Thumbnail berhasil di-crop. Simpan perubahan untuk menerapkan.');
        });
    };

    const wirePortfolioEditForm = (overlay) => {
        const form = overlay.querySelector('[data-portfolio-edit-form]');
        const pairSelect = overlay.querySelector('[data-edit-category-pair]');
        const mainInput = overlay.querySelector('[data-edit-main-category]');
        const subInput = overlay.querySelector('[data-edit-sub-category]');
        const thumbnailField = overlay.querySelector('[data-edit-thumbnail-field]');
        const musicMaker = overlay.querySelector('[data-edit-music-maker]');
        const errorBox = overlay.querySelector('[data-edit-errors]');
        const submit = form?.querySelector('[type="submit"]');

        const thumbnailInput = overlay.querySelector('[data-edit-thumbnail]');
        const aspectInput = form?.querySelector('[name="aspect_ratio"]');
        const thumbnailLabel = overlay.querySelector('[data-edit-thumbnail-label]');
        const thumbnailHelp = overlay.querySelector('[data-edit-thumbnail-help]');
        const mediaKind = String(overlay.dataset.mediaKind || '');
        const mediaRatio = Math.max(.1, Math.min(10, Number(overlay.dataset.mediaRatio) || 1.5));
        const cropRatio = mediaKind === 'audio' ? 1 : mediaRatio;

        const syncPair = () => {
            const [mainId, subId] = (pairSelect?.value || ':').split(':');
            if (mainInput) mainInput.value = mainId || '';
            if (subInput) subInput.value = subId || '';
            const isAudio = mediaKind === 'audio';
            const canEditThumbnail = isAudio || mediaKind === 'video';
            if (thumbnailField) thumbnailField.hidden = !canEditThumbnail;
            if (musicMaker) musicMaker.hidden = !isAudio;
            if (thumbnailLabel) thumbnailLabel.textContent = isAudio
                ? 'Upload thumbnail musik (1:1)'
                : 'Upload thumbnail video';
            if (thumbnailHelp) thumbnailHelp.textContent = isAudio
                ? 'Thumbnail akan di-crop menjadi persegi 1:1.'
                : 'Thumbnail akan mengikuti rasio asli video.';
            if (aspectInput) aspectInput.value = String(cropRatio);
        };

        pairSelect?.addEventListener('change', syncPair);
        syncPair();

        if (thumbnailInput) {
            createPortfolioThumbnailCropper(overlay, thumbnailInput, cropRatio, aspectInput);
        }

        overlay.querySelector('[data-create-edit-music-cover]')?.addEventListener('click', async (event) => {
            const button = event.currentTarget;
            button.disabled = true;
            try {
                await createPortfolioEditMusicCover(overlay);
            } catch (error) {
                if (errorBox) {
                    errorBox.hidden = false;
                    errorBox.textContent = error.message || 'Thumbnail tidak dapat dibuat.';
                }
            } finally {
                button.disabled = false;
            }
        });

        overlay.addEventListener('click', (event) => {
            if (event.target === overlay || event.target.closest('[data-close-portfolio-edit]')) {
                closePortfolioEditOverlay();
            }
        });

        form?.addEventListener('submit', async (event) => {
            event.preventDefault();
            const activeCropper = overlay.querySelector('[data-edit-cropper]');
            if (activeCropper && !activeCropper.hidden) {
                showPortfolioEditToast('Selesaikan crop thumbnail terlebih dahulu.', 'error');
                return;
            }
            if (!form.reportValidity()) return;
            if (submit) {
                submit.disabled = true;
                submit.textContent = 'Menyimpan…';
            }
            if (errorBox) {
                errorBox.hidden = true;
                errorBox.textContent = '';
            }

            try {
                const csrf = form.querySelector('input[name="_token"]')?.value || '';
                const response = await fetch(form.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    body: new FormData(form),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrf
                    }
                });
                const payload = await response.json().catch(() => ({}));
                if (!response.ok || payload.success === false) {
                    const messages = payload.errors
                        ? Object.values(payload.errors).flat().join('\n')
                        : (payload.message || 'Karya belum berhasil diperbarui.');
                    throw new Error(messages);
                }

                if (payload.post) applyPortfolioEditToPage(payload.post);
                closePortfolioEditOverlay();
                showPortfolioEditToast(payload.message || 'Karya berhasil diperbarui.');
            } catch (error) {
                if (errorBox) {
                    errorBox.hidden = false;
                    errorBox.textContent = error.message || 'Terjadi kesalahan. Coba lagi.';
                }
            } finally {
                if (submit && submit.isConnected) {
                    submit.disabled = false;
                    submit.textContent = 'Simpan Perubahan';
                }
            }
        });

        window.requestAnimationFrame(() => overlay.querySelector('[name="title"]')?.focus());
    };

    const openPortfolioEditOverlay = async (button) => {
        if (activePortfolioEditOverlay) return;
        const editUrl = button.dataset.editUrl;
        if (!editUrl) return;

        const details = button.closest('details');
        if (details) details.open = false;
        button.disabled = true;

        try {
            const response = await fetch(editUrl, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!response.ok) throw new Error('Form edit karya tidak dapat dibuka.');

            const html = await response.text();
            const template = document.createElement('template');
            template.innerHTML = html.trim();
            const overlay = template.content.querySelector('#creativoPortfolioEditModal');
            if (!overlay) throw new Error('Form edit karya tidak ditemukan.');

            const returnToViewer = modal.classList.contains('open');
            overlay.dataset.returnToViewer = returnToViewer ? '1' : '0';
            overlay.dataset.previousOverflow = document.body.style.overflow;

            if (returnToViewer) {
                content.querySelectorAll('video, audio').forEach((media) => media.pause?.());
                modal.classList.add('is-suspended');
            }
            document.body.appendChild(overlay);
            document.body.classList.add('creativo-portfolio-edit-open');
            document.body.style.overflow = 'hidden';

            activePortfolioEditOverlay = overlay;
            wirePortfolioEditForm(overlay);
        } catch (error) {
            showPortfolioEditToast(error.message || 'Form edit karya tidak dapat dibuka.');
        } finally {
            button.disabled = false;
        }
    };

    document.addEventListener('click', async (event) => {
        const editTrigger = event.target.closest('[data-portfolio-edit-open]');
        if (editTrigger) {
            event.preventDefault();
            event.stopImmediatePropagation();
            await openPortfolioEditOverlay(editTrigger);
            return;
        }

        const menuAction = event.target.closest('[data-post-menu-action]');
        if (menuAction) {
            event.preventDefault();
            event.stopImmediatePropagation();

            const action = menuAction.dataset.postMenuAction;
            const postId = menuAction.closest('[data-post-id]')?.dataset.postId
                || menuAction.closest('[data-post-context-menu]')?.dataset.postId;
            const details = menuAction.closest('details');
            if (details) details.open = false;

            if (action === 'report') {
                if (!reportModal || !reportForm) return;
                reportForm.action = menuAction.dataset.actionUrl || '';
                reportModal.classList.add('open');
                reportModal.setAttribute('aria-hidden', 'false');
                reportModal.querySelector('select')?.focus();
                return;
            }

            if (action === 'not-interested' || action === 'take-down') {
                if (action === 'take-down' && !window.confirm('Turunkan karya ini dari publik? Karya tidak dihapus dan bisa dipublikasikan kembali dari Dashboard Freelancer.')) return;

                menuAction.disabled = true;
                try {
                    const payload = await postRequest(menuAction, menuAction.dataset.actionUrl);
                    if (!payload.success) throw new Error(payload.message || 'Aksi belum berhasil.');
                    if (postId) hidePostEverywhere(postId);
                    if (modal.classList.contains('open')) setFeedback(payload.message || 'Preferensi berhasil disimpan.');
                    else window.alert(payload.message || (action === 'take-down' ? 'Karya diturunkan dari publik.' : 'Postingan disembunyikan dari rekomendasi.'));
                } catch (error) {
                    if (modal.classList.contains('open')) setFeedback(error.message);
                    else window.alert(error.message);
                } finally {
                    menuAction.disabled = false;
                }
                return;
            }
        }

        const contextButton = event.target.closest('[data-post-context-nav]');
        if (contextButton && modal.classList.contains('open')) {
            event.preventDefault();
            event.stopImmediatePropagation();
            if (!contextButton.disabled) {
                await navigatePostContext(Number(contextButton.dataset.postContextNav) || 0);
            }
            return;
        }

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
            return;
        }

        if (modal.classList.contains('open') && (event.target.closest('[data-post-modal-close]') || event.target === modal)) {
            event.preventDefault();
            closeModal();
        }
    }, { capture: true, signal: window.creativoPageController?.signal });

    if (reportForm && reportModal) {
        reportForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const submit = reportForm.querySelector('[type="submit"]');
            if (!reportForm.action || submit?.disabled) return;
            if (submit) submit.disabled = true;

            try {
                const response = await fetch(reportForm.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(reportForm)
                });
                const payload = await response.json().catch(() => ({}));
                if (!response.ok || payload.success === false) {
                    throw new Error(payload.message || 'Laporan belum berhasil dikirim.');
                }
                closePostReport();
                if (modal.classList.contains('open')) setFeedback(payload.message || 'Laporan berhasil dikirim.');
                else window.alert(payload.message || 'Laporan berhasil dikirim.');
            } catch (error) {
                if (modal.classList.contains('open')) setFeedback(error.message);
                else window.alert(error.message);
            } finally {
                if (submit) submit.disabled = false;
            }
        });

        reportModal.addEventListener('click', (event) => {
            if (event.target === reportModal || event.target.closest('[data-post-report-close]')) {
                closePostReport();
            }
        });
    }

    document.addEventListener('keydown', (event) => {
        const editOverlay = document.getElementById('creativoPortfolioEditModal');
        if (editOverlay && event.key === 'Escape') {
            event.preventDefault();
            closePortfolioEditOverlay();
            return;
        }

        if (reportModal?.classList.contains('open') && event.key === 'Escape') {
            closePostReport();
            return;
        }
        if (!modal.classList.contains('open')) return;

        if (event.key === 'Escape') {
            const imageViewer = content.querySelector('#postImageViewer.open');
            if (imageViewer) {
                closeImageViewer();
                return;
            }
            closeModal();
            return;
        }

        if (event.key === 'ArrowUp' || event.key === 'ArrowDown') {
            const target = event.target;
            if (target instanceof HTMLElement && (
                target.isContentEditable
                || ['INPUT', 'TEXTAREA', 'SELECT', 'VIDEO', 'AUDIO', 'BUTTON'].includes(target.tagName)
            )) return;

            event.preventDefault();
            navigatePostContext(event.key === 'ArrowUp' ? -1 : 1);
        }
    }, { signal: window.creativoPageController?.signal });

    window.addEventListener('resize', () => {
        if (modal.classList.contains('open')) fitDialogToMedia();
    }, { signal: window.creativoPageController?.signal });
})();

</script>
@endpush


@push('styles')
<style>
    .creativo-edit-cropper{margin-top:12px;padding:12px;border:1px solid var(--border);border-radius:13px;background:var(--bg-raised)}
    .creativo-edit-crop-stage{position:relative;display:block;max-width:100%;margin:0 auto;overflow:hidden;border-radius:9px;background:#08090d;touch-action:none;cursor:grab;user-select:none}
    .creativo-edit-crop-stage:active{cursor:grabbing}
    .creativo-edit-crop-stage img{position:absolute;max-width:none;max-height:none;object-fit:fill;user-select:none;-webkit-user-drag:none;pointer-events:none}
    .creativo-edit-crop-tools{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:11px;color:var(--text-secondary);font-size:10px}
    .creativo-edit-crop-tools label{display:flex;align-items:center;gap:8px;flex:1}
    .creativo-edit-crop-tools input{width:100%;accent-color:var(--primary)}
    .creativo-edit-crop-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:11px}
    .creativo-edit-crop-actions button{min-height:36px;padding:0 12px;border:1px solid var(--border);border-radius:9px;background:var(--bg-surface);color:var(--text-primary);font:inherit;font-size:11px;font-weight:750;cursor:pointer}
    .creativo-edit-crop-actions [data-edit-crop-confirm]{border-color:var(--primary);background:var(--primary);color:#fff}

    /* TikTok-like Post Viewer on phones: full media, right action rail, expandable caption. */
    @media(max-width:850px), (pointer:coarse) and (max-height:600px){
        #postViewerModal .post-viewer-dialog{overflow:hidden}
        #postViewerModal .post-viewer-content{height:100dvh;min-height:100dvh;overflow:hidden;overscroll-behavior:none;background:#050609}
        #postViewerModal .post-detail-layout{position:relative;display:block!important;width:100%;height:100dvh;min-height:100dvh;overflow:hidden;background:#050609}
        #postViewerModal .post-viewer-media-viewport{position:absolute;inset:0;width:100%;height:100%;overflow:hidden;background:#050609}
        #postViewerModal .post-detail-media-card{position:absolute;inset:0;width:100%;height:100%;min-height:0;max-height:none;display:flex;align-items:center;justify-content:center;border:0;background:#050609}
        #postViewerModal .post-detail-media-stage{display:grid;place-items:center;width:100%;height:100%;min-height:0;max-height:none;padding:0;overflow:hidden;background:#050609}
        #postViewerModal .post-detail-media-stage video,
        #postViewerModal .post-detail-media-stage img{display:block;width:100%;height:100%;max-width:100%;max-height:100%;object-fit:contain;background:#050609}
        #postViewerModal .post-detail-image-trigger{display:grid;place-items:center;width:100%;height:100%;min-height:0;max-height:none;padding:0;background:#050609}
        #postViewerModal .post-detail-image-trigger img{width:100%;height:100%;max-width:100%;max-height:100%;object-fit:contain}
        #postViewerModal .creativo-media-player{width:100%;height:100%}
        #postViewerModal .post-detail-audio-card{width:min(76vw,64dvh);max-width:100%;aspect-ratio:1;height:auto;padding:18px;gap:10px}
        #postViewerModal .post-detail-audio-title{font-size:13px}
        #postViewerModal .post-detail-info{
            position:absolute;z-index:8;left:12px;right:68px;
            bottom:calc(70px + env(safe-area-inset-bottom,0px));
            display:flex;flex-direction:column;width:auto;height:auto;
            max-height:36dvh;min-height:0;overflow:hidden;overscroll-behavior:contain;
            padding:9px 13px 12px;border:0;border-radius:0;
            background:linear-gradient(180deg,rgba(8,9,14,0),rgba(8,9,14,.78) 20%,rgba(8,9,14,.96) 100%);
            box-shadow:none;backdrop-filter:none;
            transition:height .26s cubic-bezier(.22,.68,0,1),max-height .26s cubic-bezier(.22,.68,0,1);
            isolation:isolate;
        }
        #postViewerModal .post-detail-info.is-expanded{max-height:68dvh;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:none}
        #postViewerModal .post-detail-info.is-expanded::-webkit-scrollbar{display:none}
        #postViewerModal .post-detail-info.is-dragging{transition:none!important;user-select:none}
        #postViewerModal .post-viewer-caption-handle{
            position:sticky;top:0;z-index:4;display:flex;flex:0 0 19px;align-items:center;justify-content:center;
            width:100%;height:19px;margin:-2px 0 7px;border:0;background:transparent;
            cursor:grab;touch-action:none;user-select:none;
        }
        #postViewerModal .post-viewer-caption-handle:active{cursor:grabbing}
        #postViewerModal .post-viewer-caption-handle::before{content:"";display:block;width:38px;height:4px;border-radius:99px;background:rgba(255,255,255,.62);box-shadow:0 1px 5px #0008}
        #postViewerModal .post-detail-creator{gap:9px;padding-bottom:10px;margin-bottom:10px}
        #postViewerModal .post-detail-avatar{width:35px;height:35px;flex-basis:35px;font-size:13px}
        #postViewerModal .post-detail-creator-name{font-size:11px}
        #postViewerModal .post-detail-handle{font-size:9px}
        #postViewerModal .post-detail-title{margin:8px 0 5px;font-size:15px;line-height:1.35}
        #postViewerModal .post-detail-description{font-size:11px;line-height:1.55;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;overflow:hidden}
        #postViewerModal .post-detail-info.is-expanded .post-detail-description{display:block;-webkit-line-clamp:unset;overflow:visible}
        #postViewerModal .post-viewer-caption-more{order:5;display:inline-flex;align-self:flex-start;margin:5px 0 7px;padding:0;border:0;background:transparent;color:rgba(255,255,255,.82);font:inherit;font-size:10px;font-weight:800;cursor:pointer;text-shadow:0 1px 4px #000}
        #postViewerModal .post-detail-info.is-expanded .post-viewer-caption-more{color:rgba(255,255,255,.68)}
        #postViewerModal .post-detail-category,
        #postViewerModal .post-detail-time,
        #postViewerModal .post-detail-feedback{display:none}
        #postViewerModal .post-detail-info.is-expanded .post-detail-category,
        #postViewerModal .post-detail-info.is-expanded .post-detail-time,
        #postViewerModal .post-detail-info.is-expanded .post-detail-feedback{display:flex}
        #postViewerModal .post-detail-info .post-detail-creator{order:0}
        #postViewerModal .post-detail-info .post-detail-title{order:1;margin:8px 0 5px;font-size:15px;line-height:1.35}
        #postViewerModal .post-detail-info .post-detail-category{order:2;margin-top:5px}
        #postViewerModal .post-detail-info .post-detail-description{order:3}
        #postViewerModal .post-detail-info .post-detail-time{order:5;margin-top:8px}
        #postViewerModal .post-detail-info .post-detail-feedback{order:6}
        #postViewerModal .post-detail-actions{display:none!important}
        #postViewerModal .post-viewer-mobile-rail{position:absolute;z-index:10;top:50%;right:7px;bottom:auto;display:flex;flex-direction:column;align-items:center;gap:12px;width:50px;transform:translateY(-38%);color:#fff}
        #postViewerModal .post-viewer-mobile-rail .post-detail-actions{display:block!important;margin:0;padding:0;border:0;background:transparent}
        #postViewerModal .post-viewer-mobile-rail .post-action-bar--detail{display:flex;flex-direction:column;align-items:center;justify-content:flex-start;gap:12px;width:100%;padding:0}
        #postViewerModal .post-viewer-mobile-rail .post-action-group{display:contents}
        #postViewerModal .post-viewer-mobile-rail .post-action-group--right{margin:0}
        #postViewerModal .post-viewer-mobile-rail .post-action-button{display:flex;order:0;flex:0 0 43px;flex-direction:column;align-items:center;justify-content:center;width:45px;min-width:45px;min-height:43px;padding:0;color:#fff;text-shadow:0 2px 8px #000}
        #postViewerModal .post-viewer-mobile-rail .post-action-like{order:1}
        #postViewerModal .post-viewer-mobile-rail .post-action-recommend{order:2}
        #postViewerModal .post-viewer-mobile-rail .post-action-save{order:3}
        #postViewerModal .post-viewer-mobile-rail .post-action-share{order:4}
        #postViewerModal .post-viewer-mobile-rail .post-action-icon{width:24px;height:24px;filter:drop-shadow(0 2px 4px #0008)}
        #postViewerModal .post-viewer-mobile-rail .post-action-count{width:45px;color:#fff;font-size:10px}
        #postViewerModal .post-viewer-mobile-rail .post-context-menu{margin:0;position:relative;order:5}
        #postViewerModal .post-viewer-mobile-rail .post-context-menu>summary{width:42px;height:42px;border-color:rgba(255,255,255,.22);background:rgba(12,13,20,.48);color:#fff;backdrop-filter:blur(9px)}
        #postViewerModal .post-viewer-mobile-rail .post-context-menu-popover{position:absolute;top:50%;right:calc(100% + 8px);bottom:auto;transform:translateY(-50%);min-width:180px}
        #postViewerModal .post-viewer-context-nav{display:none!important}
        #postViewerModal .post-viewer-landscape-fullscreen{display:grid;place-items:center;width:42px;height:42px;margin:0;border:1px solid rgba(255,255,255,.22);border-radius:50%;background:rgba(12,13,20,.5);color:#fff;backdrop-filter:blur(9px);cursor:pointer;order:6}
        #postViewerModal .post-viewer-landscape-fullscreen svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
        #postViewerModal .post-viewer-close{z-index:20;top:calc(env(safe-area-inset-top,0px) + 10px);right:10px;width:36px;height:36px}
        #postViewerModal .post-viewer-mobile-rail .post-detail-actions .post-action-button:hover{background:transparent}
        #postViewerModal .post-detail-info.is-expanded ~ .post-viewer-mobile-rail{top:38%;transform:translateY(-35%)}
        #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen,
        #postViewerModal .post-detail-layout.pvm-fullscreen-fallback{position:fixed!important;z-index:2147483000!important;inset:0!important;width:100vw!important;height:100dvh!important;min-height:100dvh!important;max-height:100dvh!important;background:#000!important}
        #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen .post-detail-media-viewport,
        #postViewerModal .post-detail-layout.pvm-fullscreen-fallback .post-detail-media-viewport{position:absolute;inset:0}
        #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen .post-detail-media-card,
        #postViewerModal .post-detail-layout.pvm-fullscreen-fallback .post-detail-media-card{position:absolute;inset:0}
        #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen .post-detail-media-stage,
        #postViewerModal .post-detail-layout.pvm-fullscreen-fallback .post-detail-media-stage{width:100%;height:100%;padding:0}
        #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen .creativo-media-player,
        #postViewerModal .post-detail-layout.pvm-fullscreen-fallback .creativo-media-player{width:100%;height:100%}
        #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen .post-detail-media-stage video,
        #postViewerModal .post-detail-layout.pvm-fullscreen-fallback .post-detail-media-stage video{width:100%;height:100%;object-fit:contain}
        #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen .post-detail-info,
        #postViewerModal .post-detail-layout.pvm-fullscreen-fallback .post-detail-info{position:absolute;z-index:20;top:0;right:0;bottom:0;left:auto;display:block;width:min(380px,84vw);max-height:none;height:100%;padding:62px 18px 24px;border:0;border-left:1px solid rgba(255,255,255,.16);border-radius:0;background:rgba(14,15,22,.94);transform:translateX(100%);transition:transform .28s ease;backdrop-filter:blur(18px)}
        #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen.is-description-open .post-detail-info,
        #postViewerModal .post-detail-layout.pvm-fullscreen-fallback.is-description-open .post-detail-info{transform:translateX(0)}
        #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen .post-viewer-mobile-rail,
        #postViewerModal .post-detail-layout.pvm-fullscreen-fallback .post-viewer-mobile-rail{display:none}
        #postViewerModal .post-viewer-fullscreen-controls{position:absolute;z-index:30;top:50%;right:12px;display:none;flex-direction:column;gap:10px;transform:translateY(-50%)}
        #postViewerModal .post-detail-layout.is-landscape-fullscreen .post-viewer-fullscreen-controls{display:flex}
        #postViewerModal .post-viewer-fullscreen-controls button{display:grid;place-items:center;width:44px;height:44px;border:1px solid rgba(255,255,255,.2);border-radius:50%;background:rgba(15,16,22,.62);color:#fff;backdrop-filter:blur(10px);cursor:pointer}
        #postViewerModal .post-viewer-fullscreen-controls svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
    }
</style>
@endpush


@push('scripts')
<script>

(() => {
    const modal = document.getElementById('postViewerModal');
    const content = document.getElementById('postViewerModalContent');
    if (!modal || !content || content.dataset.tiktokReady === '1') return;
    content.dataset.tiktokReady = '1';

    const isMobile = () => window.matchMedia('(max-width:850px), (pointer:coarse) and (max-height:600px)').matches;

    const addMarkerAndMove = (node, rail) => {
        if (!node) return;
        if (!node.__pvmMarker) {
            const marker = document.createComment('post-viewer-mobile-restore');
            node.parentNode?.insertBefore(marker, node);
            node.__pvmMarker = marker;
        }
        node.dataset.pvmMoved = '1';
        rail.appendChild(node);
    };

    const restoreMobileNodes = (layout) => {
        const rail = layout.querySelector('.post-viewer-mobile-rail');
        if (rail) {
            Array.from(rail.children).forEach((node) => {
                const marker = node.__pvmMarker;
                if (marker?.parentNode) {
                    marker.parentNode.insertBefore(node, marker);
                    marker.remove();
                } else {
                    node.remove();
                }
            });
            rail.remove();
        }
        layout.querySelector('.post-viewer-caption-handle')?.remove();
        layout.querySelector('[data-pvm-caption-toggle]')?.remove();
        const info = layout.querySelector('.post-detail-info');
        if (info) {
            delete info.dataset.pvmCaptionReady;
            delete info.dataset.pvmCollapsedHeight;
            delete info.dataset.pvmCaptionViewport;
            info.classList.remove('is-expanded', 'is-dragging');
            info.style.removeProperty('height');
            info.style.removeProperty('max-height');
            info.style.removeProperty('overflow-y');
            info.style.removeProperty('transition');
        }
        layout.querySelector('.post-viewer-fullscreen-controls')?.remove();
    };

    const captionCollapsedMaxHeight = () => Math.min(340, Math.max(178, window.innerHeight * 0.36));
    const captionExpandedMaxHeight = () => Math.min(680, Math.max(260, window.innerHeight * 0.68));

    const setCaptionExpanded = (info, expanded, options = {}) => {
        if (!info) return;
        const handle = info.querySelector('[data-pvm-caption-handle]');
        const more = info.querySelector('[data-pvm-caption-toggle]');
        const collapsedMax = captionCollapsedMaxHeight();
        const expandedMax = captionExpandedMaxHeight();

        info.classList.toggle('is-expanded', Boolean(expanded));
        handle?.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        more?.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        if (more) more.textContent = expanded ? 'sedikit' : 'lebih banyak';

        info.style.transition = options.animate === false ? 'none' : '';
        info.style.maxHeight = `${expanded ? expandedMax : collapsedMax}px`;
        info.style.height = 'auto';
        info.style.overflowY = expanded ? 'auto' : 'hidden';

        const naturalHeight = info.scrollHeight;
        const targetHeight = expanded
            ? Math.min(expandedMax, Math.max(naturalHeight, 150))
            : Math.min(collapsedMax, Math.max(naturalHeight, 116));

        if (!expanded) {
            info.dataset.pvmCollapsedHeight = String(targetHeight);
        }
        info.style.height = `${targetHeight}px`;
        if (expanded && naturalHeight > expandedMax + 1) {
            info.style.overflowY = 'auto';
        } else {
            info.style.overflowY = expanded ? 'auto' : 'hidden';
        }
        info.scrollTop = 0;

        if (options.animate === false) {
            requestAnimationFrame(() => info.style.removeProperty('transition'));
        }
    };

    const initializeCaptionSheet = (info) => {
        if (!info) return;
        if (info.dataset.pvmCaptionReady === '1') {
            const currentViewport = String(window.innerHeight);
            if (info.dataset.pvmCaptionViewport !== currentViewport && !info.classList.contains('is-dragging')) {
                info.dataset.pvmCaptionViewport = currentViewport;
                setCaptionExpanded(info, info.classList.contains('is-expanded'), { animate: false });
            }
            return;
        }
        info.dataset.pvmCaptionReady = '1';
        info.dataset.pvmCaptionViewport = String(window.innerHeight);

        let handle = info.querySelector('[data-pvm-caption-handle]');
        if (!handle) {
            handle = document.createElement('button');
            handle.type = 'button';
            handle.className = 'post-viewer-caption-handle';
            handle.dataset.pvmCaptionHandle = '1';
            handle.setAttribute('aria-label', 'Tarik untuk memperluas atau menutup caption');
            handle.setAttribute('aria-expanded', 'false');
            info.insertBefore(handle, info.firstChild);
        }

        const description = info.querySelector('.post-detail-description');
        if (description && description.textContent.trim().length > 90
            && !info.querySelector('[data-pvm-caption-toggle]')) {
            const more = document.createElement('button');
            more.type = 'button';
            more.className = 'post-viewer-caption-more';
            more.dataset.pvmCaptionToggle = '1';
            more.textContent = 'lebih banyak';
            description.insertAdjacentElement('afterend', more);
            more.addEventListener('click', () => {
                setCaptionExpanded(info, !info.classList.contains('is-expanded'));
            });
        }

        let gesture = null;
        let dragged = false;

        handle.addEventListener('pointerdown', (event) => {
            if (event.pointerType === 'mouse' && event.button !== 0) return;
            const rect = info.getBoundingClientRect();
            gesture = {
                id: event.pointerId,
                startY: event.clientY,
                startHeight: rect.height,
                currentHeight: rect.height,
                startExpanded: info.classList.contains('is-expanded'),
                collapsed: Number(info.dataset.pvmCollapsedHeight) || rect.height,
                maximum: captionExpandedMaxHeight(),
                moved: false
            };
            info.classList.add('is-dragging');
            info.style.transition = 'none';
            info.style.maxHeight = `${gesture.maximum}px`;
            info.style.overflowY = 'hidden';
            try { handle.setPointerCapture(event.pointerId); } catch (_) {}
        });

        handle.addEventListener('pointermove', (event) => {
            if (!gesture || event.pointerId !== gesture.id) return;
            const delta = event.clientY - gesture.startY;
            if (Math.abs(delta) > 3) {
                gesture.moved = true;
                dragged = true;
                if (event.cancelable) event.preventDefault();
                const nextHeight = Math.max(
                    gesture.collapsed,
                    Math.min(gesture.maximum, gesture.startHeight - delta)
                );
                gesture.currentHeight = nextHeight;
                info.style.height = `${nextHeight}px`;
            }
        });

        const finishGesture = (event) => {
            if (!gesture || (event && event.pointerId !== gesture.id)) return;
            const current = gesture;
            gesture = null;
            info.classList.remove('is-dragging');

            if (current.moved) {
                const threshold = current.collapsed + (current.maximum - current.collapsed) * 0.34;
                const expand = current.currentHeight > threshold;
                setCaptionExpanded(info, expand);
                window.setTimeout(() => { dragged = false; }, 80);
            } else {
                window.setTimeout(() => { dragged = false; }, 0);
            }
        };

        handle.addEventListener('pointerup', finishGesture);
        handle.addEventListener('pointercancel', finishGesture);
        handle.addEventListener('click', (event) => {
            if (dragged) {
                event.preventDefault();
                event.stopPropagation();
                return;
            }
            setCaptionExpanded(info, !info.classList.contains('is-expanded'));
        });

        requestAnimationFrame(() => {
            if (!info.isConnected) return;
            setCaptionExpanded(info, false, { animate: false });
        });
    };

    const toggleFullscreenDescription = (layout, open) => {
        layout.classList.toggle('is-description-open', Boolean(open));
        const drawer = layout.querySelector('.post-detail-info');
        if (drawer) drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    };

    const exitLandscapeFullscreen = async (layout) => {
        if (document.fullscreenElement === layout && document.exitFullscreen) {
            try { await document.exitFullscreen(); } catch (_) {}
        } else {
            layout.classList.remove('pvm-fullscreen-fallback','is-landscape-fullscreen','is-description-open');
            document.body.classList.remove('pvm-lock-landscape');
        }
        try { screen.orientation?.unlock?.(); } catch (_) {}
    };

    const enterLandscapeFullscreen = async (layout) => {
        if (!layout) return;
        try {
            if (layout.requestFullscreen) {
                await layout.requestFullscreen({ navigationUI:'hide' });
            } else {
                layout.classList.add('pvm-fullscreen-fallback','is-landscape-fullscreen');
                document.body.classList.add('pvm-lock-landscape');
            }
            try { await screen.orientation?.lock?.('landscape'); } catch (_) {}
            layout.classList.add('is-landscape-fullscreen');
            layout.querySelector('.post-detail-info')?.setAttribute('aria-hidden','true');
        } catch (error) {
            layout.classList.add('pvm-fullscreen-fallback','is-landscape-fullscreen');
            document.body.classList.add('pvm-lock-landscape');
            layout.querySelector('.post-detail-info')?.setAttribute('aria-hidden','true');
            try { await screen.orientation?.lock?.('landscape'); } catch (_) {}
        }
    };

    const enhanceLayout = (layout) => {
        if (!layout) return;
        if (!isMobile() && !layout.classList.contains('is-landscape-fullscreen') && !layout.classList.contains('pvm-fullscreen-fallback')) {
            restoreMobileNodes(layout);
            layout.classList.remove('is-tiktok-mobile');
            return;
        }

        layout.classList.add('is-tiktok-mobile');

        let rail = layout.querySelector('.post-viewer-mobile-rail');
        if (!rail) {
            rail = document.createElement('div');
            rail.className = 'post-viewer-mobile-rail';
            rail.setAttribute('aria-label','Aksi postingan');
            layout.appendChild(rail);
        }

        // Discard controls belonging to the previous post after an AJAX media transition.
        rail.querySelectorAll('[data-pvm-moved="1"]').forEach((node) => {
            if (!node.__pvmMarker?.isConnected) node.remove();
        });

        const info = layout.querySelector(':scope > .post-detail-info');
        if (!info) return;

        initializeCaptionSheet(info);

        const actionWrap = info.querySelector(':scope > .post-detail-actions');
        const contextMenu = info.querySelector('.post-detail-creator > .post-context-menu');
        if (actionWrap) addMarkerAndMove(actionWrap, rail);
        if (contextMenu) addMarkerAndMove(contextMenu, rail);

        const kind = layout.dataset.mediaKind || '';
        const ratio = Math.max(.1, Number(layout.dataset.mediaRatio) || 1.5);
        const activeCard = layout.querySelector('.post-detail-media-card.is-active') || layout.querySelector('.post-detail-media-card');
        const video = activeCard?.querySelector('video');
        let fullscreenButton = rail.querySelector('[data-pvm-fullscreen]');
        if (kind === 'video' && video && ratio > 1) {
            if (!fullscreenButton) {
                fullscreenButton = document.createElement('button');
                fullscreenButton.type = 'button';
                fullscreenButton.className = 'post-viewer-landscape-fullscreen';
                fullscreenButton.dataset.pvmFullscreen = '1';
                fullscreenButton.setAttribute('aria-label','Putar video layar penuh');
                fullscreenButton.title = 'Layar penuh';
                fullscreenButton.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3H5a2 2 0 0 0-2 2v3m13-5h3a2 2 0 0 1 2 2v3M3 16v3a2 2 0 0 0 2 2h3m8 0h3a2 2 0 0 0 2-2v-3"/></svg>';
                rail.appendChild(fullscreenButton);
            }
        } else {
            fullscreenButton?.remove();
        }
    };

    const apply = () => {
        if (!modal.classList.contains('open')) return;
        content.querySelectorAll('[data-post-detail-layout]').forEach((layout) => enhanceLayout(layout));
    };

    window.creativoPostViewerMobileApply = apply;

    const observer = new MutationObserver(() => requestAnimationFrame(apply));
    observer.observe(content, { childList:true, subtree:true });
    const resizeObserver = new ResizeObserver(() => apply());
    resizeObserver.observe(modal);
    window.addEventListener('resize', apply, { passive:true });

    content.addEventListener('click', async (event) => {
        const layout = event.target.closest('[data-post-detail-layout]');
        if (!layout) return;

        if (event.target.closest('[data-pvm-fullscreen]')) {
            event.preventDefault();
            await enterLandscapeFullscreen(layout);

            if (!layout.querySelector('.post-viewer-fullscreen-controls')) {
                const controls = document.createElement('div');
                controls.className = 'post-viewer-fullscreen-controls';
                controls.innerHTML = `
                    <button type="button" data-pvm-fs-description aria-label="Buka deskripsi" title="Deskripsi">
                        <svg viewBox="0 0 24 24"><path d="M4 5h16M4 10h16M4 15h10M4 20h8"/></svg>
                    </button>
                    <button type="button" data-pvm-fs-exit aria-label="Keluar layar penuh" title="Keluar layar penuh">
                        <svg viewBox="0 0 24 24"><path d="m8 8-5-5m0 5V3h5m8 0h5v5m0-5-5 5M3 16v5h5m-5 0 5-5m8 5h5v-5m0 5-5-5"/></svg>
                    </button>`;
                layout.appendChild(controls);
            }
            return;
        }

        if (event.target.closest('[data-pvm-fs-description]')) {
            toggleFullscreenDescription(layout, !layout.classList.contains('is-description-open'));
            return;
        }
        if (event.target.closest('[data-pvm-fs-exit]')) {
            await exitLandscapeFullscreen(layout);
            return;
        }
        if (event.target.closest('.post-viewer-caption-handle')) {
            // The handle click is handled by its own listener.
        }
    });

    document.addEventListener('fullscreenchange', () => {
        const layout = content.querySelector('[data-post-detail-layout].is-landscape-fullscreen');
        if (!layout) return;
        if (document.fullscreenElement !== layout) {
            layout.classList.remove('is-landscape-fullscreen','is-description-open','pvm-fullscreen-fallback');
            document.body.classList.remove('pvm-lock-landscape');
            layout.querySelector('.post-detail-info')?.setAttribute('aria-hidden','false');
            try { screen.orientation?.unlock?.(); } catch (_) {}
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            const layout = content.querySelector('[data-post-detail-layout].pvm-fullscreen-fallback');
            if (layout) exitLandscapeFullscreen(layout);
        }
    });

    const styleBody = document.createElement('style');
    styleBody.textContent = 'body.pvm-lock-landscape{overflow:hidden!important}';
    document.head.appendChild(styleBody);

    apply();
})();

</script>
@endpush



@push('styles')
<style>
@media (orientation:landscape) and (max-height:600px), (pointer:coarse) and (max-height:600px){
    #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen,
    #postViewerModal .post-detail-layout.pvm-fullscreen-fallback{position:fixed!important;z-index:2147483000!important;inset:0!important;width:100vw!important;height:100dvh!important;min-height:100dvh!important;max-height:100dvh!important;display:block!important;background:#000!important}
    #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen .post-detail-media-viewport,
    #postViewerModal .post-detail-layout.pvm-fullscreen-fallback .post-detail-media-viewport{position:absolute;inset:0;width:100%;height:100%}
    #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen .post-detail-media-card,
    #postViewerModal .post-detail-layout.pvm-fullscreen-fallback .post-detail-media-card{position:absolute;inset:0;width:100%;height:100%}
    #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen .post-detail-info,
    #postViewerModal .post-detail-layout.pvm-fullscreen-fallback .post-detail-info{position:absolute;top:0;right:0;bottom:0;left:auto;display:block;width:min(380px,84vw);height:100%;max-height:none;transform:translateX(100%)}
    #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen.is-description-open .post-detail-info,
    #postViewerModal .post-detail-layout.pvm-fullscreen-fallback.is-description-open .post-detail-info{transform:translateX(0)}
    #postViewerModal .post-detail-layout.is-landscape-fullscreen:fullscreen .post-viewer-mobile-rail,
    #postViewerModal .post-detail-layout.pvm-fullscreen-fallback .post-viewer-mobile-rail{display:none}
    #postViewerModal .post-viewer-fullscreen-controls{position:absolute;z-index:30;top:50%;right:12px;display:flex;flex-direction:column;gap:10px;transform:translateY(-50%)}
}
</style>
@endpush

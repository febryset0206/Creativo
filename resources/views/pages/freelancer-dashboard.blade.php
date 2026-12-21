@extends('layouts.app')

@section('title', 'Dashboard Freelancer')
@section('page-title', 'Dashboard Freelancer')

@push('styles')
<style>
    /* Semua class dashboard memakai prefix fd- agar tidak bentrok dengan layout utama. */
  
    .fd-wrap{width:100%;max-width:1500px;margin:0 auto;}
    .fd-header{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;margin-bottom:22px;}
    .fd-header h1{margin:0;font-size:23px;font-weight:850;letter-spacing:-.5px;color:var(--text-primary)}
    .fd-header p{margin:7px 0 0;color:var(--text-secondary);font-size:12px;line-height:1.7}
    .fd-actions{display:flex;flex-wrap:wrap;gap:8px;justify-content:flex-end}
    .fd-action{min-height:41px;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:0 13px;border:1px solid var(--border);border-radius:11px;background:var(--bg-raised);color:var(--text-primary);font-size:11px;font-weight:750;white-space:nowrap;transition:.15s}
    .fd-action:hover{background:var(--bg-selected)}
    .fd-action.primary{background:var(--primary);border-color:var(--primary);color:white}
    .fd-action.primary:hover{background:var(--primary-hover)}
    .fd-action svg{width:16px;height:16px;flex-shrink:0}
    .fd-panel{background:var(--bg-surface);border:1px solid var(--border);border-radius:17px;padding:19px}
    .fd-panel h2{margin:0;color:var(--text-primary);font-size:15px;font-weight:800}
    .fd-muted{margin:6px 0 0;color:var(--text-secondary);font-size:11px;line-height:1.7}
    .fd-checklist{margin-bottom:20px}
    .fd-check-head{display:flex;justify-content:space-between;align-items:center;gap:12px}
    .fd-percent{font-size:20px;font-weight:850;color:#8f9aff;font-variant-numeric:tabular-nums}
    .fd-progress{height:8px;margin:14px 0 13px;overflow:hidden;border-radius:30px;background:var(--bg-raised)}
    .fd-progress span{height:100%;display:block;border-radius:inherit;background:#23a55a;transition:width .3s ease}
    .fd-check-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
    .fd-check-item{min-height:43px;display:flex;align-items:center;gap:9px;padding:9px 10px;border:1px solid transparent;border-radius:11px;background:var(--bg-raised);color:var(--text-primary);font-size:11px;text-align:left;line-height:1.5;transition:.15s}
    .fd-check-item:hover{background:var(--bg-selected)}
    .fd-check-item svg{width:16px;height:16px;flex-shrink:0}
    .fd-check-item.done span{text-decoration:line-through;color:var(--text-muted)}
    .fd-tabs{display:flex;gap:8px;overflow-x:auto;padding:2px 1px 10px;margin-bottom:9px;scrollbar-width:thin}
    .fd-tab{min-height:41px;display:inline-flex;align-items:center;padding:0 14px;border:1px solid var(--border);border-radius:30px;background:var(--bg-surface);color:var(--text-secondary);font-size:11px;font-weight:750;white-space:nowrap;transition:.15s}
    .fd-tab:hover{background:var(--bg-raised);color:var(--text-primary)}
    .fd-tab.active{background:var(--primary);border-color:var(--primary);color:white}
    .fd-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}
    .fd-field{min-width:0;margin-bottom:15px}
    .fd-field label,.fd-label{display:block;margin-bottom:7px;color:var(--text-secondary);font-size:11px;font-weight:750}
    .fd-input,.fd-select,.fd-textarea{width:100%;min-height:43px;padding:0 12px;border:1px solid var(--border);border-radius:10px;background:var(--bg-raised);color:var(--text-primary);font-size:12px;outline:none}
    .fd-input:focus,.fd-select:focus,.fd-textarea:focus{border-color:var(--primary);box-shadow:0 0 0 2px rgba(88,101,242,.13)}
    .fd-input::placeholder,.fd-textarea::placeholder{color:var(--text-muted)}
    .fd-textarea{min-height:105px;padding:11px 12px;resize:vertical;line-height:1.65}
    .fd-help{margin-top:6px;color:var(--text-muted);font-size:10px;line-height:1.6}
    .fd-section{padding-top:18px;margin-top:17px;border-top:1px solid var(--border)}
    .fd-section-title{margin:0 0 7px;font-size:13px;font-weight:800;color:var(--text-primary)}
    .fd-section-desc{margin:0 0 13px;color:var(--text-secondary);font-size:11px;line-height:1.7}
    .fd-submit-row{display:flex;justify-content:flex-end;gap:9px;margin-top:18px;padding-top:16px;border-top:1px solid var(--border)}
    .fd-button{min-height:42px;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:0 15px;border:1px solid var(--border);border-radius:10px;background:var(--bg-raised);color:var(--text-primary);font-size:11px;font-weight:750;cursor:pointer;transition:.15s}
    .fd-button:hover{background:var(--bg-selected)}
    .fd-button.primary{background:var(--primary);border-color:var(--primary);color:white}
    .fd-button.primary:hover{background:var(--primary-hover)}
    .fd-button.danger{color:#ff8588;border-color:rgba(242,63,66,.28);background:rgba(242,63,66,.09)}
    .fd-button:disabled{opacity:.55;cursor:not-allowed}
    .fd-alert{padding:12px 14px;margin-bottom:15px;border:1px solid rgba(35,165,90,.3);border-radius:11px;background:rgba(35,165,90,.09);color:#64cf91;font-size:11px;line-height:1.7}
    .fd-errors{padding:12px 14px;margin-bottom:15px;border:1px solid rgba(242,63,66,.3);border-radius:11px;background:rgba(242,63,66,.09);color:#ff8588;font-size:11px;line-height:1.8}
    .fd-inline{display:flex;align-items:center;gap:9px;flex-wrap:wrap}
    .fd-avatar-preview{width:68px;height:68px;display:grid;place-items:center;overflow:hidden;flex-shrink:0;border-radius:50%;background:linear-gradient(135deg,#5865f2,#a855f7);color:white;font-size:23px;font-weight:850}
    .fd-avatar-preview img{width:100%;height:100%;object-fit:cover}
    .fd-banner-preview{width:170px;height:65px;overflow:hidden;border-radius:10px;background:var(--bg-raised);border:1px solid var(--border)}
    .fd-banner-preview img{width:100%;height:100%;object-fit:cover}
    .fd-upload{min-height:36px;display:inline-flex;align-items:center;justify-content:center;padding:0 11px;border:1px solid var(--border);border-radius:9px;background:var(--bg-surface);color:var(--text-primary);font-size:10px;font-weight:750;cursor:pointer}
    .fd-upload:hover{background:var(--bg-selected)}
    .fd-check-label{display:flex;align-items:center;gap:9px;color:var(--text-secondary);font-size:11px;line-height:1.5;cursor:pointer}
    .fd-check-label input{width:16px;height:16px;flex-shrink:0;accent-color:var(--primary)}
    .fd-chip-list{display:flex;flex-wrap:wrap;gap:8px}
    .fd-chip{min-height:34px;display:inline-flex;align-items:center;gap:8px;padding:0 11px;border:1px solid var(--border);border-radius:30px;background:var(--bg-raised);color:var(--text-secondary);font-size:10px;font-weight:700}
    .fd-chip button{padding:0;border:0;background:none;color:var(--text-muted);font-size:17px;line-height:1;cursor:pointer}
    .fd-chip button:hover{color:#ff8588}
    .fd-tag-list{display:flex;flex-wrap:wrap;gap:8px}
    .fd-tag{min-height:35px;display:inline-flex;align-items:center;gap:7px;padding:0 11px;border:1px solid var(--border);border-radius:30px;background:var(--bg-raised);color:var(--text-secondary);font-size:10px;font-weight:650;cursor:pointer;transition:.15s}
    .fd-tag input{width:14px;height:14px;accent-color:var(--primary)}
    .fd-tag.do:has(input:checked){border-color:#23a55a;background:rgba(35,165,90,.14);color:var(--text-primary)}
    .fd-tag.wont:has(input:checked){border-color:#f23f42;background:rgba(242,63,66,.13);color:#ff8588}
    .fd-note{padding:12px 13px;border:1px solid var(--border);border-radius:11px;background:var(--bg-raised);color:var(--text-secondary);font-size:10px;line-height:1.7}
    .fd-pair-picker{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr) auto;gap:9px}
    .fd-grid-cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
    #fdPortfolioGrid.fd-portfolio-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));align-items:start;grid-auto-flow:row;gap:10px}
    .fd-work-card{position:relative;min-width:0;overflow:visible;border:0;border-radius:12px;background:transparent}
    .fd-work-image{position:relative;width:100%;height:auto;aspect-ratio:var(--fd-ratio,1.5);overflow:hidden;border-radius:12px;background:#202027;display:grid;place-items:center}
    .fd-work-image>img,.fd-work-image>video{position:absolute;inset:0;display:block;width:100%;height:100%;object-fit:cover}
    .fd-audio-cover,.fd-video-cover{position:absolute;inset:0;display:grid;place-items:center;overflow:hidden;background:linear-gradient(145deg,#30365f 0%,#20243f 52%,#10121e 100%);color:#f5f3ff}
    .fd-audio-cover span{display:grid;place-items:center;width:76px;height:76px;margin:0;border:1px solid #ffffff35;border-radius:50%;background:#ffffff12;font-size:42px;line-height:1;text-shadow:0 4px 18px #0008}
    .fd-video-cover span{display:grid;place-items:center;width:58px;height:58px;border:1px solid #ffffff35;border-radius:50%;background:#ffffff18;font-size:23px}
    .fd-work-caption{position:absolute;right:0;bottom:0;left:0;z-index:3;display:flex;align-items:flex-end;min-height:76px;max-height:76px;overflow:hidden;padding:28px 12px 11px;background:linear-gradient(180deg,transparent 0%,rgba(0,0,0,.22) 34%,rgba(0,0,0,.9) 100%);color:#fff;font-size:12px;font-weight:850;line-height:1.35;text-shadow:0 1px 4px #0009;overflow-wrap:anywhere;pointer-events:none}
    .fd-work-caption span{display:-webkit-box;overflow:hidden;-webkit-box-orient:vertical;-webkit-line-clamp:2}
    .fd-work-visibility{position:absolute;top:8px;left:8px;z-index:5;display:inline-flex;align-items:center;min-height:23px;padding:3px 8px;border:1px solid #ffffff30;border-radius:20px;background:#101116d9;color:#fff;font-size:9px;font-weight:800;backdrop-filter:blur(8px)}
    .fd-work-status{position:absolute;right:8px;bottom:8px;z-index:4;max-width:calc(100% - 16px);padding:4px 7px;border-radius:7px;background:#101116d9;color:#fff;font-size:9px;font-weight:700;backdrop-filter:blur(8px)}
    .fd-portfolio-card-menu{position:absolute;top:8px;right:8px;z-index:6}
    .fd-portfolio-card-menu summary{display:grid;place-items:center;width:32px;height:32px;border:1px solid #ffffff30;border-radius:50%;background:#101116d9;color:#fff;font-size:20px;line-height:1;cursor:pointer;list-style:none}
    .fd-portfolio-card-menu summary::-webkit-details-marker{display:none}
    .fd-portfolio-card-menu[open] summary{background:#252735}
    .fd-portfolio-card-menu-content{position:absolute;top:37px;right:0;display:grid;min-width:140px;gap:3px;padding:5px;border:1px solid var(--border);border-radius:11px;background:var(--bg-surface);box-shadow:0 12px 32px #0007}
    .fd-portfolio-card-menu-content button,.fd-portfolio-card-menu-content form button{width:100%;min-height:34px;padding:0 10px;border:0;border-radius:7px;background:transparent;color:var(--text-primary);font:inherit;font-size:11px;text-align:left;cursor:pointer}
    .fd-portfolio-card-menu-content button:hover{background:var(--bg-raised)}
    .fd-portfolio-card-menu-content .danger{color:#ff8588}
    .fd-visibility-badge{display:inline-flex;margin-top:7px;padding:4px 7px;border:1px solid var(--border);border-radius:20px;color:var(--text-muted);font-size:9px;font-weight:800}
    .fd-portfolio-modal{position:fixed;inset:0;z-index:25000;display:none;align-items:center;justify-content:center;padding:18px;background:rgba(5,6,11,.82);backdrop-filter:blur(10px);overscroll-behavior:contain}
    .fd-portfolio-modal.open{display:flex}
    .fd-portfolio-modal-card{width:min(700px,calc(100vw - 36px));max-height:calc(100dvh - 36px);overflow:visible;padding:22px;border:1px solid var(--border-strong);border-radius:19px;background:var(--bg-surface);box-shadow:0 28px 90px #000b;animation:fd-modal-enter .18s ease-out}
    @keyframes fd-modal-enter{from{opacity:0;transform:translateY(10px) scale(.985)}to{opacity:1;transform:translateY(0) scale(1)}}
    body.fd-modal-open{overflow:hidden}
    #fdCropModal{z-index:25010}
    #fdCropModal .fd-portfolio-modal-card{max-height:calc(100dvh - 36px);overflow-y:auto}
    @media(max-width:700px){.fd-portfolio-modal{padding:12px}.fd-portfolio-modal-card{width:min(620px,100%);max-height:calc(100dvh - 24px);overflow-y:auto;padding:17px}}
    /* Edit portfolio: modal tetap di dalam viewport, hanya isi form yang discroll. */
    #fdPortfolioEditModal .fd-portfolio-modal-card{display:flex;flex-direction:column;min-height:0;max-height:calc(100dvh - 36px);overflow:hidden}
    #fdPortfolioEditModal .fd-portfolio-modal-head{flex:0 0 auto}
    #fdPortfolioEditForm{display:block;flex:1 1 auto;min-height:0;max-height:calc(100dvh - 112px);width:100%;overflow-x:hidden;overflow-y:auto;overscroll-behavior:contain;scrollbar-gutter:stable;padding:0 7px 8px 0}
    #fdPortfolioEditForm>*{min-width:0;max-width:100%;box-sizing:border-box}
    #fdPortfolioEditForm .fd-field,#fdPortfolioEditForm .fd-form-grid{min-width:0}
    #fdPortfolioEditForm input,#fdPortfolioEditForm select,#fdPortfolioEditForm textarea{max-width:100%;box-sizing:border-box}
    @media(max-width:700px){
        #fdPortfolioEditModal .fd-portfolio-modal-card{max-height:calc(100dvh - 24px);padding:17px}
        #fdPortfolioEditForm{max-height:calc(100dvh - 102px);padding-right:4px}
    }
    .fd-portfolio-modal-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px}
    .fd-portfolio-modal-head h3{margin:0;font-size:16px}
    .fd-portfolio-modal-close{width:34px;height:34px;border:1px solid var(--border);border-radius:50%;background:var(--bg-raised);color:var(--text-primary);font-size:20px;cursor:pointer}
    .fd-crop-stage{display:grid;place-items:center;width:100%;max-height:58dvh;min-height:0;overflow:hidden;border:1px solid var(--border);border-radius:12px;background:#08090e}
    #fdCropCanvas{display:block;width:auto;height:auto;max-width:100%;max-height:58dvh;object-fit:contain;touch-action:none;cursor:grab;user-select:none}
    #fdCropCanvas:active{cursor:grabbing}
    .fd-crop-video-wrap{display:grid;gap:8px;margin:12px 0}
    .fd-crop-video-wrap[hidden]{display:none}
    #fdCropVideoPlayer{display:block;width:100%;max-height:230px;border-radius:10px;background:#000}
    #fdCropVideoSeek{width:100%;accent-color:var(--primary)}
    .fd-crop-video-row{display:flex;align-items:center;justify-content:space-between;gap:10px;color:var(--text-secondary);font-size:10px}
    .fd-crop-controls{display:grid;gap:12px;margin-top:14px}
    .fd-crop-controls input{width:100%;accent-color:var(--primary)}
    .fd-media-preview{display:grid;place-items:center;min-height:80px;padding:12px;border:1px dashed var(--border);border-radius:11px;background:var(--bg-raised)}
    .fd-media-preview[hidden]{display:none}
    .fd-media-preview img,.fd-media-preview video{display:block;max-width:100%;max-height:260px;border-radius:8px}
    .fd-media-preview audio{width:100%;max-width:500px}
    .fd-music-cover-maker{display:grid;gap:9px;margin-top:12px;padding:12px;border:1px solid var(--border);border-radius:11px;background:var(--bg-raised)}
    .fd-music-cover-maker[hidden]{display:none}
    .fd-music-cover-maker-title{margin:0;color:var(--text-primary);font-size:11px;font-weight:800}
    .fd-music-cover-preview{display:flex;align-items:center;gap:10px;margin-top:8px}
    .fd-music-cover-preview img{width:76px;height:76px;border-radius:9px;object-fit:cover;border:1px solid var(--border)}
    .fd-music-cover-preview[hidden]{display:none}

    /* =====================================
      UPLOAD PROGRESS ANIMATION
    ===================================== */

    @keyframes fd-progress-shimmer {
        from {
            background-position: 200% 0;
        }

        to {
            background-position: -200% 0;
        }
    }

    #fdUploadBar {
        position: relative;
        height: 100%;
        border-radius: 20px;
        background: var(--primary);
        transition: width .15s linear;
    }

    #fdUploadBar.fd-is-processing {
        width: 100% !important;

        background: linear-gradient(
            90deg,
            transparent 0%,
            var(--primary) 35%,
            #aeb5ff 50%,
            var(--primary) 65%,
            transparent 100%
        ) !important;

        background-size: 200% 100% !important;

        animation: fd-progress-shimmer 1.15s linear infinite !important;
    }
    .fd-sensitive-label{display:inline-flex;margin-top:7px;padding:4px 7px;border-radius:6px;background:rgba(240,178,50,.12);color:#F0B232;font-size:10px;font-weight:750}
    .fd-work-body{padding:12px}
    .fd-work-category{font-size:10px;font-weight:750;color:#9ca5ff}
    .fd-work-title{margin:5px 0 0;font-size:12px;font-weight:800;color:var(--text-primary);overflow-wrap:anywhere}
    .fd-work-description{margin:6px 0 0;color:var(--text-secondary);font-size:10px;line-height:1.6;overflow-wrap:anywhere}
    .fd-work-footer{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:10px}
    .fd-price{font-size:14px;font-weight:850;color:var(--text-primary);font-variant-numeric:tabular-nums}
    .fd-small-meta{font-size:10px;color:var(--text-muted)}
    .fd-addons{padding:13px;border:1px solid var(--border);border-radius:12px;background:var(--bg-raised)}
    .fd-addon-row{display:grid;grid-template-columns:minmax(0,1fr) 130px auto;gap:8px;margin-top:8px}
    .fd-addon-item{display:flex;justify-content:space-between;gap:10px;padding:8px 0;border-top:1px solid var(--border);font-size:10px;color:var(--text-secondary)}
    .fd-setting-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
    .fd-setting{min-height:52px;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px;border:1px solid var(--border);border-radius:11px;background:var(--bg-raised)}
    .fd-setting span{font-size:11px;line-height:1.5;color:var(--text-primary)}
    .fd-setting input{width:18px;height:18px;flex-shrink:0;accent-color:var(--primary)}
    .fd-status-box{padding:14px;border:1px solid var(--border);border-radius:12px;background:var(--bg-raised)}
    .fd-status-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 9px;border-radius:30px;background:rgba(35,165,90,.13);color:#54ca84;font-size:10px;font-weight:800}
    .fd-status-badge.closed{background:rgba(242,63,66,.12);color:#ff8588}
    .fd-empty{padding:30px 18px;border:1px dashed var(--border);border-radius:14px;text-align:center;color:var(--text-muted);font-size:11px;line-height:1.7}
    .fd-empty[hidden],.fd-grid-cards[hidden],#fdUploadProgress[hidden]{display:none!important}
    .fd-tab-content{animation:fd-enter .18s ease both}
    @keyframes fd-enter{from{opacity:0;transform:translateY(4px)}to{opacity:1;transform:translateY(0)}}
    @media(min-width:900px){#fdPortfolioGrid.fd-portfolio-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
    @media(min-width:1250px){#fdPortfolioGrid.fd-portfolio-grid{grid-template-columns:repeat(5,minmax(0,1fr))}}
    @media(max-width:1050px){.fd-check-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:760px){.fd-header{flex-direction:column}.fd-actions{justify-content:flex-start}.fd-check-grid{grid-template-columns:1fr}.fd-setting-grid{grid-template-columns:1fr}}
    @media(max-width:560px){.fd-panel{padding:15px}.fd-form-grid{grid-template-columns:1fr;gap:0}.fd-pair-picker{grid-template-columns:1fr 1fr}.fd-pair-picker .fd-button{grid-column:1/-1}.fd-addon-row{grid-template-columns:1fr 105px}.fd-addon-row button{grid-column:1/-1}#fdPortfolioGrid.fd-portfolio-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:7px}.fd-work-card{border-radius:10px}.fd-work-caption{min-height:58px;max-height:58px;padding:22px 7px 7px;font-size:10px}.fd-submit-row{justify-content:stretch}.fd-submit-row .fd-button{flex:1}}

    #fdUploadBar {
        position: relative;
        transform-origin: left;
    }

    #fdUploadBar {
        position: relative;
        transform-origin: left;
    }

    #fdUploadBar.is-processing {
        width: 35% !important;
        animation: fd-progress-indeterminate 1.5s ease-in-out infinite;
    }

    #fdUploadBar.fd-is-processing {
        width: 35% !important;
        animation: fd-progress-indeterminate 1.5s ease-in-out infinite;
    }

    /* Freelancer dashboard tabs: all six panels remain mounted on one page. */
    .fd-persistent-tabs{margin:0;gap:9px;overflow-x:auto;overscroll-behavior-x:contain;scrollbar-width:thin;padding:4px 2px 11px}
    .fd-persistent-tabs .fd-tab{appearance:none;-webkit-appearance:none;flex:0 0 auto;font:inherit;font-size:11px;cursor:pointer}
    .fd-persistent-tabs .fd-tab:focus-visible{outline:2px solid var(--primary);outline-offset:2px}
    .fd-tab-viewport{position:relative;width:100%;min-width:0;overflow:hidden;overflow:clip;overscroll-behavior-x:contain;overflow-anchor:none;margin-top:22px;padding:8px 0 0;box-sizing:border-box}
    .fd-tab-track{display:flex;align-items:stretch;gap:0;width:100%;min-width:0;transform:translate3d(0,0,0);transition:transform .42s cubic-bezier(.22,.68,0,1);will-change:transform;overflow-anchor:none}
    .fd-tab-panel{flex:0 0 100%;width:100%;min-width:0;max-width:100%;padding:0 8px;box-sizing:border-box;overflow:visible;overflow-anchor:none}
    .fd-tab-panel[aria-hidden="true"]{pointer-events:none;user-select:none}
    .fd-tab-panel>.fd-panel:first-child,.fd-tab-panel>.fd-tab-content:first-child{margin-top:0}
    .fd-tab-panel>.fd-tab-content{gap:16px!important;padding-top:12px}
    .fd-tab-panel .fd-panel{min-width:0}
    @media(max-width:700px){
        .fd-persistent-tabs{top:57px;gap:7px;padding:3px 1px 10px}
        .fd-persistent-tabs .fd-tab{min-height:39px;padding-inline:12px;font-size:10px}
        .fd-tab-viewport{margin-top:18px;padding-top:6px}
        .fd-tab-track{gap:0}
        .fd-tab-panel{flex-basis:100%;max-width:100%;padding-inline:6px}
    }
    @media(prefers-reduced-motion:reduce){.fd-tab-track{transition:none!important}}
</style>
@endpush

@section('content')
@php
    $user = $profile->user;
    $settings = $commissionSettings;
    $visibility = $visibilitySettings;

    $avatarUrl = $user->avatar_url
        ? (\Illuminate\Support\Str::startsWith($user->avatar_url, ['http://', 'https://'])
            ? $user->avatar_url
            : request()->getSchemeAndHttpHost().'/storage/'.ltrim($user->avatar_url, '/'))
        : null;

    $bannerUrl = $profile->banner_url
        ? (\Illuminate\Support\Str::startsWith($profile->banner_url, ['http://', 'https://'])
            ? $profile->banner_url
            : \Illuminate\Support\Facades\Storage::disk('public')->url($profile->banner_url))
        : null;

    $selectedDoIds = $profile->doTags->pluck('id')->map(fn($id) => (string)$id)->all();
    $selectedWontIds = $profile->wontDoTags->pluck('id')->map(fn($id) => (string)$id)->all();

    $activePairs = $profileCategories;

    // Jenis file portofolio mengikuti kategori Main yang dipilih.
    $portfolioUploadRules = [
        'foto' => [
            'kind' => 'image',
            'accept' => '.jpg,.jpeg,.png,.webp,.gif',
            'label' => 'Gambar Karya',
            'help' => 'JPG, PNG, WEBP, GIF · Maksimal 150 MB.',
        ],
        'gambar' => [
            'kind' => 'image',
            'accept' => '.jpg,.jpeg,.png,.webp,.gif',
            'label' => 'Gambar Karya',
            'help' => 'JPG, PNG, WEBP, GIF · Maksimal 150 MB.',
        ],
        'video' => [
            'kind' => 'video',
            'accept' => '.mp4,.mov,.webm,.m4v',
            'label' => 'Video Karya',
            'help' => 'MP4, MOV, WEBM, M4V · Maksimal 150 MB.',
        ],
        'animasi' => [
            'kind' => 'mixed',
            'accept' => '.gif,.webp,.mp4,.mov,.webm,.m4v',
            'label' => 'File Animasi',
            'help' => 'GIF, WEBP animasi, MP4, MOV, WEBM · Maksimal 150 MB.',
        ],
        'audio' => [
            'kind' => 'audio',
            'accept' => '.mp3,.wav,.ogg,.m4a,.aac,.flac',
            'label' => 'File Audio',
            'help' => 'MP3, WAV, OGG, M4A, AAC, FLAC · Maksimal 150 MB.',
        ],
        'musik' => [
            'kind' => 'audio',
            'accept' => '.mp3,.wav,.ogg,.m4a,.aac,.flac',
            'label' => 'File Musik',
            'help' => 'MP3, WAV, OGG, M4A, AAC, FLAC · Maksimal 150 MB.',
        ],
    ];

    $initialPortfolioRule = $activePairs->isNotEmpty()
        ? ($portfolioUploadRules[$activePairs[0]->main_category_slug] ?? $portfolioUploadRules['gambar'])
        : $portfolioUploadRules['gambar'];

    $workStatusLabels = [
        'free' => 'Tidak Mengerjakan',
        'sedang_mengerjakan' => 'Sedang Mengerjakan',
        'antrian_penuh' => 'Antrian Penuh',
        'hiatus' => 'Hiatus',
    ];
@endphp

<div class="fd-wrap">

    {{-- HEADER --}}
    <div class="fd-header">
        <div>
            <h1>Dashboard Freelancer</h1>
            <p>Kelola profil, kategori Main–Sub, portofolio, harga, status, dan privasi.</p>
            <p class="fd-muted" id="fdDraftStatus" hidden></p>
            <p class="fd-muted">
                Status profil:
                @if($profile->is_published)
                    <span style="color:#23a55a;font-weight:800">Dipublikasikan</span>
                @else
                    <span style="color:#F0B232;font-weight:800">Draf pribadi</span>
                @endif
                · Handle: <strong>@ {{ $user->handle }}</strong>
            </p>
        </div>

        <div class="fd-actions">
            <a
                href="{{ route('freelancer.profile.preview') }}"
                class="fd-action"
            >
                Preview Profil
            </a>
            <a href="{{ route('freelancer.commissions') }}" class="fd-action primary">
                @include('partials.icon', ['name' => 'clipboard', 'size' => 16])
                Komisi Masuk
            </a>
            <a href="{{ route('freelancer.earnings') }}" class="fd-action">
                @include('partials.icon', ['name' => 'wallet', 'size' => 16])
                Pendapatan & Rekening
            </a>
        </div>
    </div>

    @if(session('status'))
        <div class="fd-alert" role="status">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="fd-errors" role="alert">
            <strong>Periksa kembali data berikut:</strong>
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- CHECKLIST --}}
    <section class="fd-panel fd-checklist">
        <div class="fd-check-head">
            <div>
                <h2>Kelengkapan Profil Kreator ({{ $completedCount }}/{{ count($checklist) }})</h2>
                <p class="fd-muted">Selesaikan checklist agar profil siap dipublikasikan dan ditemukan klien.</p>
            </div>
            <div class="fd-percent">{{ $checklistPercent }}%</div>
        </div>

        <div class="fd-progress">
            <span style="width:{{ $checklistPercent }}%"></span>
        </div>

        <div class="fd-check-grid">
            @foreach($checklist as $item)
                <a
                    href="{{ route('freelancer.dashboard', ['tab' => $item['tab']]) }}"
                    class="fd-check-item {{ $item['done'] ? 'done' : '' }}" data-fd-tab-shortcut="{{ $item['tab'] }}"
                >
                    @if($item['done'])
                        <span style="color:#23a55a;font-size:15px">✓</span>
                    @else
                        <span style="color:var(--text-muted);font-size:15px">○</span>
                    @endif
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- TABS --}}
    @php
        $tabs = [
            'profile' => '1. Profil Dasar',
            'categories' => '2. Kategori & Tag',
            'portfolio' => '3. Portofolio (' . $profile->portfolio->count() . ')',
            'pricing' => '4. Pricing (' . $profile->pricing->count() . ')',
            'commission' => '5. Komisi & Status',
            'visibility' => '6. Privasi & Tampilan',
        ];
    @endphp

    <nav class="fd-tabs creativo-sticky-tabs fd-persistent-tabs" data-fd-tab-nav role="tablist" aria-label="Pengaturan Freelancer">
        @foreach($tabs as $tabId => $tabLabel)
            <button
                type="button"
                class="fd-tab {{ $activeTab === $tabId ? 'active' : '' }}"
                data-fd-tab="{{ $tabId }}"
                role="tab"
                aria-controls="fd-panel-{{ $tabId }}"
                aria-selected="{{ $activeTab === $tabId ? 'true' : 'false' }}"
                tabindex="{{ $activeTab === $tabId ? '0' : '-1' }}"
            >
                {{ $tabLabel }}
            </button>
        @endforeach
    </nav>
    <div class="fd-tab-viewport" data-fd-tab-viewport>
        <div class="fd-tab-track" data-fd-tab-track>

    {{-- =========================================
         TAB 1: PROFIL DASAR
    ========================================== --}}
    <section class="fd-tab-panel" id="fd-panel-profile" data-fd-tab-panel="profile" role="tabpanel" aria-hidden="{{ $activeTab === 'profile' ? 'false' : 'true' }}" @if($activeTab !== 'profile') inert @endif>
        <section class="fd-panel fd-tab-content">
            <div style="margin-bottom:18px">
                <h2>Profil Dasar</h2>
                <p class="fd-muted">Informasi utama yang akan dikenali oleh calon klien.</p>
            </div>

            <form method="POST" action="{{ route('freelancer.dashboard.profile.update') }}" enctype="multipart/form-data" id="fdProfileForm">
                @csrf
                @method('PUT')

                <div class="fd-form-grid">
                    <div class="fd-field">
                        <label for="fdName">Nama Tampilan</label>
                        <input class="fd-input" id="fdName" name="name" type="text" minlength="2" maxlength="80" required value="{{ old('name', $user->name) }}">
                    </div>

                    <div class="fd-field">
                        <label for="fdHandle">Handle (@username)</label>
                        <input class="fd-input" id="fdHandle" name="handle" type="text" minlength="3" maxlength="40" pattern="[A-Za-z0-9_]+" required value="{{ old('handle', $user->handle) }}">
                        <p class="fd-help">Gunakan huruf, angka, atau underscore.</p>
                    </div>
                </div>

                <div class="fd-field">
                    <label for="fdBio">Bio Singkat</label>
                    <textarea class="fd-textarea" id="fdBio" name="bio" maxlength="3000" rows="4" placeholder="Ceritakan spesialisasi kreatifmu, gaya karya, dan jam aktif...">{{ old('bio', $profile->bio) }}</textarea>
                    <p class="fd-help">Bio minimal 10 karakter disarankan agar checklist profil dasar terpenuhi.</p>
                </div>

                <div class="fd-form-grid">
                    <div class="fd-field">
                        <label>Foto Profil</label>
                        <div class="fd-inline" style="padding:12px;background:var(--bg-raised);border:1px solid var(--border);border-radius:12px">
                            <div class="fd-avatar-preview" id="fdAvatarPreview">
                                @if($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="Avatar {{ $user->name }}">
                                @else
                                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                @endif
                            </div>
                            <div>
                                <label class="fd-upload" for="fdAvatar">Ganti Avatar</label>
                                <input class="fd-input" style="display:none" id="fdAvatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp">
                                <p class="fd-help">JPG, PNG, WEBP · Maks. 5 MB.</p>
                            </div>
                        </div>
                    </div>

                    <div class="fd-field">
                        <label>Banner Profil</label>
                        <div class="fd-inline" style="padding:12px;background:var(--bg-raised);border:1px solid var(--border);border-radius:12px;min-height:94px">
                            <div class="fd-banner-preview" id="fdBannerPreview">
                                @if($bannerUrl)
                                    <img src="{{ $bannerUrl }}" alt="Banner profil">
                                @else
                                    <div style="height:100%;display:grid;place-items:center;color:var(--text-muted);font-size:10px">Belum ada banner</div>
                                @endif
                            </div>
                            <div>
                                <label class="fd-upload" for="fdBanner">Ganti Banner</label>
                                <input class="fd-input" style="display:none" id="fdBanner" name="banner" type="file" accept="image/jpeg,image/png,image/webp">
                                <p class="fd-help">JPG, PNG, WEBP · Maks. 8 MB.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="fd-section">
                    <label class="fd-check-label">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $profile->is_published))>
                        <span>
                            <strong style="display:block;color:var(--text-primary)">Publikasikan Profil ke Beranda & Jelajah</strong>
                            <span class="fd-help">Jika dimatikan, profil tersimpan sebagai draf pribadi.</span>
                        </span>
                    </label>
                </div>

                <div class="fd-submit-row">
                    <button type="submit" class="fd-button primary">Simpan Profil Dasar</button>
                </div>
            </form>
        </section>
    </section>

    {{-- =========================================
         TAB 2: KATEGORI & TAG
    ========================================== --}}
    <section class="fd-tab-panel" id="fd-panel-categories" data-fd-tab-panel="categories" role="tabpanel" aria-hidden="{{ $activeTab === 'categories' ? 'false' : 'true' }}" @if($activeTab !== 'categories') inert @endif>
        <section class="fd-panel fd-tab-content">
            <div>
                <h2>Pasangan Kategori Main – Sub Aktif</h2>
                <p class="fd-muted">Portofolio dan Paket Pricing akan dikelompokkan berdasarkan pasangan kategori yang kamu aktifkan.</p>
            </div>

            <form method="POST" action="{{ route('freelancer.dashboard.categories.update') }}" id="fdCategoriesForm">
                @csrf
                @method('PUT')

                <div class="fd-section" style="margin-top:14px;padding-top:14px">
                    <div class="fd-pair-picker">
                        <select class="fd-select" id="fdMainPicker" aria-label="Pilih kategori Main">
                            @foreach($mainCategories as $main)
                                <option value="{{ $main->id }}">{{ $main->name }}</option>
                            @endforeach
                        </select>

                        <select class="fd-select" id="fdSubPicker" aria-label="Pilih kategori Sub">
                            @foreach($mainCategories as $main)
                                @foreach($main->subCategories as $sub)
                                    <option value="{{ $sub->id }}" data-main-id="{{ $main->id }}">{{ $sub->name }}</option>
                                @endforeach
                            @endforeach
                        </select>

                        <button type="button" class="fd-button" id="fdAddPair">+ Tambah Pasangan</button>
                    </div>

                    <div style="margin-top:17px">
                        <p class="fd-label">Pasangan kategori aktif</p>
                        <div class="fd-chip-list" id="fdPairList">
                            @foreach($activePairs as $index => $pair)
                                <span class="fd-chip" data-main-id="{{ $pair->main_category_id }}" data-sub-id="{{ $pair->sub_category_id }}">
                                    <input type="hidden" name="categories[{{ $index }}][mainCategoryId]" value="{{ $pair->main_category_id }}">
                                    <input type="hidden" name="categories[{{ $index }}][subCategoryId]" value="{{ $pair->sub_category_id }}">
                                    {{ $pair->main_category_name }} – {{ $pair->sub_category_name }}
                                    <button type="button" class="fd-remove-pair" aria-label="Hapus pasangan">×</button>
                                </span>
                            @endforeach
                        </div>
                        <p class="fd-muted" id="fdPairEmpty" @if($activePairs->isNotEmpty()) hidden @endif>Belum ada pasangan. Pilih minimal satu Main–Sub.</p>
                    </div>
                </div>

                <div class="fd-section">
                    <h2>Tag Do & Won't Do (Anti-Tabrakan)</h2>
                    <p class="fd-muted">Pilih hal yang bersedia dikerjakan dan hal yang tidak kamu terima.</p>

                    <div class="fd-inline" style="margin-top:14px">
                        <input class="fd-input" style="flex:1;min-width:170px" id="fdNewTagName" type="text" maxlength="40" minlength="2" placeholder="Tambah tag kustom...">
                        <select class="fd-select" style="width:auto;min-width:155px" id="fdNewTagType">
                            <option value="do">Do (Mau Dikerjakan)</option>
                            <option value="wont_do">Won't Do (Tidak Dikerjakan)</option>
                        </select>
                        <button type="button" class="fd-button" id="fdCreateTag">+ Buat Tag</button>
                    </div>
                    <p id="fdTagFeedback" class="fd-help" aria-live="polite"></p>

                    <div style="margin-top:19px">
                        <p class="fd-label" style="color:#23a55a">Tag Do — hal yang bersedia kamu kerjakan</p>
                        <div class="fd-tag-list">
                            @foreach($tags->where('type', 'do') as $tag)
                                <label class="fd-tag do">
                                    <input type="checkbox" name="doTagIds[]" value="{{ $tag->id }}" data-tag-name="{{ mb_strtolower($tag->name) }}" @checked(in_array((string)$tag->id, $selectedDoIds, true))>
                                    {{ $tag->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div style="margin-top:19px">
                        <p class="fd-label" style="color:#ff8588">Tag Won't Do — hal yang tidak akan dikerjakan</p>
                        <div class="fd-tag-list">
                            @foreach($tags->where('type', 'wont_do') as $tag)
                                <label class="fd-tag wont">
                                    <input type="checkbox" name="wontDoTagIds[]" value="{{ $tag->id }}" data-tag-name="{{ mb_strtolower($tag->name) }}" @checked(in_array((string)$tag->id, $selectedWontIds, true))>
                                    {{ $tag->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="fd-submit-row">
                        <button type="submit" class="fd-button primary">Simpan Kategori & Tag</button>
                    </div>
                </div>
            </form>
        </section>
    </section>

    {{-- =========================================
         TAB 3: PORTOFOLIO
    ========================================== --}}
    <section class="fd-tab-panel" id="fd-panel-portfolio" data-fd-tab-panel="portfolio" role="tabpanel" aria-hidden="{{ $activeTab === 'portfolio' ? 'false' : 'true' }}" @if($activeTab !== 'portfolio') inert @endif>
        <div class="fd-tab-content" style="display:grid;gap:17px">
            <section class="fd-panel">
                <h2>Tambah Karya Portofolio</h2>
                <p class="fd-muted">Unggah karya dan kelompokkan berdasarkan pasangan Main–Sub yang aktif.</p>

                @if($activePairs->isEmpty())
                    <div class="fd-note" style="margin-top:16px">Kamu harus mengaktifkan minimal satu pasangan Main–Sub di tab <strong>Kategori & Tag</strong> terlebih dahulu.</div>
                    <div style="margin-top:13px"><a class="fd-button primary" href="{{ route('freelancer.dashboard', ['tab'=>'categories']) }}">Atur Kategori & Tag</a></div>
                @else
                    <form
                        method="POST"
                        action="{{ route('freelancer.dashboard.portfolio.store') }}"
                        enctype="multipart/form-data"
                        id="fdPortfolioUploadForm"
                        style="margin-top:18px"
                    >
                        @csrf
                        <input type="hidden" name="aspect_ratio" id="fdPortfolioAspectRatio" value="1">
                        <div class="fd-form-grid">
                            <div class="fd-field">
                                <label for="fdPortfolioPair">Pasangan Main – Sub</label>
                                <select class="fd-select fd-pair-select" id="fdPortfolioPair" required>
                                    @foreach($activePairs as $pair)
                                        <option
                                            value="{{ $pair->main_category_id }}:{{ $pair->sub_category_id }}"
                                            data-main-slug="{{ $pair->main_category_slug }}"
                                        >{{ $pair->main_category_name }} – {{ $pair->sub_category_name }}</option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="main_category_id" id="fdPortfolioMain" value="{{ $activePairs[0]->main_category_id }}">
                                <input type="hidden" name="sub_category_id" id="fdPortfolioSub" value="{{ $activePairs[0]->sub_category_id }}">
                            </div>
                            <div class="fd-field">
                                <label for="fdPortfolioTitle">Judul Karya</label>
                                <input class="fd-input" id="fdPortfolioTitle" name="title" type="text" maxlength="120" required placeholder="Contoh: Potret Karakter Neon">
                            </div>
                        </div>

                        <div class="fd-field">
                            <label for="fdPortfolioDescription">Deskripsi Singkat</label>
                            <textarea class="fd-textarea" id="fdPortfolioDescription" name="description" maxlength="3000" rows="3" placeholder="Keterangan teknik, software, atau konsep karya..."></textarea>
                        </div>

                        <div class="fd-field">
                            <label for="fdPortfolioMedia" id="fdPortfolioMediaLabel">
                                {{ $initialPortfolioRule['label'] }}
                            </label>

                            <input
                                class="fd-input"
                                id="fdPortfolioMedia"
                                name="media"
                                type="file"
                                accept="{{ $initialPortfolioRule['accept'] }}"
                                data-media-kind="{{ $initialPortfolioRule['kind'] }}"
                                required
                            >

                            <p class="fd-help" id="fdPortfolioMediaHelp">
                                {{ $initialPortfolioRule['help'] }}
                            </p>

                            <div class="fd-field" id="fdThumbnailField" hidden style="margin-top:12px">
                                <label for="fdPortfolioThumbnail" id="fdPortfolioThumbnailLabel">Upload thumbnail sendiri (opsional)</label>
                                <input class="fd-input" id="fdPortfolioThumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp">
                                <p class="fd-help" id="fdPortfolioThumbnailHelp">Untuk musik, thumbnail berbentuk persegi 1:1. Upload langsung tanpa menu crop.</p>
                                <div class="fd-music-cover-maker" id="fdMusicCoverMaker" hidden>
                                    <p class="fd-music-cover-maker-title">Atau buat cover musik sederhana</p>
                                    <div class="fd-field" style="margin:0">
                                        <label for="fdMusicCoverStyle">Gambar utama</label>
                                        <select class="fd-select" id="fdMusicCoverStyle">
                                            <option value="avatar">Foto profil</option>
                                            <option value="music">Logo musik ♫</option>
                                        </select>
                                    </div>
                                    <div class="fd-field" style="margin:0">
                                        <label for="fdMusicCoverText">Tulisan di bawah gambar</label>
                                        <input class="fd-input" id="fdMusicCoverText" maxlength="60" placeholder="Judul karya musik">
                                    </div>
                                    <button type="button" class="fd-button" id="fdCreateMusicCover">Buat Thumbnail</button>
                                </div>
                                <div class="fd-music-cover-preview" id="fdMusicCoverPreview" hidden>
                                    <img id="fdMusicCoverPreviewImage" alt="Pratinjau thumbnail musik">
                                    <span class="fd-help">Thumbnail siap diunggah.</span>
                                </div>
                            </div>

                            <p
                                class="fd-help"
                                style="color:#e5b85c;margin-top:5px"
                                id="fdCompressionHint"
                            >
                                File di atas 50 MB akan dikompres otomatis.
                            </p>

                            <div
                                class="fd-media-preview"
                                id="fdPortfolioMediaPreview"
                                hidden
                                style="margin-top:10px"
                            ></div>
                        </div>

                        <div
                            id="fdUploadProgress"
                            hidden
                            style="margin-top:15px;padding:14px;background:var(--bg-raised);border:1px solid var(--border);border-radius:12px"
                        >
                            <div style="display:flex;justify-content:space-between;gap:10px;margin-bottom:9px">
                                <strong id="fdUploadStatus" style="font-size:11px">Menyiapkan upload...</strong>
                                <span id="fdUploadPercent" style="color:var(--text-secondary);font-size:11px;font-variant-numeric:tabular-nums">0%</span>
                            </div>

                            <div style="height:8px;overflow:hidden;background:var(--bg-surface);border-radius:20px">
                                <div
                                    id="fdUploadBar"
                                    style="width:0%;height:100%;background:var(--primary);border-radius:20px;transition:width .15s linear"
                                ></div>
                            </div>

                            <p id="fdUploadDetail" style="margin:8px 0 0;color:var(--text-muted);font-size:10px">
                                Jangan tutup halaman sampai upload selesai.
                            </p>
                        </div>

                        <div
                            id="fdUploadFeedback"
                            aria-live="polite"
                            style="display:none;margin-top:12px;padding:11px;border-radius:10px;font-size:11px;line-height:1.7"
                        ></div>

                        <div class="fd-field">
                            <label for="fdPortfolioVisibility">Status publikasi</label>
                            <select class="fd-select" id="fdPortfolioVisibility" name="visibility" required>
                                <option value="public" selected>Publik — tampil di profil dan Jelajah</option>
                                <option value="unlisted">Tidak publik — hanya dapat dibuka melalui link langsung</option>
                                <option value="private">Pribadi — hanya kamu yang dapat melihat</option>
                            </select>
                        </div>

                        <label class="fd-check-label">
                            <input type="checkbox" name="is_sensitive" value="1">
                            Tandai sebagai Konten Sensitif (pratinjau publik akan diburamkan).
                        </label>

                        <div class="fd-submit-row">
                            <button type="submit" class="fd-button primary">Simpan Karya ke Portofolio</button>
                        </div>
                    </form>
                @endif
            </section>

            <section>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px">
                    <h2 style="font-size:15px;font-weight:800;margin:0">Karya Portofolio (<span id="fdPortfolioCount">{{ $profile->portfolio->count() }}</span>)</h2>
                </div>

                <div
                    class="fd-empty"
                    id="fdPortfolioEmpty"
                    @if($profile->portfolio->isNotEmpty()) hidden @endif
                >
                    Belum ada karya portofolio. Karya yang kamu unggah akan muncul di sini.
                </div>

                <div
                    class="fd-grid-cards fd-portfolio-grid"
                    id="fdPortfolioGrid"
                    @if($profile->portfolio->isEmpty()) hidden @endif
                >
                    @foreach($profile->portfolio as $item)
                        <article
                            class="fd-work-card"
                            data-portfolio-id="{{ $item->id }}"
                            data-title="{{ $item->title }}"
                            data-description="{{ $item->description }}"
                            data-main-category-id="{{ $item->main_category_id }}"
                            data-sub-category-id="{{ $item->sub_category_id }}"
                            data-visibility="{{ $item->visibility ?? 'public' }}"
                            data-aspect-ratio="{{ $item->media_aspect_ratio ?? 1 }}"
                            data-sensitive="{{ $item->is_sensitive ? '1' : '0' }}"
                            data-media-type="{{ $item->media_type }}"
                            data-main-slug="{{ $item->mainCategory?->slug }}"
                            data-update-url="{{ route('freelancer.dashboard.portfolio.update', $item->id) }}"
                        >
                                <details class="fd-portfolio-card-menu">
                                    <summary aria-label="Kelola karya">⋮</summary>
                                    <div class="fd-portfolio-card-menu-content">
                                        <button type="button" data-edit-portfolio>Edit</button>
                                        <form method="POST" action="{{ route('freelancer.dashboard.portfolio.destroy', $item->id) }}" onsubmit="return confirm('Hapus karya ini dari portofolio?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="danger">Hapus</button>
                                        </form>
                                    </div>
                                </details>
                                @php
                                    $portfolioMediaUrl = null;
                                    $portfolioThumbnailUrl = null;
                                    $mediaPath = $item->media_path;
                                    $thumbnailPath = $item->thumbnail_path ?: ($item->media_type === 'image' ? $item->media_path : null);
                                    $mediaDisk = \Illuminate\Support\Facades\Storage::disk('public');
                                    if (is_string($mediaPath) && trim($mediaPath) !== '' && $mediaDisk->exists($mediaPath)) {
                                        $portfolioMediaUrl = request()->getSchemeAndHttpHost().'/storage/'.ltrim($mediaPath, '/');
                                    }
                                    if (is_string($thumbnailPath) && trim($thumbnailPath) !== '' && $mediaDisk->exists($thumbnailPath)) {
                                        $portfolioThumbnailUrl = request()->getSchemeAndHttpHost().'/storage/'.ltrim($thumbnailPath, '/');
                                    }
                                    $portfolioRatio = $item->media_type === 'audio'
                                        ? 1
                                        : max(0.1, (float) ($item->media_aspect_ratio ?: 1.5));
                                    $portfolioVisibilityLabel = match($item->visibility ?? 'public') {
                                        'private' => 'Pribadi',
                                        'unlisted' => 'Tidak publik',
                                        default => 'Publik',
                                    };
                                @endphp
                                <div class="fd-work-image" style="--fd-ratio:{{ $portfolioRatio }}">
                                    @if($portfolioThumbnailUrl)
                                        <img src="{{ $portfolioThumbnailUrl }}" alt="{{ $item->title }}" loading="lazy">
                                    @elseif($item->media_type === 'audio')
                                        <div class="fd-audio-cover"><span aria-hidden="true">♫</span></div>
                                    @elseif($item->media_type === 'video')
                                        <div class="fd-video-cover"><span aria-hidden="true">▶</span></div>
                                    @elseif($portfolioMediaUrl)
                                        <img src="{{ $portfolioMediaUrl }}" alt="{{ $item->title }}" loading="lazy">
                                    @else
                                        <div class="fd-video-cover"><span aria-hidden="true">♪</span></div>
                                    @endif
                                    <div class="fd-work-caption"><span>{{ $item->title }}</span></div>
                                </div>
                                <span class="fd-work-visibility">{{ $portfolioVisibilityLabel }}</span>
                            </article>
                    @endforeach
                </div>
            </section>

            <div class="fd-portfolio-modal" id="fdPortfolioEditModal" aria-hidden="true">
                <div class="fd-portfolio-modal-card" role="dialog" aria-modal="true" aria-labelledby="fdPortfolioEditTitle">
                    <div class="fd-portfolio-modal-head">
                        <h3 id="fdPortfolioEditTitle">Edit Karya Portofolio</h3>
                        <button type="button" class="fd-portfolio-modal-close" data-close-portfolio-edit aria-label="Tutup">×</button>
                    </div>
                    <form id="fdPortfolioEditForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="aspect_ratio" id="fdPortfolioEditAspectRatio" value="1">
                        <input type="hidden" name="main_category_id" id="fdPortfolioEditMainCategory">
                        <input type="hidden" name="sub_category_id" id="fdPortfolioEditSubCategory">
                        <p class="fd-help" style="margin:0 0 14px">
                            Media utama tidak dapat diganti dari menu Edit. Untuk menggunakan media lain, turunkan karya ini lalu unggah sebagai karya baru.
                        </p>
                        <div class="fd-field">
                            <label for="fdPortfolioEditPair">Pasangan Main – Sub</label>
                            <select class="fd-select" id="fdPortfolioEditPair" name="category_pair" required>
                                @foreach($activePairs as $pair)
                                    <option value="{{ $pair->main_category_id }}:{{ $pair->sub_category_id }}" data-main-slug="{{ $pair->main_category_slug }}">{{ $pair->main_category_name }} – {{ $pair->sub_category_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="fd-field">
                            <label for="fdPortfolioEditTitleInput">Judul</label>
                            <input class="fd-input" id="fdPortfolioEditTitleInput" name="title" maxlength="120" required>
                        </div>
                        <div class="fd-field">
                            <label for="fdPortfolioEditDescription">Deskripsi</label>
                            <textarea class="fd-textarea" id="fdPortfolioEditDescription" name="description" rows="3" maxlength="3000"></textarea>
                        </div>
                        <div class="fd-form-grid" style="grid-template-columns:minmax(0,1fr)">
                            <div class="fd-field">
                                <label for="fdPortfolioEditVisibility">Status publikasi</label>
                                <select class="fd-select" id="fdPortfolioEditVisibility" name="visibility" required>
                                    <option value="private">Pribadi</option>
                                    <option value="unlisted">Tidak publik</option>
                                    <option value="public">Publik</option>
                                </select>
                            </div>
                        </div>
                        <div class="fd-field" id="fdPortfolioEditThumbnailField" hidden>
                            <label for="fdPortfolioEditThumbnail" id="fdPortfolioEditThumbnailLabel">Upload thumbnail (opsional)</label>
                            <input class="fd-input" id="fdPortfolioEditThumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp">
                            <p class="fd-help" id="fdPortfolioEditThumbnailHelp">Thumbnail akan dipotong mengikuti rasio media utama.</p>
                            <div class="fd-music-cover-maker" id="fdEditMusicCoverMaker" hidden>
                                <p class="fd-music-cover-maker-title">Atau buat cover musik sederhana</p>
                                <div class="fd-field" style="margin:0">
                                    <label for="fdEditMusicCoverStyle">Gambar utama</label>
                                    <select class="fd-select" id="fdEditMusicCoverStyle">
                                        <option value="avatar">Foto profil</option>
                                        <option value="music">Logo musik ♫</option>
                                    </select>
                                </div>
                                <div class="fd-field" style="margin:0">
                                    <label for="fdEditMusicCoverText">Tulisan di bawah gambar</label>
                                    <input class="fd-input" id="fdEditMusicCoverText" maxlength="60" placeholder="Judul karya musik">
                                </div>
                                <button type="button" class="fd-button" id="fdCreateEditMusicCover">Buat Thumbnail</button>
                                <div class="fd-music-cover-preview" id="fdEditMusicCoverPreview" hidden>
                                    <img id="fdEditMusicCoverPreviewImage" alt="Pratinjau thumbnail musik">
                                    <span class="fd-help">Thumbnail siap disimpan.</span>
                                </div>
                            </div>
                        </div>
                        <label class="fd-check-label">
                            <input type="checkbox" name="is_sensitive" id="fdPortfolioEditSensitive" value="1">
                            Konten sensitif
                        </label>
                        <div class="fd-submit-row" style="margin-top:16px">
                            <button type="submit" class="fd-button primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="fd-portfolio-modal" id="fdCropModal" aria-hidden="true">
                <div class="fd-portfolio-modal-card" role="dialog" aria-modal="true" aria-labelledby="fdCropTitle">
                    <div class="fd-portfolio-modal-head">
                        <h3 id="fdCropTitle">Atur Crop Thumbnail</h3>
                        <button type="button" class="fd-portfolio-modal-close" data-crop-cancel aria-label="Batal">×</button>
                    </div>
                    <p class="fd-muted" id="fdCropRatioLabel">Pilih frame video dan atur crop thumbnail.</p>
                    <div class="fd-crop-video-wrap" id="fdCropVideoWrap" hidden>
                        <video id="fdCropVideoPlayer" controls playsinline preload="metadata"></video>
                        <div class="fd-crop-video-row">
                            <label for="fdCropVideoSeek">Pilih detik untuk thumbnail</label>
                            <span id="fdCropVideoTime">00:00 / 00:00</span>
                        </div>
                        <input id="fdCropVideoSeek" type="range" min="0" max="0" step="0.05" value="0">
                        <button type="button" class="fd-button" id="fdCropDifferentThumbnail">Upload Different Thumbnail</button>
                        <input type="file" id="fdCropDifferentThumbnailInput" accept=".jpg,.jpeg,.png,.webp" hidden>
                    </div>
                    <div class="fd-crop-stage"><canvas id="fdCropCanvas" width="900" height="600"></canvas></div>
                    <div class="fd-crop-controls">
                        <label class="fd-help" for="fdCropZoom">Zoom crop</label>
                        <input id="fdCropZoom" type="range" min="1" max="3" step="0.01" value="1">
                        <div class="fd-submit-row">
                            <button type="button" class="fd-button" data-crop-cancel>Batal</button>
                            <button type="button" class="fd-button primary" id="fdCropConfirm">Gunakan Crop</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================
         TAB 4: PRICING
    ========================================== --}}
    <section class="fd-tab-panel" id="fd-panel-pricing" data-fd-tab-panel="pricing" role="tabpanel" aria-hidden="{{ $activeTab === 'pricing' ? 'false' : 'true' }}" @if($activeTab !== 'pricing') inert @endif>
        <div class="fd-tab-content" style="display:grid;gap:17px">
            <section class="fd-panel">
                <h2>Tambah Paket Pricing</h2>
                <p class="fd-muted">Buat paket layanan yang bisa dipilih klien saat memesan komisi.</p>

                @if($activePairs->isEmpty())
                    <div class="fd-note" style="margin-top:16px">Aktifkan minimal satu kategori Main–Sub terlebih dahulu di tab Kategori & Tag.</div>
                    <div style="margin-top:13px"><a class="fd-button primary" href="{{ route('freelancer.dashboard', ['tab'=>'categories']) }}">Atur Kategori & Tag</a></div>
                @else
                    <form method="POST" action="{{ route('freelancer.dashboard.pricing.store') }}" id="fdPricingForm" style="margin-top:18px">
                        @csrf
                        <div class="fd-form-grid">
                            <div class="fd-field">
                                <label for="fdPricingPair">Kategori Main – Sub</label>
                                <select class="fd-select fd-pair-select" id="fdPricingPair" required>
                                    @foreach($activePairs as $pair)
                                        <option value="{{ $pair->main_category_id }}:{{ $pair->sub_category_id }}">{{ $pair->main_category_name }} – {{ $pair->sub_category_name }}</option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="main_category_id" id="fdPricingMain" value="{{ $activePairs[0]->main_category_id }}">
                                <input type="hidden" name="sub_category_id" id="fdPricingSub" value="{{ $activePairs[0]->sub_category_id }}">
                            </div>
                            <div class="fd-field">
                                <label for="fdPricingTitle">Nama Paket</label>
                                <input class="fd-input" id="fdPricingTitle" name="title" type="text" maxlength="120" required placeholder="Contoh: Ilustrasi Full Body">
                            </div>
                        </div>

                        <div class="fd-field">
                            <label for="fdPricingDescription">Deskripsi Paket</label>
                            <textarea class="fd-textarea" id="fdPricingDescription" name="description" rows="3" maxlength="3000" required placeholder="Apa saja yang didapat klien dalam paket ini..."></textarea>
                        </div>

                        <div class="fd-form-grid" style="grid-template-columns:repeat(3,minmax(0,1fr))">
                            <div class="fd-field">
                                <label for="fdPrice">Harga Dasar (IDR)</label>
                                <input class="fd-input" id="fdPrice" name="base_price_idr" type="number" min="1000" max="1000000000" step="1" value="250000" required>
                            </div>
                            <div class="fd-field">
                                <label for="fdDays">Estimasi (Hari)</label>
                                <input class="fd-input" id="fdDays" name="estimated_days" type="number" min="1" max="365" value="5" required>
                            </div>
                            <div class="fd-field">
                                <label for="fdRevisions">Jumlah Revisi</label>
                                <input class="fd-input" id="fdRevisions" name="max_revisions" type="number" min="0" max="100" value="2" required>
                            </div>
                        </div>

                        <div class="fd-addons" style="margin-top:4px">
                            <p class="fd-label" style="margin-bottom:8px">Add-on Opsional</p>
                            <div class="fd-addon-row">
                                <input class="fd-input" id="fdAddonName" type="text" maxlength="100" placeholder="Nama add-on, mis. Lisensi Komersial">
                                <input class="fd-input" id="fdAddonPrice" type="number" min="1" max="1000000000" placeholder="Harga IDR">
                                <button type="button" class="fd-button" id="fdAddAddon">+ Tambah</button>
                            </div>
                            <div id="fdAddonList" style="margin-top:8px"></div>
                            <p class="fd-help">Add-on akan ikut ditawarkan sebagai tambahan opsional pada paket ini.</p>
                        </div>

                        <div class="fd-submit-row">
                            <button type="submit" class="fd-button primary">Simpan Paket Pricing</button>
                        </div>
                    </form>
                @endif
            </section>

            <section>
                <h2 style="font-size:15px;font-weight:800;margin:0 0 12px">Paket Pricing ({{ $profile->pricing->count() }})</h2>

                @if($profile->pricing->isEmpty())
                    <div class="fd-empty">Belum ada paket Pricing. Tambahkan paket pertamamu untuk mulai menawarkan layanan.</div>
                @else
                    <div class="fd-grid-cards" style="grid-template-columns:repeat(2,minmax(0,1fr))">
                        @foreach($profile->pricing as $package)
                            <article class="fd-panel" style="padding:15px">
                                <div class="fd-work-category">{{ $package->mainCategory->name }} – {{ $package->subCategory->name }}</div>
                                <h3 style="margin:6px 0;font-size:14px;font-weight:850">{{ $package->title }}</h3>
                                <div class="fd-price">Rp{{ number_format($package->base_price_idr, 0, ',', '.') }}</div>
                                <p class="fd-work-description">{{ $package->description }}</p>
                                <div class="fd-inline" style="margin-top:10px;gap:12px">
                                    <span class="fd-small-meta">{{ $package->estimated_days }} hari</span>
                                    <span class="fd-small-meta">{{ $package->max_revisions }} revisi</span>
                                </div>
                                @if($package->addons->isNotEmpty())
                                    <div class="fd-section" style="margin-top:12px;padding-top:10px">
                                        <p class="fd-label">Add-on</p>
                                        @foreach($package->addons as $addon)
                                            <div class="fd-addon-item">
                                                <span>{{ $addon->name }}</span>
                                                <strong>Rp{{ number_format($addon->price_idr, 0, ',', '.') }}</strong>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="fd-submit-row" style="margin-top:12px;padding-top:10px">
                                    <form method="POST" action="{{ route('freelancer.dashboard.pricing.destroy', $package->id) }}" onsubmit="return confirm('Hapus paket Pricing ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="fd-button danger">Hapus Paket</button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </section>

    {{-- =========================================
         TAB 5: KOMISI & STATUS
    ========================================== --}}
    <section class="fd-tab-panel" id="fd-panel-commission" data-fd-tab-panel="commission" role="tabpanel" aria-hidden="{{ $activeTab === 'commission' ? 'false' : 'true' }}" @if($activeTab !== 'commission') inert @endif>
        <section class="fd-panel fd-tab-content">
            <h2>Pengaturan Komisi & Status Kerja</h2>
            <p class="fd-muted">Atur ketersediaan komisi, kapasitas antrian, aturan layanan, dan kebijakan chat.</p>

            <form method="POST" action="{{ route('freelancer.dashboard.commission.update') }}" id="fdCommissionForm" style="margin-top:18px">
                @csrf
                @method('PUT')

                <div class="fd-form-grid">
                    <label class="fd-setting">
                        <span>
                            <strong style="display:block">Status Buka/Tutup</strong>
                            <small style="display:block;color:var(--text-muted);margin-top:3px" id="fdOpenLabel">{{ ($settings?->is_open ?? true) ? 'Komisi dibuka untuk pemesanan' : 'Komisi ditutup sementara' }}</small>
                        </span>
                        <input type="checkbox" name="is_open" value="1" id="fdIsOpen" @checked(old('is_open', $settings?->is_open ?? true))>
                    </label>

                    <div class="fd-field">
                        <label for="fdWorkStatus">Status Kerja Saat Ini</label>
                        <select class="fd-select" name="work_status" id="fdWorkStatus" required>
                            @foreach($workStatusLabels as $value => $label)
                                <option value="{{ $value }}" @selected(old('work_status', $settings?->work_status ?? 'free') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="fd-field" id="fdClosedReasonWrap" @if(old('is_open', $settings?->is_open ?? true)) hidden @endif>
                    <label for="fdClosedReason">Alasan Komisi Ditutup (tampil ke pengunjung)</label>
                    <input class="fd-input" id="fdClosedReason" name="closed_reason" type="text" maxlength="500" value="{{ old('closed_reason', $settings?->closed_reason ?? '') }}" placeholder="Contoh: Fokus menyelesaikan batch pesanan saat ini.">
                </div>

                <div class="fd-form-grid">
                    <div class="fd-field">
                        <label for="fdStatusNote">Catatan Singkat Status Kerja</label>
                        <input class="fd-input" id="fdStatusNote" name="status_note" type="text" maxlength="500" value="{{ old('status_note', $settings?->status_note ?? '') }}" placeholder="Contoh: Estimasi buka lagi minggu depan.">
                    </div>
                    <div class="fd-field">
                        <label for="fdMaxSlots">Maksimal Komisi Sedang Dikerjakan</label>
                        <input class="fd-input" id="fdMaxSlots" name="max_slots" type="number" min="1" max="50" value="{{ old('max_slots', $settings?->max_slots ?? 5) }}" required>
                        <small class="fd-muted">Hanya komisi Work in Progress yang menggunakan slot. Pesanan Pending dan Accepted menunggu slot tidak dihitung.</small>
                    </div>
                </div>

                <div class="fd-form-grid">
                    <div class="fd-field">
                        <label for="fdCancellationPolicy">Kebijakan Pembatalan Klien</label>
                        <select class="fd-select" id="fdCancellationPolicy" name="cancellation_policy" required>
                            <option value="before_accepted" @selected(old('cancellation_policy', $settings?->cancellation_policy ?? 'before_accepted') === 'before_accepted')>Before Accepted</option>
                            <option value="after_accepted" @selected(old('cancellation_policy', $settings?->cancellation_policy ?? 'before_accepted') === 'after_accepted')>After Accepted (sebelum WIP)</option>
                            <option value="work_in_progress" @selected(old('cancellation_policy', $settings?->cancellation_policy ?? 'before_accepted') === 'work_in_progress')>Work In Progress</option>
                        </select>
                        <small class="fd-muted">Pembatalan setelah diterima memerlukan persetujuanmu.</small>
                    </div>
                    <div class="fd-field">
                        <label for="fdPortfolioLicensePrice">Harga Lisensi Publikasi / Penggunaan (IDR)</label>
                        <input class="fd-input" id="fdPortfolioLicensePrice" name="portfolio_license_price_idr" type="number" min="0" step="1000" value="{{ old('portfolio_license_price_idr', $settings?->portfolio_license_price_idr ?? 0) }}">
                        <small class="fd-muted">Isi 0 jika tidak menawarkan lisensi tambahan.</small>
                    </div>
                </div>

                <label class="fd-check-label" style="margin:5px 0 18px">
                    <input type="checkbox" name="auto_sync_work_status" value="1" @checked(old('auto_sync_work_status', $settings?->auto_sync_work_status ?? true))>
                    <span>Sinkronkan Status Kerja otomatis saat menerima/menyelesaikan komisi.</span>
                </label>

                <div class="fd-field">
                    <label for="fdTos">Aturan & ToS Komisi</label>
                    <textarea class="fd-textarea" id="fdTos" name="tos_text" maxlength="10000" rows="5" placeholder="Tuliskan ketentuan pembayaran, batas revisi, hak cipta, dan hal penting lainnya...">{{ old('tos_text', $settings?->tos_text ?? '') }}</textarea>
                </div>

                <div class="fd-field">
                    <label for="fdBrief">Template Brief untuk Klien</label>
                    <textarea class="fd-textarea" id="fdBrief" name="brief_template" maxlength="10000" rows="4" placeholder="Contoh:&#10;Nama karakter:&#10;Pose:&#10;Referensi:&#10;Deadline:">{{ old('brief_template', $settings?->brief_template ?? '') }}</textarea>
                </div>

                <div class="fd-section">
                    <h2>Kebijakan Privasi Chat Masuk</h2>
                    <p class="fd-muted">Tentukan siapa yang bisa memulai percakapan denganmu.</p>

                    <div class="fd-setting-grid" style="margin-top:12px">
                        <label class="fd-setting" style="align-items:flex-start;justify-content:flex-start">
                            <input type="radio" name="chat_policy" value="all" @checked(old('chat_policy', $settings?->chat_policy ?? 'all') === 'all')>
                            <span><strong style="display:block">Semua Pengguna</strong><small style="display:block;color:var(--text-muted);margin-top:4px">Calon klien bebas memulai chat sebelum memesan.</small></span>
                        </label>
                        <label class="fd-setting" style="align-items:flex-start;justify-content:flex-start">
                            <input type="radio" name="chat_policy" value="commission_only" @checked(old('chat_policy', $settings?->chat_policy ?? 'all') === 'commission_only')>
                            <span><strong style="display:block">Hanya Pemesan Komisi</strong><small style="display:block;color:var(--text-muted);margin-top:4px">Hanya klien yang pernah atau sedang memesan yang dapat memulai chat.</small></span>
                        </label>
                    </div>
                </div>

                <div class="fd-submit-row">
                    <button type="submit" class="fd-button primary">Simpan Pengaturan Komisi</button>
                </div>
            </form>
        </section>
    </section>

    {{-- =========================================
         TAB 6: PRIVASI & TAMPILAN
    ========================================== --}}
    <section class="fd-tab-panel" id="fd-panel-visibility" data-fd-tab-panel="visibility" role="tabpanel" aria-hidden="{{ $activeTab === 'visibility' ? 'false' : 'true' }}" @if($activeTab !== 'visibility') inert @endif>
        <section class="fd-panel fd-tab-content">
            <h2>Privasi & Tampilan Profil</h2>
            <p class="fd-muted">Atur informasi apa saja yang tampil ke pengunjung. Klien tetap selalu bisa melihat komisinya sendiri.</p>

            <form method="POST" action="{{ route('freelancer.dashboard.visibility.update') }}" style="margin-top:17px">
                @csrf
                @method('PUT')

                @php
                    $visibilityFields = [
                        'show_open_status' => 'Tampilkan Status Buka/Tutup Komisi',
                        'show_work_status' => 'Tampilkan Status Kerja (Free/Mengerjakan/dll.)',
                        'show_pricing' => 'Tampilkan Menu Pricing ke Publik',
                        'show_completed_count' => 'Tampilkan Jumlah Komisi Selesai',
                        'show_commission_list' => 'Tampilkan Tombol/Daftar Komisi ke Publik',
                        'mask_client_names' => 'Samarkan Nama Klien di Daftar Publik',
                        'show_tab_belum_diacc' => 'Publik: Tampilkan Tab Belum di-ACC',
                        'show_tab_pending' => 'Publik: Tampilkan Tab Pending',
                        'show_tab_sedang_dikerjakan' => 'Publik: Tampilkan Tab Sedang Dikerjakan',
                        'show_tab_selesai' => 'Publik: Tampilkan Tab Selesai',
                    ];
                @endphp

                <div class="fd-setting-grid">
                    @foreach($visibilityFields as $field => $label)
                        <label class="fd-setting">
                            <span>{{ $label }}</span>
                            <input
                                type="checkbox"
                                name="{{ $field }}"
                                value="1"
                                @checked(old($field, $visibility?->{$field} ?? match($field) {
                                    'show_commission_list' => false,
                                    'show_tab_belum_diacc' => false,
                                    default => true,
                                }))
                            >
                        </label>
                    @endforeach
                </div>

                <div class="fd-submit-row">
                    <button type="submit" class="fd-button primary">Simpan Pengaturan Privasi</button>
                </div>
            </form>
        </section>
    </section>
        </div>
    </div>


</div>
@endsection

@push('scripts')
<script>
(() => {
    const fdMusicAvatarUrl = @json($avatarUrl);
    const fdMusicAvatarInitial = @json(mb_strtoupper(mb_substr($user->name, 0, 1)));
    // -----------------------------------------
    // Local auto-save untuk field teks non-sensitif
    // Sesuai perilaku dashboard di template React.
    // -----------------------------------------
    const draftUserId = @json(auth()->id());
    const draftKey = `creativo_draft_${draftUserId}`;
    let activeTab = @json($activeTab);
    const draftStatus = document.getElementById('fdDraftStatus');
    const draftFields = {
        name: document.getElementById('fdName'),
        handle: document.getElementById('fdHandle'),
        bio: document.getElementById('fdBio'),
        statusNote: document.getElementById('fdStatusNote'),
        tosText: document.getElementById('fdTos'),
        briefTemplate: document.getElementById('fdBrief'),
    };

    let draftTimer = null;
    let localDraft = null;

    try {
        const rawDraft = sessionStorage.getItem(draftKey);
        if (rawDraft) {
            const parsed = JSON.parse(rawDraft);
            if (parsed && parsed.dirty === true) {
                localDraft = parsed;
            }
        }
    } catch (error) {
        localDraft = null;
    }

    if (localDraft) {
        const allowedFields = activeTab === 'profile'
            ? ['name', 'handle', 'bio']
            : activeTab === 'commission'
                ? ['statusNote', 'tosText', 'briefTemplate']
                : [];

        allowedFields.forEach(key => {
            const field = draftFields[key];
            if (field && typeof localDraft[key] === 'string') {
                field.value = localDraft[key];
            }
        });

        if (draftStatus && localDraft.savedAt) {
            draftStatus.hidden = false;
            draftStatus.textContent = `Draf lokal tersimpan otomatis · ${localDraft.savedAt}`;
            draftStatus.style.color = '#23a55a';
        }
    }

    function saveLocalDraft() {
        const values = localDraft && localDraft.dirty
            ? { ...localDraft }
            : { dirty: true };
        Object.entries(draftFields).forEach(([key, field]) => {
            if (field) values[key] = field.value;
        });

        const now = new Date();
        values.savedAt = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit'
        });
        localDraft = values;

        try {
            sessionStorage.setItem(draftKey, JSON.stringify(values));
            if (draftStatus) {
                draftStatus.hidden = false;
                draftStatus.textContent = `Draf lokal tersimpan otomatis · ${values.savedAt}`;
                draftStatus.style.color = '#23a55a';
            }
        } catch (error) {
            // Abaikan bila sessionStorage tidak tersedia.
        }
    }

    Object.values(draftFields).forEach(field => {
        if (!field) return;
        field.addEventListener('input', () => {
            clearTimeout(draftTimer);
            draftTimer = setTimeout(saveLocalDraft, 600);
        });
    });

    ['fdProfileForm', 'fdCommissionForm'].forEach(formId => {
        const form = document.getElementById(formId);
        if (form) {
            form.addEventListener('submit', () => {
                try {
                    sessionStorage.removeItem(draftKey);
                } catch (error) {}
            });
        }
    });

    // -----------------------------------------
    // Preview avatar dan banner sebelum upload
    // -----------------------------------------
    function previewFile(inputId, previewId, round = false) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        if (!input || !preview) return;

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                input.value = '';
                return;
            }

            const url = URL.createObjectURL(file);
            preview.innerHTML = '';
            const image = document.createElement('img');
            image.src = url;
            image.alt = round ? 'Pratinjau avatar' : 'Pratinjau banner';
            preview.appendChild(image);
        });
    }

    previewFile('fdAvatar', 'fdAvatarPreview', true);
    previewFile('fdBanner', 'fdBannerPreview', false);

    // -----------------------------------------
    // Category pair picker
    // -----------------------------------------
    const mainPicker = document.getElementById('fdMainPicker');
    const subPicker = document.getElementById('fdSubPicker');
    const pairList = document.getElementById('fdPairList');
    const pairEmpty = document.getElementById('fdPairEmpty');
    let pairIndex = pairList ? pairList.children.length : 0;

    function filterSubPicker() {
        if (!mainPicker || !subPicker) return;
        const mainId = mainPicker.value;
        let first = null;

        Array.from(subPicker.options).forEach(option => {
            const visible = option.dataset.mainId === mainId;
            option.hidden = !visible;
            option.disabled = !visible;
            if (visible && !first) first = option;
        });

        const current = subPicker.selectedOptions[0];
        if (!current || current.dataset.mainId !== mainId) {
            subPicker.value = first ? first.value : '';
        }
    }

    function refreshPairEmpty() {
        if (pairEmpty && pairList) {
            pairEmpty.hidden = pairList.children.length > 0;
        }
    }

    if (mainPicker && subPicker) {
        mainPicker.addEventListener('change', filterSubPicker);
        filterSubPicker();
    }

    const addPair = document.getElementById('fdAddPair');
    if (addPair) {
        addPair.addEventListener('click', () => {
            const mainId = mainPicker.value;
            const subId = subPicker.value;
            if (!mainId || !subId) return;

            const duplicate = Array.from(pairList.children).some(item =>
                item.dataset.mainId === mainId && item.dataset.subId === subId
            );
            if (duplicate) {
                alert('Pasangan kategori ini sudah ditambahkan.');
                return;
            }

            const mainName = mainPicker.selectedOptions[0].textContent.trim();
            const subName = subPicker.selectedOptions[0].textContent.trim();
            const chip = document.createElement('span');
            chip.className = 'fd-chip';
            chip.dataset.mainId = mainId;
            chip.dataset.subId = subId;

            const mainInput = document.createElement('input');
            mainInput.type = 'hidden';
            mainInput.name = `categories[${pairIndex}][mainCategoryId]`;
            mainInput.value = mainId;

            const subInput = document.createElement('input');
            subInput.type = 'hidden';
            subInput.name = `categories[${pairIndex}][subCategoryId]`;
            subInput.value = subId;

            const label = document.createElement('span');
            label.textContent = `${mainName} – ${subName}`;

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'fd-remove-pair';
            remove.textContent = '×';
            remove.setAttribute('aria-label', 'Hapus pasangan');

            chip.append(mainInput, subInput, label, remove);
            pairList.appendChild(chip);
            pairIndex++;
            refreshPairEmpty();
        });
    }

    if (pairList) {
        pairList.addEventListener('click', event => {
            const button = event.target.closest('.fd-remove-pair');
            if (!button) return;
            button.closest('.fd-chip').remove();
            refreshPairEmpty();
        });
    }

    // -----------------------------------------
    // Prevent same-name Do / Won't Do selection
    // -----------------------------------------
    const categoryForm = document.getElementById('fdCategoriesForm');
    if (categoryForm) {
        categoryForm.addEventListener('change', event => {
            const input = event.target;
            if (!(input instanceof HTMLInputElement) || input.type !== 'checkbox') return;
            if (!input.checked) return;

            const otherName = input.name === 'doTagIds[]'
                ? 'wontDoTagIds[]'
                : input.name === 'wontDoTagIds[]'
                    ? 'doTagIds[]'
                    : null;

            if (!otherName) return;

            const collision = Array.from(categoryForm.querySelectorAll(`input[name="${otherName}"]:checked`))
                .some(other => other.dataset.tagName === input.dataset.tagName);

            if (collision) {
                input.checked = false;
                alert('Tag dengan nama yang sama tidak boleh berada di Do dan Won\'t Do sekaligus.');
            }
        });
    }

    // -----------------------------------------
    // Custom tag AJAX
    // -----------------------------------------
    const createTagButton = document.getElementById('fdCreateTag');
    if (createTagButton) {
        createTagButton.addEventListener('click', async () => {
            const nameInput = document.getElementById('fdNewTagName');
            const typeInput = document.getElementById('fdNewTagType');
            const feedback = document.getElementById('fdTagFeedback');
            const name = nameInput.value.trim();

            if (name.length < 2) {
                feedback.textContent = 'Nama tag minimal 2 karakter.';
                feedback.style.color = '#ff8588';
                return;
            }

            createTagButton.disabled = true;
            createTagButton.textContent = 'Membuat...';

            try {
                const response = await fetch(@json(route('freelancer.dashboard.tags.store')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify({
                        name,
                        type: typeInput.value,
                    }),
                });

                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Gagal membuat tag.');

                const tag = result.tag;
                const targetList = tag.type === 'do'
                    ? categoryForm.querySelector('.fd-section .fd-tag-list')
                    : categoryForm.querySelectorAll('.fd-section .fd-tag-list')[1];

                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.name = tag.type === 'do' ? 'doTagIds[]' : 'wontDoTagIds[]';
                checkbox.value = tag.id;
                checkbox.dataset.tagName = tag.name.toLowerCase();
                checkbox.checked = true;

                const label = document.createElement('label');
                label.className = `fd-tag ${tag.type === 'do' ? 'do' : 'wont'}`;
                label.append(checkbox, document.createTextNode(tag.name));
                targetList.appendChild(label);

                nameInput.value = '';
                feedback.style.color = '#23a55a';
                feedback.textContent = `Tag "${tag.name}" berhasil dibuat. Klik Simpan Kategori & Tag untuk menyimpan pilihan.`;
            } catch (error) {
                feedback.style.color = '#ff8588';
                feedback.textContent = error.message || 'Terjadi kesalahan.';
            } finally {
                createTagButton.disabled = false;
                createTagButton.textContent = '+ Buat Tag';
            }
        });
    }

    // -----------------------------------------
    // Pair selection for portfolio and pricing
    // -----------------------------------------
    function connectPairSelect(selectId, mainInputId, subInputId) {
        const select = document.getElementById(selectId);
        const mainInput = document.getElementById(mainInputId);
        const subInput = document.getElementById(subInputId);
        if (!select || !mainInput || !subInput) return;

        const update = () => {
            const [mainId, subId] = select.value.split(':');
            mainInput.value = mainId || '';
            subInput.value = subId || '';
        };

        select.addEventListener('change', update);
        update();
    }

    connectPairSelect('fdPortfolioPair', 'fdPortfolioMain', 'fdPortfolioSub');
    connectPairSelect('fdPricingPair', 'fdPricingMain', 'fdPricingSub');

    // -----------------------------------------
    // Portfolio media type follows selected Main
    // -----------------------------------------
    const portfolioPairSelect = document.getElementById('fdPortfolioPair');
    const portfolioMediaInput = document.getElementById('fdPortfolioMedia');
    const portfolioMediaLabel = document.getElementById('fdPortfolioMediaLabel');
    const portfolioMediaHelp = document.getElementById('fdPortfolioMediaHelp');
    const portfolioMediaPreview = document.getElementById('fdPortfolioMediaPreview');
    let portfolioPreviewUrl = null;
    let portfolioAspectPromise = Promise.resolve();

    const portfolioUploadRules = {
        foto: {
            kind: 'image',
            accept: '.jpg,.jpeg,.png,.webp,.gif',
            label: 'Gambar Karya',
            help: 'JPG, PNG, WEBP, GIF · Maksimal 150 MB.'
        },
        gambar: {
            kind: 'image',
            accept: '.jpg,.jpeg,.png,.webp,.gif',
            label: 'Gambar Karya',
            help: 'JPG, PNG, WEBP, GIF · Maksimal 150 MB.'
        },
        video: {
            kind: 'video',
            accept: '.mp4,.mov,.webm,.m4v',
            label: 'Video Karya',
            help: 'MP4, MOV, WEBM, M4V · Maksimal 150 MB.'
        },
        animasi: {
            kind: 'mixed',
            accept: '.gif,.webp,.mp4,.mov,.webm,.m4v',
            label: 'File Animasi',
            help: 'GIF, WEBP animasi, MP4, MOV, WEBM · Maksimal 150 MB.'
        },
        audio: {
            kind: 'audio',
            accept: '.mp3,.wav,.ogg,.m4a,.aac,.flac',
            label: 'File Audio',
            help: 'MP3, WAV, OGG, M4A, AAC, FLAC · Maksimal 150 MB.'
        },
        musik: {
            kind: 'audio',
            accept: '.mp3,.wav,.ogg,.m4a,.aac,.flac',
            label: 'File Musik',
            help: 'MP3, WAV, OGG, M4A, AAC, FLAC · Maksimal 150 MB.'
        }
    };

    function updatePortfolioMediaRules(resetFile = true) {
        if (!portfolioPairSelect || !portfolioMediaInput) return;

        const selectedOption = portfolioPairSelect.selectedOptions[0];
        const mainSlug = selectedOption?.dataset.mainSlug || 'gambar';
        const rule = portfolioUploadRules[mainSlug] || portfolioUploadRules.gambar;

        portfolioMediaInput.accept = rule.accept;
        portfolioMediaInput.dataset.mediaKind = rule.kind;

        if (portfolioMediaLabel) {
            portfolioMediaLabel.textContent = rule.label;
        }

        if (portfolioMediaHelp) {
            portfolioMediaHelp.textContent = rule.help;
        }

        if (resetFile) {
            portfolioMediaInput.value = '';
            clearPortfolioMediaPreview();
        }
    }

    function clearPortfolioMediaPreview() {
        if (!portfolioMediaPreview) return;

        if (portfolioPreviewUrl) {
            URL.revokeObjectURL(portfolioPreviewUrl);
            portfolioPreviewUrl = null;
        }

        portfolioMediaPreview.innerHTML = '';
        portfolioMediaPreview.hidden = true;
    }

    const portfolioThumbnailInput = document.getElementById('fdPortfolioThumbnail');
    const portfolioThumbnailField = document.getElementById('fdThumbnailField');
    const portfolioThumbnailLabel = document.getElementById('fdPortfolioThumbnailLabel');
    const portfolioThumbnailHelp = document.getElementById('fdPortfolioThumbnailHelp');
    const portfolioMusicCoverMaker = document.getElementById('fdMusicCoverMaker');
    const cropModal = document.getElementById('fdCropModal');
    if (cropModal && cropModal.parentElement !== document.body) document.body.appendChild(cropModal);
    function syncPortfolioModalLock() {
        document.body.classList.toggle('fd-modal-open', Boolean(document.querySelector('.fd-portfolio-modal.open')));
    }
    const cropCanvas = document.getElementById('fdCropCanvas');
    const cropContext = cropCanvas?.getContext('2d');
    const cropZoom = document.getElementById('fdCropZoom');
    const cropConfirm = document.getElementById('fdCropConfirm');
    const portfolioAspectInput = document.getElementById('fdPortfolioAspectRatio');
    let cropState = null;
    let cropPending = false;

    function setInputFile(input, file) {
        if (!input || !file) return;
        const transfer = new DataTransfer();
        transfer.items.add(file);
        input.files = transfer.files;
    }

    const cropVideoWrap = document.getElementById('fdCropVideoWrap');
    const cropVideoPlayer = document.getElementById('fdCropVideoPlayer');
    const cropVideoSeek = document.getElementById('fdCropVideoSeek');
    const cropVideoTime = document.getElementById('fdCropVideoTime');
    const cropDifferentThumbnailButton = document.getElementById('fdCropDifferentThumbnail');
    const cropDifferentThumbnailInput = document.getElementById('fdCropDifferentThumbnailInput');

    function formatMediaTime(seconds) {
        const safe = Math.max(0, Number(seconds) || 0);
        const minutes = Math.floor(safe / 60);
        const secs = Math.floor(safe % 60);
        return `${String(minutes).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    }

    function updateCropVideoTime() {
        if (!cropVideoPlayer || !cropVideoSeek || !cropVideoTime) return;
        const duration = Number.isFinite(cropVideoPlayer.duration) ? cropVideoPlayer.duration : 0;
        cropVideoSeek.max = String(Math.max(0, duration));
        cropVideoSeek.value = String(Math.min(duration || 0, cropVideoPlayer.currentTime || 0));
        cropVideoTime.textContent = `${formatMediaTime(cropVideoPlayer.currentTime)} / ${formatMediaTime(duration)}`;
        if (cropState?.source === cropVideoPlayer) drawCrop();
    }

    function drawCrop() {
        if (!cropState || !cropContext || !cropCanvas) return;
        const { source, ratio, zoom, offsetX, offsetY } = cropState;
        if (source instanceof HTMLVideoElement && source.readyState < 2) return;
        const sw = source.naturalWidth || source.videoWidth || source.width;
        const sh = source.naturalHeight || source.videoHeight || source.height;
        if (!sw || !sh) return;

        let canvasWidth = 900;
        let canvasHeight = 900 / ratio;
        if (canvasHeight > 900) {
            canvasHeight = 900;
            canvasWidth = 900 * ratio;
        }
        cropCanvas.width = Math.round(canvasWidth);
        cropCanvas.height = Math.round(canvasHeight);

        const scale = Math.max(canvasWidth / sw, canvasHeight / sh) * zoom;
        const drawWidth = sw * scale;
        const drawHeight = sh * scale;
        const maxOffsetX = Math.max(0, (drawWidth - canvasWidth) / 2);
        const maxOffsetY = Math.max(0, (drawHeight - canvasHeight) / 2);
        cropState.offsetX = Math.min(maxOffsetX, Math.max(-maxOffsetX, offsetX));
        cropState.offsetY = Math.min(maxOffsetY, Math.max(-maxOffsetY, offsetY));
        const x = (canvasWidth - drawWidth) / 2 + cropState.offsetX;
        const y = (canvasHeight - drawHeight) / 2 + cropState.offsetY;
        cropContext.clearRect(0, 0, cropCanvas.width, cropCanvas.height);
        cropContext.drawImage(source, x, y, drawWidth, drawHeight);
    }

    function openCropEditor(source, targetInput, ratio, aspectInput, outputName, options = {}) {
        if (!cropModal || !cropCanvas || !source) return;
        const safeRatio = Math.min(10, Math.max(.1, Number(ratio) || 1));
        cropPending = true;
        cropState = {
            source,
            targetInput,
            aspectInput,
            ratio: safeRatio,
            zoom: 1,
            offsetX: 0,
            offsetY: 0,
            outputName: outputName || 'portfolio-thumbnail.webp',
            pointer: null,
            isVideoSource: Boolean(options.isVideoSource),
            mediaInput: options.mediaInput || null,
            sourceUrl: options.sourceUrl || null,
            extraSourceUrls: []
        };
        if (cropZoom) cropZoom.value = '1';
        if (cropVideoWrap) cropVideoWrap.hidden = !options.isVideoSource;
        if (cropVideoPlayer) cropVideoPlayer.hidden = !options.isVideoSource;
        if (cropVideoSeek) cropVideoSeek.hidden = !options.isVideoSource;
        const videoTimeRow = cropVideoSeek?.previousElementSibling;
        if (videoTimeRow) videoTimeRow.hidden = !options.isVideoSource;
        const label = document.getElementById('fdCropRatioLabel');
        if (label) label.textContent = options.isVideoSource
            ? `Pilih detik pada video, lalu geser atau zoom frame. Rasio thumbnail ${safeRatio.toFixed(3)}:1.`
            : `Sesuaikan crop thumbnail dengan rasio ${safeRatio.toFixed(3)}:1.`;
        if (cropDifferentThumbnailInput) cropDifferentThumbnailInput.value = '';
        if (options.isVideoSource) updateCropVideoTime();
        drawCrop();
        cropModal.classList.add('open');
        cropModal.setAttribute('aria-hidden', 'false');
        syncPortfolioModalLock();
    }

    function cleanupCropSources(state) {
        if (!state) return;
        if (cropVideoPlayer) {
            cropVideoPlayer.pause();
            cropVideoPlayer.onloadedmetadata = null;
            cropVideoPlayer.onloadeddata = null;
            cropVideoPlayer.onerror = null;
            cropVideoPlayer.removeAttribute('src');
            cropVideoPlayer.load();
        }
        [state.sourceUrl, ...(state.extraSourceUrls || [])].filter(Boolean).forEach(url => URL.revokeObjectURL(url));
    }

    function closeCropEditor(discardSource = true) {
        if (!cropModal) return;
        const state = cropState;
        const targetInput = state?.targetInput;
        cropModal.classList.remove('open');
        cropModal.setAttribute('aria-hidden', 'true');
        syncPortfolioModalLock();
        cropState = null;
        cropPending = false;
        if (discardSource && targetInput) {
            targetInput.value = '';
            if (targetInput === portfolioMediaInput) clearPortfolioMediaPreview();
        }
        if (discardSource && state?.mediaInput) {
            state.mediaInput.value = '';
            if (state.mediaInput === portfolioMediaInput) clearPortfolioMediaPreview();
        }
        cleanupCropSources(state);
    }

    async function confirmCrop() {
        if (!cropState || !cropCanvas) return;
        const state = cropState;
        const blob = await new Promise(resolve => cropCanvas.toBlob(resolve, 'image/webp', .92));
        if (!blob) {
            alert('Browser tidak dapat memproses crop thumbnail ini.');
            return;
        }
        const output = new File([blob], state.outputName, { type: 'image/webp' });
        setInputFile(state.targetInput, output);
        if (state.aspectInput) state.aspectInput.value = String(state.ratio.toFixed(4));
        closeCropEditor(false);
        const hint = state.targetInput === portfolioThumbnailInput
            ? document.getElementById('fdPortfolioMediaHelp')
            : (state.targetInput === editThumbnailInput ? document.getElementById('fdPortfolioEditThumbnailHelp') : null);
        if (hint) hint.textContent = 'Thumbnail sudah di-crop dan siap disimpan.';
        refreshMusicThumbnailPreview(state.targetInput);
    }

    function showPortfolioMediaPreview(file) {
        if (!file || !portfolioMediaPreview) return;
        clearPortfolioMediaPreview();
        const kind = file.type.startsWith('video/') ? 'video' : file.type.startsWith('audio/') ? 'audio' : 'image';
        portfolioPreviewUrl = URL.createObjectURL(file);
        portfolioMediaPreview.hidden = false;
        let previewElement;
        if (kind === 'video') {
            previewElement = document.createElement('video');
            previewElement.controls = true;
            previewElement.preload = 'metadata';
        } else if (kind === 'audio') {
            previewElement = document.createElement('audio');
            previewElement.controls = true;
            previewElement.preload = 'metadata';
        } else {
            previewElement = document.createElement('img');
            previewElement.alt = 'Pratinjau karya portofolio';
        }
        previewElement.src = portfolioPreviewUrl;
        portfolioMediaPreview.appendChild(previewElement);
    }

    function setImageAspect(file, aspectInput) {
        if (!file || !aspectInput) return Promise.resolve();
        const url = URL.createObjectURL(file);
        const image = new Image();
        return new Promise(resolve => {
            image.onload = () => {
                aspectInput.value = String((image.naturalWidth / Math.max(1, image.naturalHeight)).toFixed(4));
                URL.revokeObjectURL(url);
                resolve();
            };
            image.onerror = () => {
                URL.revokeObjectURL(url);
                resolve();
            };
            image.src = url;
        });
    }

    function openVideoPosterCrop(file, targetInput, aspectInput, mediaInput = null) {
        if (!cropVideoPlayer) return;
        cropPending = true;
        const url = URL.createObjectURL(file);
        cropVideoPlayer.pause();
        cropVideoPlayer.onloadeddata = () => {
            const ratio = cropVideoPlayer.videoWidth / Math.max(1, cropVideoPlayer.videoHeight);
            cropVideoPlayer.currentTime = 0;
            openCropEditor(cropVideoPlayer, targetInput, ratio, aspectInput, 'portfolio-video-thumbnail.webp', {
                isVideoSource: true,
                mediaInput,
                sourceUrl: url
            });
            if (aspectInput) aspectInput.value = String(ratio.toFixed(4));
            updateCropVideoTime();
        };
        cropVideoPlayer.onerror = () => {
            URL.revokeObjectURL(url);
            cropPending = false;
            if (targetInput) targetInput.value = '';
            if (mediaInput) mediaInput.value = '';
            if (mediaInput === portfolioMediaInput) clearPortfolioMediaPreview();
            cropVideoPlayer.removeAttribute('src');
            cropVideoPlayer.load();
            alert('Video tidak dapat dibuka oleh browser untuk memilih frame thumbnail.');
        };
        cropVideoPlayer.src = url;
        cropVideoPlayer.load();
    }

    function openDifferentVideoThumbnail(file) {
        if (!file || !cropState) return;
        if (!file.type.startsWith('image/')) {
            alert('Thumbnail harus berupa file gambar.');
            if (cropDifferentThumbnailInput) cropDifferentThumbnailInput.value = '';
            return;
        }
        const url = URL.createObjectURL(file);
        const image = new Image();
        image.onload = () => {
            if (!cropState) {
                URL.revokeObjectURL(url);
                return;
            }
            cropState.extraSourceUrls.push(url);
            cropState.source = image;
            cropState.isVideoSource = false;
            if (cropVideoPlayer) { cropVideoPlayer.pause(); cropVideoPlayer.hidden = true; }
            if (cropVideoWrap) cropVideoWrap.hidden = false;
            if (cropVideoSeek) cropVideoSeek.hidden = true;
            const videoTimeRow = cropVideoSeek?.previousElementSibling;
            if (videoTimeRow) videoTimeRow.hidden = true;
            const label = document.getElementById('fdCropRatioLabel');
            if (label) label.textContent = `Thumbnail gambar akan dicrop mengikuti rasio video ${cropState.ratio.toFixed(3)}:1.`;
            cropState.zoom = 1;
            cropState.offsetX = 0;
            cropState.offsetY = 0;
            if (cropZoom) cropZoom.value = '1';
            drawCrop();
        };
        image.onerror = () => {
            URL.revokeObjectURL(url);
            alert('Gambar thumbnail tidak dapat dibuka.');
        };
        image.src = url;
    }

    function currentMainSlug() {
        return portfolioPairSelect?.selectedOptions[0]?.dataset.mainSlug || 'gambar';
    }

    function syncThumbnailFields(mainSlug, mediaKind = null) {
        const isAudio = ['musik', 'audio'].includes(mainSlug);
        if (portfolioThumbnailField) portfolioThumbnailField.hidden = !isAudio;
        if (portfolioMusicCoverMaker) portfolioMusicCoverMaker.hidden = !isAudio;
        if (portfolioThumbnailLabel) portfolioThumbnailLabel.textContent = 'Upload thumbnail musik sendiri (opsional)';
        if (portfolioThumbnailHelp) portfolioThumbnailHelp.textContent = 'Upload langsung tanpa crop. Rasio thumbnail musik selalu 1:1.';
        if (portfolioAspectInput && isAudio) portfolioAspectInput.value = '1';
    }

    function clearMusicCoverPreview(previewWrap, previewImage) {
        if (previewImage?.dataset.objectUrl) {
            URL.revokeObjectURL(previewImage.dataset.objectUrl);
            delete previewImage.dataset.objectUrl;
        }
        if (previewWrap) previewWrap.hidden = true;
    }

    function setMusicCoverPreview(input, previewWrap, previewImage) {
        if (!input?.files?.[0] || !previewWrap || !previewImage) return;
        if (previewImage.dataset.objectUrl) URL.revokeObjectURL(previewImage.dataset.objectUrl);
        const url = URL.createObjectURL(input.files[0]);
        previewImage.dataset.objectUrl = url;
        previewImage.src = url;
        previewWrap.hidden = false;
    }

    function refreshMusicThumbnailPreview(input) {
        if (input === portfolioThumbnailInput) {
            setMusicCoverPreview(portfolioThumbnailInput, document.getElementById('fdMusicCoverPreview'), document.getElementById('fdMusicCoverPreviewImage'));
        } else if (input === editThumbnailInput) {
            setMusicCoverPreview(editThumbnailInput, document.getElementById('fdEditMusicCoverPreview'), document.getElementById('fdEditMusicCoverPreviewImage'));
        }
    }

    async function createMusicCover(input, aspectInput, styleSelect, textInput, previewWrap, previewImage, fallbackTitleInput) {
        if (!input) return;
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
        ctx.fillStyle = 'rgba(255,255,255,.035)';
        ctx.beginPath();
        ctx.arc(450, 360, 270, 0, Math.PI * 2);
        ctx.fill();

        const style = styleSelect?.value || 'avatar';
        const centerX = 450;
        const centerY = 355;
        const radius = 142;
        if (style === 'avatar' && fdMusicAvatarUrl) {
            try {
                const avatar = new Image();
                avatar.crossOrigin = 'anonymous';
                await new Promise((resolve, reject) => {
                    avatar.onload = resolve;
                    avatar.onerror = reject;
                    avatar.src = fdMusicAvatarUrl;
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
                ctx.fillText(fdMusicAvatarInitial || 'C', centerX, centerY);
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

        let coverText = (textInput?.value || '').trim();
        if (!coverText) coverText = (fallbackTitleInput?.value || '').trim();
        if (!coverText) coverText = 'CREATIVO MUSIC';
        ctx.fillStyle = '#fff';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.shadowColor = 'rgba(0,0,0,.4)';
        ctx.shadowBlur = 12;
        ctx.font = '800 42px Inter, Arial, sans-serif';
        const words = coverText.split(/\s+/);
        const lines = [];
        let line = '';
        words.forEach(word => {
            const candidate = line ? `${line} ${word}` : word;
            if (ctx.measureText(candidate).width > 760 && line) {
                lines.push(line);
                line = word;
            } else line = candidate;
        });
        if (line) lines.push(line);
        const visibleLines = lines.slice(0, 2);
        visibleLines.forEach((text, index) => ctx.fillText(text, centerX, 650 + (index * 54), 760));
        ctx.shadowBlur = 0;

        const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/webp', .92));
        if (!blob) {
            alert('Browser tidak dapat membuat thumbnail musik.');
            return;
        }
        setInputFile(input, new File([blob], 'music-cover.webp', { type: 'image/webp' }));
        if (aspectInput) aspectInput.value = '1';
        if (previewWrap && previewImage) {
            if (previewImage.dataset.objectUrl) URL.revokeObjectURL(previewImage.dataset.objectUrl);
            const url = URL.createObjectURL(blob);
            previewImage.dataset.objectUrl = url;
            previewImage.src = url;
            previewWrap.hidden = false;
        }
    }

    if (cropVideoPlayer) {
        cropVideoPlayer.addEventListener('timeupdate', updateCropVideoTime);
        cropVideoPlayer.addEventListener('seeked', updateCropVideoTime);
    }
    cropVideoSeek?.addEventListener('input', () => {
        if (cropVideoPlayer && Number.isFinite(Number(cropVideoSeek.value))) {
            cropVideoPlayer.currentTime = Number(cropVideoSeek.value);
        }
    });
    cropDifferentThumbnailButton?.addEventListener('click', () => cropDifferentThumbnailInput?.click());
    cropDifferentThumbnailInput?.addEventListener('change', () => openDifferentVideoThumbnail(cropDifferentThumbnailInput.files?.[0]));

    if (cropZoom) {
        cropZoom.addEventListener('input', () => {
            if (!cropState) return;
            cropState.zoom = Number(cropZoom.value) || 1;
            drawCrop();
        });
    }

    cropConfirm?.addEventListener('click', confirmCrop);
    cropModal?.querySelectorAll('[data-crop-cancel]').forEach(button => {
        button.addEventListener('click', closeCropEditor);
    });

    if (cropCanvas) {
        cropCanvas.addEventListener('pointerdown', event => {
            if (!cropState) return;
            cropState.pointer = { x: event.clientX, y: event.clientY };
            cropCanvas.setPointerCapture(event.pointerId);
        });
        cropCanvas.addEventListener('pointermove', event => {
            if (!cropState?.pointer) return;
            const rect = cropCanvas.getBoundingClientRect();
            const scaleX = cropCanvas.width / Math.max(1, rect.width);
            const scaleY = cropCanvas.height / Math.max(1, rect.height);
            cropState.offsetX += (event.clientX - cropState.pointer.x) * scaleX;
            cropState.offsetY += (event.clientY - cropState.pointer.y) * scaleY;
            cropState.pointer = { x: event.clientX, y: event.clientY };
            drawCrop();
        });
        ['pointerup', 'pointercancel', 'lostpointercapture'].forEach(name => {
            cropCanvas.addEventListener(name, () => { if (cropState) cropState.pointer = null; });
        });
    }

    if (portfolioPairSelect) {
        portfolioPairSelect.addEventListener('change', () => {
            updatePortfolioMediaRules(true);
            portfolioAspectPromise = Promise.resolve();
            if (portfolioThumbnailInput) portfolioThumbnailInput.value = '';
            clearMusicCoverPreview(document.getElementById('fdMusicCoverPreview'), document.getElementById('fdMusicCoverPreviewImage'));
            const slug = currentMainSlug();
            syncThumbnailFields(slug);
            if (portfolioAspectInput) portfolioAspectInput.value = ['musik', 'audio'].includes(slug) ? '1' : '1.5';
        });
        updatePortfolioMediaRules(false);
        syncThumbnailFields(currentMainSlug());
    }

    if (portfolioMediaInput && portfolioMediaPreview) {
        portfolioMediaInput.addEventListener('change', () => {
            clearPortfolioMediaPreview();
            const file = portfolioMediaInput.files?.[0];
            if (!file) return;
            const kind = file.type.startsWith('video/') ? 'video' : file.type.startsWith('audio/') ? 'audio' : file.type.startsWith('image/') ? 'image' : null;
            const selectedKind = portfolioMediaInput.dataset.mediaKind;
            const allowed = selectedKind === 'mixed' ? ['image', 'video'].includes(kind) : kind === selectedKind;
            if (!allowed) {
                portfolioMediaInput.value = '';
                alert('Jenis file tidak sesuai dengan kategori Main yang dipilih.');
                return;
            }

            if (portfolioThumbnailInput) portfolioThumbnailInput.value = '';
            portfolioAspectPromise = Promise.resolve();
            clearMusicCoverPreview(document.getElementById('fdMusicCoverPreview'), document.getElementById('fdMusicCoverPreviewImage'));
            const mainSlug = currentMainSlug();
            syncThumbnailFields(mainSlug, kind);
            if (kind === 'video') {
                openVideoPosterCrop(file, portfolioThumbnailInput, portfolioAspectInput, portfolioMediaInput);
                showPortfolioMediaPreview(file);
                return;
            }
            if (kind === 'audio') {
                portfolioAspectPromise = Promise.resolve();
                if (portfolioAspectInput) portfolioAspectInput.value = '1';
                showPortfolioMediaPreview(file);
                return;
            }
            if (kind === 'image') {
                portfolioAspectPromise = setImageAspect(file, portfolioAspectInput);
                showPortfolioMediaPreview(file);
            } else {
                portfolioAspectPromise = Promise.resolve();
            }
        });
    }

    portfolioThumbnailInput?.addEventListener('change', () => {
        const file = portfolioThumbnailInput.files?.[0];
        if (!file) return;
        const slug = currentMainSlug();
        if (['musik', 'audio'].includes(slug)) {
            if (!file.type.startsWith('image/')) {
                portfolioThumbnailInput.value = '';
                alert('Thumbnail musik harus berupa gambar.');
                return;
            }
            if (portfolioAspectInput) portfolioAspectInput.value = '1';
            refreshMusicThumbnailPreview(portfolioThumbnailInput);
            return;
        }
        if (file.type.startsWith('image/')) {
            // This input is used only by non-video animation media; keep its native ratio.
            setImageAspect(file, portfolioAspectInput);
        }
    });

    document.getElementById('fdCreateMusicCover')?.addEventListener('click', () => {
        createMusicCover(
            portfolioThumbnailInput,
            portfolioAspectInput,
            document.getElementById('fdMusicCoverStyle'),
            document.getElementById('fdMusicCoverText'),
            document.getElementById('fdMusicCoverPreview'),
            document.getElementById('fdMusicCoverPreviewImage'),
            document.getElementById('fdPortfolioTitle')
        );
    });

    // Edit hanya mengubah metadata dan thumbnail opsional; file media utama tetap.
    const editThumbnailInput = document.getElementById('fdPortfolioEditThumbnail');
    const editAspectInput = document.getElementById('fdPortfolioEditAspectRatio');
    const editThumbnailField = document.getElementById('fdPortfolioEditThumbnailField');
    const editMusicCoverMaker = document.getElementById('fdEditMusicCoverMaker');
    const editThumbnailLabel = document.getElementById('fdPortfolioEditThumbnailLabel');
    const editThumbnailHelp = document.getElementById('fdPortfolioEditThumbnailHelp');
    let editCurrentMediaKind = '';
    let editCurrentMediaRatio = 1;

    function editMainSlug() {
        return document.getElementById('fdPortfolioEditPair')?.selectedOptions[0]?.dataset.mainSlug || '';
    }

    function syncEditThumbnailFields() {
        const slug = editMainSlug();
        const isAudio = ['audio', 'musik'].includes(slug) || editCurrentMediaKind === 'audio';
        const isVideo = editCurrentMediaKind === 'video';
        const canEditThumbnail = isAudio || isVideo;

        if (editThumbnailField) editThumbnailField.hidden = !canEditThumbnail;
        if (editMusicCoverMaker) editMusicCoverMaker.hidden = !isAudio;
        if (editThumbnailLabel) editThumbnailLabel.textContent = isAudio
            ? 'Upload thumbnail musik (opsional)'
            : 'Upload thumbnail video (opsional)';
        if (editThumbnailHelp) editThumbnailHelp.textContent = isAudio
            ? 'Thumbnail musik akan di-crop dengan rasio persegi 1:1.'
            : 'Thumbnail video akan di-crop mengikuti rasio video aslinya.';
        if (isAudio && editAspectInput) editAspectInput.value = '1';
        else if (isVideo && editAspectInput) editAspectInput.value = String(editCurrentMediaRatio || 1);
    }

    editThumbnailInput?.addEventListener('change', () => {
        const file = editThumbnailInput.files?.[0];
        if (!file) return;
        if (!file.type.startsWith('image/')) {
            editThumbnailInput.value = '';
            alert('Thumbnail harus berupa gambar.');
            return;
        }

        const isAudio = ['audio', 'musik'].includes(editMainSlug()) || editCurrentMediaKind === 'audio';
        const ratio = isAudio ? 1 : Math.min(10, Math.max(.1, Number(editCurrentMediaRatio || editAspectInput?.value) || 1.5));
        const url = URL.createObjectURL(file);
        const image = new Image();

        image.onload = () => {
            if (isAudio && editAspectInput) editAspectInput.value = '1';
            openCropEditor(
                image,
                editThumbnailInput,
                ratio,
                editAspectInput,
                isAudio ? 'portfolio-music-thumbnail.webp' : 'portfolio-video-thumbnail.webp',
                { sourceUrl: url }
            );
        };

        image.onerror = () => {
            URL.revokeObjectURL(url);
            editThumbnailInput.value = '';
            alert('Gambar thumbnail tidak dapat dibuka.');
        };

        image.src = url;
    });

    document.getElementById('fdCreateEditMusicCover')?.addEventListener('click', () => {
        createMusicCover(
            editThumbnailInput,
            editAspectInput,
            document.getElementById('fdEditMusicCoverStyle'),
            document.getElementById('fdEditMusicCoverText'),
            document.getElementById('fdEditMusicCoverPreview'),
            document.getElementById('fdEditMusicCoverPreviewImage'),
            document.getElementById('fdPortfolioEditTitleInput')
        );
    });

    // -----------------------------------------
    // Portfolio upload tanpa refresh + progress
    // -----------------------------------------
    const fdUploadForm = document.getElementById('fdPortfolioUploadForm');

    if (fdUploadForm && portfolioMediaInput) {
        const fdProgressPanel = document.getElementById('fdUploadProgress');
        const fdProgressBar = document.getElementById('fdUploadBar');
        const fdProgressStatus = document.getElementById('fdUploadStatus');
        const fdProgressPercent = document.getElementById('fdUploadPercent');
        const fdProgressDetail = document.getElementById('fdUploadDetail');
        const fdUploadFeedback = document.getElementById('fdUploadFeedback');
        const fdCompressionHint = document.getElementById('fdCompressionHint');
        const fdPortfolioGrid = document.getElementById('fdPortfolioGrid');
        const fdPortfolioEmpty = document.getElementById('fdPortfolioEmpty');
        const fdPortfolioCount = document.getElementById('fdPortfolioCount');

        const FD_MAX_UPLOAD_SIZE = 150 * 1024 * 1024;
        const FD_COMPRESSION_SIZE = 50 * 1024 * 1024;
        let fdUploading = false;

        function fdFormatSize(bytes) {
            return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        }

        function fdShowUploadFeedback(message, success = false) {
            if (!fdUploadFeedback) return;

            fdUploadFeedback.style.display = 'block';
            fdUploadFeedback.textContent = message;
            fdUploadFeedback.style.background = success
                ? 'rgba(35,165,90,.10)'
                : 'rgba(242,63,66,.10)';
            fdUploadFeedback.style.border = success
                ? '1px solid rgba(35,165,90,.3)'
                : '1px solid rgba(242,63,66,.3)';
            fdUploadFeedback.style.color = success ? '#54ca84' : '#ff8588';
        }

        function fdSetUploadProgress(percent, detail) {

            if (fdProgressBar) {

                fdProgressBar.classList.remove('fd-is-processing');

                fdProgressBar.style.removeProperty('animation');

                fdProgressBar.style.width = `${percent}%`;

                fdProgressBar.style.background = 'var(--primary)';
            }

            if (fdProgressPercent) {
                fdProgressPercent.textContent = `${percent}%`;
            }

            if (detail && fdProgressDetail) {
                fdProgressDetail.textContent = detail;
            }
        }

        function fdUpdatePortfolioCount() {
            if (!fdPortfolioCount || !fdPortfolioGrid) return;
            fdPortfolioCount.textContent = String(
                fdPortfolioGrid.querySelectorAll('.fd-work-card').length
            );
        }

        // Tolak file di atas 150 MB sebelum dikirim ke server.
        portfolioMediaInput.addEventListener('change', () => {
            const file = portfolioMediaInput.files?.[0];
            if (!file) return;

            if (file.size > FD_MAX_UPLOAD_SIZE) {
                portfolioMediaInput.value = '';
                clearPortfolioMediaPreview();

                if (fdCompressionHint) {
                    fdCompressionHint.textContent = 'File melebihi batas maksimum 150 MB.';
                    fdCompressionHint.style.color = '#ff8588';
                }

                fdShowUploadFeedback('File terlalu besar. Maksimal upload adalah 150 MB.');
                return;
            }

            if (fdCompressionHint) {
                fdCompressionHint.style.color = '#e5b85c';
                fdCompressionHint.textContent = file.size > FD_COMPRESSION_SIZE
                    ? `File ${fdFormatSize(file.size)} akan dioptimalkan otomatis setelah upload.`
                    : 'File di atas 50 MB akan dioptimalkan otomatis sebelum disimpan.';
            }

            if (fdUploadFeedback) fdUploadFeedback.style.display = 'none';
        });

        function fdCreatePortfolioCard(item) {
            const card = document.createElement('article');
            card.className = 'fd-work-card';
            card.dataset.portfolioId = item.id;
            card.dataset.title = item.title || '';
            card.dataset.description = item.description || '';
            card.dataset.mainCategoryId = item.main_category_id || '';
            card.dataset.subCategoryId = item.sub_category_id || '';
            card.dataset.visibility = item.visibility || 'public';
            card.dataset.aspectRatio = item.aspect_ratio || 1;
            card.dataset.sensitive = item.is_sensitive ? '1' : '0';
            card.dataset.updateUrl = item.update_url || '';
            card.dataset.mediaType = item.media_type || '';
            card.dataset.mainSlug = item.main_slug || '';

            const menu = document.createElement('details');
            menu.className = 'fd-portfolio-card-menu';
            const summary = document.createElement('summary');
            summary.textContent = '⋮';
            summary.setAttribute('aria-label', 'Kelola karya');
            const menuContent = document.createElement('div');
            menuContent.className = 'fd-portfolio-card-menu-content';
            const editButton = document.createElement('button');
            editButton.type = 'button';
            editButton.textContent = 'Edit';
            editButton.dataset.editPortfolio = '1';
            const deleteForm = document.createElement('form');
            deleteForm.method = 'POST';
            deleteForm.action = item.delete_url || '#';
            const deleteToken = document.createElement('input');
            deleteToken.type = 'hidden';
            deleteToken.name = '_token';
            deleteToken.value = fdUploadForm.querySelector('[name="_token"]')?.value || '';
            const deleteMethod = document.createElement('input');
            deleteMethod.type = 'hidden';
            deleteMethod.name = '_method';
            deleteMethod.value = 'DELETE';
            const deleteButton = document.createElement('button');
            deleteButton.type = 'submit';
            deleteButton.className = 'danger';
            deleteButton.textContent = 'Hapus';
            deleteForm.addEventListener('submit', event => {
                if (!confirm('Hapus karya ini dari portofolio?')) event.preventDefault();
            });
            deleteForm.append(deleteToken, deleteMethod, deleteButton);
            menuContent.append(editButton, deleteForm);
            menu.append(summary, menuContent);

            const visibility = document.createElement('span');
            visibility.className = 'fd-work-visibility';
            visibility.textContent = item.visibility === 'private' ? 'Pribadi' : item.visibility === 'unlisted' ? 'Tidak publik' : 'Publik';

            const mediaBox = document.createElement('div');
            mediaBox.className = 'fd-work-image';
            mediaBox.style.aspectRatio = String(item.aspect_ratio || 1.5);
            const caption = document.createElement('div');
            caption.className = 'fd-work-caption';
            const captionText = document.createElement('span');
            captionText.textContent = item.title || 'Karya baru';
            caption.appendChild(captionText);
            mediaBox.appendChild(caption);

            const status = document.createElement('span');
            status.className = 'fd-work-status';
            status.dataset.mediaStatus = '1';
            status.textContent = 'Menunggu pemrosesan...';
            status.hidden = false;
            card.append(menu, visibility, mediaBox, status);

            if (fdPortfolioEmpty) fdPortfolioEmpty.hidden = true;
            if (fdPortfolioGrid) {
                fdPortfolioGrid.hidden = false;
                fdPortfolioGrid.prepend(card);
            }
            fdUpdatePortfolioCount();
            return { card, mediaBox, status };
        }

        function fdUpdatePortfolioCard(elements, item) {
            const { mediaBox, status, card } = elements;
            const caption = mediaBox.querySelector('.fd-work-caption');
            mediaBox.querySelectorAll('img,.fd-audio-cover,.fd-video-cover').forEach(node => node.remove());
            mediaBox.style.aspectRatio = String(item.aspect_ratio || card.dataset.aspectRatio || 1.5);
            card.dataset.aspectRatio = String(item.aspect_ratio || card.dataset.aspectRatio || 1.5);
            if (item.thumbnail_url || (item.media_type === 'image' && item.media_url)) {
                const thumbnail = document.createElement('img');
                thumbnail.src = item.thumbnail_url || item.media_url;
                thumbnail.alt = item.title || 'Thumbnail karya portofolio';
                mediaBox.insertBefore(thumbnail, caption || null);
            } else if (item.media_type === 'audio') {
                mediaBox.style.aspectRatio = '1 / 1';
                const cover = document.createElement('div');
                cover.className = 'fd-audio-cover';
                const note = document.createElement('span');
                note.textContent = '♫';
                cover.appendChild(note);
                mediaBox.insertBefore(cover, caption || null);
            } else {
                const cover = document.createElement('div');
                cover.className = 'fd-video-cover';
                const play = document.createElement('span');
                play.textContent = '▶';
                cover.appendChild(play);
                mediaBox.insertBefore(cover, caption || null);
            }
            if (caption) {
                const captionText = caption.querySelector('span');
                if (captionText) captionText.textContent = item.title || 'Karya baru';
            }
            if (status) {
                if (item.processing_status === 'ready') {
                    status.hidden = true;
                } else if (item.processing_status === 'failed') {
                    status.hidden = false;
                    status.textContent = 'Optimasi gagal';
                    status.style.color = '#ff8588';
                } else {
                    status.hidden = false;
                    status.textContent = 'Memproses';
                    status.style.color = '#fff';
                }
            }
        }

        async function fdWaitForProcessing(item, elements) {
            if (!item.status_url) {
                fdUpdatePortfolioCard(elements, item);
                fdProgressStatus.textContent = item.processing_status === 'ready'
                    ? 'Upload selesai!'
                    : 'Upload diterima';
                fdProgressDetail.textContent = item.processing_status === 'ready'
                    ? 'Karya sudah tersimpan.'
                    : 'URL pemeriksaan status belum tersedia. Periksa konfigurasi controller.';
                return;
            }

            for (let attempt = 0; attempt < 460; attempt++) {
                try {
                    const response = await fetch(item.status_url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        cache: 'no-store'
                    });

                    const result = await response.json();
                    if (!response.ok) {
                        throw new Error(result.message || 'Gagal memeriksa status media.');
                    }

                    const status = result.processing_status;
                    if (status === 'ready' || status === 'failed') {
                        fdProgressBar.classList.remove('fd-is-processing');
                        fdProgressBar.style.removeProperty('animation');
                        fdProgressBar.style.width = '100%';

                        fdProgressBar.style.background = status === 'ready'
                            ? 'var(--primary)'
                            : '#F23F42';
                        fdUpdatePortfolioCard(elements, result);

                        if (status === 'ready') {
                            fdProgressStatus.textContent = 'Upload selesai!';
                            fdSetUploadProgress(100, 'Kamu tetap berada di halaman Dashboard Freelancer.');
                            fdShowUploadFeedback('Portofolio berhasil diunggah dan siap digunakan.', true);
                        } else {
                            fdProgressStatus.textContent = 'Optimasi gagal';
                            fdProgressDetail.textContent = 'File asli tetap disimpan. Cek konfigurasi FFmpeg atau log server.';
                            fdShowUploadFeedback('Optimasi gagal. File asli tetap dipertahankan.');
                        }
                        return;
                    }

                    fdProgressStatus.textContent = status === 'processing'
                        ? 'Sedang mengoptimalkan media...'
                        : 'Menunggu antrean optimasi...';
                    fdProgressPercent.textContent = '...';
                    fdProgressBar.style.removeProperty('animation');
                    fdProgressBar.style.removeProperty('background');
                    fdProgressBar.classList.add('fd-is-processing');
                    fdProgressDetail.textContent = 'Upload selesai. Proses optimasi berjalan di server.';
                } catch (error) {
                    fdProgressDetail.textContent = error.message || 'Belum dapat memeriksa status media.';
                }

                await new Promise(resolve => setTimeout(resolve, 2000));
            }

            fdProgressStatus.textContent = 'Masih diproses di server';
            fdProgressDetail.textContent = 'Pemrosesan belum selesai. Periksa kembali statusnya nanti.';
        }

        fdUploadForm.addEventListener('submit', async event => {
            event.preventDefault();
            if (fdUploading) return;
            if (cropPending) {
                fdShowUploadFeedback('Selesaikan crop thumbnail terlebih dahulu.');
                return;
            }

            const file = portfolioMediaInput.files?.[0];
            if (!file) {
                fdShowUploadFeedback('Pilih file terlebih dahulu.');
                return;
            }

            if (file.size > FD_MAX_UPLOAD_SIZE) {
                fdShowUploadFeedback('Maksimal ukuran file adalah 150 MB.');
                return;
            }

            const isVideoUpload = file.type.startsWith('video/');
            if (isVideoUpload && !portfolioThumbnailInput?.files?.[0]) {
                fdShowUploadFeedback('Pilih frame video atau upload thumbnail pengganti di menu crop terlebih dahulu.');
                return;
            }

            await portfolioAspectPromise;
            const submitButton = fdUploadForm.querySelector('button[type="submit"]');
            if (!submitButton) return;

            const originalText = submitButton.textContent;
            const formData = new FormData(fdUploadForm);
            const xhr = new XMLHttpRequest();

            fdUploading = true;
            submitButton.disabled = true;
            submitButton.textContent = 'Mengupload...';
            fdProgressPanel.hidden = false;
            fdUploadFeedback.style.display = 'none';
            fdProgressBar.style.animation = 'none';
            fdSetUploadProgress(0, 'Jangan tutup halaman sampai upload selesai.');
            fdProgressStatus.textContent = 'Mengupload file...';

            xhr.open('POST', fdUploadForm.action, true);
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

            xhr.upload.addEventListener('progress', uploadEvent => {
                if (!uploadEvent.lengthComputable) return;
                const percent = Math.round(uploadEvent.loaded / uploadEvent.total * 100);
                fdSetUploadProgress(
                    percent,
                    `${fdFormatSize(uploadEvent.loaded)} dari ${fdFormatSize(uploadEvent.total)} terkirim.`
                );
            });

            xhr.onload = async () => {
                let result = {};
                try {
                    result = JSON.parse(xhr.responseText);
                } catch (error) {
                    // Server mungkin mengirim halaman HTML, misalnya saat sesi habis.
                }

                if (xhr.status < 200 || xhr.status >= 300) {
                    fdUploading = false;
                    submitButton.disabled = false;
                    submitButton.textContent = originalText;

                    let message = result.message || 'Upload gagal. Periksa ukuran file dan koneksi.';
                    if (result.errors) {
                        message = Object.values(result.errors).flat().join(' ');
                    }
                    if (xhr.status === 413) {
                        message = 'File atau data upload melewati batas server. Maksimal file adalah 150 MB.';
                    }

                    fdProgressBar.classList.remove('fd-is-processing');
                    fdProgressBar.style.removeProperty('animation');
                    fdProgressBar.style.background = '#F23F42';

                    fdProgressStatus.textContent = 'Upload gagal';
                    fdProgressDetail.textContent = message;
                    fdShowUploadFeedback(message);

                    fdProgressBar.classList.remove('fd-is-processing');

                    fdProgressBar.style.animation = 'none';
                    fdProgressBar.style.background = '#F23F42';
                    return;
                }

                const item = result.item;
                if (!item) {
                    fdUploading = false;
                    submitButton.disabled = false;
                    submitButton.textContent = originalText;
                    fdProgressStatus.textContent = 'Upload diterima';
                    fdSetUploadProgress(100, result.message || 'Server menerima upload.');
                    fdShowUploadFeedback(result.message || 'Upload berhasil.', true);
                    return;
                }

                fdSetUploadProgress(100, 'File berhasil dikirim. Menyiapkan pemrosesan media...');
                fdUploadForm.reset();
                clearPortfolioMediaPreview();
                if (portfolioPairSelect) {
                    portfolioPairSelect.dispatchEvent(new Event('change'));
                }
                if (fdCompressionHint) {
                    fdCompressionHint.textContent = 'File di atas 50 MB akan dioptimalkan otomatis sebelum disimpan.';
                    fdCompressionHint.style.color = '#e5b85c';
                }

                const elements = fdCreatePortfolioCard(item);
                fdProgressStatus.textContent = 'Upload selesai. Memeriksa status media...';

                try {
                    await fdWaitForProcessing(item, elements);
                } finally {
                    fdUploading = false;
                    submitButton.disabled = false;
                    submitButton.textContent = originalText;
                }
            };

            xhr.onerror = () => {
                fdUploading = false;
                submitButton.disabled = false;
                submitButton.textContent = originalText;
                fdProgressStatus.textContent = 'Koneksi terputus';
                fdShowUploadFeedback('Koneksi terputus ketika mengunggah. Periksa internet dan coba kembali.');
            };

            xhr.onabort = () => {
                fdUploading = false;
                submitButton.disabled = false;
                submitButton.textContent = originalText;
                fdProgressStatus.textContent = 'Upload dibatalkan';
                fdShowUploadFeedback('Upload dibatalkan.');
            };

            xhr.send(formData);
        });
    }

    // -----------------------------------------
    // Portfolio edit/delete management menu
    // -----------------------------------------
    const editModal = document.getElementById('fdPortfolioEditModal');
    const editForm = document.getElementById('fdPortfolioEditForm');
    if (editModal && editModal.parentElement !== document.body) document.body.appendChild(editModal);
    let editPreviousFocus = null;

    function closePortfolioEdit() {
        if (!editModal?.classList.contains('open')) return;
        editModal.classList.remove('open');
        editModal.setAttribute('aria-hidden', 'true');
        syncPortfolioModalLock();
        editPreviousFocus?.focus?.();
        editPreviousFocus = null;
    }

    const editPairSelect = document.getElementById('fdPortfolioEditPair');
    editPairSelect?.addEventListener('change', () => {
        const [mainId, subId] = editPairSelect.value.split(':');
        document.getElementById('fdPortfolioEditMainCategory').value = mainId || '';
        document.getElementById('fdPortfolioEditSubCategory').value = subId || '';
        const mainSlug = editPairSelect.selectedOptions[0]?.dataset.mainSlug || '';
        const editThumbnailField = document.getElementById('fdPortfolioEditThumbnailField');
        if (editThumbnailField) editThumbnailField.hidden = ['foto', 'gambar'].includes(mainSlug);
        syncEditThumbnailFields();
        if (['audio', 'musik'].includes(mainSlug)) {
            document.getElementById('fdPortfolioEditAspectRatio').value = '1';
        } else if (editCurrentMediaKind === 'video') {
            document.getElementById('fdPortfolioEditAspectRatio').value = String(editCurrentMediaRatio || 1.5);
        }
    });

    editForm?.addEventListener('submit', (event) => {
        const [mainId, subId] = editPairSelect?.value.split(':') || [];
        document.getElementById('fdPortfolioEditMainCategory').value = mainId || '';
        document.getElementById('fdPortfolioEditSubCategory').value = subId || '';
        if (cropPending) {
            event.preventDefault();
            alert('Selesaikan crop terlebih dahulu sebelum menyimpan perubahan.');
            return;
        }
        if (editForm.action.endsWith('#')) {
            event.preventDefault();
            alert('Pilih karya yang ingin diedit terlebih dahulu.');
        }
    });

    document.addEventListener('click', event => {
        const editButton = event.target.closest('[data-edit-portfolio]');
        if (editButton) {
            const card = editButton.closest('.fd-work-card');
            if (!card || !editForm || !editModal) return;
            editForm.action = card.dataset.updateUrl || '#';
            editForm.dataset.updateUrl = card.dataset.updateUrl || '';
            document.getElementById('fdPortfolioEditTitleInput').value = card.dataset.title || '';
            document.getElementById('fdPortfolioEditDescription').value = card.dataset.description || '';
            document.getElementById('fdPortfolioEditVisibility').value = card.dataset.visibility || 'public';
            document.getElementById('fdPortfolioEditAspectRatio').value = card.dataset.aspectRatio || '1';
            document.getElementById('fdPortfolioEditSensitive').checked = card.dataset.sensitive === '1';
            const pair = `${card.dataset.mainCategoryId}:${card.dataset.subCategoryId}`;
            document.getElementById('fdPortfolioEditPair').value = pair;
            const [mainId, subId] = pair.split(':');
            document.getElementById('fdPortfolioEditMainCategory').value = mainId || '';
            document.getElementById('fdPortfolioEditSubCategory').value = subId || '';
            const editPairSelect = document.getElementById('fdPortfolioEditPair');
            const currentMediaKind = card.dataset.mediaType || '';
            editCurrentMediaKind = currentMediaKind === 'mixed' ? 'video' : currentMediaKind;
            editCurrentMediaRatio = Math.min(10, Math.max(.1, Number(card.dataset.aspectRatio) || 1.5));
            const supportedKinds = {
                foto: ['image'],
                gambar: ['image'],
                video: ['video'],
                animasi: ['image', 'video'],
                audio: ['audio'],
                musik: ['audio']
            };
            Array.from(editPairSelect?.options || []).forEach(option => {
                const isCurrentPair = option.value === pair;
                const supported = supportedKinds[option.dataset.mainSlug] || [];
                option.disabled = !isCurrentPair && (
                    currentMediaKind === 'mixed'
                        ? option.dataset.mainSlug !== 'animasi'
                        : !supported.includes(currentMediaKind)
                );
            });
            if (editThumbnailInput) editThumbnailInput.value = '';
            const editPreview = document.getElementById('fdEditMusicCoverPreview');
            const editPreviewImage = document.getElementById('fdEditMusicCoverPreviewImage');
            if (editPreviewImage?.dataset.objectUrl) URL.revokeObjectURL(editPreviewImage.dataset.objectUrl);
            if (editPreview) editPreview.hidden = true;
            syncEditThumbnailFields();
            const editMusicCoverText = document.getElementById('fdEditMusicCoverText');
            if (editMusicCoverText) editMusicCoverText.value = card.dataset.title || '';
            editPreviousFocus = document.activeElement;
            editModal.classList.add('open');
            editModal.setAttribute('aria-hidden', 'false');
            syncPortfolioModalLock();
            requestAnimationFrame(() => editModal.querySelector('input[name="title"]')?.focus());
            event.preventDefault();
            return;
        }

        if (event.target.closest('[data-close-portfolio-edit]') || event.target === editModal) {
            closePortfolioEdit();
        }

        const menu = event.target.closest('.fd-portfolio-card-menu');
        document.querySelectorAll('.fd-portfolio-card-menu[open]').forEach(openMenu => {
            if (openMenu !== menu) openMenu.removeAttribute('open');
        });
    }, { signal: window.creativoPageController?.signal });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closePortfolioEdit();
    }, { signal: window.creativoPageController?.signal });

    // -----------------------------------------
    // Pricing addon builder
    // -----------------------------------------
    const addAddonButton = document.getElementById('fdAddAddon');
    const addonList = document.getElementById('fdAddonList');
    let addonIndex = 0;

    if (addonList) {
        addonList.addEventListener('click', event => {
            const button = event.target.closest('.fd-remove-addon');
            if (!button) return;
            button.closest('.fd-addon-entry').remove();
        });
    }

    if (addAddonButton) {
        addAddonButton.addEventListener('click', () => {
            const nameInput = document.getElementById('fdAddonName');
            const priceInput = document.getElementById('fdAddonPrice');
            const name = nameInput.value.trim();
            const price = Number(priceInput.value);

            if (name.length < 2 || !Number.isInteger(price) || price < 1) {
                alert('Isi nama add-on dan harga yang valid.');
                return;
            }

            const row = document.createElement('div');
            row.className = 'fd-addon-item fd-addon-entry';

            const nameField = document.createElement('input');
            nameField.type = 'hidden';
            nameField.name = `addons[${addonIndex}][name]`;
            nameField.value = name;

            const priceField = document.createElement('input');
            priceField.type = 'hidden';
            priceField.name = `addons[${addonIndex}][price_idr]`;
            priceField.value = String(price);

            const label = document.createElement('span');
            label.textContent = `${name} · Rp${price.toLocaleString('id-ID')}`;

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'fd-remove-addon';
            remove.textContent = 'Hapus';
            remove.style.cssText = 'border:0;background:none;color:#ff8588;cursor:pointer;font-size:10px';

            row.append(nameField, priceField, label, remove);
            addonList.appendChild(row);

            addonIndex++;
            nameInput.value = '';
            priceInput.value = '';
        });
    }

    // -----------------------------------------
    // Commission open/close reason
    // -----------------------------------------
    const isOpen = document.getElementById('fdIsOpen');
    const closedReason = document.getElementById('fdClosedReasonWrap');
    const openLabel = document.getElementById('fdOpenLabel');

    if (isOpen && closedReason) {
        isOpen.addEventListener('change', () => {
            closedReason.hidden = isOpen.checked;
            if (openLabel) {
                openLabel.textContent = isOpen.checked
                    ? 'Komisi dibuka untuk pemesanan'
                    : 'Komisi ditutup sementara';
            }
        });
    }
})();
</script>
@endpush


@push('scripts')
<script>
(() => {
    const params = new URLSearchParams(window.location.search);
    const editId = params.get('edit_item');
    if (!editId) return;

    const openPortfolioEditor = () => {
        const card = Array.from(document.querySelectorAll('.fd-work-card[data-portfolio-id]'))
            .find((item) => String(item.dataset.portfolioId) === String(editId));
        const editButton = card?.querySelector('[data-edit-portfolio]');
        if (!editButton) return;

        editButton.click();
        params.delete('edit_item');
        const query = params.toString();
        const nextUrl = `${window.location.pathname}${query ? `?${query}` : ''}${window.location.hash}`;
        window.history.replaceState(window.history.state, '', nextUrl);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => requestAnimationFrame(openPortfolioEditor), { once: true });
    } else {
        requestAnimationFrame(() => requestAnimationFrame(openPortfolioEditor));
    }
})();
</script>
@endpush


@push('scripts')
<script>
(() => {
    const nav = document.querySelector('[data-fd-tab-nav]');
    const viewport = document.querySelector('[data-fd-tab-viewport]');
    const track = document.querySelector('[data-fd-tab-track]');
    if (!nav || !viewport || !track || nav.dataset.ready === '1') return;
    nav.dataset.ready = '1';

    const tabs = Array.from(nav.querySelectorAll('[data-fd-tab]'));
    const panels = Array.from(track.querySelectorAll('[data-fd-tab-panel]'));
    const panelMap = new Map(panels.map(panel => [panel.dataset.fdTabPanel, panel]));
    const validTabs = tabs.filter(tab => panelMap.has(tab.dataset.fdTab));
    if (!validTabs.length) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let activeName = new URLSearchParams(location.search).get('tab')
        || validTabs.find(tab => tab.classList.contains('active'))?.dataset.fdTab
        || validTabs[0].dataset.fdTab;
    if (!panelMap.has(activeName)) activeName = validTabs[0].dataset.fdTab;
    let activeIndex = validTabs.findIndex(tab => tab.dataset.fdTab === activeName);
    let pointerStart = null;
    let horizontalDrag = false;
    let suppressClick = false;

    const updateUrl = (name, replace = false) => {
        const url = new URL(location.href);
        url.searchParams.set('tab', name);
        const state = { ...(history.state || {}), fdPersistentDashboard: true, fdTab: name };
        history[replace ? 'replaceState' : 'pushState'](state, '', url);
    };

    const positionTrack = (animate = true, dragOffset = 0) => {
        if (!animate || reducedMotion) track.style.transition = 'none';
        else track.style.removeProperty('transition');
        const x = (-activeIndex * viewport.clientWidth) + dragOffset;
        track.style.transform = `translate3d(${x}px,0,0)`;
        if (!animate || reducedMotion) requestAnimationFrame(() => track.style.removeProperty('transition'));
    };

    const syncPanels = () => {
        validTabs.forEach(tab => {
            const selected = tab.dataset.fdTab === activeName;
            tab.classList.toggle('active', selected);
            tab.setAttribute('aria-selected', selected ? 'true' : 'false');
            tab.tabIndex = selected ? 0 : -1;
            const panel = panelMap.get(tab.dataset.fdTab);
            if (panel) {
                panel.setAttribute('aria-hidden', selected ? 'false' : 'true');
                panel.inert = !selected;
            }
        });
        window.creativoFreelancerDashboardActiveTab = activeName;
        positionTrack(true);
    };

    const activate = (name, options = {}) => {
        if (!panelMap.has(name)) return;
        if (name === activeName) {
            if (options.scrollTopOnRepeat !== false) window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
            return;
        }
        activeName = name;
        activeIndex = validTabs.findIndex(tab => tab.dataset.fdTab === name);
        syncPanels();
        if (options.updateHistory !== false) updateUrl(name, Boolean(options.replace));
    };

    nav.addEventListener('click', event => {
        const tab = event.target.closest('[data-fd-tab]');
        if (!tab) return;
        event.preventDefault();
        activate(tab.dataset.fdTab);
    });

    document.addEventListener('click', event => {
        const shortcut = event.target.closest('[data-fd-tab-shortcut]');
        if (!shortcut) return;
        const name = shortcut.dataset.fdTabShortcut;
        if (!panelMap.has(name)) return;
        event.preventDefault();
        activate(name);
    });

    nav.addEventListener('keydown', event => {
        if (!['ArrowLeft','ArrowRight','Home','End'].includes(event.key)) return;
        event.preventDefault();
        let next = activeIndex;
        if (event.key === 'ArrowLeft') next = Math.max(0, activeIndex - 1);
        if (event.key === 'ArrowRight') next = Math.min(validTabs.length - 1, activeIndex + 1);
        if (event.key === 'Home') next = 0;
        if (event.key === 'End') next = validTabs.length - 1;
        const tab = validTabs[next];
        activate(tab.dataset.fdTab);
        tab.focus();
    });

    viewport.addEventListener('pointerdown', event => {
        if (!['touch','pen'].includes(event.pointerType) || event.isPrimary === false) return;
        pointerStart = { x:event.clientX, y:event.clientY, id:event.pointerId };
        horizontalDrag = false;
    }, { passive:true });

    viewport.addEventListener('pointermove', event => {
        if (!pointerStart || event.pointerId !== pointerStart.id) return;
        const dx = event.clientX - pointerStart.x;
        const dy = event.clientY - pointerStart.y;
        if (!horizontalDrag) {
            if (Math.abs(dx) < 10 || Math.abs(dx) <= Math.abs(dy) * 1.2) return;
            horizontalDrag = true;
            track.style.transition = 'none';
            try { viewport.setPointerCapture(event.pointerId); } catch (_) {}
        }
        if (event.cancelable) event.preventDefault();
        const edge = (activeIndex === 0 && dx > 0) || (activeIndex === validTabs.length - 1 && dx < 0);
        positionTrack(false, dx * (edge ? .25 : 1));
    }, { passive:false });

    const finishSwipe = event => {
        if (!pointerStart || (event && event.pointerId !== pointerStart.id)) return;
        if (horizontalDrag) {
            const dx = (event?.clientX ?? pointerStart.x) - pointerStart.x;
            const threshold = Math.max(48, viewport.clientWidth * .16);
            suppressClick = true;
            requestAnimationFrame(() => { suppressClick = false; });
            if (Math.abs(dx) >= threshold) {
                const next = dx < 0 ? Math.min(validTabs.length - 1, activeIndex + 1) : Math.max(0, activeIndex - 1);
                if (next !== activeIndex) activate(validTabs[next].dataset.fdTab);
                else positionTrack(true);
            } else positionTrack(true);
        }
        pointerStart = null;
        horizontalDrag = false;
    };
    viewport.addEventListener('pointerup', finishSwipe, { passive:true });
    viewport.addEventListener('pointercancel', () => {
        pointerStart = null;
        horizontalDrag = false;
        positionTrack(true);
    }, { passive:true });
    viewport.addEventListener('click', event => {
        if (!suppressClick) return;
        event.preventDefault();
        event.stopPropagation();
    }, true);

    window.addEventListener('popstate', event => {
        if (!event.state?.fdPersistentDashboard) return;
        event.stopImmediatePropagation();
        const name = new URLSearchParams(location.search).get('tab') || 'profile';
        activate(name, { updateHistory:false, scrollTopOnRepeat:false });
    }, true);

    if (!history.state?.fdPersistentDashboard) updateUrl(activeName, true);
    syncPanels();
    positionTrack(false);
    window.addEventListener('resize', () => positionTrack(false), { passive:true });
})();
</script>
@endpush

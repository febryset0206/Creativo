@extends('layouts.app')

@section('title', 'Profil Freelancer')
@section('page-title', 'Profil Freelancer')

@push('styles')
<style>
    .fpv-wrap{width:100%;max-width:1380px;margin:0 auto}
    .fpv-toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:18px}
    .fpv-button{min-height:40px;display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:0 13px;border:1px solid var(--border);border-radius:11px;background:var(--bg-surface);color:var(--text-primary);font-size:11px;font-weight:750;transition:.15s}
    .fpv-button:hover{background:var(--bg-raised)}
    .fpv-button.primary{background:var(--primary);border-color:var(--primary);color:#fff}
    .fpv-button.primary:hover{background:var(--primary-hover)}
    .fpv-notice{padding:12px 14px;margin-bottom:16px;border:1px solid rgba(240,178,50,.35);border-radius:12px;background:rgba(240,178,50,.09);color:var(--text-primary);font-size:11px;line-height:1.7}
    .fpv-hero{overflow:hidden;border:1px solid var(--border);border-radius:20px;background:var(--bg-surface)}
    .fpv-banner{height:210px;position:relative;overflow:hidden;background:linear-gradient(120deg,#22253a,#34304b 55%,#252b35)}
    .fpv-banner img{width:100%;height:100%;display:block;object-fit:cover}
    .fpv-banner:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.04) 18%,rgba(0,0,0,.28) 58%,var(--bg-surface) 100%)}
    .fpv-hero-body{padding:0 22px 22px}
    .fpv-identity-row{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-top:-52px;position:relative;z-index:2}
    .fpv-identity{display:flex;align-items:flex-end;gap:14px;min-width:0}
    .fpv-avatar{width:94px;height:94px;display:grid;place-items:center;overflow:hidden;flex-shrink:0;border:4px solid var(--bg-surface);border-radius:50%;background:linear-gradient(135deg,#5865f2,#a855f7);color:#fff;font-size:30px;font-weight:850}
    .fpv-avatar img{width:100%;height:100%;object-fit:cover}
    .fpv-name-wrap{min-width:0;margin-top:12px;padding-bottom:0}
    .fpv-name-line{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
    .fpv-name{margin:0;font-size:24px;font-weight:850;letter-spacing:-.5px;overflow-wrap:anywhere}
    .fpv-handle{margin:4px 0 0;color:var(--text-muted);font-size:12px}
    .fpv-verified{padding:4px 8px;border:1px solid rgba(88,101,242,.35);border-radius:20px;background:rgba(88,101,242,.12);color:#9ba5ff;font-size:10px;font-weight:800}
    .fpv-identity-actions{display:flex;align-items:center;justify-content:flex-end;flex-shrink:0;margin-left:auto}
    .fpv-social-actions{gap:7px;flex-wrap:wrap}
    .fpv-identity-actions .fpv-social-btn{min-height:34px;padding:0 11px;border-radius:10px;font-size:10px}
    .fpv-identity-actions .fpv-recommend-total{min-height:34px;padding:0 10px;gap:6px;border-radius:10px;font-size:10px}
    .fpv-identity-actions .fpv-recommend-total strong,.fpv-identity-actions .fpv-social-count{min-width:20px;min-height:20px;padding:0 5px;font-size:9px}
    .fpv-recommend-total{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:44px;padding:0 14px;border:1px solid rgba(120,86,255,.38);border-radius:999px;background:rgba(120,86,255,.13);color:#c4b5fd;font-size:12px;font-weight:850;white-space:nowrap}.fpv-recommend-total strong{display:inline-grid;min-width:24px;min-height:24px;place-items:center;padding:0 7px;border-radius:999px;background:rgba(120,86,255,.24);color:#fff;font-size:11px;font-variant-numeric:tabular-nums}
    .fpv-action-form{margin:0}
    .fpv-social-btn{min-height:44px;display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:0 15px;border:1px solid transparent;border-radius:999px;font-size:12px;font-weight:800;white-space:nowrap;transition:background .15s,opacity .15s}
    .fpv-social-btn:focus-visible{outline:3px solid rgba(88,101,242,.35);outline-offset:2px}
    .fpv-social-btn.follow{background:var(--action-accent,var(--primary));color:#fff}
    .fpv-social-btn.follow:hover{opacity:.9}
    .fpv-social-btn.follow.active{background:var(--bg-raised);border-color:var(--border-strong,var(--border));color:var(--text-primary)}
    .fpv-social-btn.recommend{background:var(--action-tonal-bg,var(--bg-raised));color:var(--text-primary)}
    .fpv-social-btn.recommend:hover{background:var(--bg-selected,var(--bg-raised))}
    .fpv-social-btn.recommend.active{background:#7856FF;color:#fff}
    .fpv-social-count{display:inline-grid;min-width:25px;min-height:25px;place-items:center;padding:0 7px;border-radius:20px;background:rgba(0,0,0,.18);font-size:10px;font-variant-numeric:tabular-nums}
    .fpv-social-btn{cursor:pointer;transform:translateZ(0)}
    .fpv-recommend-total{cursor:default}
    .fpv-social-btn:disabled{opacity:.68;cursor:wait}
    .fpv-social-btn.is-updating{pointer-events:none}
    .fpv-social-btn.is-pop{animation:fpv-button-pop .38s cubic-bezier(.2,.85,.25,1.35)}
    .fpv-social-count.is-pop{animation:fpv-count-pop .42s cubic-bezier(.2,.85,.25,1.45)}
    @keyframes fpv-button-pop{0%{transform:scale(1)}45%{transform:scale(1.075)}100%{transform:scale(1)}}
    @keyframes fpv-count-pop{0%{transform:scale(.75);opacity:.5}55%{transform:scale(1.22)}100%{transform:scale(1);opacity:1}}
    /* Single floating notification: centered at the top, clear of the page edges. */
    .fpv-toast-host{position:fixed;z-index:99999;top:calc(env(safe-area-inset-top,0px) + 24px);left:50%;width:min(420px,calc(100vw - 32px));transform:translateX(-50%);pointer-events:none}
    .fpv-toast{display:flex;align-items:center;gap:11px;padding:13px 16px;border:1px solid rgba(99,102,241,.35);border-radius:14px;background:rgba(27,27,36,.96);box-shadow:0 16px 45px rgba(0,0,0,.32);color:#f8fafc;font-size:12px;font-weight:700;line-height:1.5;backdrop-filter:blur(16px);opacity:0;transform:translate3d(0,-16px,0) scale(.97);transition:opacity .24s ease,transform .32s cubic-bezier(.2,.8,.2,1)}
    .fpv-toast.is-visible{opacity:1;transform:translate3d(0,0,0) scale(1)}
    .fpv-toast.is-leaving{opacity:0;transform:translate3d(0,-12px,0) scale(.97)}
    .fpv-toast-icon{width:28px;height:28px;display:grid;place-items:center;flex:0 0 28px;border-radius:50%;background:rgba(99,102,241,.2);color:#c4b5fd;font-size:15px}
    .fpv-toast.error{border-color:rgba(239,68,68,.4)}.fpv-toast.error .fpv-toast-icon{background:rgba(239,68,68,.16);color:#fca5a5}
    @media(max-width:700px){.fpv-tabs{top:57px;scroll-margin-top:69px}}
    @media(max-width:650px){.fpv-toast-host{top:calc(env(safe-area-inset-top,0px) + 14px);width:calc(100vw - 28px)}.fpv-identity-row{gap:8px}.fpv-identity-actions{width:auto;max-width:calc(100% - 90px);justify-content:flex-end}.fpv-identity-actions .fpv-social-btn{min-height:32px;padding:0 9px;font-size:9px}.fpv-name-wrap{margin-top:10px}}
    @media(prefers-reduced-motion:reduce){.fpv-social-btn,.fpv-toast{animation:none!important;transition:none!important}}
    .fpv-feedback{padding:11px 14px;margin-bottom:14px;border:1px solid var(--border);border-radius:11px;background:var(--bg-surface);color:var(--text-primary);font-size:12px;line-height:1.6}
    .fpv-feedback.success{border-color:rgba(35,165,90,.3);background:rgba(35,165,90,.08)}
    .fpv-feedback.error{border-color:rgba(242,63,66,.3);background:rgba(242,63,66,.08)}
    .fpv-bio{max-width:850px;margin:17px 0;color:var(--text-secondary);font-size:13px;line-height:1.8;white-space:normal}
    .fpv-category-list,.fpv-status-list,.fpv-tag-list{display:flex;flex-wrap:wrap;gap:6px}
    .fpv-category{display:inline-flex;align-items:center;flex-wrap:wrap;gap:5px;padding:5px 8px;border:1px solid var(--border);border-radius:9px;background:var(--bg-raised);font-size:9px;line-height:1.4}
    .fpv-category strong{font-weight:850}
    .fpv-category span{color:var(--text-secondary)}
    .fpv-status{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border:1px solid var(--border);border-radius:30px;background:var(--bg-raised);color:var(--text-secondary);font-size:10px;font-weight:750}
    .fpv-status.open{border-color:rgba(35,165,90,.3);background:rgba(35,165,90,.1);color:#54c987}
    .fpv-status.closed{border-color:rgba(240,178,50,.3);background:rgba(240,178,50,.1);color:#e9bd59}
    .fpv-status.hidden{color:var(--text-muted)}
    .fpv-section-label{margin:17px 0 8px;color:var(--text-muted);font-size:10px;font-weight:850;letter-spacing:.5px;text-transform:uppercase}
    .fpv-tag{display:inline-flex;align-items:center;min-height:27px;padding:4px 8px;border:1px solid var(--border);border-radius:8px;background:var(--bg-raised);color:var(--text-primary);font-size:9px;font-weight:650}
    .fpv-tag.wont{border-color:rgba(240,178,50,.3);background:rgba(240,178,50,.08);color:#e9bd59}
    .fpv-tag-empty{color:var(--text-muted);font-size:10px}
    .fpv-content{margin-top:20px}
    .fpv-tabs{position:sticky;top:66px;z-index:19;background:var(--bg-canvas);scroll-margin-top:78px;display:flex;align-items:stretch;gap:19px;overflow-x:auto;overflow-y:hidden;border-bottom:1px solid var(--border);scrollbar-width:none;overscroll-behavior-x:contain}
    .fpv-tabs::-webkit-scrollbar{display:none}
    .fpv-tab{min-height:47px;display:inline-flex;align-items:center;align-self:stretch;flex:0 0 auto;position:relative;padding:0 2px;border:0;background:transparent;color:var(--text-muted);font:inherit;font-size:12px;font-weight:750;white-space:nowrap;cursor:pointer;transition:color .18s ease}
    .fpv-tab:hover{color:var(--text-primary)}
    .fpv-tab.active{color:var(--text-primary)}
    .fpv-tab:focus-visible{outline:2px solid var(--primary);outline-offset:-3px;border-radius:5px}
    .fpv-tab-indicator{position:absolute;left:0;bottom:0;width:0;height:3px;border-radius:5px;background:var(--primary);transform:translate3d(0,0,0);transition:transform .46s cubic-bezier(.22,.68,0,1),width .46s cubic-bezier(.22,.68,0,1);pointer-events:none;will-change:transform,width}
    .fpv-tab-viewport{width:100%;min-height:0;overflow:hidden;position:relative;touch-action:pan-y pinch-zoom;overscroll-behavior-x:contain;overflow-anchor:none}
    .fpv-tab-track{display:flex;align-items:stretch;gap:0;width:100%;transform:translate3d(0,0,0);transition:transform .48s cubic-bezier(.22,.68,0,1);will-change:transform;overflow-anchor:none}
    .fpv-tab-panel{flex:0 0 100%;width:100%;max-width:100%;min-width:0;align-self:stretch;padding:0 12px;box-sizing:border-box;overflow-anchor:none}
    .fpv-tab-panel[aria-hidden="true"]{pointer-events:none}
    .fpv-panel{margin-top:16px}
    .fpv-wrap{overflow-anchor:none}
    .fpv-content{overflow-anchor:none}
    @media(max-width:850px){.fpv-tab-panel{flex-basis:100%;padding-inline:8px}}
    @media(prefers-reduced-motion:reduce){.fpv-tab-indicator,.fpv-tab-track,.fpv-tab{transition:none!important}}
    .fpv-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));align-items:start;gap:10px}
    .fpv-work-card,.fpv-price-card,.fpv-info-card{min-width:0;overflow:hidden;border:1px solid var(--border);border-radius:15px;background:var(--bg-surface)}
    .fpv-work-card{position:relative;overflow:visible;border:0;border-radius:12px;background:transparent}
    .fpv-media{position:relative;width:100%;min-height:0!important;height:auto!important;display:block;overflow:hidden;background:var(--bg-raised);aspect-ratio:var(--portfolio-ratio,1.5)}
    .fpv-media-audio{--portfolio-ratio:1!important;aspect-ratio:1/1!important}
    .fpv-media img,.fpv-media video{width:100%;height:100%;min-height:0;display:block;object-fit:cover}
    .fpv-media-open img,.fpv-media-open video{height:100%;object-fit:cover}
    .fpv-media-caption{position:absolute;right:0;bottom:0;left:0;z-index:4;display:flex;align-items:flex-end;min-height:76px;padding:28px 12px 11px;background:linear-gradient(180deg,transparent 0%,rgba(0,0,0,.22) 34%,rgba(0,0,0,.9) 100%);color:#fff;font-size:12px;font-weight:850;line-height:1.35;text-shadow:0 1px 4px #0009;overflow-wrap:anywhere;pointer-events:none}
    .fpv-media-caption span{display:-webkit-box;overflow:hidden;-webkit-box-orient:vertical;-webkit-line-clamp:2}
    .fpv-media-open{position:absolute;inset:0;display:block;width:100%;height:100%;overflow:hidden;text-decoration:none}
    .fpv-media-open img,.fpv-media-open video{height:100%}
    .fpv-audio-preview{position:relative;display:grid;width:100%;height:100%;min-height:0;place-items:center;overflow:hidden;padding:0;background:linear-gradient(145deg,#30365f 0%,#20243f 52%,#10121e 100%);color:#fff;text-align:center}
    .fpv-media-open>.fpv-audio-preview,.fpv-media>.fpv-audio-preview,.fpv-sensitive-body>.fpv-audio-preview{position:absolute;inset:0;width:100%;height:100%;min-height:100%;margin:0}
    .fpv-audio-preview-note{position:absolute;top:50%;left:50%;display:grid;place-items:center;width:76px;height:76px;margin:0;transform:translate(-50%,-50%);border:1px solid #ffffff35;border-radius:50%;background:#ffffff12;color:#f5f3ff;font-size:42px;line-height:1;text-shadow:0 4px 18px #0007}
    .fpv-audio-preview-meta{width:100%;margin-top:auto;color:#fff;text-align:left;text-shadow:0 2px 9px #000a;overflow-wrap:anywhere}
    .fpv-audio-preview-creator{display:block;margin-bottom:3px;font-size:10px;font-weight:650;opacity:.94}
    .fpv-audio-preview-title{display:-webkit-box;overflow:hidden;-webkit-box-orient:vertical;-webkit-line-clamp:2;font-size:11px;font-weight:800;line-height:1.35}
    .fpv-post-actions{position:absolute;z-index:5;left:50%;bottom:10px;transform:translate(-50%,7px);opacity:0;pointer-events:none;transition:opacity .18s ease,transform .18s ease}
    .fpv-work-card.actions-open .fpv-post-actions{transform:translate(-50%,0);opacity:1;pointer-events:auto}
    .fpv-work-body{display:none!important}
    @media(min-width:900px){.fpv-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
    @media(min-width:1250px){.fpv-grid{grid-template-columns:repeat(5,minmax(0,1fr))}}
    @media(max-width:560px){.fpv-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:7px}.fpv-work-card{border-radius:10px}.fpv-media-caption{min-height:58px;padding:22px 7px 7px;font-size:10px}}
    .fpv-no-media{padding:35px 15px;color:var(--text-muted);font-size:11px;text-align:center}
    .fpv-sensitive{position:absolute;inset:0;width:100%;height:100%;padding:0;background:rgba(240,178,50,.06)}
    .fpv-sensitive summary{padding:10px;border:1px solid rgba(240,178,50,.3);border-radius:9px;color:#e9bd59;font-size:10px;font-weight:750;cursor:pointer;text-align:center}
    .fpv-sensitive-body{position:absolute;inset:0;padding:0;overflow:hidden}
    .fpv-sensitive-body img{width:100%;height:100%;object-fit:cover}
    .fpv-work-body{padding:13px 14px 15px}
    .fpv-work-category{margin:0 0 5px;color:#9ba5ff;font-size:10px;font-weight:750}
    .fpv-work-title{margin:0;color:var(--text-primary);font-size:13px;font-weight:800;overflow-wrap:anywhere}
    .fpv-work-description{margin:7px 0 0;color:var(--text-secondary);font-size:10px;line-height:1.7;white-space:pre-line}
    .fpv-processing{display:inline-flex;margin-top:8px;padding:4px 7px;border-radius:7px;background:var(--bg-raised);color:var(--text-muted);font-size:9px;font-weight:750}
    .fpv-price-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px}
    .fpv-price-card{padding:17px;display:flex;flex-direction:column;gap:10px}
    .fpv-price-top{display:flex;justify-content:space-between;align-items:flex-start;gap:10px}
    .fpv-price-category{margin:0 0 5px;color:#9ba5ff;font-size:10px;font-weight:750}
    .fpv-price-title{margin:0;color:var(--text-primary);font-size:15px;font-weight:850}
    .fpv-price-amount{text-align:right;flex-shrink:0;color:var(--text-primary);font-size:15px;font-weight:850;white-space:nowrap}
    .fpv-price-amount small{display:block;color:var(--text-muted);font-size:9px;font-weight:600}
    .fpv-price-description{margin:0;color:var(--text-secondary);font-size:11px;line-height:1.75;white-space:pre-line}
    .fpv-price-meta{display:flex;flex-wrap:wrap;gap:12px;color:var(--text-muted);font-size:10px}
    .fpv-addon-list{padding-top:10px;border-top:1px solid var(--border)}
    .fpv-addon-title{margin:0 0 7px;color:var(--text-secondary);font-size:10px;font-weight:800}
    .fpv-addon-row{display:flex;justify-content:space-between;gap:12px;margin-top:5px;color:var(--text-muted);font-size:10px}
    .fpv-info-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px}
    .fpv-info-card{padding:17px}
    .fpv-info-card h3{margin:0 0 10px;color:var(--text-primary);font-size:13px;font-weight:850}
    .fpv-info-card p{margin:0;color:var(--text-secondary);font-size:11px;line-height:1.8;white-space:pre-line;overflow-wrap:anywhere}
    .fpv-stat-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
    .fpv-stat{padding:14px;border:1px solid var(--border);border-radius:12px;background:var(--bg-raised)}
    .fpv-stat small{display:block;color:var(--text-muted);font-size:10px}
    .fpv-stat strong{display:block;margin-top:5px;color:var(--text-primary);font-size:19px;font-weight:850}
    .fpv-empty{padding:32px 18px;border:1px dashed var(--border);border-radius:14px;background:var(--bg-surface);color:var(--text-muted);font-size:11px;line-height:1.7;text-align:center}
    @media(max-width:900px){.fpv-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
    @media(max-width:650px){.fpv-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:7px}.fpv-banner{height:150px}.fpv-hero-body{padding:0 14px 17px}.fpv-identity-row{margin-top:-35px;align-items:flex-end}.fpv-identity-actions{width:auto;max-width:calc(100% - 84px);justify-content:flex-end;margin-top:0}.fpv-avatar{width:76px;height:76px;font-size:24px}.fpv-name{font-size:19px}.fpv-name-wrap{padding-bottom:3px}.fpv-price-grid,.fpv-info-grid{grid-template-columns:1fr}.fpv-stat-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.fpv-stat{padding:11px}.fpv-stat strong{font-size:16px}.fpv-toolbar{align-items:stretch}.fpv-toolbar>.fpv-button{width:100%}}
    .fpv-contact-actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:24px}
    .fpv-contact-btn{min-height:48px;display:flex;align-items:center;justify-content:center;gap:8px;padding:0 16px;border:1px solid var(--border-strong,var(--border));border-radius:12px;font-size:12px;font-weight:850;text-decoration:none;transition:background .15s,border-color .15s,transform .15s}
    .fpv-contact-btn:active{transform:scale(.99)}
    .fpv-contact-message{background:var(--bg-raised);color:var(--text-primary)}
    .fpv-contact-message:hover{background:var(--bg-selected);color:var(--text-primary)}
    .fpv-contact-hire{border-color:#26965b;background:#26965b;color:#fff}
    .fpv-contact-hire:hover{border-color:#21834f;background:#21834f;color:#fff}
    .fpv-owner-dashboard-actions{grid-template-columns:minmax(0,1fr);max-width:420px;margin-left:auto;margin-right:auto}
    .fpv-contact-dashboard{width:100%;border-color:var(--primary);background:var(--primary);color:#fff}
    .fpv-contact-dashboard:hover{border-color:var(--primary-hover);background:var(--primary-hover);color:#fff}
    @media(max-width:650px){.fpv-contact-actions{gap:8px;margin-top:20px}.fpv-contact-btn{min-height:46px;padding:0 10px;font-size:11px}}
</style>
@endpush

@section('content')
@php
    $user = $profile->user;

    $avatarUrl = $assetUrl($user->avatar_url);
    $bannerUrl = $assetUrl($profile->banner_url);

    $workStatusLabels = [
        'free' => 'Tidak mengerjakan',
        'sedang_mengerjakan' => 'Sedang Mengerjakan',
        'antrian_penuh' => 'Antrian Penuh',
        'hiatus' => 'Hiatus',
    ];

    // Pemilik dan pengunjung menggunakan URL profil yang sama: /freelancer/{handle}.
    $isOwner = (bool) ($isOwner ?? false);
    $isPublicProfile = !$isOwner;
@endphp

<div class="fpv-wrap">

    <section class="fpv-hero">
        <div class="fpv-banner">
            @if($bannerUrl)
                <img src="{{ $bannerUrl }}" alt="Banner {{ $user->name }}">
            @endif
        </div>

        <div class="fpv-hero-body">
            <div class="fpv-identity-row">
                <div class="fpv-identity">
                    <div class="fpv-avatar">
                        @if($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="Foto profil {{ $user->name }}">
                        @else
                            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                </div>

                <div class="fpv-identity-actions fpv-social-actions" aria-label="Follow dan rekomendasi profil">
                    @if(!$isOwner)
                        @auth
                            <form method="POST" action="{{ route('freelancer.public-profile.follow', ['handle' => $user->handle]) }}" class="fpv-action-form" data-social-form="follow">
                                @csrf
                                <input type="hidden" name="tab" value="{{ $activeTab }}" data-profile-active-tab-input>
                                <button type="submit" class="fpv-social-btn follow {{ ($isFollowing ?? false) ? 'active' : '' }}" aria-pressed="{{ ($isFollowing ?? false) ? 'true' : 'false' }}" data-social-button="follow">
                                    <span data-social-label>{{ ($isFollowing ?? false) ? '✓ Mengikuti' : '+ Follow' }}</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="fpv-social-btn follow">+ Follow</a>
                        @endauth
                    @endif

                    @if($isOwner)
                        <span class="fpv-social-btn recommend active fpv-recommend-total" aria-label="Total rekomendasi publik" title="Total rekomendasi publik">
                            <span aria-hidden="true">✦</span> Recommend <strong class="fpv-social-count" data-recommend-count>{{ number_format($recommendCount ?? 0, 0, ',', '.') }}</strong>
                        </span>
                    @elseif(auth()->check())
                        <form method="POST" action="{{ route('freelancer.public-profile.recommend', ['handle' => $user->handle]) }}" class="fpv-action-form" data-social-form="recommend">
                            @csrf
                            <input type="hidden" name="tab" value="{{ $activeTab }}" data-profile-active-tab-input>
                            <button type="submit" class="fpv-social-btn recommend {{ ($isRecommended ?? false) ? 'active' : '' }}" aria-pressed="{{ ($isRecommended ?? false) ? 'true' : 'false' }}" data-social-button="recommend">
                                <span aria-hidden="true">✦</span>
                                <span data-social-label>{{ ($isRecommended ?? false) ? 'Direkomendasikan' : 'Recommend' }}</span>
                                <strong class="fpv-social-count" data-recommend-count>{{ number_format($recommendCount ?? 0, 0, ',', '.') }}</strong>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="fpv-social-btn recommend">
                            <span aria-hidden="true">✦</span> Recommend
                            <strong class="fpv-social-count" data-recommend-count>{{ number_format($recommendCount ?? 0, 0, ',', '.') }}</strong>
                        </a>
                    @endif
                </div>
            </div>

            <div class="fpv-name-wrap">
                <div class="fpv-name-line">
                    <h1 class="fpv-name" style="color:{{ $profile->role_color ?: 'var(--text-primary)' }}">{{ $user->name }}</h1>
                    @if($profile->is_verified)
                        <span class="fpv-verified">✓ Terverifikasi</span>
                    @endif
                </div>
                <p class="fpv-handle">&#64;{{ $user->handle }}</p>
            </div>

            <p class="fpv-bio">{{ $profile->bio ?: 'Belum ada bio singkat.' }}</p>

            @if($profilePairs->isNotEmpty())
                <div class="fpv-section-label">Kategori Aktif</div>
                <div class="fpv-category-list">
                    @foreach($profilePairs->groupBy('main_category_id') as $mainGroup)
                        @php $mainCategory = $mainGroup->first(); @endphp
                        <div class="fpv-category">
                            <strong style="color:{{ $mainCategory->main_category_color }}">
                                {{ $mainCategory->main_category_name }}:
                            </strong>
                            @foreach($mainGroup as $pair)
                                <span>{{ $pair->sub_category_name }}@if(!$loop->last),@endif</span>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif

            @if($showOpenStatus || $showWorkStatus)
                <div class="fpv-section-label">Status Freelancer</div>
                <div class="fpv-status-list">
                    @if($showOpenStatus)
                        @if($commissionSettings?->is_open ?? true)
                            <span class="fpv-status open">● Komisi Terbuka</span>
                        @else
                            <span class="fpv-status closed">● Komisi Ditutup</span>
                        @endif
                    @endif

                    @if($showWorkStatus)
                        <span class="fpv-status">
                            {{ $workStatusLabels[$commissionSettings?->work_status ?? 'free'] ?? 'Free' }}
                        </span>
                    @endif
                </div>
            @endif

            @if($showOpenStatus && !($commissionSettings?->is_open ?? true) && $commissionSettings?->closed_reason)
                <div class="fpv-notice" style="margin-top:12px;margin-bottom:0">
                    <strong>Alasan komisi ditutup:</strong>
                    {{ $commissionSettings->closed_reason }}
                </div>
            @endif

            <div class="fpv-section-label">Batasan Pekerjaan</div>
            <div class="fpv-info-grid">
                <div>
                    <p class="fpv-section-label" style="margin-top:0;color:#54c987">Do · Bersedia Dikerjakan</p>
                    <div class="fpv-tag-list">
                        @forelse($profile->doTags as $tag)
                            <span class="fpv-tag">{{ $tag->name }}</span>
                        @empty
                            <span class="fpv-tag-empty">Belum ada daftar Do.</span>
                        @endforelse
                    </div>
                </div>
                <div>
                    <p class="fpv-section-label" style="margin-top:0;color:#e9bd59">Won't Do · Tidak Dikerjakan</p>
                    <div class="fpv-tag-list">
                        @forelse($profile->wontDoTags as $tag)
                            <span class="fpv-tag wont">{{ $tag->name }}</span>
                        @empty
                            <span class="fpv-tag-empty">Belum ada daftar Won't Do.</span>
                        @endforelse
                    </div>
                </div>
            </div>

            @if($isOwner)
                <div class="fpv-contact-actions fpv-owner-dashboard-actions" aria-label="Dashboard freelancer">
                    <a href="{{ route('freelancer.dashboard') }}" class="fpv-contact-btn fpv-contact-dashboard">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1.5"></rect><rect x="13" y="3" width="8" height="5" rx="1.5"></rect><rect x="13" y="10" width="8" height="11" rx="1.5"></rect><rect x="3" y="13" width="8" height="8" rx="1.5"></rect></svg>
                        Dashboard Freelancer
                    </a>
                </div>
            @else
                <div class="fpv-contact-actions" aria-label="Hubungi freelancer">
                    <a href="{{ route('chat.open-freelancer', ['freelancer' => $profile->id]) }}" class="fpv-contact-btn fpv-contact-message">
                        <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5z"></path></svg>
                        Message
                    </a>
                    <a href="{{ route('freelancer.hire', ['handle' => $user->handle]) }}" class="fpv-contact-btn fpv-contact-hire">
                        Hire
                    </a>
                </div>
            @endif
        </div>
    </section>

    <section class="fpv-content" id="fpv-profile-content">
        <nav class="fpv-tabs creativo-sticky-tabs" data-profile-tabs aria-label="Bagian profil freelancer" role="tablist">
            <button type="button" class="fpv-tab {{ $activeTab === 'portfolio' ? 'active' : '' }}" data-profile-tab="portfolio" id="fpv-tab-portfolio" aria-controls="fpv-panel-portfolio" role="tab" aria-selected="{{ $activeTab === 'portfolio' ? 'true' : 'false' }}">
                Portofolio ({{ $portfolioItems->count() }})
            </button>
            @if($showPricing)
                <button type="button" class="fpv-tab {{ $activeTab === 'pricing' ? 'active' : '' }}" data-profile-tab="pricing" id="fpv-tab-pricing" aria-controls="fpv-panel-pricing" role="tab" aria-selected="{{ $activeTab === 'pricing' ? 'true' : 'false' }}">
                    Pricing
                </button>
            @endif
            <button type="button" class="fpv-tab {{ $activeTab === 'commission' ? 'active' : '' }}" data-profile-tab="commission" id="fpv-tab-commission" aria-controls="fpv-panel-commission" role="tab" aria-selected="{{ $activeTab === 'commission' ? 'true' : 'false' }}">
                Komisi & ToS
            </button>
            <button type="button" class="fpv-tab {{ $activeTab === 'about' ? 'active' : '' }}" data-profile-tab="about" id="fpv-tab-about" aria-controls="fpv-panel-about" role="tab" aria-selected="{{ $activeTab === 'about' ? 'true' : 'false' }}">
                Tentang
            </button>
            <span class="fpv-tab-indicator" data-profile-tab-indicator aria-hidden="true"></span>
        </nav>

        <div class="fpv-tab-viewport" data-profile-viewport>
            <div class="fpv-tab-track" data-profile-track>
        <section class="fpv-tab-panel" data-profile-panel="portfolio" id="fpv-panel-portfolio" aria-labelledby="fpv-tab-portfolio" tabindex="0" role="tabpanel" aria-hidden="{{ $activeTab === 'portfolio' ? 'false' : 'true' }}" @if($activeTab !== 'portfolio') inert @endif>
            <div class="fpv-panel">
                @if($portfolioItems->isEmpty())
                    <div class="fpv-empty">
                        Belum ada portofolio yang ditambahkan.
                    </div>
                @else
                    <div class="fpv-grid" data-portfolio-post-context>
                        @foreach($portfolioItems as $item)
                            @php
                                $mediaUrl = $assetUrl($item->media_path);
                                $itemMediaKind = $item->media_type === 'mixed'
                                    ? (str_starts_with((string) $item->mime_type, 'video/') ? 'video' : (str_starts_with((string) $item->mime_type, 'audio/') ? 'audio' : 'image'))
                                    : $item->media_type;
                                $thumbnailUrl = $assetUrl($item->thumbnail_path ?: ($itemMediaKind === 'image' ? $item->media_path : null));
                                $mediaRatio = $itemMediaKind === 'audio' ? 1 : max(0.1, (float) ($item->media_aspect_ratio ?: 1.5));
                                $categoryLabel = ($item->mainCategory?->name ?? 'Kategori') . ' · ' . ($item->subCategory?->name ?? 'Umum');
                                $canOpenPost = !$item->is_sensitive
                                    && in_array($item->processing_status, [null, 'ready'], true)
                                    && ($isOwner || (($item->visibility ?? 'public') === 'public' && $profile->is_published));
                                $isPublicCard = !$isOwner;
                            @endphp
                            <article
                                class="fpv-work-card {{ $isPublicCard ? 'fpv-public-card' : '' }}"
                                data-post-id="{{ $item->id }}"
                                style="--portfolio-ratio:{{ $mediaRatio }}"
                                data-media-ratio="{{ $item->media_aspect_ratio ?? '' }}"
                            >
                                <div class="fpv-media {{ $itemMediaKind === 'audio' ? 'fpv-media-audio' : '' }}">
                                    @if($item->is_sensitive && !$isOwner)
                                        <details class="fpv-sensitive">
                                            <summary>Konten sensitif · Klik untuk melihat</summary>
                                            <div class="fpv-sensitive-body">
                                                @if($thumbnailUrl)
                                                    <img src="{{ $thumbnailUrl }}" alt="{{ $item->title }}" loading="lazy">
                                                @else
                                                    <div class="fpv-audio-preview"><span class="fpv-audio-preview-note" aria-hidden="true">♫</span></div>
                                                @endif
                                            </div>
                                        </details>
                                    @elseif($canOpenPost)
                                        <a
                                            class="fpv-media-open"
                                            href="{{ route('portfolio.show', ['item' => $item->id]) }}"
                                            data-post-modal-open
                                            data-post-modal-url="{{ route('portfolio.show', ['item' => $item->id, 'modal' => 1]) }}"
                                            aria-label="Buka postingan {{ $item->title }}"
                                        >
                                            @if($thumbnailUrl)
                                                <img src="{{ $thumbnailUrl }}" alt="{{ $item->title }}" loading="lazy">
                                            @elseif($itemMediaKind === 'audio')
                                                <span class="fpv-audio-preview"><span class="fpv-audio-preview-note" aria-hidden="true">♫</span></span>
                                            @elseif($itemMediaKind === 'video' && $mediaUrl)
                                                <video muted playsinline preload="metadata"><source src="{{ $mediaUrl }}" type="{{ $item->mime_type ?: 'video/mp4' }}"></video>
                                            @else
                                                <span class="fpv-no-media">Thumbnail belum tersedia</span>
                                            @endif
                                        </a>
                                        <div class="fpv-post-actions">
                                            @include('partials.post-action-bar', ['post' => $item, 'variant' => 'overlay'])
                                        </div>
                                    @elseif($thumbnailUrl)
                                        <img src="{{ $thumbnailUrl }}" alt="{{ $item->title }}" loading="lazy">
                                    @elseif($itemMediaKind === 'audio')
                                        <div class="fpv-audio-preview"><span class="fpv-audio-preview-note" aria-hidden="true">♫</span></div>
                                    @else
                                        <div class="fpv-no-media">File media tidak tersedia.</div>
                                    @endif
                                    <span class="fpv-media-caption"><span>{{ $item->title }}</span></span>
                                </div>
                                @include('partials.post-context-menu', ['post' => $item, 'isOwner' => $isOwner])
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        @if($showPricing)
        <section class="fpv-tab-panel" data-profile-panel="pricing" id="fpv-panel-pricing" aria-labelledby="fpv-tab-pricing" tabindex="0" role="tabpanel" aria-hidden="{{ $activeTab === 'pricing' ? 'false' : 'true' }}" @if($activeTab !== 'pricing') inert @endif>
            <div class="fpv-panel">
                @if(!$showPricing)
                    <div class="fpv-empty">
                        Menu Pricing disembunyikan oleh pengaturan privasi profil.
                    </div>
                @elseif($profile->pricing->isEmpty())
                    <div class="fpv-empty">
                        Belum ada paket Pricing yang ditambahkan.
                    </div>
                @else
                    <div class="fpv-price-grid">
                        @foreach($profile->pricing as $package)
                            @php $sampleImageUrl = $assetUrl($package->sample_image_path); @endphp
                            <article class="fpv-price-card">
                                @if($sampleImageUrl)
                                    <img src="{{ $sampleImageUrl }}" alt="Contoh {{ $package->title }}" style="width:100%;max-height:170px;object-fit:cover;border-radius:10px">
                                @endif

                                <div class="fpv-price-top">
                                    <div>
                                        <p class="fpv-price-category">
                                            {{ $package->mainCategory?->name ?? 'Kategori' }} · {{ $package->subCategory?->name ?? 'Umum' }}
                                        </p>
                                        <h2 class="fpv-price-title">{{ $package->title }}</h2>
                                    </div>
                                    <div class="fpv-price-amount">
                                        <small>Mulai dari</small>
                                        Rp{{ number_format($package->base_price_idr, 0, ',', '.') }}
                                    </div>
                                </div>

                                <p class="fpv-price-description">{{ $package->description }}</p>

                                <div class="fpv-price-meta">
                                    <span>◷ Estimasi {{ $package->estimated_days }} hari</span>
                                    <span>↻ Maks. {{ $package->max_revisions }}x revisi</span>
                                </div>

                                @if($package->addons->isNotEmpty())
                                    <div class="fpv-addon-list">
                                        <p class="fpv-addon-title">Add-on Opsional</p>
                                        @foreach($package->addons as $addon)
                                            <div class="fpv-addon-row">
                                                <span>+ {{ $addon->name }}</span>
                                                <strong>Rp{{ number_format($addon->price_idr, 0, ',', '.') }}</strong>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
        @endif

        <section class="fpv-tab-panel" data-profile-panel="commission" id="fpv-panel-commission" aria-labelledby="fpv-tab-commission" tabindex="0" role="tabpanel" aria-hidden="{{ $activeTab === 'commission' ? 'false' : 'true' }}" @if($activeTab !== 'commission') inert @endif>
            <div class="fpv-panel fpv-info-grid">
                <article class="fpv-info-card">
                    <h3>Aturan & Ketentuan (ToS) Komisi</h3>
                    <p>{{ $commissionSettings?->tos_text ?: 'Belum ada ketentuan khusus yang ditulis oleh freelancer.' }}</p>
                </article>

                <article class="fpv-info-card">
                    <h3>Informasi Slot Komisi</h3>
                    <p>
                        Maksimal komisi yang dikerjakan bersamaan: {{ $commissionSettings?->max_slots ?? 5 }}
                        <br>
                        @if($showOpenStatus)
                            Status komisi: {{ ($commissionSettings?->is_open ?? true) ? 'Terbuka' : 'Ditutup' }}
                        @endif
                    </p>

                    @if($commissionSettings?->brief_template)
                        <div style="margin-top:14px">
                            <h3>Template Brief yang Dianjurkan</h3>
                            <p>{{ $commissionSettings->brief_template }}</p>
                        </div>
                    @endif
                </article>
            </div>
        </section>

        <section class="fpv-tab-panel" data-profile-panel="about" id="fpv-panel-about" aria-labelledby="fpv-tab-about" tabindex="0" role="tabpanel" aria-hidden="{{ $activeTab === 'about' ? 'false' : 'true' }}" @if($activeTab !== 'about') inert @endif>
            <div class="fpv-panel">
                <div class="fpv-stat-grid">
                    <div class="fpv-stat">
                        <small>Pasangan Kategori Aktif</small>
                        <strong>{{ $profilePairs->count() }}</strong>
                    </div>
                    <div class="fpv-stat">
                        <small>Portofolio Ditampilkan</small>
                        <strong>{{ $portfolioItems->count() }}</strong>
                    </div>
                    <div class="fpv-stat">
                        <small>Paket Pricing</small>
                        <strong>{{ $showPricing ? $profile->pricing->count() : '—' }}</strong>
                    </div>
                </div>
                <div class="fpv-info-card" style="margin-top:13px">
                    <h3>Tentang Kreator</h3>
                    <p>{{ $profile->bio ?: 'Belum ada deskripsi tentang kreator.' }}</p>
                </div>
            </div>
        </section>
            </div>
        </div>
    </section>
</div>
@include('partials.post-viewer-modal')

@push('scripts')
<script>
(() => {
    const root = document.getElementById('fpv-profile-content');
    if (!root || root.dataset.persistentTabsReady === '1') return;

    const nav = root.querySelector('[data-profile-tabs]');
    const viewport = root.querySelector('[data-profile-viewport]');
    const track = root.querySelector('[data-profile-track]');
    const indicator = root.querySelector('[data-profile-tab-indicator]');
    if (!nav || !viewport || !track || !indicator) return;

    const tabs = Array.from(nav.querySelectorAll('[data-profile-tab]'));
    const panels = Array.from(track.querySelectorAll('[data-profile-panel]'));
    if (!tabs.length || !panels.length) return;

    const panelByName = new Map(panels.map(panel => [panel.dataset.profilePanel, panel]));
    const availableNames = new Set(tabs.map(tab => tab.dataset.profileTab));
    const validTabs = tabs.filter(tab => panelByName.has(tab.dataset.profileTab));
    if (!validTabs.length) return;

    root.dataset.persistentTabsReady = '1';

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const scrollPositions = new Map();
    const activeTabInput = document.querySelectorAll('[data-profile-active-tab-input]');
    let activeName = validTabs.find(tab => tab.classList.contains('active'))?.dataset.profileTab
        || validTabs[0].dataset.profileTab;
    let activeIndex = validTabs.findIndex(tab => tab.dataset.profileTab === activeName);
    let pointerStart = null;
    let horizontalDrag = false;
    let suppressClick = false;

    const panelFor = name => panelByName.get(name);

    function moveIndicator(tab, animate = true) {
        if (!tab) return;
        if (!animate || reducedMotion) indicator.style.transition = 'none';
        else indicator.style.removeProperty('transition');

        indicator.style.width = `${tab.offsetWidth}px`;
        indicator.style.transform = `translate3d(${tab.offsetLeft}px,0,0)`;

        if (!animate || reducedMotion) {
            requestAnimationFrame(() => indicator.style.removeProperty('transition'));
        }
    }

    function updateTabAccessibility() {
        validTabs.forEach(tab => {
            const selected = tab.dataset.profileTab === activeName;
            tab.classList.toggle('active', selected);
            tab.setAttribute('aria-selected', selected ? 'true' : 'false');
            tab.tabIndex = selected ? 0 : -1;

            const panel = panelFor(tab.dataset.profileTab);
            if (panel) {
                panel.setAttribute('aria-hidden', selected ? 'false' : 'true');
                panel.inert = !selected;
            }
        });

        activeTabInput.forEach(input => {
            input.value = activeName;
        });
    }

    function keepTabVisible(tab) {
        const left = tab.offsetLeft;
        const right = left + tab.offsetWidth;
        const visibleLeft = nav.scrollLeft;
        const visibleRight = visibleLeft + nav.clientWidth;

        if (left < visibleLeft) {
            nav.scrollTo({ left: Math.max(0, left - 12), behavior: reducedMotion ? 'auto' : 'smooth' });
        } else if (right > visibleRight) {
            nav.scrollTo({ left: right - nav.clientWidth + 12, behavior: reducedMotion ? 'auto' : 'smooth' });
        }
    }

    function setTrackPosition(index, animate = true) {
        if (!animate || reducedMotion) track.style.transition = 'none';
        else track.style.removeProperty('transition');

        track.style.transform = `translate3d(${-index * 100}%,0,0)`;

        if (!animate || reducedMotion) {
            requestAnimationFrame(() => track.style.removeProperty('transition'));
        }
    }

    function saveCurrentScroll() {
        scrollPositions.set(activeName, window.scrollY || window.pageYOffset || 0);
    }

    function goToTop() {
        scrollPositions.set(activeName, 0);
        window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
    }

    function activateTab(name, options = {}) {
        if (!availableNames.has(name) || !panelByName.has(name)) return;

        if (name === activeName) {
            if (options.resetIfActive !== false) goToTop();
            return;
        }

        saveCurrentScroll();

        const nextTab = validTabs.find(tab => tab.dataset.profileTab === name);
        const nextIndex = validTabs.findIndex(tab => tab.dataset.profileTab === name);
        if (!nextTab || nextIndex < 0) return;

        activeName = name;
        activeIndex = nextIndex;

        updateTabAccessibility();
        moveIndicator(nextTab);
        keepTabVisible(nextTab);
        setTrackPosition(activeIndex, true);

        // Keep the document's current vertical position when switching tabs.
        // Restoring a different window.scrollY here caused a visible up/down snap
        // whenever the destination panel had a different content height.
    }

    validTabs.forEach(tab => {
        tab.addEventListener('click', () => activateTab(tab.dataset.profileTab));
        tab.addEventListener('keydown', event => {
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();

            let nextIndex = activeIndex;
            if (event.key === 'ArrowLeft') nextIndex = Math.max(0, activeIndex - 1);
            if (event.key === 'ArrowRight') nextIndex = Math.min(validTabs.length - 1, activeIndex + 1);
            if (event.key === 'Home') nextIndex = 0;
            if (event.key === 'End') nextIndex = validTabs.length - 1;

            const nextTab = validTabs[nextIndex];
            activateTab(nextTab.dataset.profileTab, { resetIfActive: false });
            nextTab.focus();
        });
    });

    window.addEventListener('scroll', () => {
        scrollPositions.set(activeName, window.scrollY || window.pageYOffset || 0);
    }, { passive: true });

    // Touch/pen swipes move the same persistent panel track; vertical page scrolling remains native.
    viewport.addEventListener('pointerdown', event => {
        if (!['touch', 'pen'].includes(event.pointerType)) return;
        if (event.isPrimary === false) return;

        pointerStart = { x: event.clientX, y: event.clientY, pointerId: event.pointerId };
        horizontalDrag = false;
    }, { passive: true });

    viewport.addEventListener('pointermove', event => {
        if (!pointerStart || event.pointerId !== pointerStart.pointerId) return;

        const deltaX = event.clientX - pointerStart.x;
        const deltaY = event.clientY - pointerStart.y;

        if (!horizontalDrag) {
            if (Math.abs(deltaX) < 9 || Math.abs(deltaX) <= Math.abs(deltaY) * 1.18) return;
            horizontalDrag = true;
            track.style.transition = 'none';
            try { viewport.setPointerCapture(event.pointerId); } catch (_) {}
        }

        if (event.cancelable) event.preventDefault();

        const baseOffset = -activeIndex * viewport.clientWidth;
        const edgeResistance = (activeIndex === 0 && deltaX > 0)
            || (activeIndex === validTabs.length - 1 && deltaX < 0) ? 0.28 : 1;

        track.style.transform = `translate3d(${baseOffset + (deltaX * edgeResistance)}px,0,0)`;
    }, { passive: false });

    function finishSwipe(event) {
        if (!pointerStart || (event && event.pointerId !== pointerStart.pointerId)) return;

        if (horizontalDrag) {
            const deltaX = (event?.clientX ?? pointerStart.x) - pointerStart.x;
            const threshold = Math.min(110, Math.max(48, viewport.clientWidth * 0.16));

            suppressClick = true;
            requestAnimationFrame(() => { suppressClick = false; });

            if (Math.abs(deltaX) >= threshold) {
                const nextIndex = deltaX < 0
                    ? Math.min(validTabs.length - 1, activeIndex + 1)
                    : Math.max(0, activeIndex - 1);

                if (nextIndex !== activeIndex) {
                    activateTab(validTabs[nextIndex].dataset.profileTab, { resetIfActive: false });
                } else {
                    setTrackPosition(activeIndex, true);
                }
            } else {
                setTrackPosition(activeIndex, true);
            }
        }

        pointerStart = null;
        horizontalDrag = false;
    }

    viewport.addEventListener('pointerup', finishSwipe, { passive: true });
    viewport.addEventListener('pointercancel', () => {
        pointerStart = null;
        horizontalDrag = false;
        setTrackPosition(activeIndex, true);
    }, { passive: true });
    viewport.addEventListener('click', event => {
        if (!suppressClick) return;
        event.preventDefault();
        event.stopPropagation();
    }, true);

    // Initial position is set without an entrance animation to avoid a first-paint slide.
    updateTabAccessibility();
    setTrackPosition(activeIndex, false);
    moveIndicator(validTabs[activeIndex], false);

    if ('ResizeObserver' in window) {
        const resizeObserver = new ResizeObserver(() => {
            moveIndicator(validTabs[activeIndex], false);
        });
        resizeObserver.observe(nav);
        validTabs.forEach(tab => resizeObserver.observe(tab));
    } else {
        window.addEventListener('resize', () => moveIndicator(validTabs[activeIndex], false), { passive: true });
    }
})();
</script>
@endpush

@push('scripts')
<script>
(() => {
    const cards = document.querySelectorAll('.fpv-work-card');

    cards.forEach(card => {
        if (card.dataset.mediaRatio) return;
        const media = card.querySelector('.fpv-media img, .fpv-media video');
        if (!media) return;
        const applyRatio = (width, height) => {
            if (width > 0 && height > 0) card.style.setProperty('--portfolio-ratio', String(width / height));
        };
        if (media instanceof HTMLImageElement) {
            if (media.complete) applyRatio(media.naturalWidth, media.naturalHeight);
            else media.addEventListener('load', () => applyRatio(media.naturalWidth, media.naturalHeight), { once:true });
        } else if (media instanceof HTMLVideoElement) {
            if (media.videoWidth && media.videoHeight) applyRatio(media.videoWidth, media.videoHeight);
            else media.addEventListener('loadedmetadata', () => applyRatio(media.videoWidth, media.videoHeight), { once:true });
        }
    });

    const windowsDesktop = /win/i.test(navigator.userAgentData?.platform || navigator.platform || '')
        && matchMedia('(any-hover: hover) and (any-pointer: fine)').matches;
    if (!windowsDesktop || !cards.length) return;

    const closeMenus = () => document.querySelectorAll('.fpv-work-card.actions-open')
        .forEach(card => card.classList.remove('actions-open'));

    document.addEventListener('contextmenu', event => {
        const card = event.target.closest?.('.fpv-work-card');
        if (!card || !card.querySelector('.fpv-post-actions')) return;
        event.preventDefault();
        const wasOpen = card.classList.contains('actions-open');
        closeMenus();
        if (!wasOpen) card.classList.add('actions-open');
    }, { signal: window.creativoPageController?.signal });

    document.addEventListener('click', event => {
        if (!event.target.closest('.fpv-post-actions')) closeMenus();
    }, true, { capture: true, signal: window.creativoPageController?.signal });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeMenus();
    }, { signal: window.creativoPageController?.signal });
})();
</script>
@endpush

@endsection

<div class="fpv-toast-host" aria-live="polite" aria-atomic="true">
    <div class="fpv-toast" id="fpv-social-toast" role="status">
        <span class="fpv-toast-icon" id="fpv-social-toast-icon">✓</span>
        <span id="fpv-social-toast-message"></span>
    </div>
</div>

@push('scripts')
<script>
(() => {
    const root = document.querySelector('.fpv-wrap');
    if (!root || root.dataset.socialReady === '1') return;
    root.dataset.socialReady = '1';

    const toast = document.getElementById('fpv-social-toast');
    const toastMessage = document.getElementById('fpv-social-toast-message');
    const toastIcon = document.getElementById('fpv-social-toast-icon');
    let toastTimer = null;
    let toastHideTimer = null;

    // One floating toast only: a new message replaces the current one.
    function showToast(message, type = 'success') {
        if (!toast || !toastMessage) return;
        clearTimeout(toastTimer);
        clearTimeout(toastHideTimer);
        toast.classList.remove('is-leaving', 'is-visible', 'error');
        toast.classList.toggle('error', type === 'error');
        toastIcon.textContent = type === 'error' ? '!' : '✓';
        toastMessage.textContent = message;
        requestAnimationFrame(() => requestAnimationFrame(() => toast.classList.add('is-visible')));
        toastTimer = setTimeout(() => {
            toast.classList.add('is-leaving');
            toast.classList.remove('is-visible');
            toastHideTimer = setTimeout(() => toast.classList.remove('is-leaving'), 300);
        }, 3200);
    }

    // Show legacy server flash messages as the same floating toast, never inline at the top.
    @if(session('success'))
        showToast(@json(session('success')));
    @elseif(session('error'))
        showToast(@json(session('error')), 'error');
    @endif

    function animateUpdate(button) {
        button.classList.remove('is-pop');
        void button.offsetWidth;
        button.classList.add('is-pop');
        const count = button.querySelector('[data-recommend-count]');
        if (count) {
            count.classList.remove('is-pop');
            void count.offsetWidth;
            count.classList.add('is-pop');
        }
    }

    root.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-social-form]');
        if (!form) return;
        event.preventDefault();

        const button = form.querySelector('[data-social-button]');
        if (!button || button.disabled) return;

        const action = form.dataset.socialForm;
        const originalLabel = button.querySelector('[data-social-label]')?.textContent || '';
        button.disabled = true;
        button.classList.add('is-updating');
        button.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Aksi belum berhasil. Coba lagi.');
            }

            if (action === 'follow') {
                button.classList.toggle('active', !!data.is_following);
                button.setAttribute('aria-pressed', data.is_following ? 'true' : 'false');
                button.querySelector('[data-social-label]').textContent = data.is_following ? '✓ Mengikuti' : '+ Follow';
            }

            if (action === 'recommend') {
                button.classList.toggle('active', !!data.is_recommended);
                button.setAttribute('aria-pressed', data.is_recommended ? 'true' : 'false');
                button.querySelector('[data-social-label]').textContent = data.is_recommended ? 'Direkomendasikan' : 'Recommend';
                document.querySelectorAll('[data-recommend-count]').forEach((node) => {
                    node.textContent = new Intl.NumberFormat('id-ID').format(data.recommend_count);
                });
            }

            animateUpdate(button);
            showToast(data.message || (action === 'follow' ? 'Status Follow diperbarui.' : 'Rekomendasi diperbarui.'));
        } catch (error) {
            showToast(error.message || 'Terjadi kesalahan. Silakan coba lagi.', 'error');
            button.querySelector('[data-social-label]').textContent = originalLabel;
        } finally {
            button.disabled = false;
            button.classList.remove('is-updating');
            button.removeAttribute('aria-busy');
        }
    });
})();
</script>
@endpush

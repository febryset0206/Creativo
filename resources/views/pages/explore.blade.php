@extends('layouts.app')

@section('title', 'Jelajah')
@section('page-title', 'Jelajah')

@push('styles')
<style>
    .explore-page{width:100%;max-width:1500px;margin:0 auto}
    .explore-toolbar{display:flex;align-items:center;gap:10px;margin-bottom:16px}
    .explore-search{position:relative;display:flex;align-items:center;flex:1;min-width:0}
    .explore-search svg{position:absolute;left:15px;width:19px;height:19px;color:var(--text-muted);pointer-events:none}
    .explore-search input{width:100%;height:48px;padding:0 112px 0 44px;border:1px solid var(--border);border-radius:14px;background:var(--bg-raised);color:var(--text-primary);font-size:13px;outline:none}
    .explore-search input:focus{border-color:rgba(88,101,242,.7);box-shadow:0 0 0 3px rgba(88,101,242,.12)}
    .explore-search button{position:absolute;right:6px;height:36px;padding:0 13px;border:0;border-radius:10px;background:var(--primary);color:#fff;font-size:11px;font-weight:800;cursor:pointer}
    .explore-filter-toggle{height:48px;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:0 15px;border:1px solid var(--border);border-radius:14px;background:var(--bg-surface);color:var(--text-primary);font-size:12px;font-weight:800;white-space:nowrap;cursor:pointer}
    .explore-filter-toggle:hover{background:var(--bg-raised)}
    .explore-filters{margin-bottom:18px}
    .explore-filter-panel.is-collapsed{display:none}
    .explore-filter-panel{padding:18px;border:1px solid var(--border);border-radius:17px;background:var(--bg-surface)}
    .explore-filter-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:15px}
    .explore-filter-head h2{margin:0;font-size:14px;font-weight:850}
    .explore-filter-close{display:none}
    .explore-filter-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px}
    .explore-field label,.explore-filter-label{display:block;margin-bottom:7px;color:var(--text-secondary);font-size:11px;font-weight:750}
    .explore-field select,.explore-field input{width:100%;height:42px;padding:0 11px;border:1px solid var(--border);border-radius:10px;background:var(--bg-raised);color:var(--text-primary);font-size:12px;outline:none}
    .explore-field select:disabled{opacity:.45}
    .explore-filter-section{margin-top:16px;padding-top:14px;border-top:1px solid var(--border)}
    .explore-chip-list{display:flex;flex-wrap:wrap;gap:7px}
    .explore-chip{min-height:34px;display:inline-flex;align-items:center;padding:0 11px;border:1px solid var(--border);border-radius:999px;background:var(--bg-raised);color:var(--text-secondary);font-size:10px;font-weight:700;cursor:pointer;transition:background .15s,border-color .15s,color .15s}
    .explore-chip:has(input:checked){border-color:var(--primary);background:rgba(88,101,242,.17);color:var(--text-primary)}
    .explore-chip input{position:absolute;width:1px;height:1px;opacity:0;pointer-events:none}
    .explore-wont-chip:has(input:checked){border-color:rgba(240,178,50,.7);background:rgba(240,178,50,.12);color:#e9bd59}
    .explore-filter-bottom{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:17px;padding-top:14px;border-top:1px solid var(--border)}
    .explore-open-toggle{display:inline-flex;align-items:center;gap:9px;color:var(--text-primary);font-size:12px;font-weight:750;cursor:pointer}
    .explore-open-toggle input{width:16px;height:16px;accent-color:var(--primary)}
    .explore-filter-actions{display:flex;align-items:center;gap:8px}
    .explore-button{min-height:40px;display:inline-flex;align-items:center;justify-content:center;padding:0 14px;border:1px solid var(--border);border-radius:10px;background:var(--bg-raised);color:var(--text-secondary);font-size:11px;font-weight:800;cursor:pointer}
    .explore-button.primary{border-color:var(--primary);background:var(--primary);color:#fff}
    .explore-button:hover{filter:brightness(1.08)}
    .explore-active-row{display:flex;align-items:center;flex-wrap:wrap;gap:7px;margin:0 0 15px}
    .explore-active-label{color:var(--text-muted);font-size:10px;font-weight:700}
    .explore-active-chip{padding:5px 9px;border:1px solid rgba(88,101,242,.32);border-radius:999px;background:rgba(88,101,242,.12);color:#bdc4ff;font-size:10px}
    .explore-reset-link{color:#9ba5ff;font-size:10px;font-weight:800}
    .explore-results-top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px;color:var(--text-muted);font-size:11px;font-weight:750}
    .explore-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px}
    .explore-card{min-width:0;display:flex;flex-direction:column;overflow:hidden;border:1px solid var(--border);border-radius:17px;background:var(--bg-raised);transition:transform .18s,border-color .18s,box-shadow .18s}
    .explore-card:hover{transform:translateY(-2px);border-color:#454553;box-shadow:0 12px 28px rgba(0,0,0,.18)}
    .explore-cover{height:174px;position:relative;display:block;overflow:hidden;background:linear-gradient(135deg,#29283d,#222b35 55%,#30303b)}
    .explore-cover img{width:100%;height:100%;display:block;object-fit:cover;transition:transform .3s}
    .explore-card:hover .explore-cover img{transform:scale(1.035)}
    .explore-cover-empty{height:100%;display:grid;place-items:center;color:rgba(255,255,255,.65);font-size:12px;font-weight:800;letter-spacing:.5px}
    .explore-cover-badge{position:absolute;top:11px;left:11px;padding:6px 9px;border:1px solid rgba(58,202,132,.35);border-radius:999px;background:rgba(16,112,68,.82);color:#d9ffea;font-size:9px;font-weight:850;backdrop-filter:blur(8px)}
    .explore-cover-badge.closed{border-color:rgba(240,178,50,.35);background:rgba(112,77,15,.84);color:#ffe7ad}
    .explore-card-body{display:flex;flex:1;flex-direction:column;gap:11px;padding:14px}
    .explore-person{display:flex;align-items:center;gap:11px;min-width:0}
    .explore-avatar{width:45px;height:45px;display:grid;place-items:center;flex:0 0 45px;overflow:hidden;border:2px solid var(--bg-surface);border-radius:50%;background:linear-gradient(135deg,#5865f2,#a855f7);color:#fff;font-size:15px;font-weight:850}
    .explore-avatar img{width:100%;height:100%;object-fit:cover}
    .explore-person-info{min-width:0;flex:1}
    .explore-name-line{display:flex;align-items:center;gap:5px;min-width:0}
    .explore-name{max-width:100%;overflow:hidden;color:var(--text-primary);font-size:14px;font-weight:850;text-overflow:ellipsis;white-space:nowrap}
    .explore-verified{flex:0 0 auto;color:#58a6ff;font-size:13px}
    .explore-handle{margin-top:4px;overflow:hidden;color:var(--text-muted);font-size:10px;text-overflow:ellipsis;white-space:nowrap}
    .explore-price{margin-top:4px;color:var(--text-secondary);font-size:10px}
    .explore-price strong{color:var(--text-primary);font-weight:850}
    .explore-work-status{align-self:flex-start;padding:5px 8px;border:1px solid var(--border);border-radius:8px;background:var(--bg-surface);color:var(--text-secondary);font-size:9px;font-weight:750}
    .explore-bio{display:-webkit-box;overflow:hidden;margin:0;color:var(--text-secondary);font-size:11px;line-height:1.7;-webkit-box-orient:vertical;-webkit-line-clamp:2}
    .explore-category-list,.explore-tag-list{display:flex;flex-wrap:wrap;gap:6px}
    .explore-category{padding:5px 7px;border:1px solid rgba(88,101,242,.25);border-radius:7px;background:rgba(88,101,242,.10);color:#c6cbff;font-size:9px;font-weight:750}
    .explore-tag{padding:5px 7px;border:1px solid var(--border);border-radius:7px;background:var(--bg-surface);color:var(--text-secondary);font-size:9px;font-weight:650}
    .explore-tag.wont{border-color:rgba(242,63,66,.25);background:rgba(242,63,66,.08);color:#ff9294}
    .explore-actions{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:auto;padding-top:11px;border-top:1px solid var(--border)}
    .explore-social-actions{display:flex;align-items:center;gap:6px;min-width:0}
    .explore-social-form{margin:0}
    .explore-action{min-height:36px;display:inline-flex;align-items:center;justify-content:center;gap:5px;padding:0 10px;border:1px solid var(--border);border-radius:9px;background:var(--bg-surface);color:var(--text-secondary);font-size:10px;font-weight:800;white-space:nowrap;cursor:pointer}
    .explore-action.active{border-color:rgba(88,101,242,.45);background:rgba(88,101,242,.16);color:#c6cbff}
    .explore-action:disabled{opacity:.65;cursor:default}
    .explore-action.profile{border-color:var(--primary);background:var(--primary);color:#fff}
    .explore-empty{padding:48px 20px;border:1px dashed var(--border);border-radius:16px;background:var(--bg-surface);text-align:center}
    .explore-empty-icon{width:54px;height:54px;display:grid;place-items:center;margin:0 auto 13px;border-radius:16px;background:rgba(88,101,242,.13);color:#aab2ff;font-size:22px}
    .explore-empty h2{margin:0;color:var(--text-primary);font-size:15px;font-weight:850}
    .explore-empty p{max-width:430px;margin:7px auto 15px;color:var(--text-muted);font-size:11px;line-height:1.7}
    .explore-pagination{display:flex;align-items:center;justify-content:center;gap:12px;margin-top:20px}
    .explore-pagination a,.explore-pagination span{min-height:36px;display:inline-flex;align-items:center;justify-content:center;padding:0 12px;border:1px solid var(--border);border-radius:9px;background:var(--bg-surface);color:var(--text-secondary);font-size:10px;font-weight:750}
    .explore-pagination .disabled{opacity:.4}
    .explore-pagination .current{border-color:rgba(88,101,242,.45);background:rgba(88,101,242,.15);color:#c6cbff}
    .explore-toast{position:fixed;z-index:9999;top:20px;left:50%;max-width:calc(100vw - 32px);padding:11px 15px;border:1px solid var(--border);border-radius:12px;background:#202027;color:#fff;font-size:11px;font-weight:750;box-shadow:0 12px 32px rgba(0,0,0,.3);opacity:0;pointer-events:none;transform:translate(-50%,-8px);transition:.18s}
    .explore-toast.visible{opacity:1;transform:translate(-50%,0)}

    @media(max-width:1100px){.explore-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.explore-filter-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:700px){
        .explore-toolbar{gap:8px}
        .explore-search input{padding-right:84px}
        .explore-search button{padding:0 10px}
        .explore-filter-toggle{width:46px;flex:0 0 46px;padding:0;font-size:0}
        .explore-grid{grid-template-columns:1fr;gap:12px}
        .explore-card{display:grid;grid-template-columns:112px minmax(0,1fr);min-height:168px}
        .explore-cover{height:100%;min-height:168px}
        .explore-cover-badge{top:7px;left:7px;padding:5px 6px;font-size:8px}
        .explore-card-body{gap:8px;padding:11px}
        .explore-avatar{width:39px;height:39px;flex-basis:39px}
        .explore-name{font-size:12px}
        .explore-handle,.explore-price{font-size:9px}
        .explore-bio{font-size:10px;-webkit-line-clamp:2}
        .explore-category-list,.explore-tag-list{gap:4px}
        .explore-category,.explore-tag{padding:4px 5px;font-size:8px}
        .explore-actions{padding-top:7px;gap:5px}
        .explore-action{min-height:32px;padding:0 7px;font-size:9px}
        .explore-filter-backdrop{position:fixed;z-index:1000;inset:0;display:none;align-items:flex-end;justify-content:center;background:rgba(0,0,0,.62);backdrop-filter:blur(3px)}
        .explore-filter-backdrop.is-open{display:flex}
        .explore-filter-panel.is-collapsed{display:block}
        .explore-filter-panel{width:100%;max-height:88dvh;overflow:auto;padding:0;border:1px solid var(--border);border-bottom:0;border-radius:22px 22px 0 0;background:var(--bg-surface);box-shadow:0 -15px 45px rgba(0,0,0,.3)}
        .explore-filter-head{position:sticky;top:0;z-index:2;margin:0;padding:16px 18px;border-bottom:1px solid var(--border);background:var(--bg-surface)}
        .explore-filter-close{width:36px;height:36px;display:grid;place-items:center;border:1px solid var(--border);border-radius:10px;background:var(--bg-raised);color:var(--text-primary);font-size:18px;cursor:pointer}
        .explore-filter-content{padding:16px 18px}
        .explore-filter-grid{grid-template-columns:1fr 1fr;gap:10px}
        .explore-filter-section{margin-top:13px;padding-top:12px}
        .explore-filter-bottom{position:sticky;bottom:0;margin:0;padding:12px 18px calc(12px + env(safe-area-inset-bottom));background:var(--bg-surface)}
        .explore-filter-actions{flex:1}
        .explore-filter-actions .explore-button.primary{flex:1}
    }
    @media(max-width:390px){.explore-card{grid-template-columns:94px minmax(0,1fr)}.explore-card-body{padding:9px}.explore-social-actions{gap:4px}.explore-action{padding:0 6px;font-size:8px}}
</style>
@endpush

@section('content')
@php
    $selectedDoTagIds = array_map('strval', (array) request()->query('do_tags', []));
    $selectedWontDoTagIds = array_map('strval', (array) request()->query('exclude_wont_do', []));
    $workStatusLabels = [
        'free' => 'Tidak Mengerjakan',
        'sedang_mengerjakan' => 'Sedang Mengerjakan',
        'antrian_penuh' => 'Antrian Penuh',
        'hiatus' => 'Hiatus',
    ];
@endphp

<div class="explore-page">
    <form id="exploreForm" method="GET" action="{{ route('explore') }}">
        <div class="explore-toolbar">
            <div class="explore-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                <input type="search" name="q" value="{{ $searchQuery }}" placeholder="Cari kreator, @handle, kategori, atau gaya..." aria-label="Cari kreator">
                <button type="submit">Cari</button>
            </div>
            <button type="button" class="explore-filter-toggle" id="exploreFilterToggle" aria-expanded="true">
                <span aria-hidden="true">☷</span>
                <span class="explore-filter-toggle-label">Sembunyikan Filter</span>
            </button>
        </div>

        <div class="explore-filter-backdrop" id="exploreFilterBackdrop">
            <section class="explore-filter-panel" id="exploreFilterPanel" aria-label="Filter pencarian freelancer">
                <div class="explore-filter-head">
                    <h2>Filter Jelajah</h2>
                    <button type="button" class="explore-filter-close" id="exploreFilterClose" aria-label="Tutup filter">×</button>
                </div>

                <div class="explore-filter-content">
                    <div class="explore-filter-grid">
                        <div class="explore-field">
                            <label for="exploreMainCategory">Kategori Utama</label>
                            <select name="category" id="exploreMainCategory">
                                <option value="">Semua kategori</option>
                                @foreach($mainCategories as $mainCategory)
                                    <option value="{{ $mainCategory->slug }}" @selected($selectedMainCategory?->id === $mainCategory->id)>{{ $mainCategory->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="explore-field">
                            <label for="exploreSubCategory">Subkategori</label>
                            <select name="sub" id="exploreSubCategory" @disabled(!$selectedMainCategory)>
                                <option value="">Semua subkategori</option>
                                @foreach($subCategories as $subCategory)
                                    <option value="{{ $subCategory->slug }}" data-main="{{ $subCategory->mainCategory?->slug }}" @selected($selectedSubCategory?->id === $subCategory->id)>{{ $subCategory->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="explore-field">
                            <label for="exploreMinPrice">Harga Minimum (IDR)</label>
                            <input type="number" name="min_price" id="exploreMinPrice" min="0" step="50000" value="{{ $minPrice ?? '' }}" placeholder="Contoh: 100000">
                        </div>
                        <div class="explore-field">
                            <label for="exploreMaxPrice">Harga Maksimum (IDR)</label>
                            <input type="number" name="max_price" id="exploreMaxPrice" min="0" step="50000" value="{{ $maxPrice ?? '' }}" placeholder="Contoh: 500000">
                        </div>
                    </div>

                    <div class="explore-filter-section">
                        <span class="explore-filter-label">Tag Do — gaya atau konten yang dicari</span>
                        <div class="explore-chip-list">
                            @foreach($doTags as $tag)
                                <label class="explore-chip">
                                    <input type="checkbox" name="do_tags[]" value="{{ $tag->id }}" @checked(in_array((string) $tag->id, $selectedDoTagIds, true))>
                                    {{ $tag->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="explore-filter-section">
                        <span class="explore-filter-label">Sembunyikan kreator yang menolak</span>
                        <div class="explore-chip-list">
                            @foreach($wontDoTags as $tag)
                                <label class="explore-chip explore-wont-chip">
                                    <input type="checkbox" name="exclude_wont_do[]" value="{{ $tag->id }}" @checked(in_array((string) $tag->id, $selectedWontDoTagIds, true))>
                                    {{ $tag->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="explore-filter-bottom">
                    <label class="explore-open-toggle">
                        <input type="checkbox" name="only_open" value="1" @checked($onlyOpen)>
                        Hanya komisi dibuka
                    </label>
                    <div class="explore-filter-actions">
                        <a href="{{ route('explore') }}" class="explore-button">Reset</a>
                        <button type="submit" class="explore-button primary">Terapkan Filter</button>
                    </div>
                </div>
            </section>
        </div>
    </form>

    @if($hasActiveFilters)
        <div class="explore-active-row">
            <span class="explore-active-label">Filter aktif:</span>
            @if($selectedMainCategory)<span class="explore-active-chip">{{ $selectedMainCategory->name }}</span>@endif
            @if($selectedSubCategory)<span class="explore-active-chip">{{ $selectedSubCategory->name }}</span>@endif
            @foreach($selectedDoTags as $tag)<span class="explore-active-chip">Do: {{ $tag->name }}</span>@endforeach
            @foreach($selectedWontDoTags as $tag)<span class="explore-active-chip">Hindari: {{ $tag->name }}</span>@endforeach
            @if($onlyOpen)<span class="explore-active-chip">Komisi dibuka</span>@endif
            @if($minPrice !== null)<span class="explore-active-chip">Min Rp{{ number_format($minPrice, 0, ',', '.') }}</span>@endif
            @if($maxPrice !== null)<span class="explore-active-chip">Maks Rp{{ number_format($maxPrice, 0, ',', '.') }}</span>@endif
            <a href="{{ route('explore') }}" class="explore-reset-link">Reset semua</a>
        </div>
    @endif

    @if($freelancers->count())
        <div class="explore-results-top">
            <span>Menampilkan {{ $freelancers->firstItem() }}–{{ $freelancers->lastItem() }} dari {{ $freelancers->total() }} kreator</span>
            <span>Urutan terbaru</span>
        </div>

        <div class="explore-grid">
            @foreach($freelancers as $freelancer)
                @php
                    $isSelf = auth()->check() && (int) auth()->id() === (int) $freelancer->user_id;
                    $commissionSettings = $freelancer->commissionSettings;
                    $statusVisible = $freelancer->visibilitySettings?->show_open_status ?? true;
                    $workVisible = $freelancer->visibilitySettings?->show_work_status ?? true;
                    $workStatus = $commissionSettings?->work_status;
                    $profileUrl = route('freelancer.public-profile', ['handle' => $freelancer->user->handle]);
                @endphp

                <article class="explore-card" data-freelancer-card="{{ $freelancer->id }}">
                    <a href="{{ $profileUrl }}" class="explore-cover" aria-label="Lihat profil {{ $freelancer->user->name }}">
                        @if($freelancer->explore_preview_url)
                            <img src="{{ $freelancer->explore_preview_url }}" alt="Portofolio {{ $freelancer->user->name }}" loading="lazy">
                        @elseif($freelancer->explore_banner_url)
                            <img src="{{ $freelancer->explore_banner_url }}" alt="Banner {{ $freelancer->user->name }}" loading="lazy">
                        @else
                            <span class="explore-cover-empty">CREATIVO · CREATOR</span>
                        @endif

                        @if($statusVisible && $commissionSettings)
                            <span class="explore-cover-badge {{ $commissionSettings->is_open ? '' : 'closed' }}">
                                {{ $commissionSettings->is_open ? '● Komisi Dibuka' : 'Komisi Ditutup' }}
                            </span>
                        @endif
                    </a>

                    <div class="explore-card-body">
                        <div class="explore-person">
                            <a href="{{ $profileUrl }}" class="explore-avatar" aria-label="Profil {{ $freelancer->user->name }}">
                                @if($freelancer->explore_avatar_url)
                                    <img src="{{ $freelancer->explore_avatar_url }}" alt="{{ $freelancer->user->name }}" loading="lazy">
                                @else
                                    {{ strtoupper(substr($freelancer->user->name, 0, 1)) }}
                                @endif
                            </a>
                            <div class="explore-person-info">
                                <div class="explore-name-line">
                                    <a href="{{ $profileUrl }}" class="explore-name" style="color:{{ $freelancer->role_color ?: 'var(--text-primary)' }}">{{ $freelancer->user->name }}</a>
                                    @if($freelancer->is_verified)<span class="explore-verified" title="Terverifikasi" aria-label="Terverifikasi">✓</span>@endif
                                </div>
                                <div class="explore-handle">{{ '@' . $freelancer->user->handle }}</div>
                                @if($freelancer->visibilitySettings?->show_pricing ?? true)
                                    @if($freelancer->starting_price_idr !== null)
                                        <div class="explore-price">Mulai <strong>Rp{{ number_format($freelancer->starting_price_idr, 0, ',', '.') }}</strong></div>
                                    @endif
                                @endif
                            </div>
                        </div>

                        @if($workVisible && $workStatus)
                            <span class="explore-work-status">{{ $workStatusLabels[$workStatus] ?? str_replace('_', ' ', ucfirst($workStatus)) }}@if($commissionSettings?->status_note) · {{ $commissionSettings->status_note }}@endif</span>
                        @endif

                        <p class="explore-bio">{{ $freelancer->bio ?: 'Kreator siap menerima komisi sesuai kategori aktif.' }}</p>

                        @if($freelancer->explore_categories->isNotEmpty())
                            <div class="explore-category-list">
                                @foreach($freelancer->explore_categories->take(3) as $categoryPair)
                                    <a class="explore-category" href="{{ route('explore', ['category' => $categoryPair->main_category_slug, 'sub' => $categoryPair->sub_category_slug]) }}">{{ $categoryPair->main_category_name }} · {{ $categoryPair->sub_category_name }}</a>
                                @endforeach
                                @if($freelancer->explore_categories->count() > 3)
                                    <span class="explore-tag">+{{ $freelancer->explore_categories->count() - 3 }}</span>
                                @endif
                            </div>
                        @endif

                        <div class="explore-tag-list">
                            @foreach($freelancer->doTags->take(3) as $tag)
                                <span class="explore-tag">{{ $tag->name }}</span>
                            @endforeach
                            @foreach($freelancer->wontDoTags->take(2) as $tag)
                                <span class="explore-tag wont">{{ $tag->name }}</span>
                            @endforeach
                        </div>

                        <div class="explore-actions">
                            <div class="explore-social-actions">
                                @if(!$isSelf && auth()->check())
                                    <form method="POST" action="{{ route('freelancer.public-profile.follow', ['handle' => $freelancer->user->handle]) }}" class="explore-social-form" data-explore-social="follow">
                                        @csrf
                                        <button type="submit" class="explore-action {{ $freelancer->explore_is_following ? 'active' : '' }}" aria-pressed="{{ $freelancer->explore_is_following ? 'true' : 'false' }}">
                                            {{ $freelancer->explore_is_following ? '✓ Mengikuti' : '+ Follow' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('freelancer.public-profile.recommend', ['handle' => $freelancer->user->handle]) }}" class="explore-social-form" data-explore-social="recommend">
                                        @csrf
                                        <button type="submit" class="explore-action {{ $freelancer->explore_is_recommended ? 'active' : '' }}" aria-pressed="{{ $freelancer->explore_is_recommended ? 'true' : 'false' }}">✦ <span>Recommend</span> <span data-recommend-count>{{ $freelancer->explore_recommend_count }}</span></button>
                                    </form>
                                @elseif(!$isSelf)
                                    <a href="{{ route('login') }}" class="explore-action">+ Follow</a>
                                    <a href="{{ route('login') }}" class="explore-action">✦ Recommend <span>{{ $freelancer->explore_recommend_count }}</span></a>
                                @else
                                    <span class="explore-action" aria-label="Jumlah rekomendasi">✦ {{ $freelancer->explore_recommend_count }}</span>
                                @endif
                            </div>
                            <a href="{{ $profileUrl }}" class="explore-action profile">Profil</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($freelancers->hasPages())
            <nav class="explore-pagination" aria-label="Navigasi halaman Jelajah">
                @if($freelancers->onFirstPage())
                    <span class="disabled">← Sebelumnya</span>
                @else
                    <a href="{{ $freelancers->previousPageUrl() }}">← Sebelumnya</a>
                @endif
                <span class="current">{{ $freelancers->currentPage() }} / {{ $freelancers->lastPage() }}</span>
                @if($freelancers->hasMorePages())
                    <a href="{{ $freelancers->nextPageUrl() }}">Berikutnya →</a>
                @else
                    <span class="disabled">Berikutnya →</span>
                @endif
            </nav>
        @endif
    @else
        <section class="explore-empty">
            <div class="explore-empty-icon">⌕</div>
            <h2>Tidak ada kreator yang cocok</h2>
            <p>Coba longgarkan filter kategori, tag, atau rentang harga untuk melihat lebih banyak kreator.</p>
            <a href="{{ route('explore') }}" class="explore-button primary">Reset Filter</a>
        </section>
    @endif
</div>

<div class="explore-toast" id="exploreToast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
<script>
(() => {
    const filterToggle = document.getElementById('exploreFilterToggle');
    const filterBackdrop = document.getElementById('exploreFilterBackdrop');
    const filterPanel = document.getElementById('exploreFilterPanel');
    const filterClose = document.getElementById('exploreFilterClose');
    const mainSelect = document.getElementById('exploreMainCategory');
    const subSelect = document.getElementById('exploreSubCategory');
    const toast = document.getElementById('exploreToast');
    let toastTimeout = null;

    if (mainSelect && subSelect) {
        const syncSubCategories = (resetInvalid = false) => {
            const mainSlug = mainSelect.value;
            [...subSelect.options].forEach((option) => {
                if (!option.value) return;
                option.hidden = !mainSlug || option.dataset.main !== mainSlug;
            });
            subSelect.disabled = !mainSlug;
            if (resetInvalid && subSelect.selectedOptions[0]?.dataset.main !== mainSlug) {
                subSelect.value = '';
            }
        };
        mainSelect.addEventListener('change', () => syncSubCategories(true));
        syncSubCategories(false);
    }

    const isMobile = () => window.matchMedia('(max-width: 700px)').matches;
    const closeFilters = () => {
        filterBackdrop?.classList.remove('is-open');
        document.body.style.overflow = '';
        filterToggle?.setAttribute('aria-expanded', isMobile() ? 'false' : 'true');
    };

    filterToggle?.addEventListener('click', () => {
        if (isMobile()) {
            const opening = !filterBackdrop.classList.contains('is-open');
            filterBackdrop.classList.toggle('is-open', opening);
            document.body.style.overflow = opening ? 'hidden' : '';
            filterToggle.setAttribute('aria-expanded', opening ? 'true' : 'false');
        } else {
            const collapsed = filterPanel.classList.toggle('is-collapsed');
            filterToggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            filterToggle.setAttribute('aria-expanded', isMobile() ? 'false' : 'true');
        const label = filterToggle.querySelector('.explore-filter-toggle-label');
            if (label) label.textContent = collapsed ? 'Tampilkan Filter' : 'Sembunyikan Filter';
        }
    });

    filterClose?.addEventListener('click', closeFilters);
    filterBackdrop?.addEventListener('click', (event) => {
        if (event.target === filterBackdrop) closeFilters();
    });

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeFilters();
    });

    window.addEventListener('resize', () => {
        if (!isMobile()) closeFilters();
    });

    const showToast = (message) => {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('visible');
        window.clearTimeout(toastTimeout);
        toastTimeout = window.setTimeout(() => toast.classList.remove('visible'), 2600);
    };

    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('[data-explore-social]');
        if (!form) return;

        event.preventDefault();
        const action = form.dataset.exploreSocial;
        const button = form.querySelector('button[type="submit"]');
        if (!button || button.disabled) return;

        const originalText = button.innerHTML;
        button.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            });

            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Aksi tidak berhasil.');
            }

            if (action === 'follow') {
                button.classList.toggle('active', !!data.is_following);
                button.setAttribute('aria-pressed', data.is_following ? 'true' : 'false');
                button.textContent = data.is_following ? '✓ Mengikuti' : '+ Follow';
                showToast(data.message || 'Status Follow diperbarui.');
            } else {
                button.classList.toggle('active', !!data.is_recommended);
                button.setAttribute('aria-pressed', data.is_recommended ? 'true' : 'false');
                const count = button.querySelector('[data-recommend-count]');
                if (count) count.textContent = new Intl.NumberFormat('id-ID').format(data.recommend_count ?? 0);
                showToast(data.message || 'Rekomendasi diperbarui.');
            }
        } catch (error) {
            showToast(error.message || 'Gagal menghubungi server.');
            button.innerHTML = originalText;
        } finally {
            button.disabled = false;
        }
    });
})();
</script>
@endpush

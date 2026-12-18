@extends('layouts.app')

@section('title', 'Jelajah')
@section('page-title', 'Jelajah')

@push('styles')
<style>
    .explore-social { max-width:1440px; margin:0 auto; }
    .explore-top { display:flex; align-items:center; justify-content:space-between; gap:14px; margin-bottom:17px; }
    .explore-tabs { position:relative; display:flex; align-items:stretch; gap:22px; margin-inline:12px; border-bottom:1px solid var(--border-subtle); }
    .explore-tab { position:relative; min-height:45px; padding:0 2px; border:0; background:transparent; color:var(--text-secondary); font:inherit; font-size:14px; font-weight:800; cursor:pointer; white-space:nowrap; transition:color .18s ease; }
    .explore-tab.active { color:var(--text-primary); }
    .explore-tab-indicator { position:absolute; left:0; bottom:0; width:0; height:3px; border-radius:5px; background:var(--primary); transform:translate3d(0,0,0); transition:transform .46s cubic-bezier(.22,.68,0,1),width .46s cubic-bezier(.22,.68,0,1); pointer-events:none; will-change:transform,width; }
    .persistent-tab-viewport { width:100%; height:auto; overflow:hidden; position:relative; touch-action:pan-y pinch-zoom; overscroll-behavior-x:contain; transition:height .32s cubic-bezier(.22,.68,0,1); }
    .persistent-tab-track { display:flex; align-items:flex-start; width:100%; transform:translate3d(0,0,0); transition:transform .48s cubic-bezier(.22,.68,0,1); will-change:transform; }
    .persistent-tab-panel { flex:0 0 100%; min-width:0; align-self:stretch; }
    .persistent-tab-panel[aria-hidden="true"] { pointer-events:none; }
    @media(prefers-reduced-motion:reduce) { .explore-tab-indicator,.persistent-tab-track,.explore-tab { transition:none!important; } }
    .explore-search { display:flex; align-items:center; gap:10px; width:min(100%,420px); min-height:44px; padding:0 14px; border:1px solid var(--border-subtle); border-radius:12px; background:var(--bg-surface); }
    .explore-search input { width:100%; border:0; outline:0; background:transparent; color:var(--text-primary); font-size:13px; }
    .explore-filter-button { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:42px; padding:0 15px; border:1px solid var(--border-strong); border-radius:12px; background:var(--bg-surface); color:var(--text-primary); font-size:12px; font-weight:800; }
    .explore-active-filters { display:flex; flex-wrap:wrap; gap:7px; margin:13px 0 17px; }
    .explore-chip { border:1px solid var(--border-subtle); border-radius:999px; padding:5px 10px; color:var(--text-secondary); font-size:11px; }
    .explore-content-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); align-items:start; gap:9px; }
    .explore-content-tile { position:relative; display:block; overflow:hidden; aspect-ratio:var(--explore-ratio,1.5); border-radius:12px; background:var(--bg-raised); }
    .explore-content-tile img, .explore-content-tile video { width:100%; height:100%; object-fit:cover; transition:transform .2s ease; }
    .explore-content-tile:hover img, .explore-content-tile:hover video { transform:scale(1.035); }
    .explore-tile-meta { position:absolute; inset:auto 0 0; padding:28px 10px 10px; color:#fff; background:linear-gradient(transparent,#000d); font-size:11px; font-weight:850; line-height:1.35; text-shadow:0 1px 4px #0009; }
    .explore-creator-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; }
    .explore-creator-card { padding:17px; border:1px solid var(--border-subtle); border-radius:15px; background:var(--bg-surface); }
    .explore-modal-backdrop { position:fixed; inset:0; z-index:3000; display:none; align-items:center; justify-content:center; padding:20px; background:rgba(0,0,0,.66); backdrop-filter:blur(5px); }
    .explore-modal-backdrop.open { display:flex; }
    .explore-filter-modal { display:flex; flex-direction:column; width:min(560px,100%); max-height:min(790px,90dvh); overflow:hidden; border:1px solid var(--border-subtle); border-radius:20px; background:var(--bg-surface); box-shadow:0 18px 70px #0008; }
    .explore-filter-body { overflow-y:auto; padding:19px; }
    .explore-filter-footer { display:flex; justify-content:space-between; gap:10px; padding:13px 18px; border-top:1px solid var(--border-subtle); }
    .explore-field { display:grid; gap:7px; margin-bottom:15px; }
    .explore-field label { color:var(--text-secondary); font-size:12px; font-weight:700; }
    .explore-field select, .explore-field input[type="number"] { width:100%; min-height:43px; padding:0 12px; border:1px solid var(--border-subtle); border-radius:10px; background:var(--bg-raised); color:var(--text-primary); }
    .explore-field input::placeholder { color:var(--text-muted); }
    .explore-price-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
    .explore-tag-list { display:flex; flex-wrap:wrap; gap:7px; }
    .explore-tag-option { display:inline-flex; align-items:center; gap:6px; padding:7px 9px; border:1px solid var(--border-subtle); border-radius:999px; color:var(--text-secondary); font-size:11px; }
    .explore-advanced { margin-top:5px; border:1px solid var(--border-subtle); border-radius:12px; background:var(--bg-raised); }
    .explore-advanced summary { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:13px 14px; color:var(--text-primary); font-size:12px; font-weight:800; cursor:pointer; list-style:none; }
    .explore-advanced summary::-webkit-details-marker { display:none; }
    .explore-advanced summary::after { content:"＋"; color:var(--text-secondary); font-size:16px; }
    .explore-advanced[open] summary::after { content:"−"; }
    .explore-advanced-hint { color:var(--text-muted); font-size:10px; font-weight:500; }
    .explore-advanced-content { display:grid; gap:14px; padding:0 14px 15px; }
    .explore-tag-group { display:grid; gap:8px; }
    .explore-tag-group > strong { color:var(--text-secondary); font-size:11px; }
    @media (min-width:900px) { .explore-content-grid { grid-template-columns:repeat(4,minmax(0,1fr)); } }
    @media (min-width:1250px) { .explore-content-grid { grid-template-columns:repeat(5,minmax(0,1fr)); } }
    @media (max-width:700px) {
        .explore-social { margin:-4px -14px 0; }
        .explore-top { flex-wrap:wrap; padding:0 14px; }
        .explore-tabs { width:100%; margin-inline:0; }
        .explore-search { flex:1 1 auto; width:auto; }
        .explore-content-grid { grid-template-columns:repeat(3,minmax(0,1fr)); gap:3px; }
        .explore-content-tile { border-radius:3px; }
        .explore-creator-grid { grid-template-columns:1fr; padding:0 13px; }
        .explore-modal-backdrop { padding:0; }
        .explore-filter-modal { width:100%; height:100dvh; max-height:100dvh; border:0; border-radius:0; }
        .explore-filter-body { padding:20px 17px; }
        .explore-filter-footer { padding:14px 17px max(14px,env(safe-area-inset-bottom)); }
    }
</style>
@endpush

@section('content')
@php
    $selectedSubCategoryName = $mainCategories
        ->flatMap(fn ($category) => $category->subCategories)
        ->firstWhere('id', $subCategoryId)?->name;
@endphp
<div class="explore-social" data-persistent-tab-root>
    <div class="explore-top creativo-sticky-tabs">
        <nav class="explore-tabs" data-persistent-tab-group="explore" role="tablist" aria-label="Jenis pencarian">
            <button type="button" class="explore-tab {{ $tab === 'content' ? 'active' : '' }}" data-persistent-tab="content" id="explore-tab-content" aria-controls="explore-panel-content" aria-selected="{{ $tab === 'content' ? 'true' : 'false' }}" role="tab">Konten</button>
            <button type="button" class="explore-tab {{ $tab === 'creators' ? 'active' : '' }}" data-persistent-tab="creators" id="explore-tab-creators" aria-controls="explore-panel-creators" aria-selected="{{ $tab === 'creators' ? 'true' : 'false' }}" role="tab">Kreator</button>
            <span class="explore-tab-indicator" data-persistent-indicator aria-hidden="true"></span>
        </nav>
        <button type="button" class="explore-filter-button" id="openExploreFilters">☷ <span>Filter</span></button>
        <form class="explore-search" method="GET" action="{{ route('explore') }}">
            <input type="hidden" name="tab" value="{{ $tab }}" data-explore-tab-value>
            @foreach(request()->except('q', 'page', 'tab') as $key => $value)
                @if(is_array($value))
                    @foreach($value as $subValue)<input type="hidden" name="{{ $key }}[]" value="{{ $subValue }}">@endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <span aria-hidden="true">⌕</span>
            <input type="search" name="q" value="{{ $queryText }}" placeholder="{{ $tab === 'content' ? 'Cari karya, judul, atau kreator...' : 'Cari nama atau handle kreator...' }}" data-explore-search-input>
        </form>
    </div>

    @if($mainCategoryId || $subCategoryId || $minPrice !== null || $maxPrice !== null || $onlyOpen || $doTagIds->isNotEmpty() || $wontDoTagIds->isNotEmpty())
        <div class="explore-active-filters">
            @if($mainCategoryId)<span class="explore-chip">Main: {{ $mainCategories->firstWhere('id', $mainCategoryId)?->name }}</span>@endif
            @if($subCategoryId)<span class="explore-chip">Sub: {{ $selectedSubCategoryName }}</span>@endif
            @if($minPrice !== null)<span class="explore-chip">Harga min: Rp{{ number_format($minPrice, 0, ',', '.') }}</span>@endif
            @if($maxPrice !== null)<span class="explore-chip">Harga maks: Rp{{ number_format($maxPrice, 0, ',', '.') }}</span>@endif
            @if($onlyOpen)<span class="explore-chip">Komisi terbuka</span>@endif
            @foreach($doTags->whereIn('id', $doTagIds) as $tag)<span class="explore-chip">Do: {{ $tag->name }}</span>@endforeach
            @foreach($wontDoTags->whereIn('id', $wontDoTagIds) as $tag)<span class="explore-chip">Won't Do: {{ $tag->name }}</span>@endforeach
        </div>
    @endif

    <div class="persistent-tab-viewport" data-persistent-viewport>
        <div class="persistent-tab-track" data-persistent-track style="transform:translate3d(-{{ $tab === 'creators' ? 100 : 0 }}%,0,0)">
    <section class="persistent-tab-panel" data-persistent-panel="content" id="explore-panel-content" aria-labelledby="explore-tab-content" role="tabpanel" aria-hidden="{{ $tab === 'content' ? 'false' : 'true' }}" @if($tab !== 'content') inert @endif>
        @if($posts->isEmpty())
            <div class="social-feed-empty" style="margin:18px 14px">
                <h2 style="margin:0 0 7px;color:var(--text-primary);font-size:17px">Belum ada karya yang cocok</h2>
                <p style="margin:0">Coba kata kunci atau filter lainnya.</p>
            </div>
        @else
            <div class="explore-content-grid">
                @foreach($posts as $post)
                    @php
                        $creator = $post->freelancerProfile->user;
                        $handle = $creator->handle;
                        $postUrl = route('portfolio.show', ['item' => $post->id, 'from' => 'explore']);
                        $mediaUrl = request()->getSchemeAndHttpHost().'/storage/'.ltrim($post->media_path, '/');
                        $thumbnailPath = $post->thumbnail_path ?: ($post->media_type === 'image' ? $post->media_path : null);
                        $thumbnailUrl = $thumbnailPath ? request()->getSchemeAndHttpHost().'/storage/'.ltrim($thumbnailPath, '/') : null;
                        $kind = $post->media_type === 'mixed' ? (str_starts_with((string) $post->mime_type, 'video/') ? 'video' : (str_starts_with((string) $post->mime_type, 'audio/') ? 'audio' : 'image')) : $post->media_type;
                        $tileRatio = $kind === 'audio' ? 1 : max(.1, (float) ($post->media_aspect_ratio ?: 1.5));
                    @endphp
                    <a href="{{ $postUrl }}" data-post-id="{{ $post->id }}" data-post-modal-open data-post-modal-url="{{ route('portfolio.show', ['item' => $post->id, 'modal' => 1]) }}" class="explore-content-tile" style="--explore-ratio:{{ $tileRatio }}" data-media-ratio="{{ $post->media_aspect_ratio ?? '' }}" title="{{ $post->title }} — {{ $creator->name }}">
                        @if($thumbnailUrl)
                            <img src="{{ $thumbnailUrl }}" alt="{{ $post->title }}" loading="lazy">
                        @elseif($kind === 'video')
                            <video src="{{ $mediaUrl }}" muted playsinline preload="metadata"></video>
                        @elseif($kind === 'audio')
                            <div style="display:grid;place-items:center;width:100%;height:100%;padding:12px;color:#fff;background:linear-gradient(145deg,#30355e,#11131f);text-align:center">
                                <span style="font-size:38px;line-height:1">♫</span>
                            </div>
                        @else
                            <img src="{{ $mediaUrl }}" alt="{{ $post->title }}" loading="lazy">
                        @endif
                        <span class="explore-tile-meta">{{ $post->title }}</span>
                    </a>
                @endforeach
            </div>
            <div style="padding:20px 12px">{{ $posts->links() }}</div>
        @endif
    </section>
    <section class="persistent-tab-panel" data-persistent-panel="creators" id="explore-panel-creators" aria-labelledby="explore-tab-creators" role="tabpanel" aria-hidden="{{ $tab === 'creators' ? 'false' : 'true' }}" @if($tab !== 'creators') inert @endif>
        @if($creators->isEmpty())
            <div class="social-feed-empty" style="margin:18px 14px"><h2 style="margin:0 0 7px;color:var(--text-primary);font-size:17px">Kreator tidak ditemukan</h2><p style="margin:0">Coba nama atau kategori lainnya.</p></div>
        @else
            <div class="explore-creator-grid">
                @foreach($creators as $creator)
                    @php
                        $avatarPath = $creator->user->avatar_url;
                        $avatarUrl = $avatarPath ? (str_starts_with($avatarPath, 'http') ? $avatarPath : request()->getSchemeAndHttpHost().'/storage/'.ltrim($avatarPath, '/')) : null;
                        $profileUrl = $creator->user->handle ? route('freelancer.public-profile', ['handle' => $creator->user->handle]) : route('explore');
                    @endphp
                    <article class="explore-creator-card">
                        <div style="display:flex;align-items:center;gap:12px">
                            @if($avatarUrl)<img src="{{ $avatarUrl }}" alt="" style="width:52px;height:52px;border-radius:50%;object-fit:cover">@else<span style="display:grid;place-items:center;width:52px;height:52px;border-radius:50%;background:var(--primary);color:#fff;font-weight:800">{{ mb_substr($creator->user->name, 0, 1) }}</span>@endif
                            <div style="min-width:0;flex:1"><a href="{{ $profileUrl }}" style="color:var(--text-primary);font-size:14px;font-weight:800;text-decoration:none">{{ $creator->user->name }}</a><div style="color:var(--text-muted);font-size:11px">{{ $creator->user->handle ? '@'.$creator->user->handle : 'Kreator' }}</div></div>
                        </div>
                        @if($creator->bio)<p style="margin:12px 0;color:var(--text-secondary);font-size:12px;line-height:1.6">{{ \Illuminate\Support\Str::limit($creator->bio, 105) }}</p>@endif
                        <div style="display:flex;flex-wrap:wrap;gap:5px;margin-bottom:12px">@foreach($creator->mainCategories->take(3) as $category)<span class="explore-chip">{{ $category->name }}</span>@endforeach</div>
                        <a href="{{ $profileUrl }}" class="primary-button" style="display:inline-flex;justify-content:center;text-decoration:none">Lihat profil · {{ $creator->portfolio_count }} karya</a>
                    </article>
                @endforeach
            </div>
            <div style="padding:20px 12px">{{ $creators->links() }}</div>
        @endif
    </section>
        </div>
    </div>
</div>

<div class="explore-modal-backdrop" id="exploreFilterModal" aria-hidden="true">
    <form method="GET" action="{{ route('explore') }}" class="explore-filter-modal" role="dialog" aria-modal="true" aria-labelledby="exploreFilterTitle">
        <input type="hidden" name="tab" value="{{ $tab }}" data-explore-tab-value>
        <input type="hidden" name="q" value="{{ $queryText }}">
        <header style="display:flex;align-items:center;justify-content:space-between;padding:16px 19px;border-bottom:1px solid var(--border-subtle)">
            <h2 id="exploreFilterTitle" data-explore-filter-title style="margin:0;color:var(--text-primary);font-size:16px">Filter {{ $tab === 'content' ? 'Konten' : 'Kreator' }}</h2>
            <button type="button" id="closeExploreFilters" aria-label="Tutup filter" style="width:36px;height:36px;border-radius:10px;background:var(--bg-raised);color:var(--text-primary)">×</button>
        </header>
        <div class="explore-filter-body">
            <div class="explore-field">
                <label for="filterMainCategory">Kategori Main</label>
                <select name="main_category_id" id="filterMainCategory"><option value="">Semua kategori</option>@foreach($mainCategories as $category)<option value="{{ $category->id }}" @selected($mainCategoryId === $category->id)>{{ $category->name }}</option>@endforeach</select>
            </div>
            <div class="explore-field">
                <label for="filterSubCategory">Kategori Sub</label>
                <select name="sub_category_id" id="filterSubCategory"><option value="">Semua subkategori</option>@foreach($mainCategories as $category)@foreach($category->subCategories as $sub)<option value="{{ $sub->id }}" data-main="{{ $category->id }}" @selected($subCategoryId === $sub->id)>{{ $category->name }} — {{ $sub->name }}</option>@endforeach @endforeach</select>
            </div>
            <div class="explore-price-grid">
                <div class="explore-field">
                    <label for="filterMinPrice">Harga Minimum (Rp)</label>
                    <input type="number" name="min_price" id="filterMinPrice" min="0" step="1000" inputmode="numeric" placeholder="Tidak dibatasi" value="{{ $minPrice ?? '' }}">
                </div>
                <div class="explore-field">
                    <label for="filterMaxPrice">Harga Maksimum (Rp)</label>
                    <input type="number" name="max_price" id="filterMaxPrice" min="0" step="1000" inputmode="numeric" placeholder="Tidak dibatasi" value="{{ $maxPrice ?? '' }}">
                </div>
            </div>
            <label style="display:flex;align-items:center;gap:9px;margin:4px 0 17px;color:var(--text-secondary);font-size:12px"><input type="checkbox" name="only_open" value="1" @checked($onlyOpen)> Hanya kreator yang membuka komisi</label>
            <details class="explore-advanced">
                <summary>
                    <span>Advanced <span class="explore-advanced-hint">· Filter tag Do / Won't Do</span></span>
                </summary>
                <div class="explore-advanced-content">
                    <div class="explore-tag-group">
                        <strong>Do — dikerjakan kreator</strong>
                        <div class="explore-tag-list">
                            @forelse($doTags as $tag)
                                <label class="explore-tag-option"><input type="checkbox" name="do_tag_ids[]" value="{{ $tag->id }}" @checked($doTagIds->contains($tag->id))> {{ $tag->name }}</label>
                            @empty
                                <span class="explore-advanced-hint">Belum ada tag Do.</span>
                            @endforelse
                        </div>
                    </div>
                    <div class="explore-tag-group">
                        <strong>Won't Do — tidak dikerjakan kreator</strong>
                        <div class="explore-tag-list">
                            @forelse($wontDoTags as $tag)
                                <label class="explore-tag-option"><input type="checkbox" name="wont_do_tag_ids[]" value="{{ $tag->id }}" @checked($wontDoTagIds->contains($tag->id))> {{ $tag->name }}</label>
                            @empty
                                <span class="explore-advanced-hint">Belum ada tag Won't Do.</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </details>
        </div>
        <footer class="explore-filter-footer">
            <a href="{{ route('explore', ['tab' => $tab, 'q' => $queryText]) }}" data-explore-reset class="explore-filter-button" style="text-decoration:none">Reset</a>
            <button type="submit" class="primary-button" style="min-width:145px">Terapkan filter</button>
        </footer>
    </form>
</div>
@include('partials.post-viewer-modal')
@endsection

@push('scripts')
<script>
(() => {
    const modal = document.getElementById('exploreFilterModal');
    const open = document.getElementById('openExploreFilters');
    const close = document.getElementById('closeExploreFilters');
    const main = document.getElementById('filterMainCategory');
    const sub = document.getElementById('filterSubCategory');
    const tabValues = document.querySelectorAll('[data-explore-tab-value]');
    const searchInput = document.querySelector('[data-explore-search-input]');
    const filterTitle = document.querySelector('[data-explore-filter-title]');
    const resetLink = document.querySelector('[data-explore-reset]');
    window.addEventListener('creativo:persistent-tab-change', event => {
        if (event.detail?.group !== 'explore') return;
        const isContent = event.detail.tab === 'content';
        tabValues.forEach(input => input.value = event.detail.tab);
        if (searchInput) searchInput.placeholder = isContent
            ? 'Cari karya, judul, atau kreator...'
            : 'Cari nama atau handle kreator...';
        if (filterTitle) filterTitle.textContent = `Filter ${isContent ? 'Konten' : 'Kreator'}`;
        if (resetLink) {
            const params = new URLSearchParams({ tab: event.detail.tab, q: searchInput?.value || '' });
            resetLink.href = `{{ route('explore') }}?${params.toString()}`;
        }
    }, { signal: window.creativoPageController?.signal });
    if (!modal || !open || !close) return;
    const setOpen = (value) => {
        modal.classList.toggle('open', value);
        modal.setAttribute('aria-hidden', value ? 'false' : 'true');
        document.body.style.overflow = value ? 'hidden' : '';
    };
    open.addEventListener('click', () => setOpen(true));
    close.addEventListener('click', () => setOpen(false));
    modal.addEventListener('click', (event) => { if (event.target === modal) setOpen(false); });
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') setOpen(false); }, { signal: window.creativoPageController?.signal });
    main?.addEventListener('change', () => {
        [...sub.options].forEach((option) => {
            if (!option.value) return;
            option.hidden = Boolean(main.value) && option.dataset.main !== main.value;
            if (option.hidden && option.selected) sub.value = '';
        });
    });
    main?.dispatchEvent(new Event('change'));

    document.querySelectorAll('.explore-content-tile[data-media-ratio=""] img, .explore-content-tile[data-media-ratio=""] video').forEach(media => {
        const tile = media.closest('.explore-content-tile');
        const applyRatio = (width, height) => {
            if (tile && width > 0 && height > 0) tile.style.setProperty('--explore-ratio', String(width / height));
        };
        if (media instanceof HTMLImageElement) {
            if (media.complete) applyRatio(media.naturalWidth, media.naturalHeight);
            else media.addEventListener('load', () => applyRatio(media.naturalWidth, media.naturalHeight), { once:true });
        } else {
            if (media.videoWidth && media.videoHeight) applyRatio(media.videoWidth, media.videoHeight);
            else media.addEventListener('loadedmetadata', () => applyRatio(media.videoWidth, media.videoHeight), { once:true });
        }
    });
})();
</script>
@include('partials.persistent-horizontal-tabs')
@endpush

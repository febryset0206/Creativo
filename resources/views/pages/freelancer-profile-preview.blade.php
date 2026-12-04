@extends('layouts.app')

@section('title', ($isPublicProfile ?? false) ? 'Profil Freelancer' : 'Preview Profil Freelancer')
@section('page-title', ($isPublicProfile ?? false) ? 'Profil Freelancer' : 'Preview Profil Freelancer')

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
    .fpv-banner:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 50%,rgba(0,0,0,.28))}
    .fpv-hero-body{padding:0 22px 22px}
    .fpv-identity-row{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-top:-44px;position:relative;z-index:1}
    .fpv-identity{display:flex;align-items:flex-end;gap:14px;min-width:0}
    .fpv-avatar{width:94px;height:94px;display:grid;place-items:center;overflow:hidden;flex-shrink:0;border:4px solid var(--bg-surface);border-radius:50%;background:linear-gradient(135deg,#5865f2,#a855f7);color:#fff;font-size:30px;font-weight:850}
    .fpv-avatar img{width:100%;height:100%;object-fit:cover}
    .fpv-name-wrap{min-width:0;padding-bottom:8px}
    .fpv-name-line{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
    .fpv-name{margin:0;font-size:24px;font-weight:850;letter-spacing:-.5px;overflow-wrap:anywhere}
    .fpv-handle{margin:4px 0 0;color:var(--text-muted);font-size:12px}
    .fpv-verified{padding:4px 8px;border:1px solid rgba(88,101,242,.35);border-radius:20px;background:rgba(88,101,242,.12);color:#9ba5ff;font-size:10px;font-weight:800}
    .fpv-identity-actions{display:flex;align-items:center;flex-shrink:0}
    .fpv-bio{max-width:850px;margin:14px 0;color:var(--text-secondary);font-size:13px;line-height:1.8;white-space:normal}
    .fpv-category-list,.fpv-status-list,.fpv-tag-list{display:flex;flex-wrap:wrap;gap:8px}
    .fpv-category{display:inline-flex;align-items:center;flex-wrap:wrap;gap:6px;padding:7px 10px;border:1px solid var(--border);border-radius:10px;background:var(--bg-raised);font-size:10px;line-height:1.5}
    .fpv-category strong{font-weight:850}
    .fpv-category span{color:var(--text-secondary)}
    .fpv-status{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border:1px solid var(--border);border-radius:30px;background:var(--bg-raised);color:var(--text-secondary);font-size:10px;font-weight:750}
    .fpv-status.open{border-color:rgba(35,165,90,.3);background:rgba(35,165,90,.1);color:#54c987}
    .fpv-status.closed{border-color:rgba(240,178,50,.3);background:rgba(240,178,50,.1);color:#e9bd59}
    .fpv-status.hidden{color:var(--text-muted)}
    .fpv-section-label{margin:17px 0 8px;color:var(--text-muted);font-size:10px;font-weight:850;letter-spacing:.5px;text-transform:uppercase}
    .fpv-tag{display:inline-flex;align-items:center;min-height:30px;padding:5px 10px;border:1px solid var(--border);border-radius:9px;background:var(--bg-raised);color:var(--text-primary);font-size:10px;font-weight:650}
    .fpv-tag.wont{border-color:rgba(240,178,50,.3);background:rgba(240,178,50,.08);color:#e9bd59}
    .fpv-tag-empty{color:var(--text-muted);font-size:10px}
    .fpv-content{margin-top:20px}
    .fpv-tabs{display:flex;gap:19px;overflow-x:auto;border-bottom:1px solid var(--border);scrollbar-width:thin}
    .fpv-tab{min-height:47px;display:inline-flex;align-items:center;position:relative;padding:0 2px;color:var(--text-muted);font-size:12px;font-weight:750;white-space:nowrap}
    .fpv-tab:hover{color:var(--text-primary)}
    .fpv-tab.active{color:var(--text-primary)}
    .fpv-tab.active:after{content:"";position:absolute;left:0;right:0;bottom:-1px;height:3px;border-radius:5px;background:var(--primary)}
    .fpv-panel{margin-top:16px}
    .fpv-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px}
    .fpv-work-card,.fpv-price-card,.fpv-info-card{min-width:0;overflow:hidden;border:1px solid var(--border);border-radius:15px;background:var(--bg-surface)}
    .fpv-media{min-height:170px;display:grid;place-items:center;overflow:hidden;background:var(--bg-raised)}
    .fpv-media img,.fpv-media video{width:100%;height:190px;display:block;object-fit:cover}
    .fpv-media audio{width:calc(100% - 24px);max-width:500px;margin:18px 12px}
    .fpv-no-media{padding:35px 15px;color:var(--text-muted);font-size:11px;text-align:center}
    .fpv-sensitive{width:100%;padding:10px;background:rgba(240,178,50,.06)}
    .fpv-sensitive summary{padding:10px;border:1px solid rgba(240,178,50,.3);border-radius:9px;color:#e9bd59;font-size:10px;font-weight:750;cursor:pointer;text-align:center}
    .fpv-sensitive-body{padding-top:10px}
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
    @media(max-width:900px){.fpv-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:650px){.fpv-banner{height:150px}.fpv-hero-body{padding:0 14px 17px}.fpv-identity-row{margin-top:-35px;align-items:flex-start}.fpv-identity-actions{width:100%;justify-content:flex-end;margin-top:10px}.fpv-avatar{width:76px;height:76px;font-size:24px}.fpv-name{font-size:19px}.fpv-name-wrap{padding-bottom:3px}.fpv-grid,.fpv-price-grid,.fpv-info-grid{grid-template-columns:1fr}.fpv-stat-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.fpv-stat{padding:11px}.fpv-stat strong{font-size:16px}.fpv-toolbar{align-items:stretch}.fpv-toolbar>.fpv-button{width:100%}}
</style>
@endpush

@section('content')
@php
    $user = $profile->user;

    $avatarUrl = $assetUrl($user->avatar_url);
    $bannerUrl = $assetUrl($profile->banner_url);

    $workStatusLabels = [
        'free' => 'Free',
        'sedang_mengerjakan' => 'Sedang Mengerjakan',
        'antrian_penuh' => 'Antrian Penuh',
        'hiatus' => 'Hiatus',
    ];

    $isPublicProfile = $isPublicProfile ?? false;
    $tabUrl = $isPublicProfile
        ? fn ($tab) => route('freelancer.public-profile', ['handle' => $user->handle, 'tab' => $tab])
        : fn ($tab) => route('freelancer.profile.preview', ['tab' => $tab]);
@endphp

<div class="fpv-wrap">
    @unless($isPublicProfile)
        <div class="fpv-toolbar">
            <a href="{{ route('freelancer.dashboard') }}" class="fpv-button">
                ← Dashboard Freelancer
            </a>

            @if($profile->is_published)
                <a
                    href="{{ route('freelancer.public-profile', ['handle' => $user->handle]) }}"
                    class="fpv-button primary"
                    target="_blank"
                    rel="noopener"
                >
                    Buka Profil Publik ↗
                </a>
            @else
                <span class="fpv-button" style="opacity:.7;cursor:default">
                    Profil belum dipublikasikan
                </span>
            @endif
        </div>
    @endunless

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

                    <div class="fpv-name-wrap">
                        <div class="fpv-name-line">
                            <h1 class="fpv-name" style="color:{{ $profile->role_color ?: 'var(--text-primary)' }}">
                                {{ $user->name }}
                            </h1>
                            @if($profile->is_verified)
                                <span class="fpv-verified">✓ Terverifikasi</span>
                            @endif
                        </div>
                        <p class="fpv-handle">@ {{ $user->handle }}</p>
                    </div>
                </div>

                @unless($isPublicProfile)
                    <div class="fpv-identity-actions">
                        <a href="{{ route('freelancer.dashboard', ['tab' => 'profile']) }}" class="fpv-button primary">
                            Edit Profil
                        </a>
                    </div>
                @endunless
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
        </div>
    </section>

    <section class="fpv-content" id="fpv-profile-content">
        <nav class="fpv-tabs" aria-label="Bagian profil freelancer">
            <a href="{{ $tabUrl('portfolio') }}" class="fpv-tab {{ $activeTab === 'portfolio' ? 'active' : '' }}">
                Portofolio ({{ $portfolioItems->count() }})
            </a>
            @if($showPricing)
                <a href="{{ $tabUrl('pricing') }}" class="fpv-tab {{ $activeTab === 'pricing' ? 'active' : '' }}">
                    Pricing
                </a>
            @endif
            <a href="{{ $tabUrl('commission') }}" class="fpv-tab {{ $activeTab === 'commission' ? 'active' : '' }}">
                Komisi & ToS
            </a>
            <a href="{{ $tabUrl('about') }}" class="fpv-tab {{ $activeTab === 'about' ? 'active' : '' }}">
                Tentang
            </a>
        </nav>

        @if($activeTab === 'portfolio')
            <div class="fpv-panel">
                @if($portfolioItems->isEmpty())
                    <div class="fpv-empty">
                        Belum ada portofolio yang ditambahkan.
                    </div>
                @else
                    <div class="fpv-grid">
                        @foreach($portfolioItems as $item)
                            @php
                                $mediaUrl = $assetUrl($item->media_path);
                                $categoryLabel = ($item->mainCategory?->name ?? 'Kategori') . ' · ' . ($item->subCategory?->name ?? 'Umum');
                            @endphp
                            <article class="fpv-work-card">
                                <div class="fpv-media">
                                    @if($item->is_sensitive)
                                        <details class="fpv-sensitive">
                                            <summary>Konten sensitif · Klik untuk melihat</summary>
                                            <div class="fpv-sensitive-body">
                                    @endif

                                    @if(!$mediaUrl)
                                        <div class="fpv-no-media">File media tidak tersedia.</div>
                                    @elseif($item->media_type === 'image')
                                        <img src="{{ $mediaUrl }}" alt="{{ $item->title }}" loading="lazy">
                                    @elseif($item->media_type === 'video')
                                        <video controls preload="metadata" playsinline>
                                            <source src="{{ $mediaUrl }}" type="{{ $item->mime_type ?: 'video/mp4' }}">
                                            Browser kamu tidak mendukung pemutaran video.
                                        </video>
                                    @elseif($item->media_type === 'audio')
                                        <audio controls preload="metadata">
                                            <source src="{{ $mediaUrl }}" type="{{ $item->mime_type ?: 'audio/mpeg' }}">
                                            Browser kamu tidak mendukung pemutaran audio.
                                        </audio>
                                    @else
                                        <a href="{{ $mediaUrl }}" target="_blank" rel="noopener" class="fpv-no-media">
                                            Buka file media
                                        </a>
                                    @endif

                                    @if($item->is_sensitive)
                                            </div>
                                        </details>
                                    @endif
                                </div>

                                <div class="fpv-work-body">
                                    <p class="fpv-work-category">{{ $categoryLabel }}</p>
                                    <h2 class="fpv-work-title">{{ $item->title }}</h2>
                                    @if($item->description)
                                        <p class="fpv-work-description">{{ $item->description }}</p>
                                    @endif
                                    @if($item->processing_status && $item->processing_status !== 'ready')
                                        <span class="fpv-processing">Status media: {{ ucfirst($item->processing_status) }}</span>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if($activeTab === 'pricing')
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
        @endif

        @if($activeTab === 'commission')
            <div class="fpv-panel fpv-info-grid">
                <article class="fpv-info-card">
                    <h3>Aturan & Ketentuan (ToS) Komisi</h3>
                    <p>{{ $commissionSettings?->tos_text ?: 'Belum ada ketentuan khusus yang ditulis oleh freelancer.' }}</p>
                </article>

                <article class="fpv-info-card">
                    <h3>Informasi Slot Komisi</h3>
                    <p>
                        Maksimal slot: {{ $commissionSettings?->max_slots ?? 5 }}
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
        @endif

        @if($activeTab === 'about')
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
        @endif
    </section>
</div>
@endsection

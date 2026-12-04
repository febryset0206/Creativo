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
    .fd-grid-cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px}
    .fd-work-card{min-width:0;overflow:hidden;border:1px solid var(--border);border-radius:14px;background:var(--bg-raised)}
    .fd-work-image{height:155px;position:relative;overflow:hidden;background:#202027;display:grid;place-items:center}
    .fd-work-image img,.fd-work-image video{width:100%;height:100%;object-fit:cover}
    .fd-work-image audio{width:calc(100% - 20px);max-width:100%}
    .fd-media-preview{display:grid;place-items:center;min-height:80px;padding:12px;border:1px dashed var(--border);border-radius:11px;background:var(--bg-raised)}
    .fd-media-preview[hidden]{display:none}
    .fd-media-preview img,.fd-media-preview video{display:block;max-width:100%;max-height:260px;border-radius:8px}
    .fd-media-preview audio{width:100%;max-width:500px}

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
    @media(max-width:1050px){.fd-check-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.fd-grid-cards{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:760px){.fd-header{flex-direction:column}.fd-actions{justify-content:flex-start}.fd-check-grid{grid-template-columns:1fr}.fd-grid-cards{grid-template-columns:repeat(2,minmax(0,1fr))}.fd-setting-grid{grid-template-columns:1fr}}
    @media(max-width:560px){.fd-panel{padding:15px}.fd-form-grid{grid-template-columns:1fr;gap:0}.fd-pair-picker{grid-template-columns:1fr 1fr}.fd-pair-picker .fd-button{grid-column:1/-1}.fd-addon-row{grid-template-columns:1fr 105px}.fd-addon-row button{grid-column:1/-1}.fd-grid-cards{grid-template-columns:1fr}.fd-work-image{height:190px}.fd-submit-row{justify-content:stretch}.fd-submit-row .fd-button{flex:1}}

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
            : \Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar_url))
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
        'free' => 'Free',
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
                    class="fd-check-item {{ $item['done'] ? 'done' : '' }}"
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

    <nav class="fd-tabs" role="tablist" aria-label="Pengaturan Freelancer">
        @foreach($tabs as $tabId => $tabLabel)
            <a
                href="{{ route('freelancer.dashboard', ['tab' => $tabId]) }}"
                class="fd-tab {{ $activeTab === $tabId ? 'active' : '' }}"
                role="tab"
                aria-selected="{{ $activeTab === $tabId ? 'true' : 'false' }}"
            >
                {{ $tabLabel }}
            </a>
        @endforeach
    </nav>

    {{-- =========================================
         TAB 1: PROFIL DASAR
    ========================================== --}}
    @if($activeTab === 'profile')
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
    @endif

    {{-- =========================================
         TAB 2: KATEGORI & TAG
    ========================================== --}}
    @if($activeTab === 'categories')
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
    @endif

    {{-- =========================================
         TAB 3: PORTOFOLIO
    ========================================== --}}
    @if($activeTab === 'portfolio')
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
                    class="fd-grid-cards"
                    id="fdPortfolioGrid"
                    @if($profile->portfolio->isEmpty()) hidden @endif
                >
                    @foreach($profile->portfolio as $item)
                        <article class="fd-work-card" data-portfolio-id="{{ $item->id }}">
                                <div class="fd-work-image">
                                    @php
                                        $portfolioMediaUrl = null;

                                        $mediaPath = $item->media_path;

                                        if (
                                            is_string($mediaPath) &&
                                            trim($mediaPath) !== ''
                                        ) {
                                            $mediaDisk = \Illuminate\Support\Facades\Storage::disk('public');

                                            if ($mediaDisk->exists($mediaPath)) {
                                                $portfolioMediaUrl = $mediaDisk->url($mediaPath);
                                            }
                                        }
                                    @endphp

                                    @if($portfolioMediaUrl)

                                        @if($item->media_type === 'video')

                                            <video controls preload="metadata">
                                                <source
                                                    src="{{ $portfolioMediaUrl }}"
                                                    type="{{ $item->mime_type ?: 'video/mp4' }}"
                                                >
                                                Browser kamu tidak mendukung video.
                                            </video>

                                        @elseif($item->media_type === 'audio')

                                            <audio controls preload="metadata">
                                                <source
                                                    src="{{ $portfolioMediaUrl }}"
                                                    type="{{ $item->mime_type ?: 'audio/mpeg' }}"
                                                >
                                                Browser kamu tidak mendukung audio.
                                            </audio>

                                        @else

                                            <img
                                                src="{{ $portfolioMediaUrl }}"
                                                alt="{{ $item->title }}"
                                            >

                                        @endif

                                    @else

                                        <div style="
                                            padding:20px;
                                            text-align:center;
                                            color:var(--text-muted);
                                            font-size:11px;
                                        ">
                                            File media belum tersedia.
                                        </div>

                                    @endif
                                </div>
                                <div class="fd-work-body">
                                    <div class="fd-work-category">{{ $item->mainCategory->name }} – {{ $item->subCategory->name }}</div>
                                    <h3 class="fd-work-title">{{ $item->title }}</h3>
                                    @if($item->is_sensitive)
                                        <span class="fd-sensitive-label">Konten Sensitif</span>
                                    @endif
                                    @if($item->description)
                                        <p class="fd-work-description">{{ $item->description }}</p>
                                    @endif
                                    <div class="fd-work-footer">
                                        <span class="fd-small-meta">{{ $item->created_at->format('d M Y') }}</span>
                                        <form method="POST" action="{{ route('freelancer.dashboard.portfolio.destroy', $item->id) }}" onsubmit="return confirm('Hapus karya ini dari portofolio?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="fd-button danger" style="min-height:31px;padding:0 9px">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                    @endforeach
                </div>
            </section>
        </div>
    @endif

    {{-- =========================================
         TAB 4: PRICING
    ========================================== --}}
    @if($activeTab === 'pricing')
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
    @endif

    {{-- =========================================
         TAB 5: KOMISI & STATUS
    ========================================== --}}
    @if($activeTab === 'commission')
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
                        <label for="fdMaxSlots">Maksimal Slot Antrian Aktif</label>
                        <input class="fd-input" id="fdMaxSlots" name="max_slots" type="number" min="1" max="50" value="{{ old('max_slots', $settings?->max_slots ?? 5) }}" required>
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
    @endif

    {{-- =========================================
         TAB 6: PRIVASI & TAMPILAN
    ========================================== --}}
    @if($activeTab === 'visibility')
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
    @endif

</div>
@endsection

@push('scripts')
<script>
(() => {
    // -----------------------------------------
    // Local auto-save untuk field teks non-sensitif
    // Sesuai perilaku dashboard di template React.
    // -----------------------------------------
    const draftUserId = @json(auth()->id());
    const draftKey = `creativo_draft_${draftUserId}`;
    const activeTab = @json($activeTab);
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

    if (portfolioPairSelect) {
        portfolioPairSelect.addEventListener('change', () => {
            updatePortfolioMediaRules(true);
        });

        updatePortfolioMediaRules(false);
    }

    if (portfolioMediaInput && portfolioMediaPreview) {
        portfolioMediaInput.addEventListener('change', () => {
            clearPortfolioMediaPreview();

            const file = portfolioMediaInput.files?.[0];
            if (!file) return;

            const kind = file.type.startsWith('video/')
                ? 'video'
                : file.type.startsWith('audio/')
                    ? 'audio'
                    : file.type.startsWith('image/')
                        ? 'image'
                        : null;

            const selectedKind = portfolioMediaInput.dataset.mediaKind;
            const allowed = selectedKind === 'mixed'
                ? ['image', 'video'].includes(kind)
                : kind === selectedKind;

            if (!allowed) {
                portfolioMediaInput.value = '';
                alert('Jenis file tidak sesuai dengan kategori Main yang dipilih.');
                return;
            }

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
        });
    }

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

            const mediaBox = document.createElement('div');
            mediaBox.className = 'fd-work-image';

            const body = document.createElement('div');
            body.className = 'fd-work-body';

            const category = document.createElement('div');
            category.className = 'fd-work-category';
            category.textContent = `${item.main_category || 'Kategori'} – ${item.sub_category || 'Subkategori'}`;

            const title = document.createElement('h3');
            title.className = 'fd-work-title';
            title.textContent = item.title || 'Karya baru';

            if (item.is_sensitive) {
                const sensitive = document.createElement('span');
                sensitive.className = 'fd-sensitive-label';
                sensitive.textContent = 'Konten Sensitif';
                body.append(category, title, sensitive);
            } else {
                body.append(category, title);
            }

            if (item.description) {
                const description = document.createElement('p');
                description.className = 'fd-work-description';
                description.textContent = item.description;
                body.appendChild(description);
            }

            const status = document.createElement('p');
            status.className = 'fd-work-description';
            status.dataset.mediaStatus = '1';
            status.textContent = 'Menunggu pemrosesan...';

            const footer = document.createElement('div');
            footer.className = 'fd-work-footer';

            const date = document.createElement('span');
            date.className = 'fd-small-meta';
            date.textContent = 'Baru saja';

            const deleteForm = document.createElement('form');
            deleteForm.method = 'POST';
            deleteForm.action = item.delete_url || '#';
            deleteForm.addEventListener('submit', event => {
                if (!confirm('Hapus karya ini dari portofolio?')) event.preventDefault();
            });

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = fdUploadForm.querySelector('[name="_token"]')?.value || '';

            const method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';

            const deleteButton = document.createElement('button');
            deleteButton.type = 'submit';
            deleteButton.className = 'fd-button danger';
            deleteButton.style.minHeight = '31px';
            deleteButton.style.padding = '0 9px';
            deleteButton.textContent = 'Hapus';

            deleteForm.append(csrf, method, deleteButton);
            footer.append(date, deleteForm);
            body.append(status, footer);
            card.append(mediaBox, body);

            if (fdPortfolioEmpty) fdPortfolioEmpty.hidden = true;
            if (fdPortfolioGrid) {
                fdPortfolioGrid.hidden = false;
                fdPortfolioGrid.prepend(card);
            }
            fdUpdatePortfolioCount();

            return { card, mediaBox, status };
        }

        function fdUpdatePortfolioCard(elements, item) {
            const { mediaBox, status } = elements;
            mediaBox.innerHTML = '';

            if (item.media_url) {
                let media;

                if (item.media_type === 'video') {
                    media = document.createElement('video');
                    media.controls = true;
                    media.preload = 'metadata';
                } else if (item.media_type === 'audio') {
                    media = document.createElement('audio');
                    media.controls = true;
                    media.preload = 'metadata';
                } else {
                    media = document.createElement('img');
                    media.alt = item.title || 'Karya portofolio';
                }

                if (media.tagName === 'VIDEO' || media.tagName === 'AUDIO') {
                    const source = document.createElement('source');
                    source.src = item.media_url;
                    if (item.mime_type) source.type = item.mime_type;
                    media.appendChild(source);
                } else {
                    media.src = item.media_url;
                }

                mediaBox.appendChild(media);
            }

            if (item.processing_status === 'ready') {
                status.textContent = item.processing_error
                    || 'Media berhasil disimpan dan siap ditampilkan.';
                status.style.color = '#54ca84';
            } else if (item.processing_status === 'failed') {
                status.textContent = 'Optimasi gagal. File asli tetap dipertahankan.';
                status.style.color = '#ff8588';
            } else {
                status.textContent = 'Media sedang diproses di server...';
                status.style.color = '';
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

        fdUploadForm.addEventListener('submit', event => {
            event.preventDefault();
            if (fdUploading) return;

            const file = portfolioMediaInput.files?.[0];
            if (!file) {
                fdShowUploadFeedback('Pilih file terlebih dahulu.');
                return;
            }

            if (file.size > FD_MAX_UPLOAD_SIZE) {
                fdShowUploadFeedback('Maksimal ukuran file adalah 150 MB.');
                return;
            }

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

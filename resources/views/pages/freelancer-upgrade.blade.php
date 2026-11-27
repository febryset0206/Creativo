
@extends('layouts.app')

@section('title', 'Jadi Freelancer')
@section('page-title', 'Jadi Freelancer')

@push('styles')
<style>
    .upgrade-wrapper {
        width: 100%;
        max-width: 850px;
        margin: 0 auto;
    }

    .upgrade-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .upgrade-step-label {
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .upgrade-progress {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 6px;
        margin-bottom: 22px;
    }

    .upgrade-progress span {
        height: 7px;
        background: var(--bg-raised);
        border-radius: 20px;
        transition: background .2s ease;
    }

    .upgrade-progress span.done {
        background: var(--primary);
    }

    .upgrade-card {
        padding: 26px;
        background: var(--bg-surface);
        border: 1px solid var(--border);
        border-radius: 22px;
    }

    .upgrade-card h1,
    .upgrade-card h2 {
        margin: 0;
        color: var(--text-primary);
        font-weight: 800;
        letter-spacing: -.4px;
    }

    .upgrade-card h1 {
        font-size: 25px;
    }

    .upgrade-card h2 {
        font-size: 21px;
    }

    .upgrade-description {
        margin-top: 9px;
        color: var(--text-secondary);
        font-size: 13px;
        line-height: 1.8;
    }

    .upgrade-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .upgrade-info {
        padding: 17px;
        background: var(--bg-raised);
        border: 1px solid var(--border);
        border-radius: 15px;
    }

    .upgrade-info h3 {
        margin: 0 0 12px;
        font-size: 13px;
        font-weight: 800;
    }

    .upgrade-info ul {
        margin: 0;
        padding-left: 17px;
        color: var(--text-secondary);
        font-size: 11px;
        line-height: 1.9;
    }

    .upgrade-warning {
        background: rgba(240,178,50,.09);
        border-color: rgba(240,178,50,.3);
    }

    .upgrade-success {
        color: #23A55A;
    }

    .upgrade-field {
        margin-bottom: 17px;
    }

    .upgrade-field label,
    .upgrade-field-label {
        display: block;
        margin-bottom: 7px;
        color: var(--text-secondary);
        font-size: 12px;
        font-weight: 700;
    }

    .upgrade-input,
    .upgrade-select,
    .upgrade-textarea {
        width: 100%;
        min-height: 45px;
        padding: 0 13px;
        color: var(--text-primary);
        background: var(--bg-raised);
        border: 1px solid var(--border);
        border-radius: 11px;
        outline: none;
        font-size: 13px;
    }

    .upgrade-textarea {
        min-height: 100px;
        padding: 12px 13px;
        resize: vertical;
    }

    .upgrade-input:focus,
    .upgrade-select:focus,
    .upgrade-textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(88,101,242,.13);
    }

    .upgrade-input::placeholder,
    .upgrade-textarea::placeholder {
        color: var(--text-muted);
    }

    .upgrade-select option {
        background: var(--bg-surface);
        color: var(--text-primary);
    }

    .upgrade-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 25px;
        padding-top: 19px;
        border-top: 1px solid var(--border);
    }

    .upgrade-actions-right {
        display: flex;
        gap: 9px;
        margin-left: auto;
    }

    .upgrade-button {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 17px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--bg-raised);
        color: var(--text-primary);
        font-size: 12px;
        font-weight: 750;
        cursor: pointer;
        transition: .15s;
    }

    .upgrade-button:hover {
        background: var(--bg-selected);
    }

    .upgrade-button.primary {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .upgrade-button.primary:hover {
        background: var(--primary-hover);
    }

    .upgrade-button:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .upgrade-error {
        padding: 13px 15px;
        margin-bottom: 18px;
        background: rgba(242,63,66,.10);
        border: 1px solid rgba(242,63,66,.3);
        border-radius: 11px;
        color: #ff8588;
        font-size: 12px;
        line-height: 1.8;
    }

    .upgrade-note {
        padding: 14px;
        background: var(--bg-raised);
        border: 1px solid var(--border);
        border-radius: 12px;
        color: var(--text-secondary);
        font-size: 11px;
        line-height: 1.8;
    }

    .upgrade-pair-list,
    .upgrade-tag-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .upgrade-pair {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 8px 11px;
        background: rgba(88,101,242,.13);
        border: 1px solid rgba(88,101,242,.35);
        border-radius: 30px;
        color: var(--text-primary);
        font-size: 11px;
        font-weight: 700;
    }

    .upgrade-pair button {
        padding: 0 2px;
        background: none;
        border: 0;
        color: var(--text-muted);
        font-size: 17px;
        cursor: pointer;
    }

    .upgrade-pair button:hover {
        color: var(--danger);
    }

    .upgrade-tag {
        min-height: 35px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 0 12px;
        background: var(--bg-raised);
        border: 1px solid var(--border);
        border-radius: 30px;
        color: var(--text-secondary);
        font-size: 11px;
        font-weight: 650;
        cursor: pointer;
        transition: .15s;
    }

    .upgrade-tag input {
        width: 14px;
        height: 14px;
        accent-color: var(--primary);
    }

    .upgrade-tag:has(input:checked) {
        background: rgba(88,101,242,.17);
        border-color: var(--primary);
        color: var(--text-primary);
    }

    .upgrade-tag.do:has(input:checked) {
        background: rgba(35,165,90,.13);
        border-color: #23A55A;
    }

    .upgrade-tag.wont:has(input:checked) {
        background: rgba(242,63,66,.13);
        border-color: #F23F42;
        color: #ff8588;
    }

    .upgrade-preview {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 14px;
        background: var(--bg-raised);
        border: 1px solid var(--border);
        border-radius: 13px;
    }

    .upgrade-avatar {
        width: 66px;
        height: 66px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        overflow: hidden;
        border-radius: 50%;
        background: linear-gradient(135deg,#5865f2,#a855f7);
        color: white;
        font-size: 22px;
        font-weight: 800;
    }

    .upgrade-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .upgrade-review {
        padding: 16px;
        background: var(--bg-raised);
        border: 1px solid var(--border);
        border-radius: 14px;
    }

    .upgrade-review-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--border);
        font-size: 12px;
    }

    .upgrade-review-row:last-child {
        border-bottom: 0;
    }

    .upgrade-review-row span:first-child {
        color: var(--text-muted);
    }

    .upgrade-review-row strong {
        text-align: right;
        color: var(--text-primary);
    }

    .upgrade-fee {
        padding: 17px;
        border: 1px solid rgba(88,101,242,.35);
        background: rgba(88,101,242,.10);
        border-radius: 15px;
    }

    .upgrade-fee-grid {
        display: grid;
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 10px;
        margin-top: 12px;
        padding: 13px;
        background: var(--bg-surface);
        border-radius: 11px;
    }

    .upgrade-fee-grid span {
        display: block;
        color: var(--text-muted);
        font-size: 10px;
    }

    .upgrade-fee-grid strong {
        display: block;
        margin-top: 6px;
        font-size: 12px;
    }

    .upgrade-modal {
        width: min(100% - 30px, 450px);
        padding: 24px;
        border: 1px solid var(--border);
        border-radius: 20px;
        background: var(--bg-surface);
        color: var(--text-primary);
    }

    .upgrade-modal::backdrop {
        background: rgba(0,0,0,.72);
        backdrop-filter: blur(4px);
    }

    @media(max-width: 600px) {
        .upgrade-card {
            padding: 19px 16px;
            border-radius: 17px;
        }

        .upgrade-card h1 {
            font-size: 22px;
        }

        .upgrade-card h2 {
            font-size: 19px;
        }

        .upgrade-grid {
            grid-template-columns: 1fr;
        }

        .upgrade-actions {
            align-items: stretch;
        }

        .upgrade-actions-right {
            width: 100%;
        }

        .upgrade-actions-right .upgrade-button {
            flex: 1;
        }

        .upgrade-fee-grid {
            grid-template-columns: 1fr;
        }

        .upgrade-review-row {
            flex-direction: column;
            gap: 4px;
        }

        .upgrade-review-row strong {
            text-align: left;
        }

        /* FIX: Prevent collision with sidebar upgrade card */

        .upgrade-wrapper .upgrade-card,
        .upgrade-wrapper .wizard-card {
            max-height: none !important;
            height: auto;
            overflow: visible !important;
            margin-top: 0;
        }
    }
</style>
@endpush

@section('content')

@php
    $draftCategories = old('categories', $draft['categories'] ?? []);

    $selectedDo = array_map(
        'strval',
        old('doTagIds', $draft['doTagIds'] ?? [])
    );

    $selectedWont = array_map(
        'strval',
        old('wontDoTagIds', $draft['wontDoTagIds'] ?? [])
    );

    $profileName = old('name', $draft['name'] ?? auth()->user()->name);

    $profileHandle = old('handle', $draft['handle'] ?? auth()->user()->handle);

    $profileBio = old('bio', $draft['bio'] ?? '');

    $selectedProvider = old(
        'payoutProviderCode',
        $draft['payoutProviderCode'] ?? 'bca'
    );

    $selectedHolder = old(
        'payoutHolderName',
        $draft['payoutHolderName'] ?? auth()->user()->name
    );

    $feePercent = round($feeRate * 100);

    $feeExample = 100000;
    $feeAmount = round($feeExample * $feeRate);
    $netAmount = $feeExample - $feeAmount;
@endphp

<div class="upgrade-wrapper">

    <!-- TOP PROGRESS -->

    <div class="upgrade-top">
        <a href="{{ route('account') }}" class="upgrade-button">
            ← Kembali ke Akun
        </a>

        <span class="upgrade-step-label">
            Langkah {{ $step }} dari 6
        </span>
    </div>

    <div class="upgrade-progress">
        @for($i = 1; $i <= 6; $i++)
            <span class="{{ $step >= $i ? 'done' : '' }}"></span>
        @endfor
    </div>

    <!-- ERROR MESSAGE -->

    @if($errors->any())
        <div class="upgrade-error" role="alert">
            <strong>Periksa kembali data berikut:</strong>

            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if(session('status'))
        <div class="upgrade-note" style="margin-bottom:15px">
            {{ session('status') }}
        </div>
    @endif

    <!-- ===================================
         STEP 1
    ==================================== -->

    @if($step === 1)

        <form
            method="POST"
            action="{{ route('freelancer.upgrade.step') }}"
        >
            @csrf

            <input type="hidden" name="current_step" value="1">

            <section class="upgrade-card">

                <div style="margin-bottom:20px">
                    <div class="empty-state-icon" style="margin:0 0 17px">
                        @include('partials.icon', [
                            'name' => 'briefcase',
                            'size' => 25
                        ])
                    </div>

                    <h1>Jadi Freelancer di Creativo</h1>

                    <p class="upgrade-description">
                        Buka profil kreatif publikmu untuk menerima
                        pesanan komisi dari klien di seluruh Indonesia.
                    </p>
                </div>

                <div class="upgrade-grid">

                    <div class="upgrade-info">
                        <h3 class="upgrade-success">
                            ✓ Yang Kamu Dapatkan
                        </h3>

                        <ul>
                            <li>
                                Profil publik yang muncul di Beranda dan Jelajah.
                            </li>

                            <li>
                                Portofolio terstruktur per kategori Main dan Sub.
                            </li>

                            <li>
                                Paket Pricing, Add-on, ToS, serta batas Do dan Won't Do.
                            </li>

                            <li>
                                Sistem escrow dan halaman Pendapatan.
                            </li>

                            <li>
                                Akses Komisi Masuk serta tetap dapat memesan
                                komisi kepada kreator lain.
                            </li>
                        </ul>
                    </div>

                    <div class="upgrade-info upgrade-warning">
                        <h3 style="color:#F0B232">
                            ⚠ Konsekuensi Penting
                        </h3>

                        <ul>
                            <li>
                                <strong>Bersifat permanen:</strong>
                                akun Freelancer tidak dapat kembali menjadi
                                akun Normal.
                            </li>

                            <li>
                                Kamu tetap dapat menutup slot komisi atau
                                memasang status Hiatus.
                            </li>

                            <li>
                                Potongan platform sebesar
                                <strong>{{ $feePercent }}%</strong>
                                dari setiap komisi yang selesai.
                            </li>
                        </ul>
                    </div>

                </div>

                <div class="upgrade-note" style="margin-top:15px">
                    Kamu akan diminta mengisi kategori layanan, profil,
                    tag pekerjaan, serta rekening pencairan.
                </div>

                <div class="upgrade-actions">

                    <button
                        type="submit"
                        name="direction"
                        value="exit"
                        class="upgrade-button"
                    >
                        Simpan Draf & Keluar
                    </button>

                    <div class="upgrade-actions-right">

                        <button
                            type="submit"
                            name="direction"
                            value="next"
                            class="upgrade-button primary"
                        >
                            Mulai Pendaftaran →
                        </button>

                    </div>

                </div>

            </section>

        </form>

    @endif

    <!-- ===================================
         STEP 2: CATEGORY PAIRS
    ==================================== -->

    @if($step === 2)

        @php
            $initialMainId = $draftCategories[0]['mainCategoryId']
                ?? $mainCategories->first()?->id;

            $firstSub = $subCategories
                ->firstWhere('main_category_id', (int) $initialMainId);

            $initialSubId = $draftCategories[0]['subCategoryId']
                ?? $firstSub?->id;
        @endphp

        <form
            method="POST"
            action="{{ route('freelancer.upgrade.step') }}"
            id="categoryForm"
        >
            @csrf

            <input type="hidden" name="current_step" value="2">

            <section class="upgrade-card">

                <h2>Pilih Kategori Main & Sub</h2>

                <p class="upgrade-description">
                    Tentukan layanan yang kamu tawarkan.
                    Portofolio dan Pricing akan dikelompokkan
                    berdasarkan pasangan kategori yang kamu aktifkan.
                </p>

                <div
                    style="display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr) auto;gap:9px;margin-top:22px"
                    id="categoryPicker"
                >

                    <select
                        id="pickMainId"
                        class="upgrade-select"
                        aria-label="Kategori Main"
                    >
                        @foreach($mainCategories as $main)
                            <option
                                value="{{ $main->id }}"
                                @selected((string)$initialMainId === (string)$main->id)
                            >
                                {{ $main->name }}
                            </option>
                        @endforeach
                    </select>

                    <select
                        id="pickSubId"
                        class="upgrade-select"
                        aria-label="Kategori Sub"
                    >
                        @foreach($subCategories as $sub)
                            <option
                                value="{{ $sub->id }}"
                                data-main-id="{{ $sub->main_category_id }}"
                                @selected((string)$initialSubId === (string)$sub->id)
                            >
                                {{ $sub->name }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        type="button"
                        class="upgrade-button primary"
                        id="addCategoryPair"
                    >
                        + Tambah
                    </button>

                </div>

                <div style="margin-top:23px">
                    <div class="upgrade-field-label">
                        Pasangan kategori aktif
                    </div>

                    <div
                        id="categoryPairList"
                        class="upgrade-pair-list"
                    >

                        @foreach($draftCategories as $index => $pair)

                            @php
                                $pairMain = $mainCategories->firstWhere(
                                    'id',
                                    (int)($pair['mainCategoryId'] ?? 0)
                                );

                                $pairSub = $subCategories->firstWhere(
                                    'id',
                                    (int)($pair['subCategoryId'] ?? 0)
                                );
                            @endphp

                            @if($pairMain && $pairSub)
                                <div
                                    class="upgrade-pair"
                                    data-main-id="{{ $pairMain->id }}"
                                    data-sub-id="{{ $pairSub->id }}"
                                >

                                    <input
                                        type="hidden"
                                        name="categories[{{ $index }}][mainCategoryId]"
                                        value="{{ $pairMain->id }}"
                                    >

                                    <input
                                        type="hidden"
                                        name="categories[{{ $index }}][subCategoryId]"
                                        value="{{ $pairSub->id }}"
                                    >

                                    <span>
                                        {{ $pairMain->name }} · {{ $pairSub->name }}
                                    </span>

                                    <button
                                        type="button"
                                        class="remove-pair"
                                        aria-label="Hapus kategori"
                                    >
                                        ×
                                    </button>

                                </div>
                            @endif

                        @endforeach

                    </div>

                    <p
                        id="categoryEmpty"
                        class="upgrade-description"
                        style="font-size:11px;margin-top:10px;{{ count($draftCategories) > 0 ? 'display:none' : '' }}"
                    >
                        Belum ada pasangan kategori. Pilih minimal satu pasangan.
                    </p>
                </div>

                <div class="upgrade-actions">

                    <button
                        type="submit"
                        name="direction"
                        value="exit"
                        class="upgrade-button"
                    >
                        Simpan Draf & Keluar
                    </button>

                    <div class="upgrade-actions-right">

                        <button
                            type="submit"
                            name="direction"
                            value="back"
                            class="upgrade-button"
                        >
                            ← Kembali
                        </button>

                        <button
                            type="submit"
                            name="direction"
                            value="next"
                            class="upgrade-button primary"
                        >
                            Lanjut →
                        </button>

                    </div>

                </div>

            </section>

        </form>

    @endif

    <!-- ===================================
         STEP 3: PROFILE AND TAGS
    ==================================== -->

    @if($step === 3)

        <form
            method="POST"
            action="{{ route('freelancer.upgrade.step') }}"
            enctype="multipart/form-data"
            id="profileForm"
        >
            @csrf

            <input type="hidden" name="current_step" value="3">

            <section class="upgrade-card">

                <h2>Profil Publik & Tag Do / Won't Do</h2>

                <p class="upgrade-description">
                    Lengkapi identitas kreator dan batasan pekerjaan
                    yang kamu terima.
                </p>

                <!-- AVATAR -->

                <div class="upgrade-preview" style="margin-top:22px">

                    <div class="upgrade-avatar" id="avatarPreview">

                        @if($avatarImageUrl)
                            <img
                                src="{{ $avatarImageUrl }}"
                                alt="Avatar Freelancer"
                            >
                        @else
                            {{ strtoupper(substr($profileName ?: 'C', 0, 1)) }}
                        @endif

                    </div>

                    <div style="min-width:0">

                        <div style="font-size:13px;font-weight:750">
                            Foto Profil
                        </div>

                        <p style="margin-top:5px;color:var(--text-muted);font-size:11px">
                            JPG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>

                        <label
                            class="upgrade-button"
                            style="margin-top:9px;min-height:36px"
                        >
                            Pilih Foto

                            <input
                                type="file"
                                name="avatar"
                                id="avatarInput"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                hidden
                            >
                        </label>

                    </div>

                </div>

                <!-- NAME AND HANDLE -->

                <div class="upgrade-grid" style="margin-top:20px">

                    <div class="upgrade-field">
                        <label for="profileName">
                            Nama Tampilan
                        </label>

                        <input
                            class="upgrade-input"
                            id="profileName"
                            name="name"
                            type="text"
                            maxlength="80"
                            minlength="2"
                            value="{{ $profileName }}"
                            required
                        >
                    </div>

                    <div class="upgrade-field">
                        <label for="profileHandle">
                            Handle (@username)
                        </label>

                        <input
                            class="upgrade-input"
                            id="profileHandle"
                            name="handle"
                            type="text"
                            minlength="3"
                            maxlength="40"
                            pattern="[a-zA-Z0-9_]+"
                            value="{{ $profileHandle }}"
                            required
                        >

                        <small style="color:var(--text-muted);font-size:10px">
                            Hanya huruf, angka, dan underscore.
                        </small>
                    </div>

                </div>

                <!-- BIO -->

                <div class="upgrade-field">

                    <label for="profileBio">
                        Bio Singkat
                    </label>

                    <textarea
                        class="upgrade-textarea"
                        id="profileBio"
                        name="bio"
                        maxlength="3000"
                        placeholder="Ceritakan gaya karyamu, spesialisasi, atau pengalamanmu..."
                    >{{ $profileBio }}</textarea>

                </div>

                <!-- DO TAGS -->

                <div style="margin-top:23px;padding-top:20px;border-top:1px solid var(--border)">

                    <div
                        style="font-size:13px;font-weight:800;color:#23A55A;margin-bottom:10px"
                    >
                        ✓ Tag Do — Mau Dikerjakan
                    </div>

                    <div class="upgrade-tag-list" id="doTagList">

                        @foreach($tags->where('type', 'do') as $tag)

                            <label class="upgrade-tag do">

                                <input
                                    type="checkbox"
                                    name="doTagIds[]"
                                    value="{{ $tag->id }}"
                                    @checked(in_array((string)$tag->id, $selectedDo, true))
                                >

                                {{ $tag->name }}

                            </label>

                        @endforeach

                    </div>

                </div>

                <!-- WON'T DO TAGS -->

                <div style="margin-top:22px">

                    <div
                        style="font-size:13px;font-weight:800;color:#F23F42;margin-bottom:10px"
                    >
                        ✕ Tag Won't Do — Tidak Dikerjakan
                    </div>

                    <div class="upgrade-tag-list" id="wontTagList">

                        @foreach($tags->where('type', 'wont_do') as $tag)

                            <label class="upgrade-tag wont">

                                <input
                                    type="checkbox"
                                    name="wontDoTagIds[]"
                                    value="{{ $tag->id }}"
                                    @checked(in_array((string)$tag->id, $selectedWont, true))
                                >

                                {{ $tag->name }}

                            </label>

                        @endforeach

                    </div>

                </div>

                <div class="upgrade-note" style="margin-top:17px">
                    Tag Do dan Won't Do tidak boleh menggunakan nama yang
                    sama. Ini membantu calon klien memahami jenis pekerjaan
                    yang kamu terima dan hindari.
                </div>

                <div class="upgrade-actions">

                    <button
                        type="submit"
                        name="direction"
                        value="exit"
                        class="upgrade-button"
                    >
                        Simpan Draf & Keluar
                    </button>

                    <div class="upgrade-actions-right">

                        <button
                            type="submit"
                            name="direction"
                            value="back"
                            class="upgrade-button"
                        >
                            ← Kembali
                        </button>

                        <button
                            type="submit"
                            name="direction"
                            value="next"
                            class="upgrade-button primary"
                        >
                            Lanjut →
                        </button>

                    </div>

                </div>

            </section>

        </form>

        <!-- CUSTOM TAG FORM: TERPISAH DARI FORM PROFIL -->

        <section class="surface-card" style="margin-top:15px">

            <h3 style="font-size:13px;font-weight:800;margin:0 0 6px">
                Buat Tag Kustom
            </h3>

            <p style="font-size:11px;color:var(--text-secondary);margin:0 0 13px">
                Tambahkan tag yang belum tersedia dalam daftar bawaan.
            </p>

            <form id="customTagForm" style="display:flex;gap:8px;flex-wrap:wrap">

                @csrf

                <input
                    type="text"
                    id="customTagName"
                    class="upgrade-input"
                    placeholder="Nama tag baru..."
                    minlength="2"
                    maxlength="40"
                    style="flex:1;min-width:150px"
                    required
                >

                <select
                    id="customTagType"
                    class="upgrade-select"
                    style="width:auto;min-width:110px"
                >
                    <option value="do">Do</option>
                    <option value="wont_do">Won't Do</option>
                </select>

                <button
                    type="submit"
                    class="upgrade-button"
                    id="customTagButton"
                >
                    + Tambah Tag
                </button>

            </form>

            <div
                id="customTagFeedback"
                style="font-size:11px;margin-top:10px"
                aria-live="polite"
            ></div>

        </section>

    @endif

    <!-- ===================================
         STEP 4: PAYOUT
    ==================================== -->

    @if($step === 4)

        <form
            method="POST"
            action="{{ route('freelancer.upgrade.step') }}"
        >
            @csrf

            <input type="hidden" name="current_step" value="4">

            <section class="upgrade-card">

                <div style="display:flex;gap:13px;align-items:flex-start">

                    <div
                        style="width:44px;height:44px;flex-shrink:0;display:grid;place-items:center;border-radius:14px;background:rgba(35,165,90,.14);color:#23A55A"
                    >
                        @include('partials.icon', [
                            'name' => 'wallet',
                            'size' => 22
                        ])
                    </div>

                    <div>
                        <h2>Tujuan Penerimaan Uang</h2>

                        <p class="upgrade-description">
                            Rekening atau e-wallet ini digunakan untuk
                            menerima pencairan pendapatan komisi.
                        </p>
                    </div>

                </div>

                <div class="upgrade-fee" style="margin-top:22px">

                    <strong style="font-size:13px">
                        Potongan platform {{ $feePercent }}%
                    </strong>

                    <p class="upgrade-description" style="font-size:11px">
                        Potongan hanya dikenakan pada pendapatanmu saat
                        komisi berstatus Selesai. Klien membayar sesuai
                        harga paket tanpa biaya tambahan dari potongan ini.
                    </p>

                    <div class="upgrade-fee-grid">

                        <div>
                            <span>Contoh Harga</span>
                            <strong>
                                Rp{{ number_format($feeExample, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div>
                            <span>Potongan {{ $feePercent }}%</span>
                            <strong style="color:#F0B232">
                                -Rp{{ number_format($feeAmount, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div>
                            <span>Kamu Terima</span>
                            <strong style="color:#23A55A">
                                Rp{{ number_format($netAmount, 0, ',', '.') }}
                            </strong>
                        </div>

                    </div>

                </div>

                <div class="upgrade-field" style="margin-top:23px">

                    <label for="payoutProvider">
                        Bank / E-Wallet Tujuan
                    </label>

                    <select
                        class="upgrade-select"
                        id="payoutProvider"
                        name="payoutProviderCode"
                        required
                    >

                        @foreach($payoutProviders as $code => $provider)

                            <option
                                value="{{ $code }}"
                                @selected($selectedProvider === $code)
                            >
                                {{ $provider['label'] }}
                                ({{ $provider['account_type'] === 'bank' ? 'Transfer Bank' : 'E-Wallet' }})
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="upgrade-field">

                    <label for="payoutHolder">
                        Nama Pemilik Rekening / Akun
                    </label>

                    <input
                        class="upgrade-input"
                        id="payoutHolder"
                        name="payoutHolderName"
                        type="text"
                        minlength="2"
                        maxlength="120"
                        value="{{ $selectedHolder }}"
                        placeholder="Nama sesuai rekening atau akun e-wallet"
                        required
                    >

                </div>

                <div class="upgrade-field">

                    <label for="payoutNumber">
                        Nomor Rekening / Nomor HP E-Wallet
                    </label>

                    <input
                        class="upgrade-input"
                        id="payoutNumber"
                        name="payoutAccountNumber"
                        type="text"
                        inputmode="numeric"
                        autocomplete="off"
                        value="{{ $payoutAccountNumber }}"
                        placeholder="Contoh: 521099881234"
                        maxlength="50"
                        required
                    >

                    <p style="margin-top:7px;color:var(--text-muted);font-size:10px;line-height:1.7">
                        Nomor rekening tidak dimasukkan ke draf database.
                        Setelah konfirmasi, nomor akan disimpan terenkripsi
                        dan hanya ditampilkan tersamar.
                    </p>

                </div>

                <div class="upgrade-actions">

                    <button
                        type="submit"
                        name="direction"
                        value="exit"
                        class="upgrade-button"
                    >
                        Simpan Draf & Keluar
                    </button>

                    <div class="upgrade-actions-right">

                        <button
                            type="submit"
                            name="direction"
                            value="back"
                            class="upgrade-button"
                        >
                            ← Kembali
                        </button>

                        <button
                            type="submit"
                            name="direction"
                            value="next"
                            class="upgrade-button primary"
                        >
                            Tinjau & Konfirmasi →
                        </button>

                    </div>

                </div>

            </section>

        </form>

    @endif

    <!-- ===================================
         STEP 5: REVIEW
    ==================================== -->

    @if($step === 5)

        @php
            $reviewProvider = $payoutProviders[$selectedProvider] ?? null;
            $reviewDo = $tags->whereIn('id', $draft['doTagIds'] ?? []);
            $reviewWont = $tags->whereIn('id', $draft['wontDoTagIds'] ?? []);
        @endphp

        <section class="upgrade-card">

            <h2>Konfirmasi Pendaftaran Freelancer</h2>

            <p class="upgrade-description">
                Periksa kembali data di bawah sebelum mengaktifkan
                akun Freelancer secara permanen.
            </p>

            <div class="upgrade-review" style="margin-top:22px">

                <div style="display:flex;align-items:center;gap:13px;margin-bottom:16px">

                    <div class="upgrade-avatar">
                        @if($avatarImageUrl)
                            <img src="{{ $avatarImageUrl }}" alt="Avatar">
                        @else
                            {{ strtoupper(substr($profileName ?: 'C', 0, 1)) }}
                        @endif
                    </div>

                    <div>
                        <strong style="font-size:14px">
                            {{ $profileName }}
                        </strong>

                        <p style="margin-top:4px;color:var(--text-muted);font-size:11px">
                            @ {{ $profileHandle }}
                        </p>
                    </div>

                </div>

                <div class="upgrade-review-row">
                    <span>Bio</span>
                    <strong>{{ $draft['bio'] ?: 'Belum diisi' }}</strong>
                </div>

                <div class="upgrade-review-row">
                    <span>Kategori aktif</span>
                    <strong>
                        {{ count($draft['categories'] ?? []) }}
                        pasangan Main–Sub
                    </strong>
                </div>

                <div class="upgrade-review-row">
                    <span>Tag Do</span>
                    <strong>{{ $reviewDo->count() }} tag</strong>
                </div>

                <div class="upgrade-review-row">
                    <span>Tag Won't Do</span>
                    <strong>{{ $reviewWont->count() }} tag</strong>
                </div>

                <div class="upgrade-review-row">
                    <span>Rekening pencairan</span>

                    <strong>
                        {{ $reviewProvider['label'] ?? 'Tidak tersedia' }}
                        ·
                        {{ $selectedHolder }}
                        (****{{ $payoutLast4 }})
                    </strong>
                </div>

            </div>

            <div class="upgrade-info upgrade-warning" style="margin-top:17px">

                <h3 style="color:#F0B232">
                    ⚠ Perubahan Permanen
                </h3>

                <p style="font-size:11px;color:var(--text-secondary);line-height:1.8">
                    Setelah menjadi Freelancer, akun tidak bisa
                    kembali menjadi Akun Normal. Kamu tetap dapat
                    menutup komisi atau mengatur status Hiatus.
                </p>

            </div>

            <div class="upgrade-actions">

                <form
                    method="POST"
                    action="{{ route('freelancer.upgrade.step') }}"
                >
                    @csrf

                    <input type="hidden" name="current_step" value="5">

                    <button
                        type="submit"
                        name="direction"
                        value="exit"
                        class="upgrade-button"
                    >
                        Simpan Draf & Keluar
                    </button>
                </form>

                <div class="upgrade-actions-right">

                    <form
                        method="POST"
                        action="{{ route('freelancer.upgrade.step') }}"
                    >
                        @csrf

                        <input type="hidden" name="current_step" value="5">

                        <button
                            type="submit"
                            name="direction"
                            value="back"
                            class="upgrade-button"
                        >
                            ← Kembali
                        </button>
                    </form>

                    <button
                        type="button"
                        class="upgrade-button primary"
                        id="openUpgradeConfirm"
                    >
                        Aktifkan Akun Freelancer
                    </button>

                </div>

            </div>

        </section>

        <!-- KONFIRMASI PERMANEN -->

        <dialog id="upgradeConfirmDialog" class="upgrade-modal">

            <div class="empty-state-icon" style="margin:0 0 16px;background:rgba(240,178,50,.13);color:#F0B232">
                <icon-placeholder></icon-placeholder>
                !
            </div>

            <h2 style="font-size:19px">
                Konfirmasi Perubahan Permanen
            </h2>

            <p class="upgrade-description">
                Apakah kamu yakin ingin mengubah akun Normal
                menjadi Freelancer? Perubahan ini tidak bisa dibatalkan.
            </p>

            <form
                method="POST"
                action="{{ route('freelancer.upgrade.confirm') }}"
                id="finalUpgradeForm"
                style="margin-top:20px"
            >
                @csrf

                <input
                    type="hidden"
                    name="confirmedPermanent"
                    value="1"
                >

                <div class="upgrade-actions" style="justify-content:flex-end">

                    <button
                        type="button"
                        class="upgrade-button"
                        id="cancelUpgradeConfirm"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="upgrade-button primary"
                        id="confirmUpgradeButton"
                    >
                        Ya, Jadikan Freelancer
                    </button>

                </div>

            </form>

        </dialog>

    @endif

</div>

@endsection

@push('scripts')

<script>
    /* =====================================
       STEP 2: MAIN / SUB CATEGORY PICKER
    ===================================== */

    const mainSelect = document.getElementById('pickMainId');
    const subSelect = document.getElementById('pickSubId');
    const pairList = document.getElementById('categoryPairList');
    const emptyCategories = document.getElementById('categoryEmpty');

    let pairIndex = {{ count($draftCategories) }};

    function filterSubCategories() {
        if (!mainSelect || !subSelect) return;

        const mainId = mainSelect.value;
        let firstVisible = null;

        Array.from(subSelect.options).forEach(option => {
            const visible = option.dataset.mainId === mainId;

            option.hidden = !visible;
            option.disabled = !visible;

            if (visible && !firstVisible) {
                firstVisible = option;
            }
        });

        const selected = subSelect.selectedOptions[0];

        if (!selected || selected.dataset.mainId !== mainId) {
            subSelect.value = firstVisible
                ? firstVisible.value
                : '';
        }
    }

    function refreshCategoryEmpty() {
        if (!pairList || !emptyCategories) return;

        emptyCategories.style.display =
            pairList.children.length === 0 ? 'block' : 'none';
    }

    if (mainSelect && subSelect) {

        mainSelect.addEventListener(
            'change',
            filterSubCategories
        );

        filterSubCategories();

    }

    if (pairList) {

        pairList.addEventListener('click', event => {
            const button = event.target.closest('.remove-pair');

            if (!button) return;

            button.closest('.upgrade-pair').remove();

            refreshCategoryEmpty();
        });

    }

    const addPairButton = document.getElementById(
        'addCategoryPair'
    );

    if (addPairButton) {

        addPairButton.addEventListener('click', () => {

            const mainId = mainSelect.value;
            const subId = subSelect.value;

            if (!mainId || !subId) return;

            const duplicate = Array.from(
                pairList.querySelectorAll('.upgrade-pair')
            ).some(item =>
                item.dataset.mainId === mainId &&
                item.dataset.subId === subId
            );

            if (duplicate) return;

            const mainName =
                mainSelect.selectedOptions[0].textContent.trim();

            const subName =
                subSelect.selectedOptions[0].textContent.trim();

            const wrapper = document.createElement('div');

            wrapper.className = 'upgrade-pair';
            wrapper.dataset.mainId = mainId;
            wrapper.dataset.subId = subId;

            const mainInput = document.createElement('input');
            mainInput.type = 'hidden';
            mainInput.name = `categories[${pairIndex}][mainCategoryId]`;
            mainInput.value = mainId;

            const subInput = document.createElement('input');
            subInput.type = 'hidden';
            subInput.name = `categories[${pairIndex}][subCategoryId]`;
            subInput.value = subId;

            const label = document.createElement('span');
            label.textContent = `${mainName} · ${subName}`;

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'remove-pair';
            remove.setAttribute('aria-label', 'Hapus kategori');
            remove.textContent = '×';

            wrapper.append(
                mainInput,
                subInput,
                label,
                remove
            );

            pairList.appendChild(wrapper);

            pairIndex++;

            refreshCategoryEmpty();

        });

    }

    /* =====================================
       STEP 3: AVATAR PREVIEW
    ===================================== */

    const avatarInput = document.getElementById('avatarInput');
    const avatarPreview = document.getElementById('avatarPreview');

    if (avatarInput && avatarPreview) {

        avatarInput.addEventListener('change', () => {

            const file = avatarInput.files?.[0];

            if (!file) return;

            if (!file.type.startsWith('image/')) {
                avatarInput.value = '';
                return;
            }

            const objectUrl = URL.createObjectURL(file);

            avatarPreview.innerHTML = '';

            const image = document.createElement('img');
            image.src = objectUrl;
            image.alt = 'Pratinjau Avatar';

            avatarPreview.appendChild(image);

        });

    }

    /* =====================================
       STEP 3: CUSTOM TAG AJAX
    ===================================== */

    const customTagForm = document.getElementById('customTagForm');

    if (customTagForm) {

        customTagForm.addEventListener('submit', async event => {

            event.preventDefault();

            const nameInput = document.getElementById('customTagName');
            const typeInput = document.getElementById('customTagType');

            const feedback = document.getElementById(
                'customTagFeedback'
            );

            const button = document.getElementById(
                'customTagButton'
            );

            const name = nameInput.value.trim();
            const type = typeInput.value;

            if (name.length < 2) return;

            button.disabled = true;
            button.textContent = 'Menambahkan...';

            feedback.textContent = '';

            try {

                const response = await fetch(
                    @json(route('freelancer.upgrade.tags.store')),
                    {
                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token()),
                        },

                        body: JSON.stringify({
                            name,
                            type,
                        }),
                    }
                );

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(
                        result.message || 'Gagal membuat tag.'
                    );
                }

                const tag = result.tag;

                const list = document.getElementById(
                    tag.type === 'do'
                        ? 'doTagList'
                        : 'wontTagList'
                );

                const exists = Array.from(
                    list.querySelectorAll('input')
                ).some(input => input.value === String(tag.id));

                if (!exists) {

                    const label = document.createElement('label');

                    label.className =
                        `upgrade-tag ${tag.type === 'do' ? 'do' : 'wont'}`;

                    const checkbox = document.createElement('input');

                    checkbox.type = 'checkbox';

                    checkbox.name = tag.type === 'do'
                        ? 'doTagIds[]'
                        : 'wontDoTagIds[]';

                    checkbox.value = tag.id;
                    checkbox.checked = true;

                    label.append(
                        checkbox,
                        document.createTextNode(tag.name)
                    );

                    list.appendChild(label);

                } else {

                    const checkbox = Array.from(
                        list.querySelectorAll('input')
                    ).find(input => input.value === String(tag.id));

                    if (checkbox) checkbox.checked = true;

                }

                nameInput.value = '';

                feedback.style.color = '#23A55A';
                feedback.textContent =
                    `Tag "${tag.name}" berhasil ditambahkan.`;

            } catch (error) {

                feedback.style.color = '#F23F42';

                feedback.textContent =
                    error.message || 'Terjadi kesalahan.';

            } finally {

                button.disabled = false;
                button.textContent = '+ Tambah Tag';

            }

        });

    }

    /* =====================================
       STEP 5: CONFIRMATION DIALOG
    ===================================== */

    const openConfirm = document.getElementById(
        'openUpgradeConfirm'
    );

    const confirmDialog = document.getElementById(
        'upgradeConfirmDialog'
    );

    const cancelConfirm = document.getElementById(
        'cancelUpgradeConfirm'
    );

    const finalForm = document.getElementById(
        'finalUpgradeForm'
    );

    if (openConfirm && confirmDialog) {

        openConfirm.addEventListener('click', () => {
            confirmDialog.showModal();
        });

        cancelConfirm.addEventListener('click', () => {
            confirmDialog.close();
        });

        confirmDialog.addEventListener('click', event => {

            if (event.target === confirmDialog) {
                confirmDialog.close();
            }

        });

        if (finalForm) {

            finalForm.addEventListener('submit', () => {

                const button = document.getElementById(
                    'confirmUpgradeButton'
                );

                button.disabled = true;
                button.textContent = 'Memproses...';

            });

        }

    }
</script>

@endpush

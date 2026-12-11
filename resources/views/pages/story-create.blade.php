@extends('layouts.app')

@section('title', 'Buat Story')
@section('page-title', 'Buat Story')

@push('styles')
<style>
    .story-create-shell { max-width:920px; margin:0 auto; display:grid; grid-template-columns:minmax(0,1fr) 300px; gap:22px; }
    .story-create-panel { padding:20px; border:1px solid var(--border-subtle); border-radius:17px; background:var(--bg-surface); }
    .story-create-field { display:grid; gap:7px; margin-bottom:16px; }
    .story-create-field label { color:var(--text-secondary); font-size:12px; font-weight:700; }
    .story-create-field input:not([type=file]):not([type=range]), .story-create-field textarea, .story-create-field select { width:100%; min-height:43px; padding:10px 12px; border:1px solid var(--border-subtle); border-radius:10px; background:var(--bg-raised); color:var(--text-primary); }
    .story-create-field textarea { min-height:105px; resize:vertical; }
    .story-preview { position:relative; display:grid; place-items:center; width:100%; min-height:390px; overflow:hidden; border-radius:15px; background:#191923; color:#fff; }
    .story-preview img, .story-preview video { display:block; width:100%; max-height:580px; object-fit:contain; }
    .story-preview-caption { position:absolute; right:15px; bottom:19px; left:15px; color:#fff; text-align:center; text-shadow:0 2px 8px #000; font-size:17px; font-weight:700; overflow-wrap:anywhere; }
    .story-trim-panel { display:none; margin-top:12px; padding:13px; border:1px solid var(--border-subtle); border-radius:12px; background:var(--bg-raised); }
    .story-trim-panel.visible { display:block; }
    @media(max-width:800px) { .story-create-shell { grid-template-columns:1fr; } .story-preview { min-height:300px; max-height:55dvh; } }
</style>
@endpush

@section('content')
<div class="story-create-shell">
    <section class="story-create-panel">
        <h2 style="margin:0 0 5px;color:var(--text-primary);font-size:18px">Buat Story</h2>
        <p style="margin:0 0 19px;color:var(--text-secondary);font-size:12px">Bagikan pengumuman atau sorotan karya. Story akan hilang setelah 24 jam.</p>

        @if($errors->any())
            <div style="margin-bottom:15px;padding:11px 13px;border:1px solid #f23f4255;border-radius:10px;background:#f23f4212;color:#ff8585;font-size:12px">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('stories.store') }}" enctype="multipart/form-data" id="storyCreateForm">
            @csrf
            @if($portfolioItems->isNotEmpty())
                <div class="story-create-field">
                    <label for="storyPortfolioItem">Ambil dari portofolio (opsional)</label>
                    <select name="portfolio_item_id" id="storyPortfolioItem">
                        <option value="">Unggah media baru atau buat Story teks</option>
                        @foreach($portfolioItems as $item)
                            @php
                                $portfolioUrl = request()->getSchemeAndHttpHost().'/storage/'.ltrim($item->media_path, '/');
                                $portfolioKind = $item->media_type === 'mixed' ? (str_starts_with((string) $item->mime_type, 'video/') ? 'video' : 'image') : $item->media_type;
                            @endphp
                            <option value="{{ $item->id }}" data-url="{{ $portfolioUrl }}" data-kind="{{ $portfolioKind }}" @selected($selectedPortfolioId === $item->id)>{{ $item->title }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="story-create-field">
                <label for="storyMedia">Unggah foto atau video</label>
                <input type="file" name="media" id="storyMedia" accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/quicktime,video/webm,video/x-m4v">
                <small style="color:var(--text-muted);font-size:11px">Foto atau video maksimal 150 MB. Video Story maksimal 30 detik.</small>
            </div>

            <div class="story-trim-panel" id="storyTrimPanel">
                <div style="display:flex;justify-content:space-between;gap:10px;margin-bottom:7px;color:var(--text-primary);font-size:12px;font-weight:800">
                    <span>Potong video Story</span><span id="storyTrimDuration">30 detik</span>
                </div>
                <label for="storyTrimStart" style="display:block;margin-bottom:7px;color:var(--text-secondary);font-size:11px">Pilih titik awal potongan 30 detik</label>
                <input type="range" id="storyTrimStart" name="trim_start" min="0" max="0" step="0.1" value="0" style="width:100%">
                <input type="hidden" name="duration_seconds" id="storyDurationSeconds" value="30">
                <small id="storyTrimHint" style="display:block;margin-top:7px;color:var(--text-muted);font-size:11px">Geser untuk memilih bagian video yang ingin ditampilkan.</small>
            </div>

            <div class="story-create-field" style="margin-top:16px">
                <label for="storyCaption">Tulisan / caption</label>
                <textarea name="caption" id="storyCaption" maxlength="500" placeholder="Tulis pengumuman, cerita, atau keterangan karya...">{{ old('caption') }}</textarea>
            </div>

            <div class="story-create-field">
                <label for="storyBackground">Warna latar untuk Story teks</label>
                <input type="color" name="background_color" id="storyBackground" value="{{ old('background_color', '#5865F2') }}" style="width:68px;height:40px;padding:3px;border:1px solid var(--border-subtle);border-radius:9px;background:var(--bg-raised)">
            </div>

            <div style="display:flex;align-items:center;justify-content:flex-end;gap:9px;margin-top:20px">
                <a href="{{ route('dashboard') }}" class="explore-filter-button" style="text-decoration:none">Batal</a>
                <button type="submit" class="primary-button">Bagikan Story</button>
            </div>
        </form>
    </section>

    <aside class="story-create-panel">
        <h3 style="margin:0 0 12px;color:var(--text-primary);font-size:14px">Preview</h3>
        <div class="story-preview" id="storyPreview" style="background:#5865F2">
            <span id="storyPreviewPlaceholder" style="padding:20px;color:#ffffffbb;text-align:center;font-size:13px">Preview Story akan muncul di sini</span>
            <img id="storyPreviewImage" alt="Preview Story" hidden>
            <video id="storyPreviewVideo" controls playsinline muted hidden></video>
            <div class="story-preview-caption" id="storyPreviewCaption"></div>
        </div>
        <p style="margin:12px 0 0;color:var(--text-muted);font-size:11px;line-height:1.6">Story yang diambil dari portofolio tetap terhubung dengan karya aslinya. Video akan dipotong di server menggunakan FFmpeg.</p>
    </aside>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const fileInput = document.getElementById('storyMedia');
    const portfolioSelect = document.getElementById('storyPortfolioItem');
    const preview = document.getElementById('storyPreview');
    const image = document.getElementById('storyPreviewImage');
    const video = document.getElementById('storyPreviewVideo');
    const placeholder = document.getElementById('storyPreviewPlaceholder');
    const caption = document.getElementById('storyCaption');
    const captionPreview = document.getElementById('storyPreviewCaption');
    const background = document.getElementById('storyBackground');
    const trimPanel = document.getElementById('storyTrimPanel');
    const trimStart = document.getElementById('storyTrimStart');
    const durationInput = document.getElementById('storyDurationSeconds');
    const trimDuration = document.getElementById('storyTrimDuration');
    let objectUrl = null;
    let clipStart = 0;

    const clearPreview = () => {
        image.hidden = true;
        image.removeAttribute('src');
        video.pause();
        video.hidden = true;
        video.removeAttribute('src');
        video.load();
        trimPanel.classList.remove('visible');
        placeholder.hidden = false;
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = null;
    };

    const showImage = (url) => {
        clearPreview();
        image.src = url;
        image.hidden = false;
        placeholder.hidden = true;
    };

    const showVideo = (url, isObjectUrl = false) => {
        clearPreview();
        video.src = url;
        video.hidden = false;
        placeholder.hidden = true;
        if (isObjectUrl) objectUrl = url;
    };

    video.addEventListener('loadedmetadata', () => {
        const total = Number.isFinite(video.duration) ? video.duration : 0;
        if (!total) return;
        const maxStart = Math.max(0, total - 30);
        const clipDuration = Math.max(1, Math.min(30, Math.ceil(total)));
        trimStart.max = String(maxStart);
        trimStart.value = '0';
        clipStart = 0;
        durationInput.value = String(clipDuration);
        trimDuration.textContent = `${clipDuration} detik`;
        trimPanel.classList.toggle('visible', total > 30);
    });

    trimStart?.addEventListener('input', () => {
        clipStart = Number(trimStart.value);
        video.currentTime = clipStart;
    });

    video.addEventListener('timeupdate', () => {
        const limit = clipStart + Number(durationInput.value || 30);
        if (!video.paused && video.currentTime >= limit) video.pause();
    });

    fileInput?.addEventListener('change', () => {
        if (fileInput.files?.[0]) {
            if (portfolioSelect) portfolioSelect.value = '';
            const file = fileInput.files[0];
            const url = URL.createObjectURL(file);
            if (file.type.startsWith('video/')) showVideo(url, true);
            else showImage(url);
        } else {
            clearPreview();
        }
    });

    portfolioSelect?.addEventListener('change', () => {
        const option = portfolioSelect.selectedOptions[0];
        if (!option?.value) {
            clearPreview();
            return;
        }
        if (fileInput) fileInput.value = '';
        if (option.dataset.kind === 'video') showVideo(option.dataset.url);
        else showImage(option.dataset.url);
    });

    caption?.addEventListener('input', () => { captionPreview.textContent = caption.value; });
    background?.addEventListener('input', () => { preview.style.background = background.value; });
    captionPreview.textContent = caption?.value || '';
    preview.style.background = background?.value || '#5865F2';
    portfolioSelect?.dispatchEvent(new Event('change'));
})();
</script>
@endpush

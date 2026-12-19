@php
    $currentPair = (int) $portfolioItem->main_category_id . ':' . (int) $portfolioItem->sub_category_id;
    $currentMainSlug = (string) ($portfolioItem->mainCategory?->slug ?? '');
    $imageMedia = $mediaKind === 'image';
    $audioMedia = $mediaKind === 'audio';
    $videoMedia = $mediaKind === 'video';
    $mediaRatio = max(0.1, min(10, (float) ($portfolioItem->media_aspect_ratio ?? 1.5)));
@endphp

<div
    class="creativo-portfolio-edit-overlay open"
    id="creativoPortfolioEditModal"
    data-post-id="{{ $portfolioItem->id }}"
    data-avatar-url="{{ $avatarUrl ?? '' }}"
    data-avatar-initial="{{ $avatarInitial ?? 'C' }}"
    data-media-kind="{{ $mediaKind }}"
    data-media-ratio="{{ $mediaRatio }}"
    aria-hidden="false"
>
    <section class="creativo-portfolio-edit-dialog" role="dialog" aria-modal="true" aria-labelledby="creativoPortfolioEditTitle">
        <header class="creativo-portfolio-edit-header">
            <h2 id="creativoPortfolioEditTitle">Edit Karya Portofolio</h2>
            <button type="button" class="creativo-portfolio-edit-close" data-close-portfolio-edit aria-label="Tutup">×</button>
        </header>

        <form
            class="creativo-portfolio-edit-form"
            data-portfolio-edit-form
            action="{{ route('freelancer.dashboard.portfolio.update', ['item' => $portfolioItem->id]) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')
            <input type="hidden" name="aspect_ratio" value="{{ $portfolioItem->media_aspect_ratio ?? 1 }}">
            <input type="hidden" name="main_category_id" value="{{ $portfolioItem->main_category_id }}" data-edit-main-category>
            <input type="hidden" name="sub_category_id" value="{{ $portfolioItem->sub_category_id }}" data-edit-sub-category>

            <div class="creativo-portfolio-edit-errors" data-edit-errors hidden role="alert"></div>

            <p class="creativo-portfolio-edit-note">
                Media utama tidak dapat diganti dari menu Edit. Untuk menggunakan media lain, turunkan karya ini lalu unggah sebagai karya baru.
            </p>

            <div class="creativo-portfolio-edit-field">
                <label for="creativoPortfolioEditPair">Pasangan Main – Sub</label>
                <select id="creativoPortfolioEditPair" name="category_pair" data-edit-category-pair required>
                    @foreach($activePairs as $pair)
                        @php
                            $pairValue = (int) $pair->main_category_id . ':' . (int) $pair->sub_category_id;
                            $mainSlug = (string) $pair->main_category_slug;
                            $supportedKinds = match ($mainSlug) {
                                'foto', 'gambar' => ['image'],
                                'video' => ['video'],
                                'animasi' => ['image', 'video'],
                                'audio', 'musik' => ['audio'],
                                default => [],
                            };
                            $compatiblePair = $mediaKind === 'mixed'
                                ? $mainSlug === 'animasi'
                                : in_array($mediaKind, $supportedKinds, true);
                        @endphp
                        <option
                            value="{{ $pairValue }}"
                            data-main-slug="{{ $mainSlug }}"
                            @selected($pairValue === $currentPair)
                            @disabled(!$compatiblePair && $pairValue !== $currentPair)
                        >{{ $pair->main_category_name }} – {{ $pair->sub_category_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="creativo-portfolio-edit-field">
                <label for="creativoPortfolioEditTitleInput">Judul</label>
                <input
                    id="creativoPortfolioEditTitleInput"
                    type="text"
                    name="title"
                    maxlength="120"
                    value="{{ $portfolioItem->title }}"
                    required
                >
            </div>

            <div class="creativo-portfolio-edit-field">
                <label for="creativoPortfolioEditDescription">Deskripsi</label>
                <textarea
                    id="creativoPortfolioEditDescription"
                    name="description"
                    rows="4"
                    maxlength="3000"
                >{{ $portfolioItem->description }}</textarea>
            </div>

            <div class="creativo-portfolio-edit-field">
                <label for="creativoPortfolioEditVisibility">Status publikasi</label>
                <select id="creativoPortfolioEditVisibility" name="visibility" required>
                    <option value="private" @selected($portfolioItem->visibility === 'private')>Pribadi</option>
                    <option value="unlisted" @selected($portfolioItem->visibility === 'unlisted')>Tidak publik</option>
                    <option value="public" @selected($portfolioItem->visibility === 'public')>Publik</option>
                </select>
            </div>

            <div class="creativo-portfolio-edit-field" data-edit-thumbnail-field @if(!$videoMedia && !$audioMedia) hidden @endif>
                <label for="creativoPortfolioEditThumbnail" data-edit-thumbnail-label>{{ $audioMedia ? 'Upload thumbnail musik (1:1)' : 'Upload thumbnail video' }} (opsional)</label>
                <input
                    id="creativoPortfolioEditThumbnail"
                    type="file"
                    name="thumbnail"
                    accept=".jpg,.jpeg,.png,.webp"
                    data-edit-thumbnail
                >
                <p class="creativo-portfolio-edit-help" data-edit-thumbnail-help>
                    {{ $audioMedia ? 'Thumbnail musik akan di-crop 1:1.' : 'Thumbnail video akan mengikuti rasio media aslinya.' }}
                </p>

                <div class="creativo-edit-cropper" data-edit-cropper hidden>
                    <div class="creativo-edit-crop-stage" data-edit-crop-stage>
                        <img data-edit-crop-image alt="Pratinjau crop thumbnail" draggable="false">
                    </div>
                    <div class="creativo-edit-crop-tools">
                        <label>Zoom <input type="range" min="1" max="3" step="0.01" value="1" data-edit-crop-zoom></label>
                        <span data-edit-crop-ratio>Rasio 16:9</span>
                    </div>
                    <div class="creativo-edit-crop-actions">
                        <button type="button" data-edit-crop-cancel>Batal</button>
                        <button type="button" data-edit-crop-confirm>Gunakan Crop</button>
                    </div>
                </div>

                <div class="creativo-portfolio-edit-music-maker" data-edit-music-maker @if(!$audioMedia) hidden @endif>
                    <strong>Atau buat cover musik sederhana</strong>
                    <div class="creativo-portfolio-edit-field">
                        <label for="creativoPortfolioEditMusicStyle">Gambar utama</label>
                        <select id="creativoPortfolioEditMusicStyle" data-edit-music-style>
                            <option value="avatar">Foto profil</option>
                            <option value="music">Logo musik ♫</option>
                        </select>
                    </div>
                    <div class="creativo-portfolio-edit-field">
                        <label for="creativoPortfolioEditMusicText">Tulisan di bawah gambar</label>
                        <input
                            id="creativoPortfolioEditMusicText"
                            type="text"
                            maxlength="60"
                            value="{{ $portfolioItem->title }}"
                            data-edit-music-text
                        >
                    </div>
                    <button type="button" class="creativo-portfolio-edit-secondary" data-create-edit-music-cover>Buat Thumbnail</button>
                    <div class="creativo-portfolio-edit-preview" data-edit-music-preview hidden>
                        <canvas width="900" height="900" aria-label="Pratinjau cover musik" data-edit-music-preview-canvas></canvas>
                        <span>Thumbnail siap disimpan.</span>
                    </div>
                </div>
            </div>

            <label class="creativo-portfolio-edit-check">
                <input type="checkbox" name="is_sensitive" value="1" @checked($portfolioItem->is_sensitive)>
                Konten sensitif
            </label>

            <footer class="creativo-portfolio-edit-actions">
                <button type="button" class="creativo-portfolio-edit-secondary" data-close-portfolio-edit>Batal</button>
                <button type="submit" class="creativo-portfolio-edit-submit">Simpan Perubahan</button>
            </footer>
        </form>
    </section>
</div>

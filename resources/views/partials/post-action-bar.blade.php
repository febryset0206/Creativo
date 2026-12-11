@php
    $variant = $variant ?? 'inline';
    $postId = (int) $post->id;
    $likeCount = (int) ($post->likes_count ?? 0);
    $recommendCount = (int) ($post->recommend_count ?? 0);
    $shareCount = (int) ($post->shares_count ?? 0);
    $saveCount = (int) ($post->saves_count ?? 0);
    $isLiked = (bool) ($post->is_liked ?? false);
    $isRecommended = (bool) ($post->is_recommended ?? false);
    $isSaved = (bool) ($post->is_saved ?? false);

    $compactCount = static function ($value): string {
        $number = max(0, (int) $value);
        if ($number < 1000) {
            return (string) $number;
        }

        $units = [
            1_000_000_000_000 => 'T',
            1_000_000_000 => 'B',
            1_000_000 => 'M',
            1_000 => 'K',
        ];
        $thresholds = array_keys($units);
        $threshold = 1_000;
        $suffix = 'K';

        foreach ($units as $limit => $unit) {
            if ($number >= $limit) {
                $threshold = $limit;
                $suffix = $unit;
                break;
            }
        }

        $scaled = round($number / $threshold, 1);
        if ($scaled >= 1000 && $threshold > 1_000) {
            $index = array_search($threshold, $thresholds, true);
            $threshold = $thresholds[max(0, $index - 1)];
            $suffix = $units[$threshold];
            $scaled = round($number / $threshold, 1);
        } elseif ($scaled >= 1000 && $threshold === 1_000) {
            $threshold = 1_000_000;
            $suffix = 'M';
            $scaled = round($number / $threshold, 1);
        }

        $formatted = number_format($scaled, 1, '.', '');
        if (str_ends_with($formatted, '.0')) {
            $formatted = substr($formatted, 0, -2);
        }

        return $formatted.$suffix;
    };

    $postUrl = route('portfolio.show', ['item' => $postId]);
@endphp

<div class="post-action-bar post-action-bar--{{ $variant }}" data-post-action-bar aria-label="Interaksi postingan">
    <div class="post-action-group post-action-group--left">
    @auth
        <button
            type="button"
            class="post-action-button post-action-like"
            data-post-interaction
            data-type="like"
            data-url="{{ route('portfolio.interaction', ['item' => $postId, 'type' => 'like']) }}"
            data-csrf="{{ csrf_token() }}"
            aria-pressed="{{ $isLiked ? 'true' : 'false' }}"
            aria-label="Suka postingan"
            title="Suka"
        >
            <svg class="post-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/></svg>
            <span class="post-action-count" data-count>{{ $compactCount($likeCount) }}</span>
        </button>

        <button
            type="button"
            class="post-action-button post-action-recommend"
            data-post-interaction
            data-type="recommend"
            data-url="{{ route('portfolio.interaction', ['item' => $postId, 'type' => 'recommend']) }}"
            data-csrf="{{ csrf_token() }}"
            aria-pressed="{{ $isRecommended ? 'true' : 'false' }}"
            aria-label="Recommend postingan"
            title="Recommend"
        >
            <svg class="post-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2.75 2.86 5.8 6.4.93-4.63 4.51 1.09 6.37L12 17.35l-5.72 3.01 1.09-6.37-4.63-4.51 6.4-.93L12 2.75Z"/></svg>
            <span class="post-action-count" data-count>{{ $compactCount($recommendCount) }}</span>
        </button>
    @else
        <a class="post-action-button post-action-like" href="{{ route('login') }}" aria-label="Masuk untuk Like" title="Like">
            <svg class="post-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/></svg>
            <span class="post-action-count" data-count>{{ $compactCount($likeCount) }}</span>
        </a>
        <a class="post-action-button post-action-recommend" href="{{ route('login') }}" aria-label="Masuk untuk Recommend" title="Recommend">
            <svg class="post-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2.75 2.86 5.8 6.4.93-4.63 4.51 1.09 6.37L12 17.35l-5.72 3.01 1.09-6.37-4.63-4.51 6.4-.93L12 2.75Z"/></svg>
            <span class="post-action-count" data-count>{{ $compactCount($recommendCount) }}</span>
        </a>
    @endauth
    </div>

    <div class="post-action-group post-action-group--right">
    <button
        type="button"
        class="post-action-button post-action-share"
        data-share-url="{{ $postUrl }}"
        data-share-title="{{ $post->title }}"
        data-share-count-url="{{ route('portfolio.share.record', ['item' => $postId]) }}"
        data-csrf="{{ csrf_token() }}"
        aria-label="Bagikan postingan"
        title="Bagikan"
    >
        <svg class="post-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4 20-7Z"/><path d="M22 2 11 13"/></svg>
        <span class="post-action-count" data-share-count>{{ $compactCount($shareCount) }}</span>
    </button>

    @auth
        <button
            type="button"
            class="post-action-button post-action-save"
            data-post-save
            @if($variant === 'saved') data-remove-card-on-unsave @endif
            data-save-url="{{ route('portfolio.save.toggle', ['item' => $postId]) }}"
            data-csrf="{{ csrf_token() }}"
            aria-pressed="{{ $isSaved ? 'true' : 'false' }}"
            aria-label="Simpan postingan"
            title="{{ $isSaved ? 'Hapus dari tersimpan' : 'Simpan' }}"
        >
            <svg class="post-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5A1.5 1.5 0 0 1 7.5 3h9A1.5 1.5 0 0 1 18 4.5V21l-6-4-6 4V4.5Z"/></svg>
            <span class="post-action-count" data-save-count>{{ $compactCount($saveCount) }}</span>
        </button>
    @else
        <a class="post-action-button post-action-save" href="{{ route('login') }}" aria-label="Masuk untuk menyimpan" title="Simpan">
            <svg class="post-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5A1.5 1.5 0 0 1 7.5 3h9A1.5 1.5 0 0 1 18 4.5V21l-6-4-6 4V4.5Z"/></svg>
            <span class="post-action-count" data-save-count>{{ $compactCount($saveCount) }}</span>
        </a>
    @endauth
    </div>
</div>

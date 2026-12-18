@php
    /** @var \App\Models\FreelancerPortfolioItem $post */
    $contextMenuOwner = (bool) ($isOwner ?? false);
@endphp

<details class="post-context-menu" data-post-context-menu data-post-id="{{ $post->id }}">
    <summary aria-label="Opsi postingan" title="Opsi postingan">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="5" r="1.7"></circle>
            <circle cx="12" cy="12" r="1.7"></circle>
            <circle cx="12" cy="19" r="1.7"></circle>
        </svg>
    </summary>
    <div class="post-context-menu-popover" role="menu">
        @if($contextMenuOwner)
            <button type="button" role="menuitem"
                data-portfolio-edit-open
                data-edit-url="{{ route('freelancer.dashboard.portfolio.edit-modal', ['item' => $post->id]) }}">
                <span aria-hidden="true">✎</span> Edit karya
            </button>
            <button type="button" role="menuitem"
                data-post-menu-action="take-down"
                data-action-url="{{ route('portfolio.take-down', $post) }}"
                data-csrf="{{ csrf_token() }}">
                <span aria-hidden="true">↧</span> Turunkan dari publik
            </button>
        @else
            @auth
                <button type="button" role="menuitem"
                    data-post-menu-action="report"
                    data-action-url="{{ route('portfolio.report', $post) }}"
                    data-csrf="{{ csrf_token() }}">
                    <span aria-hidden="true">⚑</span> Laporkan
                </button>
                <button type="button" role="menuitem"
                    data-post-menu-action="not-interested"
                    data-action-url="{{ route('portfolio.not-interested', $post) }}"
                    data-csrf="{{ csrf_token() }}">
                    <span aria-hidden="true">⊖</span> Tidak tertarik
                </button>
            @else
                <a role="menuitem" href="{{ route('login') }}"><span aria-hidden="true">⚑</span> Laporkan</a>
                <a role="menuitem" href="{{ route('login') }}"><span aria-hidden="true">⊖</span> Tidak tertarik</a>
            @endauth
        @endif
    </div>
</details>

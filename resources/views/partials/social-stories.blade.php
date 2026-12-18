<div class="social-story-shell" aria-label="Stories">
    <div class="social-story-scroll">
        <div class="social-story-track">
            @auth
                @php
                    $self = auth()->user();
                    $selfAvatarPath = $self->avatar_url;
                    $selfAvatarUrl = $selfAvatarPath
                        ? (str_starts_with($selfAvatarPath, 'http') ? $selfAvatarPath : request()->getSchemeAndHttpHost().'/storage/'.ltrim($selfAvatarPath, '/'))
                        : null;
                    $selfStory = $ownStory['entry'] ?? null;
                    $canCreateStory = $self->account_type === 'freelancer' && $self->freelancerProfile !== null;
                    $selfStoryTarget = $selfStory
                        ? route('stories.show', $selfStory)
                        : ($canCreateStory ? route('stories.create') : null);
                @endphp
                @if($selfStory || $canCreateStory)
                    <div class="social-story-item">
                        <div class="social-story-avatar-wrap">
                            @if($selfStoryTarget)
                                <a href="{{ $selfStoryTarget }}" class="social-story-ring {{ $selfStory ? '' : 'seen' }}" aria-label="{{ $selfStory ? 'Lihat Story kamu' : 'Buat Story' }}">
                            @else
                                <span class="social-story-ring seen" aria-label="Belum ada Story">
                            @endif
                                @if($selfAvatarUrl)
                                    <img class="social-story-avatar" src="{{ $selfAvatarUrl }}" alt="">
                                @else
                                    <span class="social-story-avatar social-story-fallback">{{ mb_substr($self->name, 0, 1) }}</span>
                                @endif
                            @if($selfStoryTarget)
                                </a>
                            @else
                                </span>
                            @endif
                            @if($canCreateStory)
                                <a href="{{ route('stories.create') }}" class="social-story-plus" aria-label="Tambah Story">+</a>
                            @endif
                        </div>
                        <span class="social-story-name">Cerita kamu</span>
                    </div>
                @endif
            @endauth

            @foreach($stories as $storyGroup)
                @php
                    $storyUser = $storyGroup['user'];
                    $avatarPath = $storyUser->avatar_url;
                    $avatarUrl = $avatarPath
                        ? (str_starts_with($avatarPath, 'http') ? $avatarPath : request()->getSchemeAndHttpHost().'/storage/'.ltrim($avatarPath, '/'))
                        : null;
                @endphp
                <a href="{{ route('stories.show', $storyGroup['entry']) }}" class="social-story-item">
                    <span class="social-story-avatar-wrap">
                        <span class="social-story-ring">
                            @if($avatarUrl)
                                <img class="social-story-avatar" src="{{ $avatarUrl }}" alt="">
                            @else
                                <span class="social-story-avatar social-story-fallback">{{ mb_substr($storyUser->name, 0, 1) }}</span>
                            @endif
                        </span>
                    </span>
                    <span class="social-story-name">{{ $storyUser->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

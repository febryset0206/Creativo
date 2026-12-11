@extends('layouts.app')

@section('title', 'Story')
@section('page-title', 'Story')

@push('styles')
<style>
    .story-view-wrap { display:grid; place-items:center; min-height:calc(100dvh - 210px); }
    .story-view-card { position:relative; display:flex; flex-direction:column; justify-content:space-between; width:min(430px,100%); min-height:min(760px,82dvh); overflow:hidden; border-radius:20px; background:#101014; box-shadow:0 12px 45px #0005; }
    .story-view-progress { height:3px; margin:10px 10px 0; border-radius:5px; background:#ffffff66; }
    .story-view-progress span { display:block; width:100%; height:100%; border-radius:5px; background:#fff; }
    .story-view-media { display:grid; flex:1; place-items:center; min-height:0; color:#fff; }
    .story-view-media img, .story-view-media video { width:100%; max-height:68dvh; object-fit:contain; }
    .story-view-caption { padding:18px 20px 25px; color:#fff; text-align:center; font-size:17px; font-weight:700; line-height:1.5; overflow-wrap:anywhere; text-shadow:0 2px 8px #0008; }
    @media(max-width:700px) { .story-view-wrap { position:fixed; inset:0; z-index:1200; min-height:100dvh; background:#050507; } .story-view-card { width:100%; min-height:100dvh; border-radius:0; box-shadow:none; } .story-view-media img, .story-view-media video { max-height:82dvh; } }
</style>
@endpush

@section('content')
@php
    $storyPath = $story->media_path ?: $story->portfolioItem?->media_path;
    $storyUrl = $storyPath ? request()->getSchemeAndHttpHost().'/storage/'.ltrim($storyPath, '/') : null;
@endphp
<div class="story-view-wrap">
    <article class="story-view-card" style="background:{{ $story->media_type === 'text' ? $story->background_color : '#101014' }}">
        <div style="position:relative;z-index:2">
            <div class="story-view-progress"><span></span></div>
            <header style="display:flex;align-items:center;gap:9px;padding:12px 14px;color:#fff">
                <strong style="font-size:12px">{{ $story->user->name }}</strong>
                <span style="color:#ffffffaa;font-size:10px">{{ $story->created_at->diffForHumans() }}</span>
                <a href="{{ route('dashboard') }}" aria-label="Tutup Story" style="margin-left:auto;color:#fff;text-decoration:none;font-size:25px;line-height:1">×</a>
            </header>
        </div>
        <div class="story-view-media">
            @if($story->media_type === 'image' && $storyUrl)
                <img src="{{ $storyUrl }}" alt="Story {{ $story->user->name }}">
            @elseif($story->media_type === 'video' && $storyUrl)
                <video src="{{ $storyUrl }}" controls autoplay playsinline></video>
            @endif
            @if($story->caption && $story->media_type === 'text')
                <div class="story-view-caption">{{ $story->caption }}</div>
            @endif
        </div>
        @if($story->caption && $story->media_type !== 'text')
            <div class="story-view-caption">{{ $story->caption }}</div>
        @endif
        @if($nextStory)
            <a href="{{ route('stories.show', $nextStory) }}" style="position:absolute;left:14px;bottom:17px;z-index:3;padding:9px 12px;border:1px solid #ffffff55;border-radius:10px;background:#0008;color:#fff;font-size:11px;font-weight:800;text-decoration:none">Story berikutnya →</a>
        @endif
        @auth
            @if((int) auth()->id() === (int) $story->user_id)
                <form method="POST" action="{{ route('stories.destroy', $story) }}" style="position:absolute;right:14px;bottom:14px;z-index:4" onsubmit="return confirm('Hapus Story ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="padding:9px 13px;border:1px solid #ffffff55;border-radius:10px;background:#0008;color:#fff;font-size:11px;font-weight:800">Hapus Story</button>
                </form>
            @endif
        @endauth
    </article>
</div>
@endsection

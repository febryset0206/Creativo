@extends('layouts.app')

@section('title', 'Beranda')
@section('page-title', 'Beranda')

@section('content')

@php
    // Dashboard boleh dibuka guest, jadi jangan mengasumsikan user selalu ada.
    $currentUser = auth()->user();
@endphp

<section class="welcome-card">

    <h1>
        @if($currentUser)
            Halo, {{ $currentUser->name ?? 'Kreator' }}!
        @else
            Selamat datang di Creativo!
        @endif
    </h1>

    <p>
        Temukan kreator, jelajahi karya, dan lihat berbagai
        layanan kreatif yang tersedia di Creativo.
        Kamu bisa melihat-lihat terlebih dahulu tanpa login.
    </p>

    <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center">
        <a href="{{ route('explore') }}" class="primary-button">
            @include('partials.icon', ['name' => 'compass', 'size' => 17])
            Jelajahi Kreator
        </a>

        @guest
            <a href="{{ route('login') }}" class="primary-button">
                Login / Daftar
            </a>
        @endguest
    </div>

</section>

<div style="margin-top:30px;margin-bottom:15px">
    <h2 style="margin:0;font-size:17px;font-weight:800">
        Jelajahi Kategori
    </h2>

    <p style="margin:7px 0 0;color:var(--text-secondary);font-size:12px">
        Temukan karya kreatif berdasarkan bidangnya.
    </p>
</div>

<div class="category-grid">

    @foreach($mainCategories as $mainCategory)

        <a
            href="{{ route('explore', [
                'category' => $mainCategory->slug
            ]) }}"
            class="category-card"
            style="--category-color:{{ $mainCategory->color }}"
        >
            <strong>{{ $mainCategory->name }}</strong>

            <span>
                {{ $mainCategory->subCategories->count() }}
                Subkategori
            </span>
        </a>

    @endforeach

</div>

<div style="margin-top:27px" class="surface-card">

    <h2>Mulai dari sini</h2>

    <p>
        Gunakan menu Jelajah untuk menemukan freelancer
        dan melihat layanan yang tersedia.
        @auth
            Kamu juga bisa memantau pesanan melalui menu Pesanan Saya.
        @else
            Login diperlukan untuk memesan komisi, follow, recommend,
            chat, dan mengakses pesanan.
        @endauth
    </p>

</div>

@endsection

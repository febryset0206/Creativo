
@extends('layouts.app')

@section('title', 'Beranda')
@section('page-title', 'Beranda')

@section('content')

<section class="welcome-card">

    <h1>
        Halo, {{ auth()->user()->name }}!
    </h1>

    <p>
        Selamat datang di Creativo. Temukan kreator,
        jelajahi karya, dan mulai perjalanan kreatifmu
        bersama komunitas kami.
    </p>

    <a href="{{ route('explore') }}" class="primary-button">
        @include('partials.icon', ['name' => 'compass', 'size' => 17])
        Jelajahi Kreator
    </a>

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
        dan melihat layanan yang tersedia. Kamu juga
        bisa memantau pesanan melalui menu Pesanan Saya.
    </p>

</div>

@endsection

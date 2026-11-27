
@extends('layouts.app')

@section('title', 'Pesanan Saya')
@section('page-title', 'Pesanan Saya')

@section('content')

<div class="page-heading">

    <h1>Pesanan Saya</h1>

    <p>
        Lihat dan pantau seluruh pesanan komisi yang
        kamu buat kepada para kreator.
    </p>

</div>

<section class="surface-card empty-state">

    <div class="empty-state-icon">
        @include('partials.icon', ['name' => 'clipboard', 'size' => 25])
    </div>

    <h2>Belum ada pesanan</h2>

    <p>
        Saat kamu memesan jasa dari seorang kreator,
        pesanan tersebut akan muncul di halaman ini.
    </p>

    <div style="margin-top:20px">
        <a href="{{ route('explore') }}" class="primary-button">
            Jelajahi Kreator
        </a>
    </div>

</section>

@endsection

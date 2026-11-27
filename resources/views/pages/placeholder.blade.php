
@extends('layouts.app')

@section('title', $title)
@section('page-title', $title)

@section('content')

<div class="page-heading">

    <h1>{{ $title }}</h1>

    <p>{{ $description }}</p>

</div>

@if(!empty($category) || !empty($subcategory))

    <div class="surface-card" style="margin-bottom:18px">
        <strong style="font-size:13px">
            Filter kategori
        </strong>

        <p style="margin-top:8px">
            Main: {{ $category ?? 'Semua kategori' }}
            <br>
            Sub: {{ $subcategory ?? 'Semua subkategori' }}
        </p>
    </div>

@endif

<section class="surface-card empty-state">

    <div class="empty-state-icon">
        @include('partials.icon', ['name' => 'palette', 'size' => 25])
    </div>

    <h2>{{ $title }} Creativo</h2>

    <p>
        Struktur halaman sudah tersedia.
        Fungsionalitas bagian ini akan kita bangun
        pada tahap berikutnya.
    </p>

</section>

@endsection

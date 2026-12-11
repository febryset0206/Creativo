
@extends('layouts.app')

@section('title', 'Akun')
@section('page-title', 'Pengaturan Akun')

@section('content')

<div class="page-heading">

    <h1>Pengaturan Akun</h1>

    <p>
        Kelola informasi dasar akun Creativo milikmu.
    </p>

</div>

<section class="surface-card" style="margin-bottom:17px">

    <div style="display:flex;align-items:center;gap:13px">

        <div class="empty-state-icon" style="margin:0;flex:0 0 auto">
            @include('partials.icon', [
                'name' => 'bookmark',
                'size' => 22
            ])
        </div>

        <div style="flex:1;min-width:0">
            <h2 style="margin:0 0 5px">Postingan Tersimpan</h2>
            <p style="margin:0">
                Lihat kembali karya yang kamu simpan dari Beranda atau Jelajah.
            </p>
        </div>

        <a
            href="{{ route('portfolio.saved') }}"
            class="secondary-button"
            style="flex:0 0 auto"
        >
            Buka →
        </a>

    </div>

</section>

@if(session('status'))

    <div class="surface-card" style="
        margin-bottom:17px;
        border-color:rgba(35,165,90,.35);
        color:#23A55A;
        font-size:12px;
    ">
        {{ session('status') }}
    </div>

@endif

<section class="surface-card">

    <div style="
        display:flex;
        align-items:center;
        gap:15px;
        margin-bottom:24px;
    ">

        <div
            class="avatar-placeholder"
            style="width:55px;height:55px;font-size:20px"
        >
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <div>
            <strong style="font-size:16px">
                {{ auth()->user()->name }}
            </strong>

            <p style="margin-top:5px">
                @ {{ auth()->user()->handle }}
            </p>
        </div>

    </div>

    <div style="display:grid;gap:17px;font-size:12px">

        <div>
            <span style="color:var(--text-muted)">
                Email
            </span>

            <div style="margin-top:5px;font-weight:700">
                {{ auth()->user()->email }}
            </div>
        </div>

        <div>
            <span style="color:var(--text-muted)">
                Jenis Akun
            </span>

            <div style="margin-top:5px;font-weight:700">

                {{ auth()->user()->account_type === 'freelancer'
                    ? 'Freelancer'
                    : 'Akun Normal' }}

            </div>
        </div>

    </div>

</section>

@if(auth()->user()->account_type === 'normal')

    <section class="surface-card" style="
        margin-top:17px;
        border-color:rgba(88,101,242,.35);
        background:linear-gradient(
            120deg,
            rgba(88,101,242,.13),
            var(--bg-surface)
        );
    ">

        <div style="
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:12px;
        ">

            <div class="empty-state-icon" style="margin:0">
                @include('partials.icon', [
                    'name' => 'briefcase',
                    'size' => 23
                ])
            </div>

            <div>
                <strong style="font-size:15px">
                    Jadilah Freelancer
                </strong>

                <p style="margin-top:4px">
                    Buka layanan komisi kreatifmu di Creativo.
                </p>
            </div>

        </div>

        <p style="
            color:var(--text-secondary);
            font-size:12px;
            line-height:1.7;
            margin-bottom:17px;
        ">
            Buat profil publik, tentukan kategori layanan,
            tampilkan portofolio, dan mulai menerima pesanan
            dari klien.
        </p>

        <a
            href="{{ route('freelancer.upgrade') }}"
            class="primary-button"
        >
            Jadi Freelancer →
        </a>

    </section>

@else

    <section class="surface-card" style="margin-top:17px">

        <h2>Freelancer</h2>

        <p>
            Akunmu sudah terdaftar sebagai Freelancer Creativo.
        </p>

        <div style="margin-top:16px">

            <a
                href="{{ route('freelancer.dashboard') }}"
                class="primary-button"
            >
                Buka Dashboard Freelancer →
            </a>

        </div>

    </section>

@endif

<section class="surface-card" style="margin-top:17px">

    <h2>Keamanan Akun</h2>

    <p>
        Akhiri sesi login Creativo dari perangkat ini.
    </p>

    <form
        action="{{ route('logout') }}"
        method="POST"
        style="margin-top:16px"
    >
        @csrf

        <button
            type="submit"
            class="secondary-button danger-button"
        >
            @include('partials.icon', [
                'name' => 'logout',
                'size' => 17
            ])

            Keluar dari Akun
        </button>

    </form>

</section>

@endsection

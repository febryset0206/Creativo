
@extends('layouts.app')

@section('title', 'Upgrade Berhasil')
@section('page-title', 'Freelancer Aktif')

@section('content')

<div style="max-width:650px;margin:25px auto">

    <section class="surface-card" style="padding:32px 22px;text-align:center;border-color:rgba(35,165,90,.4)">

        <div style="
            width:68px;
            height:68px;
            display:grid;
            place-items:center;
            margin:0 auto 22px;
            background:rgba(35,165,90,.14);
            color:#23A55A;
            border-radius:22px;
            font-size:30px;
        ">
            ✓
        </div>

        <h1 style="
            font-size:25px;
            font-weight:850;
            margin:0;
        ">
            Akun Freelancer Aktif!
        </h1>

        <p style="
            margin:13px auto 23px;
            max-width:440px;
            color:var(--text-secondary);
            font-size:13px;
            line-height:1.8;
        ">
            Selamat, <strong>{{ $profile->user->name }}</strong>!
            Akunmu sekarang berstatus Freelancer permanen.
            Langkah berikutnya adalah melengkapi profil,
            Pricing, dan portofolio.
        </p>

        <div style="
            padding:16px;
            margin-bottom:22px;
            text-align:left;
            background:var(--bg-raised);
            border:1px solid var(--border);
            border-radius:13px;
        ">

            <div style="font-size:11px;color:var(--text-muted)">
                Handle Freelancer
            </div>

            <strong style="display:block;margin-top:5px">
                @ {{ $profile->user->handle }}
            </strong>

            <div style="margin-top:15px;font-size:11px;color:var(--text-muted)">
                Status Publikasi
            </div>

            <strong style="display:block;margin-top:5px">
                Belum dipublikasikan
            </strong>

        </div>

        <a
            href="{{ route('freelancer.dashboard') }}"
            class="primary-button"
        >
            Lanjut ke Dashboard Freelancer →
        </a>

    </section>

</div>

@endsection

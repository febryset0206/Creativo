
@extends('layouts.guest')

@section('title', 'Dashboard')

@section('content')

<main class="page-shell">
    <section class="auth-card dashboard-card">

        <div class="brand">
            <div class="brand-mark">C</div>

            <div>
                <h1>Creativo</h1>
                <p>Platform Komisi Kreator Indonesia</p>
            </div>
        </div>

        <h2>Selamat datang, {{ auth()->user()->name }}!</h2>

        <p style="color: var(--text-secondary); font-size: 13px;">
            Kamu berhasil masuk ke akun Creativo.
        </p>

        <div class="account-info">

            <div>
                <strong>Nama:</strong>
                {{ auth()->user()->name }}
            </div>

            <div>
                <strong>Handle:</strong>
                @ {{ auth()->user()->handle }}
            </div>

            <div>
                <strong>Email:</strong>
                {{ auth()->user()->email }}
            </div>

            <div>
                <strong>Jenis Akun:</strong>

                <br>

                <span class="account-pill">
                    {{ auth()->user()->account_type === 'freelancer'
                        ? 'Freelancer'
                        : 'Akun Normal' }}
                </span>
            </div>

            <div>
                <strong>Role:</strong>
                {{ auth()->user()->role }}
            </div>

            <div>
                <strong>Mode:</strong>
                {{ auth()->user()->active_mode }}
            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button class="submit-button" type="submit">
                Keluar dari Akun
            </button>
        </form>

    </section>
</main>

@endsection

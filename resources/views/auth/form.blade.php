
@extends('layouts.guest')

@section('title', $mode === 'login' ? 'Masuk' : 'Daftar Akun')

@section('content')

<main class="page-shell">
    <section class="auth-card">

        <!-- BRAND -->
        <div class="brand">
            <div class="brand-mark">C</div>

            <div>
                <h1>Creativo</h1>
                <p>Platform Komisi Kreator Indonesia</p>
            </div>
        </div>

        <!-- TAB LOGIN REGISTER -->
        <nav class="auth-tabs">
            <a
                href="{{ route('login') }}"
                class="{{ $mode === 'login' ? 'active' : '' }}"
            >
                Masuk
            </a>

            <a
                href="{{ route('register') }}"
                class="{{ $mode === 'register' ? 'active' : '' }}"
            >
                Daftar Akun
            </a>
        </nav>

        <!-- ERROR -->
        @if ($errors->any())
            <div class="alert-error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- FORM -->
        <form
            method="POST"
            action="{{ $mode === 'login'
                ? route('login.store')
                : route('register.store') }}"
        >
            @csrf

            @if ($mode === 'register')

                <div class="form-group">
                    <label for="name">Nama Tampilan</label>

                    <input
                        class="form-control"
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Febry Setya"
                        maxlength="80"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="handle">
                        Handle (Username)
                    </label>

                    <input
                        class="form-control"
                        id="handle"
                        name="handle"
                        type="text"
                        value="{{ old('handle') }}"
                        placeholder="febry_art (opsional)"
                        maxlength="40"
                        autocomplete="username"
                    >
                </div>

            @endif

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    class="form-control"
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>

                <input
                    class="form-control"
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Minimal 6 karakter"
                    minlength="6"
                    autocomplete="{{ $mode === 'login'
                        ? 'current-password'
                        : 'new-password' }}"
                    required
                >
            </div>

            @if ($mode === 'register')

                <div class="form-group">
                    <label for="password_confirmation">
                        Konfirmasi Kata Sandi
                    </label>

                    <input
                        class="form-control"
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        placeholder="Ulangi kata sandi"
                        minlength="6"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="auth-note">
                    Setiap akun baru dimulai sebagai
                    <strong>Akun Normal</strong>.

                    Kamu dapat melakukan upgrade permanen
                    menjadi Freelancer melalui halaman Akun.
                </div>

            @else

                <label class="remember-row">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >

                    Ingat saya
                </label>

            @endif

            <button class="submit-button" type="submit">
                {{ $mode === 'login'
                    ? 'Masuk ke Creativo'
                    : 'Buat Akun Creativo' }}
            </button>

        </form>

    </section>
</main>

@endsection

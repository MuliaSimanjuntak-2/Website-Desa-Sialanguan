@extends('layouts.app')

@section('title', 'Masuk - Desa Sialanguan')

@section('content')
    <section class="page-header">
        <div class="container">
            <p class="eyebrow">Akun pengguna</p>
            <h1>Masuk</h1>
            <p>Masuk untuk menggunakan akun yang sudah terdaftar. Admin desa akan diarahkan ke halaman pengaturan.</p>
        </div>
    </section>

    <section class="section-band">
        <div class="container narrow">
            <div class="form-panel auth-panel">
                @if (config('services.google.client_id') && config('services.google.client_secret'))
                    <a class="button google-button wide" href="{{ route('google.redirect') }}">
                        Masuk dengan Google
                    </a>

                    <div class="auth-divider"><span>atau</span></div>
                @endif

                <form method="post" action="{{ route('login.store') }}" class="stacked-form">
                    @csrf
                    <label>
                        Email
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                    </label>
                    <label>
                        Kata sandi
                        <input type="password" name="password" required>
                    </label>
                    <button class="button primary wide" type="submit">Masuk</button>
                </form>

                <p class="helper-text">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>.</p>
                <p class="helper-text">Akun admin contoh: admin@sialanguan.desa / password123</p>
            </div>
        </div>
    </section>
@endsection

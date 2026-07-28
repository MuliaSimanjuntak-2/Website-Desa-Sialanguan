@extends('layouts.app')

@section('title', 'Daftar - Desa Sialanguan')

@section('content')
    <section class="page-header">
        <div class="container">
            <p class="eyebrow">Daftar akun</p>
            <h1>Daftar</h1>
            <p>Buat akun baru dengan email dan kata sandi, atau gunakan akun Google.</p>
        </div>
    </section>

    <section class="section-band">
        <div class="container narrow">
            <div class="form-panel auth-panel">
                @if (config('services.google.client_id') && config('services.google.client_secret'))
                    <a class="button google-button wide" href="{{ route('google.redirect') }}">
                        Daftar dengan Google
                    </a>

                    <div class="auth-divider"><span>atau</span></div>
                @endif

                <form method="post" action="{{ route('register.store') }}" class="stacked-form">
                    @csrf
                    <label>
                        Nama lengkap
                        <input name="name" value="{{ old('name') }}" required autofocus>
                    </label>
                    <label>
                        Email
                        <input type="email" name="email" value="{{ old('email') }}" required>
                    </label>
                    <label>
                        Nomor telepon, boleh dikosongkan
                        <input name="phone" value="{{ old('phone') }}">
                    </label>
                    <label>
                        Kata sandi
                        <input type="password" name="password" required>
                    </label>
                    <label>
                        Ulangi kata sandi
                        <input type="password" name="password_confirmation" required>
                    </label>
                    <button class="button primary wide" type="submit">Daftar</button>
                </form>

                <p class="helper-text">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>.</p>
            </div>
        </div>
    </section>
@endsection

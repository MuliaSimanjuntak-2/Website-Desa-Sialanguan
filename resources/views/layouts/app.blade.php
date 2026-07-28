<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Website Resmi Desa Sialanguan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#isi-utama">Lewati ke isi utama</a>

    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Kembali ke Beranda Desa Sialanguan">
                <strong>Desa Sialanguan</strong>
                <span>Website Resmi</span>
            </a>

            <nav class="main-nav" aria-label="Menu utama">
                <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Beranda</a>
                <a href="{{ route('contacts') }}" @class(['active' => request()->routeIs('contacts')])>Kontak</a>
                <a href="{{ route('gallery') }}" @class(['active' => request()->routeIs('gallery')])>Galeri</a>
                <a href="{{ route('market') }}" @class(['active' => request()->routeIs('market')])>Pasar</a>
            </nav>

            <div class="header-actions">
                <div class="auth-actions" aria-label="Akun pengguna">
                    @guest
                        <a class="button secondary small" href="{{ route('login') }}">Masuk</a>
                        <a class="button primary small" href="{{ route('register') }}">Daftar</a>
                    @else
                        @if (auth()->user()->isAdmin())
                            <a class="button primary small" href="{{ route('admin.information') }}">Pengaturan</a>
                        @endif
                        <form method="post" action="{{ route('logout') }}">
                            @csrf
                            <button class="button secondary small" type="submit">Keluar</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </header>

    <main id="isi-utama">
        @if (session('success'))
            <div class="container">
                <div class="notice success">{{ session('success') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="container">
                <div class="notice error">
                    <strong>Mohon periksa kembali:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <section>
                <h2>Kantor Desa</h2>
                <p>{{ $siteSettings['office_address'] }}</p>
                <p>{{ $siteSettings['office_hours'] }}</p>
            </section>

            <section>
                <h2>Penanggung Jawab Website</h2>
                <p>{{ $siteSettings['admin_name'] }}</p>
                @if (! empty($siteSettings['admin_phone']))
                    <p><a href="{{ \App\Support\Phone::telUrl($siteSettings['admin_phone']) }}">Telepon: {{ $siteSettings['admin_phone'] }}</a></p>
                    <p><a href="{{ \App\Support\Phone::whatsappUrl($siteSettings['admin_phone']) }}">WhatsApp admin</a></p>
                @endif
                @if (! empty($siteSettings['admin_email']))
                    <p><a href="mailto:{{ $siteSettings['admin_email'] }}">{{ $siteSettings['admin_email'] }}</a></p>
                @endif
            </section>

            <section>
                <h2>Media Sosial Resmi</h2>
                @if (! empty($siteSettings['facebook_url']))
                    <p><a href="{{ $siteSettings['facebook_url'] }}">Facebook Desa</a></p>
                @endif
                @if (! empty($siteSettings['instagram_url']))
                    <p><a href="{{ $siteSettings['instagram_url'] }}">Instagram Desa</a></p>
                @endif
                @if (empty($siteSettings['facebook_url']) && empty($siteSettings['instagram_url']))
                    <p>Belum ada tautan media sosial resmi.</p>
                @endif
            </section>
        </div>
    </footer>
</body>
</html>

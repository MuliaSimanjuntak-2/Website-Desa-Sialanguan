@extends('layouts.app')

@section('content')
    @php
        $adminMenu = [
            ['label' => 'Informasi Desa', 'route' => 'admin.information', 'active' => 'admin.information'],
            ['label' => 'Pasar', 'route' => 'admin.market', 'active' => 'admin.market*'],
            ['label' => 'UMKM', 'route' => 'admin.umkm', 'active' => 'admin.umkm'],
            ['label' => 'Wisata & Galeri', 'route' => 'admin.tourism', 'active' => 'admin.tourism'],
            ['label' => 'Katalog', 'route' => 'admin.catalog', 'active' => 'admin.catalog'],
            ['label' => 'Video', 'route' => 'admin.videos', 'active' => 'admin.videos*'],
            ['label' => 'Website', 'route' => 'admin.website', 'active' => 'admin.website'],
            ['label' => 'Akun', 'route' => 'admin.users', 'active' => 'admin.users*'],
        ];
    @endphp

    <section class="page-header">
        <div class="container admin-title">
            <div>
                <p class="eyebrow">Admin desa</p>
                <h1>@yield('admin_title', 'Pengaturan Admin')</h1>
                <p>@yield('admin_description', 'Kelola data website resmi Desa Sialanguan.')</p>
            </div>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="button secondary" type="submit">Keluar</button>
            </form>
        </div>
    </section>

    <section class="section-band muted">
        <div class="container admin-shell">
            <aside class="admin-sidebar" aria-label="Menu pengaturan admin">
                <h2>Menu Admin</h2>
                <nav class="admin-nav">
                    @foreach ($adminMenu as $item)
                        <a href="{{ route($item['route']) }}" @class(['active' => request()->routeIs($item['active'])])>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <div class="admin-content">
                @yield('admin_content')
            </div>
        </div>
    </section>
@endsection

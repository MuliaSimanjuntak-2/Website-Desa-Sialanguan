@extends('layouts.app')

@section('title', 'Pasar Online - Desa Sialanguan')

@section('content')
    <section class="page-header">
        <div class="container">
            <p class="eyebrow">Informasi jualan warga</p>
            <h1>Pasar Warga Desa</h1>
            <p>Informasi barang dan jasa yang tampil sudah disetujui admin desa. Warga perlu masuk akun sebelum mengirim agar informasi lebih aman dan mudah dipertanggungjawabkan.</p>
        </div>
    </section>

    <section class="section-band">
        <div class="container split-layout">
            <div>
                <div class="section-heading compact">
                    <h2>Informasi Terbaru dari Warga</h2>
                    <p>Untuk menghapus lebih cepat dari {{ $durationDays }} hari, penjual dapat menghubungi admin desa.</p>
                </div>

                <div class="card-grid market-list">
                    @forelse ($posts as $post)
                        <article class="item-card">
                            <img src="{{ $post->imageUrl() }}" alt="Foto {{ $post->product_name }}">
                            <div class="item-body">
                                <p class="pill">Berlaku sampai {{ $post->expires_at?->translatedFormat('d F Y') }}</p>
                                <h3>{{ $post->product_name }}</h3>
                                <p><strong>Penjual:</strong> {{ $post->seller_name }}</p>
                                <p>{{ $post->description }}</p>
                                @if ($post->price)
                                    <p class="price">{{ $post->price }}</p>
                                @endif
                                <div class="button-row">
                                    <a class="button small primary" href="{{ \App\Support\Phone::whatsappUrl($post->whatsapp ?: $post->phone) }}">WhatsApp</a>
                                    <a class="button small secondary" href="{{ \App\Support\Phone::telUrl($post->phone) }}">Telepon</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="empty-state">Belum ada jualan yang sedang tampil.</p>
                    @endforelse
                </div>

                <div class="pagination-wrap">
                    {{ $posts->links() }}
                </div>
            </div>

            <aside class="form-panel">
                <h2>Ajukan Informasi Jualan</h2>
                <p>Setiap kiriman diperiksa admin sebelum tampil. Kiriman berlaku {{ $durationDays }} hari setelah disetujui.</p>

                @auth
                    <form method="post" action="{{ route('market.store') }}" enctype="multipart/form-data" class="stacked-form">
                        @csrf
                        <label>
                            Nama barang atau jasa
                            <input name="product_name" value="{{ old('product_name') }}" required>
                        </label>
                        <label>
                            Nama penjual
                            <input name="seller_name" value="{{ old('seller_name', auth()->user()->name) }}" required>
                        </label>
                        <label>
                            Keterangan singkat
                            <textarea name="description" rows="4" required>{{ old('description') }}</textarea>
                        </label>
                        <label>
                            Harga, boleh dikosongkan
                            <input name="price" value="{{ old('price') }}" placeholder="Contoh: Rp 20.000">
                        </label>
                        <label>
                            Nomor telepon
                            <input name="phone" value="{{ old('phone', auth()->user()->phone) }}" required>
                        </label>
                        <label>
                            Nomor WhatsApp, boleh sama dengan telepon
                            <input name="whatsapp" value="{{ old('whatsapp', auth()->user()->phone) }}">
                        </label>
                        <label>
                            Unggah foto, boleh dikosongkan
                            <input type="file" name="image_file" accept="image/*">
                        </label>
                        <button class="button primary wide" type="submit">Kirim untuk Diperiksa Admin</button>
                    </form>
                @else
                    <div class="empty-state auth-required">
                        <h3>Masuk dulu untuk mengirim informasi</h3>
                        <p>Halaman Pasar tetap bisa dibaca semua orang. Pengiriman informasi jualan perlu akun agar admin dapat memeriksa sumber informasi.</p>
                        <div class="button-row">
                            <a class="button primary" href="{{ route('login') }}">Masuk</a>
                            <a class="button secondary" href="{{ route('register') }}">Daftar</a>
                        </div>
                    </div>
                @endauth
            </aside>
        </div>
    </section>
@endsection

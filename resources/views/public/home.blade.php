@extends('layouts.app')

@section('title', 'Beranda - Desa Sialanguan')

@section('content')
    <section class="home-hero" style="--hero-image: url('{{ $history?->imageUrl() ?? 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1400&q=80' }}')">
        <div class="hero-overlay">
            <div class="container hero-content">
                <p class="eyebrow">Sarana komunikasi resmi pemerintah desa</p>
                <h1>Desa Sialanguan</h1>
                <p>Informasi desa, kontak usaha warga, galeri budaya, dan pasar sederhana dalam satu tempat yang mudah dibaca.</p>
                <div class="hero-actions">
                    <a class="button primary" href="{{ route('market') }}">Buka Pasar</a>
                    <a class="button secondary" href="{{ route('contacts') }}">Lihat Kontak</a>
                </div>
            </div>
        </div>
    </section>

    @if ($carouselItems->isNotEmpty())
        <section class="section-band photo-carousel-section">
            <div class="container">
                <div class="section-heading carousel-heading">
                    <div>
                        <p class="eyebrow">Potret desa</p>
                        <h2>Melihat Desa Sialanguan dari Dekat</h2>
                        <p>Beberapa foto pilihan dari galeri desa untuk memperkenalkan suasana, kegiatan, dan cerita warga.</p>
                    </div>
                    <a class="button small secondary" href="{{ route('gallery') }}">Buka Galeri</a>
                </div>

                <div class="village-carousel" data-carousel aria-label="Foto pilihan Desa Sialanguan">
                    <div class="carousel-frame">
                        @foreach ($carouselItems as $item)
                            <article class="carousel-slide" data-carousel-slide @if (! $loop->first) hidden @endif>
                                <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}">
                                <div class="carousel-caption">
                                    <p class="pill">{{ $item->category }}</p>
                                    <h3>{{ $item->title }}</h3>
                                    <p>{{ $item->short_description ?: \Illuminate\Support\Str::limit($item->description, 150) }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="carousel-controls">
                        <button class="button secondary small" type="button" data-carousel-prev>Sebelumnya</button>
                        <div class="carousel-dots" aria-label="Pilih foto">
                            @foreach ($carouselItems as $item)
                                <button type="button" data-carousel-dot="{{ $loop->index }}" @class(['active' => $loop->first]) aria-label="Tampilkan foto {{ $loop->iteration }}"></button>
                            @endforeach
                        </div>
                        <button class="button primary small" type="button" data-carousel-next>Berikutnya</button>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="section-band">
        <div class="container readable">
            <p class="eyebrow">Sejarah desa</p>
            <h2>{{ $history?->title ?? 'Sejarah Singkat Desa Sialanguan' }}</h2>
            <div class="prose">
                {!! nl2br(e($history?->body ?? 'Sejarah desa belum diisi. Admin dapat menambahkan isi sejarah melalui halaman pengaturan.')) !!}
            </div>
        </div>
    </section>

    @php
        $mapsQuery = rawurlencode('Desa Sialanguan');
        $mapsUrl = 'https://www.google.com/maps/search/?api=1&query='.$mapsQuery;
        $mapsEmbedUrl = 'https://www.google.com/maps?q='.$mapsQuery.'&output=embed';
    @endphp

    <section class="section-band location-map-section">
        <div class="container location-map-grid">
            <div class="location-copy">
                <p class="eyebrow">Lokasi desa</p>
                <h2>Peta Desa Sialanguan</h2>
                <p>Tekan peta atau tombol di bawah untuk membuka lokasi Desa Sialanguan langsung di Google Maps.</p>
                <a class="button primary" href="{{ $mapsUrl }}" target="_blank" rel="noopener">Buka di Google Maps</a>
            </div>

            <div class="map-card">
                <div class="map-frame">
                    <iframe
                        src="{{ $mapsEmbedUrl }}"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Peta Desa Sialanguan di Google Maps"></iframe>
                    <a class="map-open-overlay" href="{{ $mapsUrl }}" target="_blank" rel="noopener" aria-label="Buka peta Desa Sialanguan di Google Maps"></a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-band muted">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Jelajahi website</p>
                    <h2>Informasi yang sering dibutuhkan warga</h2>
                </div>
            </div>

            <div class="feature-grid">
                <article class="feature-card">
                    <img src="{{ $contactPreviews->first()?->imageUrl() ?? 'https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=900&q=80' }}" alt="Contoh kontak usaha warga">
                    <div>
                        <h3>Kontak UMKM, Wisata, dan Usaha</h3>
                        <p>Cari nomor usaha warga, tempat wisata, dan layanan lokal yang bisa langsung dihubungi.</p>
                        <a class="button small" href="{{ route('contacts') }}">Lihat Selengkapnya</a>
                    </div>
                </article>

                <article class="feature-card">
                    <img src="{{ $galleryPreviews->first()?->imageUrl() ?? 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=900&q=80' }}" alt="Contoh foto galeri budaya desa">
                    <div>
                        <h3>Galeri Budaya dan Sejarah</h3>
                        <p>Lihat foto kegiatan, cerita budaya, dan tempat bersejarah yang dapat terus ditambah admin.</p>
                        <a class="button small" href="{{ route('gallery') }}">Lihat Selengkapnya</a>
                    </div>
                </article>

                <article class="feature-card">
                    <img src="{{ $marketPreviews->first()?->imageUrl() ?? 'https://images.unsplash.com/photo-1536304993881-ff6e9eefa2a6?auto=format&fit=crop&w=900&q=80' }}" alt="Contoh jualan warga di pasar online">
                    <div>
                        <h3>Pasar Online Warga</h3>
                        <p>Warga dapat mengirim informasi jualan setelah masuk akun. Data tampil setelah disetujui admin desa.</p>
                        <a class="button small" href="{{ route('market') }}">Lihat Selengkapnya</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection

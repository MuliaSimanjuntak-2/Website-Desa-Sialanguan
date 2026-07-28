@extends('layouts.app')

@section('title', 'Galeri - Desa Sialanguan')

@section('content')
    <section class="page-header">
        <div class="container">
            <p class="eyebrow">Galeri desa</p>
            <h1>Budaya, Sejarah, dan Kegiatan Desa</h1>
            <p>Foto dapat dikelompokkan berdasarkan kategori agar warga mudah mencari cerita desa.</p>
        </div>
    </section>

    <section class="section-band">
        <div class="container">
            <div class="filter-row" aria-label="Pilih kategori galeri">
                <a @class(['active' => ! $activeCategory]) href="{{ route('gallery') }}">Semua</a>
                @foreach ($categories as $category)
                    <a @class(['active' => $activeCategory === $category]) href="{{ route('gallery', ['kategori' => $category]) }}">{{ $category }}</a>
                @endforeach
            </div>

            <div class="gallery-grid">
                @forelse ($items as $item)
                    <article class="gallery-card">
                        <button type="button" data-dialog-target="galeri-{{ $item->id }}">
                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}">
                            <span>{{ $item->title }}</span>
                        </button>
                        <p>{{ $item->short_description }}</p>
                    </article>

                    <dialog class="detail-dialog" id="galeri-{{ $item->id }}">
                        <div class="dialog-content gallery-detail">
                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}">
                            <div>
                                <p class="pill">{{ $item->category }}</p>
                                <h2>{{ $item->title }}</h2>
                                <p>{{ $item->description ?: $item->short_description }}</p>
                                <button class="button" type="button" data-dialog-close>Tutup</button>
                            </div>
                        </div>
                    </dialog>
                @empty
                    <p class="empty-state">Belum ada foto galeri.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection

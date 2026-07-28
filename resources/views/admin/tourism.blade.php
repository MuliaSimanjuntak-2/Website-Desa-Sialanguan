@extends('layouts.admin')

@section('title', 'Pengaturan Wisata dan Galeri - Desa Sialanguan')
@section('admin_title', 'Pengaturan Wisata dan Galeri')
@section('admin_description', 'Kelola destinasi wisata serta foto budaya, sejarah, dan kegiatan desa.')

@section('admin_content')
    @include('admin.partials.contact-manager', [
        'formId' => 'tambah-wisata',
        'createTitle' => 'Tambah Destinasi Wisata',
        'listTitle' => 'Daftar Destinasi Wisata',
        'nameLabel' => 'Nama tempat wisata',
        'emptyText' => 'Belum ada data destinasi wisata.',
    ])

    <div class="admin-toolbar secondary-toolbar">
        <a class="button primary" href="#tambah-galeri">Tambah Foto Galeri</a>
    </div>

    <section class="admin-card" id="tambah-galeri">
        <div class="section-heading compact">
            <p class="eyebrow">Tambah data</p>
            <h2>Tambah Foto Galeri</h2>
        </div>

        <form method="post" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="stacked-form two-column">
            @csrf
            <label>
                Kategori
                <input name="category" placeholder="Contoh: Sejarah, Adat Istiadat, Wisata" required>
            </label>
            <label>
                Judul foto
                <input name="title" required>
            </label>
            <label class="span-full">
                Keterangan singkat
                <textarea name="short_description" rows="2"></textarea>
            </label>
            <label class="span-full">
                Keterangan lengkap
                <textarea name="description" rows="4"></textarea>
            </label>
            <label>
                Tautan gambar
                <input name="image_url" placeholder="https://contoh.com/foto.jpg">
            </label>
            <label>
                Unggah gambar
                <input type="file" name="image_file" accept="image/*">
            </label>
            <button class="button primary span-full" type="submit">Tambah Foto</button>
        </form>
    </section>

    <section class="admin-card">
        <div class="section-heading compact">
            <p class="eyebrow">Daftar data</p>
            <h2>Daftar Galeri</h2>
        </div>

        <div class="manage-list">
            @forelse ($galleryItems as $item)
                <article class="manage-item">
                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}">
                    <div class="manage-main">
                        <div class="manage-summary">
                            <span class="pill">{{ $item->category }}</span>
                            <h3>{{ $item->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($item->short_description ?: $item->description ?: 'Belum ada keterangan.', 140) }}</p>
                        </div>

                        <form method="post" action="{{ route('admin.gallery.update', $item) }}" enctype="multipart/form-data" class="stacked-form two-column">
                            @csrf
                            @method('PUT')
                            <label>
                                Kategori
                                <input name="category" value="{{ $item->category }}" required>
                            </label>
                            <label>
                                Judul foto
                                <input name="title" value="{{ $item->title }}" required>
                            </label>
                            <label class="span-full">
                                Keterangan singkat
                                <textarea name="short_description" rows="2">{{ $item->short_description }}</textarea>
                            </label>
                            <label class="span-full">
                                Keterangan lengkap
                                <textarea name="description" rows="4">{{ $item->description }}</textarea>
                            </label>
                            <label>
                                Tautan gambar baru
                                <input name="image_url" placeholder="Kosongkan jika gambar tetap">
                            </label>
                            <label>
                                Unggah gambar baru
                                <input type="file" name="image_file" accept="image/*">
                            </label>
                            <button class="button primary span-full" type="submit">Simpan Perubahan</button>
                        </form>

                        <form method="post" action="{{ route('admin.gallery.destroy', $item) }}" class="delete-line" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="button danger" type="submit">Hapus Foto Ini</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="empty-state">Belum ada foto galeri.</div>
            @endforelse
        </div>
    </section>
@endsection

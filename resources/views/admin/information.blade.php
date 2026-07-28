@extends('layouts.admin')

@section('title', 'Pengaturan Informasi Desa - Desa Sialanguan')
@section('admin_title', 'Pengaturan Informasi Desa')
@section('admin_description', 'Kelola profil dan sejarah singkat desa yang tampil di halaman Beranda.')

@section('admin_content')
    <div class="admin-toolbar">
        <a class="button primary" href="#ubah-informasi">Ubah Informasi Desa</a>
    </div>

    <section class="admin-card" id="ubah-informasi">
        <div class="section-heading compact">
            <p class="eyebrow">Profil desa</p>
            <h2>Ubah Sejarah Desa</h2>
        </div>

        <form method="post" action="{{ route('admin.history.update', $history) }}" enctype="multipart/form-data" class="stacked-form">
            @csrf
            @method('PUT')
            <label>
                Judul
                <input name="title" value="{{ old('title', $history->title) }}" required>
            </label>
            <label>
                Isi sejarah
                <textarea name="body" rows="9" required>{{ old('body', $history->body) }}</textarea>
            </label>
            <label>
                Tautan gambar baru
                <input name="image_url" value="{{ old('image_url') }}" placeholder="Kosongkan jika gambar tetap">
            </label>
            <label>
                Unggah gambar baru
                <input type="file" name="image_file" accept="image/*">
            </label>
            <button class="button primary" type="submit">Simpan Informasi Desa</button>
        </form>
    </section>

    <section class="admin-card preview-card">
        <div>
            <p class="eyebrow">Tampilan saat ini</p>
            <h2>{{ $history->title }}</h2>
            <div class="prose">{!! nl2br(e($history->body)) !!}</div>
        </div>
        @if ($history->image_path)
            <img src="{{ $history->imageUrl() }}" alt="Gambar {{ $history->title }}">
        @endif
    </section>
@endsection

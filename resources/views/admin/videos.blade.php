@extends('layouts.admin')

@section('title', 'Pengaturan Video - Desa Sialanguan')
@section('admin_title', 'Pengaturan Video')
@section('admin_description', 'Kelola video tutorial atau video informasi yang akan dipakai pemerintah desa.')

@section('admin_content')
    <div class="admin-toolbar">
        <a class="button primary" href="#tambah-video">Tambah Data</a>
        <form method="get" action="{{ route('admin.videos') }}" class="search-form" role="search">
            <label>
                Cari video
                <input name="q" value="{{ $search }}" placeholder="Ketik judul atau tautan">
            </label>
            <button class="button secondary" type="submit">Cari</button>
            @if ($search !== '')
                <a class="button secondary" href="{{ route('admin.videos') }}">Tampilkan Semua</a>
            @endif
        </form>
    </div>

    <section class="admin-card" id="tambah-video">
        <div class="section-heading compact">
            <p class="eyebrow">Tambah data</p>
            <h2>Tambah Video</h2>
        </div>

        <form method="post" action="{{ route('admin.videos.store') }}" class="stacked-form two-column">
            @csrf
            <label>
                Judul video
                <input name="title" required>
            </label>
            <label>
                Tautan video
                <input name="video_url" placeholder="https://youtube.com/..." required>
            </label>
            <label class="span-full">
                Keterangan
                <textarea name="description" rows="3"></textarea>
            </label>
            <label class="span-full">
                Tautan gambar sampul
                <input name="thumbnail_url" placeholder="https://contoh.com/gambar.jpg">
            </label>
            <label class="checkbox-line span-full">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" checked>
                Tampilkan video ini
            </label>
            <button class="button primary span-full" type="submit">Tambah Video</button>
        </form>
    </section>

    <section class="admin-card">
        <div class="section-heading compact">
            <p class="eyebrow">Daftar data</p>
            <h2>Daftar Video</h2>
        </div>

        <div class="manage-list">
            @forelse ($videos as $video)
                <article class="manage-item">
                    <img src="{{ $video->thumbnail_url ?: asset('images/default-village.jpg') }}" alt="Sampul {{ $video->title }}">
                    <div class="manage-main">
                        <div class="manage-summary">
                            <span @class(['status-badge', 'approved' => $video->is_active, 'rejected' => ! $video->is_active])>
                                {{ $video->is_active ? 'Ditampilkan' : 'Disembunyikan' }}
                            </span>
                            <h3>{{ $video->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($video->description ?: $video->video_url, 140) }}</p>
                        </div>

                        <form method="post" action="{{ route('admin.videos.update', $video) }}" class="stacked-form two-column">
                            @csrf
                            @method('PUT')
                            <label>
                                Judul video
                                <input name="title" value="{{ $video->title }}" required>
                            </label>
                            <label>
                                Tautan video
                                <input name="video_url" value="{{ $video->video_url }}" required>
                            </label>
                            <label class="span-full">
                                Keterangan
                                <textarea name="description" rows="3">{{ $video->description }}</textarea>
                            </label>
                            <label class="span-full">
                                Tautan gambar sampul
                                <input name="thumbnail_url" value="{{ $video->thumbnail_url }}">
                            </label>
                            <label class="checkbox-line span-full">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" @checked($video->is_active)>
                                Tampilkan video ini
                            </label>
                            <button class="button primary span-full" type="submit">Simpan Perubahan</button>
                        </form>

                        <form method="post" action="{{ route('admin.videos.destroy', $video) }}" class="delete-line" onsubmit="return confirm('Yakin ingin menghapus video ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="button danger" type="submit">Hapus Video Ini</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="empty-state">Belum ada video.</div>
            @endforelse
        </div>
    </section>
@endsection

@extends('layouts.admin')

@section('title', 'Pengaturan Pasar - Desa Sialanguan')
@section('admin_title', 'Pengaturan Pasar')
@section('admin_description', 'Setujui, tolak, tambah, ubah, atau hapus postingan jualan warga.')

@section('admin_content')
    <div class="admin-toolbar">
        <a class="button primary" href="#tambah-pasar">Tambah Data</a>
        <form method="get" action="{{ route('admin.market') }}" class="search-form wide-search" role="search">
            <label>
                Cari postingan
                <input name="q" value="{{ $search }}" placeholder="Ketik nama barang atau penjual">
            </label>
            <label>
                Status
                <select name="status">
                    <option value="">Semua status</option>
                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected($statusFilter === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button class="button secondary" type="submit">Cari</button>
            @if ($search !== '' || $statusFilter !== '')
                <a class="button secondary" href="{{ route('admin.market') }}">Tampilkan Semua</a>
            @endif
        </form>
    </div>

    <section class="admin-card" id="tambah-pasar">
        <div class="section-heading compact">
            <p class="eyebrow">Tambah data</p>
            <h2>Tambah Postingan Pasar</h2>
        </div>

        <form method="post" action="{{ route('admin.market.store') }}" enctype="multipart/form-data" class="stacked-form two-column">
            @csrf
            <label>
                Nama barang atau jasa
                <input name="product_name" required>
            </label>
            <label>
                Nama penjual
                <input name="seller_name" required>
            </label>
            <label>
                Harga
                <input name="price" placeholder="Contoh: Rp 25.000">
            </label>
            <label>
                Nomor telepon
                <input name="phone" required>
            </label>
            <label>
                Nomor WhatsApp
                <input name="whatsapp">
            </label>
            <label>
                Status
                <select name="status" required>
                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected($value === 'approved')>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                Tanggal kedaluwarsa
                <input type="datetime-local" name="expires_at" value="{{ $defaultExpiresAt }}" required>
            </label>
            <label>
                Tautan gambar
                <input name="image_url" placeholder="https://contoh.com/foto.jpg">
            </label>
            <label class="span-full">
                Keterangan jualan
                <textarea name="description" rows="3" required></textarea>
            </label>
            <label>
                Unggah gambar
                <input type="file" name="image_file" accept="image/*">
            </label>
            <button class="button primary span-full" type="submit">Tambah Postingan</button>
        </form>
    </section>

    <section class="admin-card">
        <div class="section-heading compact">
            <p class="eyebrow">Daftar data</p>
            <h2>Kelola Pasar Online</h2>
            <p>Postingan warga baru tampil setelah disetujui admin.</p>
        </div>

        <div class="manage-list market-admin-list">
            @forelse ($marketPosts as $post)
                <article class="manage-item market-admin-item">
                    <div class="market-admin-media">
                        <img src="{{ $post->imageUrl() }}" alt="Foto {{ $post->product_name }}">
                    </div>

                    <div class="market-admin-body">
                        <div class="status-line">
                            <strong>{{ $post->product_name }}</strong>
                            <span @class(['status-badge', 'approved' => $post->status === 'approved', 'pending' => $post->status === 'pending', 'rejected' => $post->status === 'rejected'])>
                                {{ $statusLabels[$post->status] ?? $post->status }}
                            </span>
                            @if ($post->isExpired())
                                <span class="status-badge rejected">Kedaluwarsa</span>
                            @endif
                        </div>
                        @if ($post->user)
                            <p class="helper-text">Dikirim oleh {{ $post->user->name }}.</p>
                        @endif

                        <div class="button-row market-actions">
                            <form method="post" action="{{ route('admin.market.approve', $post) }}">
                                @csrf
                                @method('PATCH')
                                <button class="button primary small" type="submit">Setujui</button>
                            </form>
                            <form method="post" action="{{ route('admin.market.reject', $post) }}">
                                @csrf
                                @method('PATCH')
                                <button class="button secondary small" type="submit">Tolak</button>
                            </form>
                            <form method="post" action="{{ route('admin.market.destroy', $post) }}" onsubmit="return confirm('Yakin ingin menghapus postingan pasar ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="button danger small" type="submit">Hapus</button>
                            </form>
                        </div>

                        <form method="post" action="{{ route('admin.market.update', $post) }}" enctype="multipart/form-data" class="stacked-form market-edit-form">
                            @csrf
                            @method('PUT')
                            <label>
                                Nama barang atau jasa
                                <input name="product_name" value="{{ $post->product_name }}" required>
                            </label>
                            <label>
                                Nama penjual
                                <input name="seller_name" value="{{ $post->seller_name }}" required>
                            </label>
                            <label>
                                Harga
                                <input name="price" value="{{ $post->price }}">
                            </label>
                            <label>
                                Nomor telepon
                                <input name="phone" value="{{ $post->phone }}" required>
                            </label>
                            <label>
                                Nomor WhatsApp
                                <input name="whatsapp" value="{{ $post->whatsapp }}">
                            </label>
                            <label>
                                Status
                                <select name="status" required>
                                    @foreach ($statusLabels as $value => $label)
                                        <option value="{{ $value }}" @selected($post->status === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label>
                                Tanggal kedaluwarsa
                                <input type="datetime-local" name="expires_at" value="{{ $post->expires_at?->format('Y-m-d\TH:i') ?? $defaultExpiresAt }}" required>
                            </label>
                            <label>
                                Tautan gambar baru
                                <input name="image_url" placeholder="Kosongkan jika gambar tetap">
                            </label>
                            <label class="span-full">
                                Keterangan jualan
                                <textarea name="description" rows="3" required>{{ $post->description }}</textarea>
                            </label>
                            <label>
                                Unggah gambar baru
                                <input type="file" name="image_file" accept="image/*">
                            </label>
                            <button class="button primary span-full" type="submit">Simpan Perubahan</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="empty-state">Belum ada postingan pasar.</div>
            @endforelse
        </div>
    </section>
@endsection

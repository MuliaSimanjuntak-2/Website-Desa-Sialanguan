@extends('layouts.app')

@section('title', 'Kontak - Desa Sialanguan')

@section('content')
    <section class="page-header">
        <div class="container">
            <p class="eyebrow">Kontak warga dan usaha</p>
            <h1>Kontak UMKM, Wisata, dan Usaha Lokal</h1>
            <p>Tekan nama atau tombol "Lihat Detail" untuk melihat alamat, jam buka, foto, dan cara menghubungi. Data yang tampil sudah diperiksa admin desa.</p>
        </div>
    </section>

    <section class="section-band muted">
        <div class="container split-layout">
            <div>
                <p class="eyebrow">Pengajuan UMKM warga</p>
                <h2>Ajukan Data UMKM</h2>
                <p>Warga yang memiliki UMKM dapat mengirim data usaha melalui formulir ini. Data tidak langsung tampil karena akan diperiksa admin desa terlebih dahulu.</p>
            </div>

            <aside class="form-panel">
                @auth
                    <form method="post" action="{{ route('contacts.umkm.store') }}" enctype="multipart/form-data" class="stacked-form">
                        @csrf
                        <label>
                            Nama UMKM
                            <input name="name" value="{{ old('name') }}" required>
                        </label>
                        <label>
                            Keterangan UMKM
                            <textarea name="description" rows="4" required>{{ old('description') }}</textarea>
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
                            Alamat
                            <input name="address" value="{{ old('address') }}">
                        </label>
                        <label>
                            Jam buka
                            <input name="hours" value="{{ old('hours') }}" placeholder="Contoh: 08.00 - 17.00">
                        </label>
                        <label>
                            Unggah foto, boleh dikosongkan
                            <input type="file" name="image_file" accept="image/*">
                        </label>
                        <button class="button primary wide" type="submit">Kirim untuk Diperiksa Admin</button>
                    </form>
                @else
                    <div class="empty-state auth-required">
                        <h3>Masuk dulu untuk mengajukan UMKM</h3>
                        <p>Daftar kontak tetap bisa dibaca semua orang. Pengajuan UMKM perlu akun agar admin dapat memeriksa pengirimnya.</p>
                        <div class="button-row">
                            <a class="button primary" href="{{ route('login') }}">Masuk</a>
                            <a class="button secondary" href="{{ route('register') }}">Daftar</a>
                        </div>
                    </div>
                @endauth
            </aside>
        </div>
    </section>

    <section class="section-band">
        <div class="container">
            @foreach ($categories as $key => $label)
                <section class="content-group">
                    <div class="section-heading compact">
                        <h2>{{ $label }}</h2>
                    </div>

                    <div class="card-grid">
                        @forelse (($contactsByCategory[$key] ?? collect()) as $contact)
                            <article class="item-card">
                                <img src="{{ $contact->imageUrl() }}" alt="Foto {{ $contact->name }}">
                                <div class="item-body">
                                    <p class="pill">{{ $contact->categoryLabel() }}</p>
                                    <h3>{{ $contact->name }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit($contact->description, 110) }}</p>
                                    <div class="button-row">
                                        @if ($contact->whatsapp || $contact->phone)
                                            <a class="button small primary" href="{{ \App\Support\Phone::whatsappUrl($contact->whatsapp ?: $contact->phone) }}">WhatsApp</a>
                                        @endif
                                        @if ($contact->phone)
                                            <a class="button small secondary" href="{{ \App\Support\Phone::telUrl($contact->phone) }}">Telepon</a>
                                        @endif
                                        <button class="button small" type="button" data-dialog-target="kontak-{{ $contact->id }}">Lihat Detail</button>
                                    </div>
                                </div>
                            </article>

                            <dialog class="detail-dialog" id="kontak-{{ $contact->id }}">
                                <div class="dialog-content">
                                    <img src="{{ $contact->imageUrl() }}" alt="Foto {{ $contact->name }}">
                                    <div>
                                        <p class="pill">{{ $contact->categoryLabel() }}</p>
                                        <h2>{{ $contact->name }}</h2>
                                        <p>{{ $contact->description }}</p>
                                        @if ($contact->address)
                                            <p><strong>Alamat:</strong> {{ $contact->address }}</p>
                                        @endif
                                        @if ($contact->hours)
                                            <p><strong>Jam buka:</strong> {{ $contact->hours }}</p>
                                        @endif
                                        <div class="button-row">
                                            @if ($contact->whatsapp || $contact->phone)
                                                <a class="button primary" href="{{ \App\Support\Phone::whatsappUrl($contact->whatsapp ?: $contact->phone) }}">Hubungi WhatsApp</a>
                                            @endif
                                            @if ($contact->phone)
                                                <a class="button secondary" href="{{ \App\Support\Phone::telUrl($contact->phone) }}">Telepon</a>
                                            @endif
                                            <button class="button" type="button" data-dialog-close>Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </dialog>
                        @empty
                            <p class="empty-state">Belum ada data pada kategori ini.</p>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
    </section>
@endsection

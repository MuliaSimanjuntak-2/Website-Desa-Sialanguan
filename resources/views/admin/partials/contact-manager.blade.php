@php
    $formId = $formId ?? 'tambah-data';
    $createTitle = $createTitle ?? "Tambah {$categoryLabel}";
    $listTitle = $listTitle ?? "Daftar {$categoryLabel}";
    $nameLabel = $nameLabel ?? 'Nama';
    $emptyText = $emptyText ?? 'Belum ada data pada bagian ini.';
@endphp

<div class="admin-toolbar">
    <a class="button primary" href="#{{ $formId }}">Tambah Data</a>
    <form method="get" action="{{ url()->current() }}" class="search-form wide-search" role="search">
        <label>
            Cari data
            <input name="q" value="{{ $search }}" placeholder="Ketik nama, alamat, atau nomor">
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
            <a class="button secondary" href="{{ url()->current() }}">Tampilkan Semua</a>
        @endif
    </form>
</div>

<section class="admin-card" id="{{ $formId }}">
    <div class="section-heading compact">
        <p class="eyebrow">Tambah data</p>
        <h2>{{ $createTitle }}</h2>
    </div>

    <form method="post" action="{{ route('admin.contacts.store') }}" enctype="multipart/form-data" class="stacked-form two-column">
        @csrf
        <input type="hidden" name="category" value="{{ $category }}">
        <input type="hidden" name="status" value="approved">
        <label>
            {{ $nameLabel }}
            <input name="name" required>
        </label>
        <label>
            Nomor telepon
            <input name="phone">
        </label>
        <label>
            Nomor WhatsApp
            <input name="whatsapp">
        </label>
        <label>
            Jam buka
            <input name="hours" placeholder="Contoh: 08.00 - 17.00">
        </label>
        <label class="span-full">
            Alamat
            <input name="address">
        </label>
        <label class="span-full">
            Keterangan
            <textarea name="description" rows="3"></textarea>
        </label>
        <label>
            Tautan gambar
            <input name="image_url" placeholder="https://contoh.com/foto.jpg">
        </label>
        <label>
            Unggah gambar
            <input type="file" name="image_file" accept="image/*">
        </label>
        <button class="button primary span-full" type="submit">Tambah Data</button>
    </form>
</section>

<section class="admin-card">
    <div class="section-heading compact">
        <p class="eyebrow">Daftar data</p>
        <h2>{{ $listTitle }}</h2>
    </div>

    <div class="manage-list">
        @forelse ($contacts as $contact)
            <article class="manage-item">
                <img src="{{ $contact->imageUrl() }}" alt="Foto {{ $contact->name }}">
                <div class="manage-main">
                    <div class="manage-summary">
                        <span class="pill">{{ $categoryLabel }}</span>
                        <span @class(['status-badge', 'approved' => $contact->status === 'approved', 'pending' => $contact->status === 'pending', 'rejected' => $contact->status === 'rejected'])>
                            {{ $contact->statusLabel() }}
                        </span>
                        <h3>{{ $contact->name }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($contact->description ?: 'Belum ada keterangan.', 140) }}</p>
                        @if ($contact->user)
                            <p class="helper-text">Dikirim oleh {{ $contact->user->name }}.</p>
                        @endif
                    </div>

                    <div class="button-row">
                        <form method="post" action="{{ route('admin.contacts.approve', $contact) }}">
                            @csrf
                            @method('PATCH')
                            <button class="button primary small" type="submit">Setujui</button>
                        </form>
                        <form method="post" action="{{ route('admin.contacts.reject', $contact) }}">
                            @csrf
                            @method('PATCH')
                            <button class="button secondary small" type="submit">Tolak</button>
                        </form>
                    </div>

                    <form method="post" action="{{ route('admin.contacts.update', $contact) }}" enctype="multipart/form-data" class="stacked-form two-column">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="category" value="{{ $category }}">
                        <label>
                            {{ $nameLabel }}
                            <input name="name" value="{{ $contact->name }}" required>
                        </label>
                        <label>
                            Nomor telepon
                            <input name="phone" value="{{ $contact->phone }}">
                        </label>
                        <label>
                            Nomor WhatsApp
                            <input name="whatsapp" value="{{ $contact->whatsapp }}">
                        </label>
                        <label>
                            Jam buka
                            <input name="hours" value="{{ $contact->hours }}">
                        </label>
                        <label>
                            Status
                            <select name="status" required>
                                @foreach ($statusLabels as $value => $label)
                                    <option value="{{ $value }}" @selected($contact->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="span-full">
                            Alamat
                            <input name="address" value="{{ $contact->address }}">
                        </label>
                        <label class="span-full">
                            Keterangan
                            <textarea name="description" rows="3">{{ $contact->description }}</textarea>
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

                    <form method="post" action="{{ route('admin.contacts.destroy', $contact) }}" class="delete-line" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="button danger" type="submit">Hapus Data Ini</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty-state">{{ $emptyText }}</div>
        @endforelse
    </div>
</section>

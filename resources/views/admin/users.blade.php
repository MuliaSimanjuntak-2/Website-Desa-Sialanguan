@extends('layouts.admin')

@section('title', 'Pengaturan Akun - Desa Sialanguan')
@section('admin_title', 'Pengaturan Akun')
@section('admin_description', 'Kelola akun admin dan pengguna. Warga tetap bisa mengirim jualan tanpa akun.')

@section('admin_content')
    <div class="admin-toolbar">
        <a class="button primary" href="#tambah-akun">Tambah Data</a>
        <form method="get" action="{{ route('admin.users') }}" class="search-form" role="search">
            <label>
                Cari akun
                <input name="q" value="{{ $search }}" placeholder="Ketik nama, email, atau nomor">
            </label>
            <button class="button secondary" type="submit">Cari</button>
            @if ($search !== '')
                <a class="button secondary" href="{{ route('admin.users') }}">Tampilkan Semua</a>
            @endif
        </form>
    </div>

    <section class="admin-card" id="tambah-akun">
        <div class="section-heading compact">
            <p class="eyebrow">Tambah data</p>
            <h2>Tambah Akun</h2>
        </div>

        <form method="post" action="{{ route('admin.users.store') }}" class="stacked-form two-column">
            @csrf
            <label>
                Nama
                <input name="name" required>
            </label>
            <label>
                Email
                <input type="email" name="email" required>
            </label>
            <label>
                Nomor telepon
                <input name="phone">
            </label>
            <label>
                Peran
                <select name="role" required>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
            </label>
            <label class="span-full">
                Kata sandi
                <input type="password" name="password" required>
            </label>
            <button class="button primary span-full" type="submit">Tambah Akun</button>
        </form>
    </section>

    <section class="admin-card">
        <div class="section-heading compact">
            <p class="eyebrow">Daftar data</p>
            <h2>Daftar Akun</h2>
        </div>

        <div class="manage-list compact-list">
            @forelse ($users as $user)
                <article class="manage-item">
                    <div class="manage-main">
                        <div class="manage-summary">
                            <span class="pill">{{ $user->role === 'admin' ? 'Admin' : 'User' }}</span>
                            <h3>{{ $user->name }}</h3>
                            <p>{{ $user->email }}{{ $user->phone ? ' - '.$user->phone : '' }}</p>
                        </div>

                        <form method="post" action="{{ route('admin.users.update', $user) }}" class="stacked-form two-column">
                            @csrf
                            @method('PUT')
                            <label>
                                Nama
                                <input name="name" value="{{ $user->name }}" required>
                            </label>
                            <label>
                                Email
                                <input type="email" name="email" value="{{ $user->email }}" required>
                            </label>
                            <label>
                                Nomor telepon
                                <input name="phone" value="{{ $user->phone }}">
                            </label>
                            <label>
                                Peran
                                <select name="role" required>
                                    <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                    <option value="user" @selected($user->role === 'user')>User</option>
                                </select>
                            </label>
                            <label class="span-full">
                                Kata sandi baru, boleh dikosongkan
                                <input type="password" name="password">
                            </label>
                            <button class="button primary span-full" type="submit">Simpan Perubahan</button>
                        </form>

                        <form method="post" action="{{ route('admin.users.destroy', $user) }}" class="delete-line" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="button danger" type="submit">Hapus Akun Ini</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="empty-state">Belum ada akun yang sesuai pencarian.</div>
            @endforelse
        </div>
    </section>
@endsection

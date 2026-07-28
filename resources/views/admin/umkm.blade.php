@extends('layouts.admin')

@section('title', 'Pengaturan UMKM - Desa Sialanguan')
@section('admin_title', 'Pengaturan UMKM')
@section('admin_description', 'Kelola data pelaku UMKM yang tampil di halaman Kontak.')

@section('admin_content')
    @include('admin.partials.contact-manager', [
        'formId' => 'tambah-umkm',
        'createTitle' => 'Tambah Data UMKM',
        'listTitle' => 'Daftar UMKM',
        'nameLabel' => 'Nama UMKM',
        'emptyText' => 'Belum ada data UMKM.',
    ])
@endsection

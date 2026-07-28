@extends('layouts.admin')

@section('title', 'Pengaturan Katalog - Desa Sialanguan')
@section('admin_title', 'Pengaturan Katalog')
@section('admin_description', 'Kelola produk, kerajinan, dan usaha lokal lainnya yang perlu dikenalkan ke warga.')

@section('admin_content')
    @include('admin.partials.contact-manager', [
        'formId' => 'tambah-katalog',
        'createTitle' => 'Tambah Produk atau Kerajinan',
        'listTitle' => 'Daftar Katalog',
        'nameLabel' => 'Nama produk, kerajinan, atau usaha',
        'emptyText' => 'Belum ada data katalog.',
    ])
@endsection

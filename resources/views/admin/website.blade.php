@extends('layouts.admin')

@section('title', 'Pengaturan Website - Desa Sialanguan')
@section('admin_title', 'Pengaturan Website')
@section('admin_description', 'Kelola informasi kontak kantor desa, media sosial, dan lama tampil postingan pasar.')

@section('admin_content')
    <div class="admin-toolbar">
        <a class="button primary" href="#ubah-website">Ubah Pengaturan</a>
    </div>

    <section class="admin-card" id="ubah-website">
        <div class="section-heading compact">
            <p class="eyebrow">Website</p>
            <h2>Pengaturan Umum</h2>
        </div>

        <form method="post" action="{{ route('admin.settings.update') }}" class="stacked-form two-column">
            @csrf
            @method('PUT')
            <label>
                Lama jualan tampil, dalam hari
                <input type="number" min="1" max="30" name="market_duration_days" value="{{ $settings['market_duration_days'] }}" required>
            </label>
            <label>
                Jam pelayanan kantor
                <input name="office_hours" value="{{ $settings['office_hours'] }}">
            </label>
            <label class="span-full">
                Alamat kantor desa
                <input name="office_address" value="{{ $settings['office_address'] }}" required>
            </label>
            <label>
                Nama penanggung jawab
                <input name="admin_name" value="{{ $settings['admin_name'] }}" required>
            </label>
            <label>
                Telepon atau WhatsApp admin
                <input name="admin_phone" value="{{ $settings['admin_phone'] }}" required>
            </label>
            <label>
                Email admin
                <input type="email" name="admin_email" value="{{ $settings['admin_email'] }}">
            </label>
            <label>
                Tautan Facebook
                <input name="facebook_url" value="{{ $settings['facebook_url'] }}">
            </label>
            <label>
                Tautan Instagram
                <input name="instagram_url" value="{{ $settings['instagram_url'] }}">
            </label>
            <button class="button primary span-full" type="submit">Simpan Pengaturan Website</button>
        </form>
    </section>
@endsection

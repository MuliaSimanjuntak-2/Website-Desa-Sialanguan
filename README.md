# Website Resmi Desa Sialanguan

Website Resmi Desa Sialanguan adalah aplikasi web berbasis Laravel untuk sarana informasi resmi desa. Website ini dibuat agar mudah digunakan oleh warga, orang tua/lansia, pelaku UMKM, wisatawan, perangkat desa, dan admin pengelola website.

Fokus utama website ini adalah kesederhanaan, keterbacaan, navigasi yang jelas, dan pengelolaan data desa yang aman.

## Fitur Utama

- Beranda berisi pengantar desa, sejarah singkat, carousel foto desa, dan peta lokasi.
- Kontak UMKM, wisata, dan usaha lokal dengan tombol WhatsApp dan telepon.
- Form pengajuan UMKM untuk warga yang sudah masuk akun.
- Galeri budaya, sejarah, dan kegiatan desa.
- Pasar Desa untuk jualan warga yang sudah masuk akun.
- Persetujuan admin sebelum data UMKM atau jualan tampil ke publik.
- Postingan Pasar otomatis tidak tampil setelah masa berlaku habis.
- Halaman admin terpisah per bagian:
  - Informasi Desa.
  - Pasar.
  - UMKM.
  - Wisata dan Galeri.
  - Katalog.
  - Video.
  - Website.
  - Akun.
- Sistem akun admin dan warga.
- Login manual dengan email dan kata sandi.
- Login Google jika konfigurasi OAuth sudah diisi.
- Tampilan responsif untuk desktop, tablet, dan ponsel.
- Font mudah dibaca: Merriweather untuk judul dan Atkinson Hyperlegible untuk isi teks.

## Teknologi

- Laravel 12
- PHP 8.2 atau lebih baru
- MySQL atau MariaDB
- Blade
- Vite
- Laravel Socialite untuk login Google

## Kebutuhan Lokal

Pastikan perangkat sudah memiliki:

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- MySQL atau MariaDB
- phpMyAdmin, jika memakai XAMPP

## Cara Menjalankan di Komputer Lokal

Masuk ke folder proyek:

```bash
cd outputs/desa-sialanguan
```

Pasang dependency PHP:

```bash
composer install
```

Pasang dependency frontend:

```bash
npm install
```

Salin file environment:

```bash
copy .env.example .env
```

Untuk PowerShell, jika perintah di atas tidak berjalan:

```powershell
Copy-Item .env.example .env
```

Buat kunci aplikasi:

```bash
php artisan key:generate
```

Buat database di phpMyAdmin dengan nama:

```text
desa_sialanguan
```

Pastikan isi `.env` lokal seperti ini:

```env
APP_NAME="Desa Sialanguan"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=desa_sialanguan
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi dan data awal:

```bash
php artisan migrate --seed
```

Buat link penyimpanan gambar:

```bash
php artisan storage:link
```

Bangun aset frontend:

```bash
npm run build
```

Jalankan server lokal:

```bash
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000
```

## Akun Admin Awal

Jika database diisi memakai seeder, akun admin awal adalah:

```text
Email: admin@sialanguan.desa
Kata sandi: password123
```

Segera ganti kata sandi ini sebelum website dipakai sungguhan.

## Cara Admin Mengelola Konten

1. Buka halaman `Masuk`.
2. Masuk memakai akun admin.
3. Buka menu `Pengaturan`.
4. Pilih halaman pengaturan sesuai kebutuhan:
   - `Informasi Desa` untuk sejarah, profil, dan informasi utama desa.
   - `Pasar` untuk menyetujui, mengubah, atau menghapus jualan warga.
   - `UMKM` untuk mengelola data UMKM.
   - `Wisata dan Galeri` untuk destinasi wisata dan foto galeri.
   - `Katalog` untuk produk atau kerajinan.
   - `Video` untuk video tutorial.
   - `Website` untuk alamat kantor, kontak admin, jam pelayanan, media sosial, dan durasi pasar.
   - `Akun` untuk mengelola akun pengguna.

## Alur Warga

Warga umum dapat:

- Membaca halaman Beranda, Kontak, Galeri, dan Pasar.
- Melihat peta dan membuka Google Maps.
- Menghubungi UMKM atau penjual lewat WhatsApp/telepon.

Warga yang ingin mengirim data UMKM atau jualan Pasar harus:

1. Membuat akun.
2. Masuk ke website.
3. Mengisi formulir pengajuan.
4. Menunggu persetujuan admin.

Data baru tidak langsung tampil sebelum disetujui admin.

## Mengaktifkan Login Google

Login Google hanya tampil jika `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` sudah diisi.

Untuk lokal:

```env
GOOGLE_CLIENT_ID=isi_client_id_dari_google
GOOGLE_CLIENT_SECRET=isi_client_secret_dari_google
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

Untuk server produksi:

```env
GOOGLE_CLIENT_ID=isi_client_id_dari_google
GOOGLE_CLIENT_SECRET=isi_client_secret_dari_google
GOOGLE_REDIRECT_URI=https://domain-anda/auth/google/callback
```

Setelah mengubah `.env`, jalankan:

```bash
php artisan optimize:clear
```

## Menjalankan Test

Jalankan:

```bash
php artisan test
```

Test mencakup:

- Halaman publik.
- Registrasi warga.
- Login admin.
- Proteksi halaman admin.
- Pengajuan UMKM.
- Pengajuan Pasar.
- Persetujuan postingan Pasar oleh admin.
- Login Google saat belum dikonfigurasi.

## Build Frontend

Untuk development:

```bash
npm run dev
```

Untuk produksi:

```bash
npm run build
```

## Panduan Launching

Panduan lengkap untuk launching di Rumahweb atau Hostinger tersedia di:

[PANDUAN_LAUNCHING_RUMAHWEB_HOSTINGER.md](PANDUAN_LAUNCHING_RUMAHWEB_HOSTINGER.md)

Ringkasan penting sebelum launching:

- Gunakan hosting yang mendukung Laravel 12, PHP 8.2+, MySQL, phpMyAdmin, Composer, SSH/Terminal, dan SSL.
- Arahkan domain ke folder `public`.
- Jangan arahkan domain ke root Laravel.
- Gunakan `.env` produksi.
- Jalankan `php artisan migrate --force`.
- Jalankan `php artisan storage:link`.
- Jalankan `php artisan optimize`.

Contoh `.env` produksi:

```env
APP_NAME="Desa Sialanguan"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://sialanguan.desa.id

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=username_database
DB_PASSWORD=password_database

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
FILESYSTEM_DISK=public
```

## Panduan Upload ke GitHub

Jangan upload file `.env`, folder `vendor`, folder `node_modules`, atau file cache. File tersebut sudah seharusnya diabaikan oleh `.gitignore`.

Langkah awal jika repository belum dibuat:

```bash
git init
git add .
git commit -m "Initial commit website desa sialanguan"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
git push -u origin main
```

Jika repository sudah ada:

```bash
git add .
git commit -m "Update panduan dan website desa sialanguan"
git push
```

Ganti `USERNAME` dan `NAMA-REPO` sesuai akun GitHub Anda.

## Checklist Sebelum Repo Dibagikan

Pastikan:

- File `.env` tidak ikut masuk GitHub.
- Password asli tidak ditulis di README.
- Data dummy sudah diganti jika repo akan dipakai untuk produksi.
- Tidak ada file rahasia seperti credential Google di repository.
- `APP_DEBUG=false` digunakan di server produksi.
- Password admin awal diganti setelah website online.

## Lisensi

Proyek ini dibuat untuk kebutuhan Website Resmi Desa Sialanguan. Sesuaikan lisensi dan kepemilikan kode dengan kebijakan desa atau pihak pengembang.

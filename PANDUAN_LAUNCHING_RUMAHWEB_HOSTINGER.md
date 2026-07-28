# Panduan Launching Website Resmi Desa Sialanguan

Panduan ini dibuat untuk proyek Website Resmi Desa Sialanguan yang menggunakan Laravel 12, Blade, MySQL, Vite, dan phpMyAdmin.

Rekomendasi utama: gunakan shared hosting/cPanel yang mendukung Laravel, PHP 8.2 atau lebih baru, MySQL, phpMyAdmin, Composer, SSH/Terminal, SSL, dan pengaturan document root ke folder `public`.

## 1. Pilihan Hosting yang Disarankan

### Opsi Paling Mudah: Rumahweb cPanel

Pilih ini jika ingin proses yang dekat dengan phpMyAdmin dan cPanel.

Pastikan paket hosting mendukung:

- PHP 8.2 atau lebih baru.
- MySQL/MariaDB.
- phpMyAdmin.
- Composer.
- SSH atau Terminal.
- SSL gratis.
- Pengaturan domain agar mengarah ke folder `public`.

### Opsi Hostinger

Hostinger juga bisa digunakan, tetapi perhatikan jenis hostingnya.

Untuk pemula:

- Pilih paket yang memiliki PHP 8.2+, MySQL, File Manager, SSH, Composer, SSL, dan Git deployment jika tersedia.

Untuk hasil paling stabil:

- Gunakan Hostinger VPS dengan template Laravel atau setup manual.
- VPS lebih kuat, tetapi membutuhkan pengelolaan server yang lebih teknis.

## 2. Domain yang Disarankan

Untuk website resmi desa, domain terbaik adalah:

```text
sialanguan.desa.id
```

Domain `desa.id` lebih resmi dan lebih dipercaya masyarakat dibanding domain umum seperti `.com`.

Jika domain resmi belum siap, sementara bisa memakai domain biasa dulu, misalnya:

```text
desasialanguan.id
sialanguan.com
```

Namun untuk penggunaan resmi pemerintah desa, tetap arahkan rencana akhir ke `.desa.id`.

## 3. Persiapan di Komputer Lokal

Buka terminal di folder proyek:

```powershell
cd "C:\Users\A S U S\Documents\Codex\2026-07-09\prompt-pengembangan-website-resmi-desa-sialanguan\outputs\desa-sialanguan"
```

Jalankan:

```bash
composer install
npm install
npm run build
php artisan test
```

Pastikan semua test berhasil sebelum upload.

## 4. Persiapan Keamanan Sebelum Upload

Pastikan nanti di server nilai `.env` produksi memakai:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://sialanguan.desa.id
```

Jangan gunakan:

```env
APP_DEBUG=true
```

di website publik.

## 5. Cara Upload ke Rumahweb cPanel

### Langkah 1: Masuk ke cPanel

Masuk ke akun Rumahweb, lalu buka cPanel.

### Langkah 2: Buat Database

Di cPanel:

1. Buka menu MySQL Databases.
2. Buat database baru, misalnya `desa_sialanguan`.
3. Buat user database.
4. Beri password kuat.
5. Hubungkan user ke database.
6. Berikan semua hak akses.

Catat data berikut:

```text
DB_DATABASE=nama_database
DB_USERNAME=nama_user_database
DB_PASSWORD=password_database
DB_HOST=localhost
```

### Langkah 3: Upload File Laravel

Struktur paling aman:

```text
/home/username/desa-sialanguan
/home/username/desa-sialanguan/public
```

Domain harus diarahkan ke folder:

```text
/home/username/desa-sialanguan/public
```

Jika hosting tidak bisa mengubah document root, ikuti pola cPanel:

- Isi folder `public` Laravel ditempatkan sebagai `public_html`.
- File Laravel lainnya ditempatkan satu tingkat di atas `public_html`, misalnya folder `laravel`.
- Sesuaikan `index.php` agar mengarah ke folder Laravel yang benar.

Namun jika support hosting dapat membantu, minta mereka mengatur document root langsung ke folder `public`. Ini lebih rapi dan aman.

### Langkah 4: Buat File `.env` di Server

Isi contoh:

```env
APP_NAME="Desa Sialanguan"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://sialanguan.desa.id

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=nama_database_dari_cpanel
DB_USERNAME=username_database_dari_cpanel
DB_PASSWORD=password_database_dari_cpanel

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
FILESYSTEM_DISK=public

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=https://sialanguan.desa.id/auth/google/callback
```

### Langkah 5: Jalankan Perintah Laravel di Terminal cPanel

Masuk ke folder proyek:

```bash
cd ~/desa-sialanguan
```

Jalankan:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

Jika ingin memasukkan data contoh:

```bash
php artisan db:seed --force
```

Untuk website resmi, sebaiknya data contoh diganti data asli dari admin.

### Langkah 6: Aktifkan SSL

Di cPanel, buka menu SSL/TLS atau AutoSSL, lalu aktifkan SSL untuk domain.

Website harus bisa dibuka dengan:

```text
https://sialanguan.desa.id
```

## 6. Cara Upload ke Hostinger hPanel

### Langkah 1: Pastikan Fitur Hosting

Sebelum membeli atau sebelum upload, pastikan paket Hostinger memiliki:

- PHP 8.2 atau lebih baru.
- MySQL.
- phpMyAdmin.
- SSH.
- Composer.
- SSL.
- File Manager.
- Git deployment jika ingin upload lewat GitHub.

Catatan penting: pada Hostinger, versi PHP untuk website dan versi PHP untuk Composer lewat SSH bisa berbeda. Jika Composer error karena versi PHP, ubah versi PHP default hosting atau jalankan Composer dengan binary PHP yang sesuai.

### Langkah 2: Tambahkan Domain

Di hPanel:

1. Buka Websites.
2. Tambahkan domain.
3. Arahkan domain ke hosting.
4. Aktifkan SSL.

### Langkah 3: Buat Database

Di hPanel:

1. Buka Databases.
2. Buat database MySQL.
3. Catat nama database, username, password, dan host.

### Langkah 4: Upload File

Ada dua cara:

#### Cara A: File Manager / FTP

Upload proyek Laravel ke folder satu tingkat di atas `public_html` jika memungkinkan.

Struktur yang diinginkan:

```text
laravel/
public_html/
```

Lalu arahkan `public_html` agar menjalankan file dari folder `public` Laravel.

Jika mengikuti pola Hostinger yang memakai rewrite ke folder `public`, buat `.htaccess` di `public_html`:

```apache
<IfModule mod_rewrite.c>
  RewriteEngine On
  RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

Namun pilihan paling aman tetap: document root langsung menuju folder `public` jika panel menyediakan pengaturan tersebut.

#### Cara B: Git Deployment

Jika proyek sudah di GitHub:

1. Buka hPanel.
2. Masuk ke Websites.
3. Pilih website.
4. Buka Advanced > Git.
5. Hubungkan GitHub.
6. Pilih repository.
7. Deploy.

Setelah deploy, tetap perlu mengatur `.env`, database, migration, storage link, dan cache.

### Langkah 5: Jalankan Perintah Laravel

Lewat SSH:

```bash
cd folder-proyek-laravel
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

Jika Composer gagal karena PHP CLI tidak cocok:

```bash
php -v
composer -V
```

Jika PHP masih versi lama, minta bantuan support Hostinger atau jalankan Composer dengan versi PHP yang sesuai.

## 7. Mengatur Google Login

Jika ingin login Google aktif:

1. Buka Google Cloud Console.
2. Buat OAuth Client ID untuk Web Application.
3. Tambahkan Authorized Redirect URI:

```text
https://sialanguan.desa.id/auth/google/callback
```

4. Salin Client ID dan Client Secret.
5. Isi di `.env` server:

```env
GOOGLE_CLIENT_ID=client_id_dari_google
GOOGLE_CLIENT_SECRET=client_secret_dari_google
GOOGLE_REDIRECT_URI=https://sialanguan.desa.id/auth/google/callback
```

6. Jalankan:

```bash
php artisan optimize:clear
php artisan optimize
```

Jika belum ingin memakai Google Login, biarkan kosong. Tombol Google tidak akan tampil.

## 8. Checklist Setelah Website Online

Uji halaman berikut:

- Beranda.
- Kontak.
- Galeri.
- Pasar.
- Masuk.
- Daftar.
- Pengaturan admin.
- Pengaturan pasar.
- Pengaturan UMKM.
- Pengaturan wisata.
- Pengaturan galeri.
- Pengaturan akun.

Uji fungsi penting:

- Login admin.
- Daftar akun warga.
- Warga mengirim UMKM.
- Warga mengirim jualan pasar.
- Admin menyetujui data.
- Admin menghapus data.
- Upload foto.
- Tombol WhatsApp.
- Tombol telepon.
- Peta Google Maps.
- Website dibuka dari HP.

## 9. Checklist Keamanan Sebelum Diumumkan

Pastikan:

- `APP_ENV=production`.
- `APP_DEBUG=false`.
- Password admin contoh sudah diganti.
- Tidak ada akun dummy yang diumumkan.
- Konten contoh diganti konten resmi.
- SSL aktif.
- Folder root Laravel tidak bisa dibuka dari browser.
- File `.env` tidak bisa dibuka dari browser.
- Backup database dibuat.
- Admin desa tahu cara masuk dan mengelola data.

## 10. Perawatan Setelah Launching

Lakukan rutin:

- Backup database minimal seminggu sekali.
- Backup folder `storage/app/public`.
- Ganti password admin secara berkala.
- Hapus data pasar yang sudah tidak relevan bila diperlukan.
- Cek komentar/pengajuan warga yang menunggu persetujuan.
- Update Laravel jika ada bantuan teknis.

## Kesimpulan

Untuk kebutuhan Desa Sialanguan, pilihan paling praktis adalah Rumahweb cPanel atau Hostinger hosting yang mendukung Laravel secara lengkap.

Jika ingin paling mudah dikelola, pilih Rumahweb cPanel.

Jika ingin deploy lewat GitHub dan panel modern, Hostinger bisa dipilih.

Jika ingin performa dan kontrol terbaik, gunakan Hostinger VPS, tetapi butuh pengelolaan teknis lebih serius.

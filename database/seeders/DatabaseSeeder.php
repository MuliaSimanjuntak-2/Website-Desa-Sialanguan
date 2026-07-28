<?php

namespace Database\Seeders;

use App\Models\ContactEntry;
use App\Models\GalleryItem;
use App\Models\MarketPost;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\VideoItem;
use App\Models\VillageHistory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@sialanguan.desa'],
            [
                'name' => 'Admin Desa Sialanguan',
                'phone' => '081234567890',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        VillageHistory::query()->updateOrCreate(['id' => 1], [
            'title' => 'Sejarah Singkat Desa Sialanguan',
            'body' => "Desa Sialanguan tumbuh dari kehidupan masyarakat yang dekat dengan lahan pertanian, adat, dan semangat saling membantu. Warga desa menjaga kebiasaan gotong royong dalam pekerjaan sehari-hari, kegiatan adat, dan pelayanan masyarakat.\n\nDalam perkembangannya, Desa Sialanguan terus berusaha memperkuat pelayanan desa agar informasi resmi mudah diterima oleh seluruh warga. Website ini disiapkan sebagai tempat pengumuman, kontak usaha, galeri budaya, dan pasar sederhana untuk membantu warga.\n\nIsi sejarah ini masih berupa contoh awal. Admin desa dapat menggantinya dengan sejarah resmi, foto desa, dan keterangan lain melalui halaman pengaturan.",
            'image_path' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1400&q=80',
        ]);

        $contacts = [
            ['umkm', 'Kopi Bukit Sialanguan', 'Kopi bubuk rumahan dari hasil kebun warga. Cocok untuk oleh-oleh dan konsumsi harian.', '081234560001', 'Dusun I, Desa Sialanguan', '08.00 - 17.00', 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=900&q=80'],
            ['umkm', 'Anyaman Ibu Sari', 'Kerajinan anyaman untuk kebutuhan rumah tangga dan cendera mata sederhana.', '081234560002', 'Dusun II, dekat balai desa', '09.00 - 16.00', 'https://images.unsplash.com/photo-1517705008128-361805f42e86?auto=format&fit=crop&w=900&q=80'],
            ['wisata', 'Pemandian Aek Sialanguan', 'Tempat bersantai keluarga dengan suasana alam yang sejuk.', '081234560003', 'Jalan menuju kebun warga', '08.00 - 18.00', 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80'],
            ['wisata', 'Bukit Pandang Desa', 'Titik pandang sederhana untuk melihat hamparan kebun dan rumah warga.', '081234560004', 'Arah perbukitan desa', '06.00 - 18.00', 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=900&q=80'],
            ['usaha_lokal', 'Bengkel Pak Jaya', 'Servis sepeda motor ringan dan tambal ban untuk warga sekitar.', '081234560005', 'Simpang jalan utama desa', '08.00 - 20.00', 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=900&q=80'],
            ['usaha_lokal', 'Toko Sembako Berkah', 'Menjual kebutuhan harian, beras, minyak, telur, dan perlengkapan rumah tangga.', '081234560006', 'Dekat kantor desa', '07.00 - 21.00', 'https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=900&q=80'],
        ];

        foreach ($contacts as [$category, $name, $description, $phone, $address, $hours, $image]) {
            ContactEntry::query()->updateOrCreate(['name' => $name], [
                'category' => $category,
                'description' => $description,
                'phone' => $phone,
                'whatsapp' => $phone,
                'address' => $address,
                'hours' => $hours,
                'image_path' => $image,
            ]);
        }

        $gallery = [
            ['Sejarah', 'Balai Pertemuan Desa', 'Tempat warga berkumpul untuk musyawarah.', 'Balai pertemuan menjadi ruang penting untuk menyampaikan kabar desa dan mengambil keputusan bersama.', 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&w=900&q=80'],
            ['Adat Istiadat', 'Gotong Royong Warga', 'Kebiasaan saling membantu masih dijaga.', 'Kegiatan gotong royong dilakukan saat membersihkan lingkungan, menyiapkan acara, dan membantu warga yang membutuhkan.', 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=900&q=80'],
            ['Upacara Desa', 'Musyawarah Tahunan', 'Forum warga untuk menyampaikan rencana desa.', 'Musyawarah tahunan menjadi ruang terbuka bagi warga untuk memberi masukan dan mengetahui program desa.', 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=900&q=80'],
            ['Tempat Bersejarah', 'Jalan Lama Desa', 'Jalur lama yang menghubungkan dusun.', 'Jalan lama ini menjadi bagian dari cerita perpindahan warga dan aktivitas ekonomi desa dari waktu ke waktu.', 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=900&q=80'],
            ['Budaya', 'Hasil Tani Warga', 'Pertanian menjadi bagian penting kehidupan desa.', 'Hasil tani warga dipasarkan secara lokal dan menjadi salah satu penggerak ekonomi keluarga.', 'https://images.unsplash.com/photo-1523741543316-beb7fc7023d8?auto=format&fit=crop&w=900&q=80'],
            ['Budaya', 'Dapur Keluarga', 'Makanan rumahan untuk acara warga.', 'Masakan rumahan sering menjadi bagian dari acara keluarga, adat, dan pertemuan desa.', 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?auto=format&fit=crop&w=900&q=80'],
        ];

        foreach ($gallery as [$category, $title, $short, $description, $image]) {
            GalleryItem::query()->updateOrCreate(['title' => $title], [
                'category' => $category,
                'short_description' => $short,
                'description' => $description,
                'image_path' => $image,
            ]);
        }

        $posts = [
            ['Beras Panen Baru', 'Ibu Lina', 'Beras lokal dari panen minggu ini. Bisa pesan per 5 kg atau 10 kg.', 'Rp 75.000 / 5 kg', '081234560101', 'approved', now()->addDays(7), 'https://images.unsplash.com/photo-1536304993881-ff6e9eefa2a6?auto=format&fit=crop&w=900&q=80'],
            ['Kue Basah Pesanan', 'Ibu Rina', 'Menerima pesanan kue basah untuk acara keluarga dan rapat kecil.', 'Mulai Rp 2.000 / buah', '081234560102', 'approved', now()->addDays(6), 'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=900&q=80'],
            ['Bibit Cabai', 'Pak Anton', 'Bibit cabai siap tanam, cocok untuk pekarangan rumah.', 'Rp 1.500 / batang', '081234560103', 'pending', now()->addDays(7), 'https://images.unsplash.com/photo-1583119022894-919a68a3d0e3?auto=format&fit=crop&w=900&q=80'],
        ];

        foreach ($posts as [$product, $seller, $description, $price, $phone, $status, $expiresAt, $image]) {
            MarketPost::query()->updateOrCreate([
                'product_name' => $product,
                'seller_name' => $seller,
            ], [
                'description' => $description,
                'price' => $price,
                'phone' => $phone,
                'whatsapp' => $phone,
                'status' => $status,
                'expires_at' => $expiresAt,
                'approved_at' => $status === 'approved' ? now() : null,
                'rejected_at' => null,
                'image_path' => $image,
            ]);
        }

        $videos = [
            [
                'Cara Mengirim Jualan di Pasar Online',
                'Panduan singkat agar warga bisa mengirim informasi jualan dari halaman Pasar.',
                'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80',
            ],
        ];

        foreach ($videos as [$title, $description, $videoUrl, $thumbnailUrl]) {
            VideoItem::query()->updateOrCreate(['title' => $title], [
                'description' => $description,
                'video_url' => $videoUrl,
                'thumbnail_url' => $thumbnailUrl,
                'is_active' => true,
            ]);
        }

        $settings = [
            'market_duration_days' => '7',
            'office_address' => 'Kantor Desa Sialanguan, Kecamatan contoh, Kabupaten contoh',
            'office_hours' => 'Senin - Jumat, 08.00 - 15.00',
            'admin_name' => 'Admin Website Desa',
            'admin_phone' => '081234567890',
            'admin_email' => 'admin@sialanguan.desa',
            'facebook_url' => '',
            'instagram_url' => '',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::setValue($key, $value);
        }
    }
}

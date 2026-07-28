<?php

namespace Tests\Feature;

use App\Models\ContactEntry;
use App\Models\MarketPost;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VillageWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_available(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('Desa Sialanguan');
        $this->get('/kontak')->assertOk()->assertSee('Kontak UMKM');
        $this->get('/galeri')->assertOk()->assertSee('Budaya');
        $this->get('/pasar')->assertOk()->assertSee('Pasar Warga Desa');
    }

    public function test_guest_must_sign_in_before_market_submission(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/pasar', [
            'product_name' => 'Jagung Manis',
            'seller_name' => 'Pak Budi',
            'description' => 'Jagung manis baru panen untuk kebutuhan keluarga.',
            'price' => 'Rp 10.000 / ikat',
            'phone' => '081200000001',
            'whatsapp' => '081200000001',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseMissing('market_posts', [
            'product_name' => 'Jagung Manis',
        ]);
    }

    public function test_signed_in_user_can_submit_market_post_for_admin_approval(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::factory()->create([
            'name' => 'Warga Pasar',
            'role' => 'user',
            'phone' => '081200000001',
        ]);

        $this->actingAs($user)->post('/pasar', [
            'product_name' => 'Jagung Manis',
            'seller_name' => 'Warga Pasar',
            'description' => 'Jagung manis baru panen untuk kebutuhan keluarga.',
            'price' => 'Rp 10.000 / ikat',
            'phone' => '081200000001',
            'whatsapp' => '081200000001',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('market_posts', [
            'product_name' => 'Jagung Manis',
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $this->get('/pasar')->assertDontSee('Jagung Manis');
    }

    public function test_signed_in_user_can_submit_umkm_for_admin_approval(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::factory()->create([
            'name' => 'Pemilik UMKM',
            'role' => 'user',
            'phone' => '081233330000',
        ]);

        $this->actingAs($user)->post('/kontak/umkm', [
            'name' => 'Keripik Singkong Baru',
            'description' => 'Keripik singkong rumahan untuk pesanan acara warga.',
            'phone' => '081233330000',
            'whatsapp' => '081233330000',
            'address' => 'Dusun III',
            'hours' => '08.00 - 16.00',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('contact_entries', [
            'name' => 'Keripik Singkong Baru',
            'category' => 'umkm',
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $this->get('/kontak')->assertDontSee('Keripik Singkong Baru');

        $admin = User::query()->where('email', 'admin@sialanguan.desa')->firstOrFail();
        $contact = ContactEntry::query()->where('name', 'Keripik Singkong Baru')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.contacts.approve', $contact))
            ->assertSessionHas('success');

        $this->get('/kontak')->assertSee('Keripik Singkong Baru');
    }

    public function test_user_can_register_with_email_and_password(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/daftar', [
            'name' => 'Warga Baru',
            'email' => 'warga@example.com',
            'phone' => '081211112222',
            'password' => 'passwordbaru',
            'password_confirmation' => 'passwordbaru',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'warga@example.com',
            'role' => 'user',
        ]);
    }

    public function test_admin_sign_in_goes_to_settings_page(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/masuk', [
            'email' => 'admin@sialanguan.desa',
            'password' => 'password123',
        ])->assertRedirect(route('admin.information'));

        $this->assertAuthenticated();
    }

    public function test_admin_settings_are_split_into_separate_pages(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@sialanguan.desa')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/pasar')
            ->assertOk()
            ->assertSee('Pengaturan Pasar')
            ->assertSee('Tambah Postingan Pasar')
            ->assertDontSee('Kelola Akun Pengguna');

        $this->actingAs($admin)
            ->get('/admin/umkm')
            ->assertOk()
            ->assertSee('Pengaturan UMKM')
            ->assertDontSee('Kelola Pasar Online');
    }

    public function test_google_sign_in_shows_clear_message_when_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $this->get('/auth/google/redirect')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');
    }

    public function test_admin_can_approve_market_post(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@sialanguan.desa')->firstOrFail();
        $post = MarketPost::query()->create([
            'product_name' => 'Sayur Bayam',
            'seller_name' => 'Ibu Tika',
            'description' => 'Sayur bayam segar dari kebun.',
            'price' => 'Rp 5.000 / ikat',
            'phone' => '081200000002',
            'whatsapp' => '081200000002',
            'status' => 'pending',
            'expires_at' => now()->addDays(7),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.market.approve', $post))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('market_posts', [
            'id' => $post->id,
            'status' => 'approved',
        ]);

        $this->get('/pasar')->assertSee('Sayur Bayam');
    }
}

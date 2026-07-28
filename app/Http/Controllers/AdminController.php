<?php

namespace App\Http\Controllers;

use App\Models\ContactEntry;
use App\Models\GalleryItem;
use App\Models\MarketPost;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\VideoItem;
use App\Models\VillageHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): RedirectResponse
    {
        return redirect()->route('admin.information');
    }

    public function information(): View
    {
        return view('admin.information', [
            'history' => $this->history(),
        ]);
    }

    public function umkm(Request $request): View
    {
        return view('admin.umkm', [
            'contacts' => $this->contactsFor($request, 'umkm'),
            'category' => 'umkm',
            'categoryLabel' => ContactEntry::CATEGORIES['umkm'],
            'search' => $request->query('q', ''),
            'statusLabels' => ContactEntry::STATUS_LABELS,
            'statusFilter' => $this->validContactStatus($request->query('status', '')),
        ]);
    }

    public function tourism(Request $request): View
    {
        $search = $request->query('q', '');
        $galleryQuery = GalleryItem::query()->latest();

        if ($search !== '') {
            $galleryQuery->where(function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return view('admin.tourism', [
            'contacts' => $this->contactsFor($request, 'wisata'),
            'galleryItems' => $galleryQuery->get(),
            'category' => 'wisata',
            'categoryLabel' => ContactEntry::CATEGORIES['wisata'],
            'search' => $search,
            'statusLabels' => ContactEntry::STATUS_LABELS,
            'statusFilter' => $this->validContactStatus($request->query('status', '')),
        ]);
    }

    public function catalog(Request $request): View
    {
        return view('admin.catalog', [
            'contacts' => $this->contactsFor($request, 'usaha_lokal'),
            'category' => 'usaha_lokal',
            'categoryLabel' => 'Katalog Produk dan Kerajinan',
            'search' => $request->query('q', ''),
            'statusLabels' => ContactEntry::STATUS_LABELS,
            'statusFilter' => $this->validContactStatus($request->query('status', '')),
        ]);
    }

    public function market(Request $request): View
    {
        $search = $request->query('q', '');
        $status = $request->query('status', '');
        $statusLabels = $this->marketStatusLabels();
        $query = MarketPost::query()->with('user')->latest();

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('product_name', 'like', "%{$search}%")
                    ->orWhere('seller_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('price', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%");
            });
        }

        if (array_key_exists($status, $statusLabels)) {
            $query->where('status', $status);
        }

        return view('admin.market', [
            'marketPosts' => $query->get(),
            'statusLabels' => $statusLabels,
            'search' => $search,
            'statusFilter' => array_key_exists($status, $statusLabels) ? $status : '',
            'defaultExpiresAt' => now()->addDays((int) SiteSetting::valueFor('market_duration_days', '7'))->format('Y-m-d\TH:i'),
        ]);
    }

    public function videos(Request $request): View
    {
        $search = $request->query('q', '');
        $query = VideoItem::query()->latest();

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('video_url', 'like', "%{$search}%");
            });
        }

        return view('admin.videos', [
            'videos' => $query->get(),
            'search' => $search,
        ]);
    }

    public function website(): View
    {
        return view('admin.website', [
            'settings' => $this->settings(),
        ]);
    }

    public function users(Request $request): View
    {
        $search = $request->query('q', '');
        $query = User::query()->orderByDesc('role')->orderBy('name');

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%");
            });
        }

        return view('admin.users', [
            'users' => $query->get(),
            'search' => $search,
        ]);
    }

    public function updateHistory(Request $request, VillageHistory $history): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $history->update([
            ...collect($validated)->except(['image_url', 'image_file'])->all(),
            'image_path' => $this->imagePath($request, 'history', $history->image_path),
        ]);

        return back()->with('success', 'Informasi desa berhasil diperbarui.');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        ContactEntry::query()->create($this->contactData($request));

        return back()->with('success', 'Data kontak berhasil ditambahkan.');
    }

    public function updateContact(Request $request, ContactEntry $contact): RedirectResponse
    {
        $contact->update($this->contactData($request, $contact));

        return back()->with('success', 'Data kontak berhasil diperbarui.');
    }

    public function destroyContact(ContactEntry $contact): RedirectResponse
    {
        $contact->delete();

        return back()->with('success', 'Data kontak berhasil dihapus.');
    }

    public function approveContact(ContactEntry $contact): RedirectResponse
    {
        $contact->update([
            'status' => 'approved',
            'approved_at' => now(),
            'rejected_at' => null,
        ]);

        return back()->with('success', 'Data UMKM atau kontak sudah disetujui dan tampil di halaman publik.');
    }

    public function rejectContact(ContactEntry $contact): RedirectResponse
    {
        $contact->update([
            'status' => 'rejected',
            'approved_at' => null,
            'rejected_at' => now(),
        ]);

        return back()->with('success', 'Data UMKM atau kontak sudah ditolak.');
    }

    public function storeGallery(Request $request): RedirectResponse
    {
        GalleryItem::query()->create($this->galleryData($request));

        return back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function updateGallery(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $gallery->update($this->galleryData($request, $gallery));

        return back()->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroyGallery(GalleryItem $gallery): RedirectResponse
    {
        $gallery->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    public function storeMarket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:120'],
            'seller_name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:700'],
            'price' => ['nullable', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'status' => ['required', Rule::in(array_keys($this->marketStatusLabels()))],
            'expires_at' => ['required', 'date'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:2048'],
        ]);

        MarketPost::query()->create([
            ...collect($validated)->except(['image_url', 'image_file'])->all(),
            'user_id' => Auth::id(),
            'image_path' => $this->imagePath($request, 'market'),
            'approved_at' => $validated['status'] === 'approved' ? now() : null,
            'rejected_at' => $validated['status'] === 'rejected' ? now() : null,
        ]);

        return back()->with('success', 'Postingan pasar berhasil ditambahkan.');
    }

    public function updateMarket(Request $request, MarketPost $post): RedirectResponse
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:120'],
            'seller_name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:700'],
            'price' => ['nullable', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'status' => ['required', Rule::in(array_keys($this->marketStatusLabels()))],
            'expires_at' => ['required', 'date'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $post->update([
            ...collect($validated)->except(['image_url', 'image_file'])->all(),
            'image_path' => $this->imagePath($request, 'market', $post->image_path),
            'approved_at' => $validated['status'] === 'approved' ? ($post->approved_at ?? now()) : null,
            'rejected_at' => $validated['status'] === 'rejected' ? ($post->rejected_at ?? now()) : null,
        ]);

        return back()->with('success', 'Postingan pasar berhasil diperbarui.');
    }

    public function approveMarket(MarketPost $post): RedirectResponse
    {
        $duration = max(1, (int) SiteSetting::valueFor('market_duration_days', '7'));

        $post->update([
            'status' => 'approved',
            'expires_at' => now()->addDays($duration),
            'approved_at' => now(),
            'rejected_at' => null,
        ]);

        return back()->with('success', 'Postingan pasar sudah disetujui dan tampil di halaman Pasar.');
    }

    public function rejectMarket(MarketPost $post): RedirectResponse
    {
        $post->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'approved_at' => null,
        ]);

        return back()->with('success', 'Postingan pasar sudah ditolak.');
    }

    public function destroyMarket(MarketPost $post): RedirectResponse
    {
        $post->delete();

        return back()->with('success', 'Postingan pasar berhasil dihapus.');
    }

    public function storeVideo(Request $request): RedirectResponse
    {
        VideoItem::query()->create($this->videoData($request));

        return back()->with('success', 'Video berhasil ditambahkan.');
    }

    public function updateVideo(Request $request, VideoItem $video): RedirectResponse
    {
        $video->update($this->videoData($request));

        return back()->with('success', 'Video berhasil diperbarui.');
    }

    public function destroyVideo(VideoItem $video): RedirectResponse
    {
        $video->delete();

        return back()->with('success', 'Video berhasil dihapus.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'market_duration_days' => ['required', 'integer', 'min:1', 'max:30'],
            'office_address' => ['required', 'string', 'max:255'],
            'office_hours' => ['nullable', 'string', 'max:120'],
            'admin_name' => ['required', 'string', 'max:120'],
            'admin_phone' => ['required', 'string', 'max:40'],
            'admin_email' => ['nullable', 'email', 'max:120'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::query()->create([
            ...collect($validated)->except('password')->all(),
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Akun baru berhasil dibuat.');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Akun yang sedang dipakai harus tetap admin.']);
        }

        $data = collect($validated)->except('password')->all();

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return back()->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroyUser(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'Akun yang sedang dipakai tidak bisa dihapus.']);
        }

        if ($user->role === 'admin' && User::query()->where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['user' => 'Minimal harus ada satu akun admin.']);
        }

        $user->delete();

        return back()->with('success', 'Akun berhasil dihapus.');
    }

    private function history(): VillageHistory
    {
        return VillageHistory::query()->firstOrCreate(['id' => 1], [
            'title' => 'Sejarah Singkat Desa Sialanguan',
            'body' => 'Isi sejarah desa dapat ditulis admin di sini.',
        ]);
    }

    private function settings(): array
    {
        return [
            'market_duration_days' => SiteSetting::valueFor('market_duration_days', '7'),
            'office_address' => SiteSetting::valueFor('office_address', 'Kantor Desa Sialanguan'),
            'office_hours' => SiteSetting::valueFor('office_hours', 'Senin - Jumat, 08.00 - 15.00'),
            'admin_name' => SiteSetting::valueFor('admin_name', 'Admin Website Desa'),
            'admin_phone' => SiteSetting::valueFor('admin_phone', '081234567890'),
            'admin_email' => SiteSetting::valueFor('admin_email', 'admin@sialanguan.desa'),
            'facebook_url' => SiteSetting::valueFor('facebook_url', ''),
            'instagram_url' => SiteSetting::valueFor('instagram_url', ''),
        ];
    }

    private function contactsFor(Request $request, string $category)
    {
        $search = $request->query('q', '');
        $status = $this->validContactStatus($request->query('status', ''));
        $query = ContactEntry::query()
            ->with('user')
            ->where('category', $category)
            ->orderBy('name');

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('hours', 'like', "%{$search}%");
            });
        }

        return $query->get();
    }

    private function contactData(Request $request, ?ContactEntry $contact = null): array
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_keys(ContactEntry::CATEGORIES))],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:700'],
            'phone' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'hours' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(array_keys(ContactEntry::STATUS_LABELS))],
            'image_url' => ['nullable', 'url', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $status = $validated['status'] ?? $contact?->status ?? 'approved';

        return [
            ...collect($validated)->except(['image_url', 'image_file'])->all(),
            'status' => $status,
            'approved_at' => $status === 'approved' ? ($contact?->approved_at ?? now()) : null,
            'rejected_at' => $status === 'rejected' ? ($contact?->rejected_at ?? now()) : null,
            'image_path' => $this->imagePath($request, 'contacts', $contact?->image_path),
        ];
    }

    private function galleryData(Request $request, ?GalleryItem $gallery = null): array
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:140'],
            'short_description' => ['nullable', 'string', 'max:220'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:2048'],
        ]);

        return [
            ...collect($validated)->except(['image_url', 'image_file'])->all(),
            'image_path' => $this->imagePath($request, 'gallery', $gallery?->image_path),
        ];
    }

    private function videoData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:700'],
            'video_url' => ['required', 'url', 'max:500'],
            'thumbnail_url' => ['nullable', 'url', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => false];
    }

    private function marketStatusLabels(): array
    {
        return [
            'pending' => 'Menunggu persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
        ];
    }

    private function validContactStatus(string $status): string
    {
        return array_key_exists($status, ContactEntry::STATUS_LABELS) ? $status : '';
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ContactEntry;
use App\Models\GalleryItem;
use App\Models\MarketPost;
use App\Models\SiteSetting;
use App\Models\VillageHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'history' => VillageHistory::query()->first(),
            'contactPreviews' => ContactEntry::query()->visible()->latest()->take(3)->get(),
            'galleryPreviews' => GalleryItem::query()->latest()->take(3)->get(),
            'carouselItems' => GalleryItem::query()->latest()->take(6)->get(),
            'marketPreviews' => MarketPost::query()->visible()->latest()->take(3)->get(),
        ]);
    }

    public function contacts(): View
    {
        return view('public.contacts', [
            'categories' => ContactEntry::CATEGORIES,
            'contactsByCategory' => ContactEntry::query()
                ->visible()
                ->orderBy('category')
                ->orderBy('name')
                ->get()
                ->groupBy('category'),
        ]);
    }

    public function gallery(Request $request): View
    {
        $activeCategory = $request->query('kategori');
        $query = GalleryItem::query()->latest();

        if ($activeCategory) {
            $query->where('category', $activeCategory);
        }

        return view('public.gallery', [
            'items' => $query->get(),
            'categories' => GalleryItem::query()->select('category')->distinct()->orderBy('category')->pluck('category'),
            'activeCategory' => $activeCategory,
        ]);
    }

    public function market(): View
    {
        return view('public.market', [
            'posts' => MarketPost::query()->visible()->latest()->paginate(9),
            'durationDays' => (int) SiteSetting::valueFor('market_duration_days', '7'),
        ]);
    }

    public function storeUmkm(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:700'],
            'phone' => ['required', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'hours' => ['nullable', 'string', 'max:120'],
            'image_file' => ['nullable', 'image', 'max:2048'],
        ], [
            'name.required' => 'Nama UMKM wajib diisi.',
            'description.required' => 'Keterangan UMKM wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'image_file.image' => 'Foto harus berupa gambar.',
            'image_file.max' => 'Ukuran foto paling besar 2 MB.',
        ]);

        ContactEntry::query()->create([
            ...collect($validated)->except('image_file')->all(),
            'user_id' => $request->user()->id,
            'category' => 'umkm',
            'image_path' => $this->imagePath($request, 'contacts'),
            'status' => 'pending',
            'approved_at' => null,
            'rejected_at' => null,
        ]);

        return back()->with('success', 'Data UMKM sudah dikirim dan menunggu persetujuan admin desa.');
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
            'image_file' => ['nullable', 'image', 'max:2048'],
        ], [
            'product_name.required' => 'Nama barang atau jasa wajib diisi.',
            'seller_name.required' => 'Nama penjual wajib diisi.',
            'description.required' => 'Keterangan jualan wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'image_file.image' => 'Foto harus berupa gambar.',
            'image_file.max' => 'Ukuran foto paling besar 2 MB.',
        ]);

        $duration = max(1, (int) SiteSetting::valueFor('market_duration_days', '7'));

        MarketPost::query()->create([
            ...collect($validated)->except('image_file')->all(),
            'user_id' => $request->user()->id,
            'image_path' => $this->imagePath($request, 'market'),
            'status' => 'pending',
            'expires_at' => now()->addDays($duration),
        ]);

        return back()->with('success', 'Informasi jualan sudah dikirim dan menunggu persetujuan admin desa.');
    }
}

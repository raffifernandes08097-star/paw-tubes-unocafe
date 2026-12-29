<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MenuController extends Controller
{
    private function authorizeOwner(): void
    {
        if (auth()->check() && (auth()->user()->role ?? 'owner') !== 'owner') {
            abort(403, 'Akses ditolak. Hanya Pemilik (Owner) yang dapat mengelola data master menu.');
        }
    }

    public function index(Request $request): View
    {
        $hasCategoriesTable = Schema::hasTable('categories');
        $query = $hasCategoriesTable ? Menu::with('category') : Menu::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'available') {
                $query->where('is_available', true)->where('daily_quota', '>', 0);
            } elseif ($request->input('status') === 'unavailable') {
                $query->where(function ($q) {
                    $q->where('is_available', false)->orWhere('daily_quota', '<=', 0);
                });
            }
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'quota_asc' => $query->orderBy('daily_quota', 'asc'),
            'quota_desc' => $query->orderBy('daily_quota', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest(),
        };

        $menus = $query->paginate(10)->withQueryString();
        $categories = $hasCategoriesTable ? Category::orderBy('name')->get() : collect();

        $stats = [
            'total' => Menu::count(),
            'available' => Menu::where('is_available', true)->where('daily_quota', '>', 0)->count(),
            'unavailable' => Menu::where(function ($q) {
                $q->where('is_available', false)->orWhere('daily_quota', '<=', 0);
            })->count(),
        ];

        return view('menus.index', compact('menus', 'categories', 'stats'));
    }

    public function create(): View
    {
        $this->authorizeOwner();

        $categories = Schema::hasTable('categories')
            ? Category::orderBy('name')->get()
            : collect();

        return view('menus.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeOwner();

        $hasCategoriesTable = Schema::hasTable('categories');

        $validated = $request->validate([
            'category_id' => $hasCategoriesTable
                ? ['required', 'integer', 'exists:categories,id']
                : ['nullable', 'integer', 'min:1'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'daily_quota' => ['required', 'integer', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Kategori menu wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'name.required' => 'Nama menu wajib diisi.',
            'price.required' => 'Harga jual wajib diisi.',
            'price.numeric' => 'Harga jual harus berupa angka.',
            'price.min' => 'Harga jual tidak boleh kurang dari 0.',
            'daily_quota.required' => 'Kuota harian wajib diisi.',
            'daily_quota.integer' => 'Kuota harian harus berupa bilangan bulat.',
            'daily_quota.min' => 'Kuota harian tidak boleh kurang dari 0.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('menus', 'public')
            : null;

        $dailyQuota = (int) $validated['daily_quota'];
        $isAvailable = $request->boolean('is_available') && $dailyQuota > 0;

        Menu::create([
            'category_id' => $validated['category_id'] ?? null,
            'name' => $validated['name'],
            'price' => $validated['price'],
            'daily_quota' => $dailyQuota,
            'is_available' => $isAvailable,
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu baru "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        $this->authorizeOwner();

        $categories = Schema::hasTable('categories')
            ? Category::orderBy('name')->get()
            : collect();

        return view('menus.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $this->authorizeOwner();

        $hasCategoriesTable = Schema::hasTable('categories');

        $validated = $request->validate([
            'category_id' => $hasCategoriesTable
                ? ['required', 'integer', 'exists:categories,id']
                : ['nullable', 'integer', 'min:1'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'daily_quota' => ['required', 'integer', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Kategori menu wajib dipilih.',
            'name.required' => 'Nama menu wajib diisi.',
            'price.required' => 'Harga jual wajib diisi.',
            'daily_quota.required' => 'Kuota harian wajib diisi.',
        ]);

        $imagePath = $menu->image;
        if ($request->hasFile('image')) {
            if ($menu->image && Storage::disk('public')->exists($menu->image)) {
                Storage::disk('public')->delete($menu->image);
            }
            $imagePath = $request->file('image')->store('menus', 'public');
        }

        $dailyQuota = (int) $validated['daily_quota'];
        $isAvailable = $request->boolean('is_available') && $dailyQuota > 0;

        $menu->update([
            'category_id' => $validated['category_id'] ?? $menu->category_id,
            'name' => $validated['name'],
            'price' => $validated['price'],
            'daily_quota' => $dailyQuota,
            'is_available' => $isAvailable,
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Data menu "' . $menu->name . '" berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
    $this->authorizeOwner();

    if (\App\Models\TransactionDetail::where('menu_id', $menu->id)->exists()) {
        return redirect()
            ->route('menus.index')
            ->with('error', 'Menu "' . $menu->name . '" sudah punya riwayat transaksi. Nonaktifkan saja.');
    }

    $menuName = $menu->name;
    $imagePath = $menu->image;

    $menu->delete();

    if ($imagePath && Storage::disk('public')->exists($imagePath)) {
        Storage::disk('public')->delete($imagePath);
    }

    return redirect()
        ->route('menus.index')
        ->with('success', 'Menu "' . $menuName . '" berhasil dihapus.');
    }

public function toggleAvailability(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'daily_quota' => ['nullable', 'integer', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
        ], [
            'daily_quota.integer' => 'Kuota harian harus berupa bilangan bulat.',
            'daily_quota.min' => 'Kuota harian tidak boleh kurang dari 0.',
        ]);

        if ($request->filled('daily_quota')) {
            $newQuota = (int) $validated['daily_quota'];
            $isAvailable = $request->has('is_available')
                ? $request->boolean('is_available')
                : ($newQuota > 0);

            if ($newQuota === 0) {
                $isAvailable = false;
            }

            $menu->update([
                'daily_quota' => $newQuota,
                'is_available' => $isAvailable,
            ]);

            return back()->with(
                'success',
                'Kuota harian "' . $menu->name . '" diperbarui menjadi ' . $newQuota . ' porsi (' . ($isAvailable ? 'Tersedia' : 'Habis') . ').'
            );
        }

        $nextStatus = ! $menu->is_available;
        if ($nextStatus && $menu->daily_quota <= 0) {
            return back()->with('error', 'Tidak dapat mengaktifkan menu "' . $menu->name . '" karena kuota harian masih 0 porsi. Silakan isi kuota harian terlebih dahulu.');
        }

        $menu->update([
            'is_available' => $nextStatus,
        ]);

        return back()->with(
            'success',
            'Status menu "' . $menu->name . '" diubah menjadi ' . ($nextStatus ? 'Tersedia' : 'Habis') . '.'
        );
    }

private function canSeeQuota(): bool
{
    return auth()->check() && in_array(auth()->user()->role, ['owner', 'staff'], true);
}

public function apiIndex(): JsonResponse
{
    $data = Schema::hasTable('categories')
        ? Menu::with('category')->latest()->get()
        : Menu::latest()->get();

    if (! $this->canSeeQuota()) {
        $data->makeHidden('daily_quota');
    }

    return response()->json([
        'status' => 'success',
        'total' => $data->count(),
        'data' => $data,
    ], 200);
}

public function apiShow($id): JsonResponse
{
    $item = Schema::hasTable('categories')
        ? Menu::with('category')->find($id)
        : Menu::find($id);

    if (! $item) {
        return response()->json([
            'status' => 'error',
            'message' => 'Data menu tidak ditemukan.',
        ], 404);
    }

    if (! $this->canSeeQuota()) {
        $item->makeHidden('daily_quota');
    }

    return response()->json([
        'status' => 'success',
        'data' => $item,
    ], 200);
}
}
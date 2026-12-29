<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
{
    $categories = Category::orderBy('name')->get();
    $canSeeQuota = auth()->check() && in_array(auth()->user()->role, ['owner', 'staff'], true);

    $query = Menu::with('category');

    // Fitur Pencarian Nama Menu
    if ($request->filled('search')) {
        $search = trim($request->string('search')->toString());
        $query->where('name', 'like', "%{$search}%");
    }

    // Fitur Filter Berdasarkan Kategori
    if ($request->filled('category')) {
        $query->where('category_id', $request->integer('category'));
    }

    // Fitur Pengurutan (Sorting) Harga & Ketersediaan Stok
    $sort = $request->string('sort')->toString();
    match ($sort) {
        'price_asc' => $query->orderBy('price', 'asc'),
        'price_desc' => $query->orderBy('price', 'desc'),
        'stock_desc' => $canSeeQuota
            ? $query->orderByDesc('is_available')->orderByDesc('daily_quota')
            : $query->orderByDesc('is_available')->orderBy('name', 'asc'),
        default => $query->orderByDesc('is_available')->orderBy('name', 'asc'),
    };

    $menus = $query->paginate(12)->withQueryString();

    return view('catalog.index', compact('menus', 'categories', 'canSeeQuota'));
}
}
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

        $menus = $query->paginate(12)->withQueryString();

        return view('catalog.index', compact('menus', 'categories'));
    }
}
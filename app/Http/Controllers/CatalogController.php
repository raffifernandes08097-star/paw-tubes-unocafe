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
        $menus = Menu::with('category')->paginate(12)->withQueryString();

        return view('catalog.index', compact('menus', 'categories'));
    }
}
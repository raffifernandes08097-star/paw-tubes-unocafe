<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /** Layar kasir POS. */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $menus = Menu::with('category')->orderBy('name')->get();

        $menus->each(function (Menu $menu) {
            if (! $menu->image_url && $menu->image) {
                $menu->image_url = Str::startsWith($menu->image, ['http://', 'https://'])
                    ? $menu->image
                    : asset('storage/' . $menu->image);
            }
        });

        return view('transactions.create', compact('categories', 'menus'));
    }
}

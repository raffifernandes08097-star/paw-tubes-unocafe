<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IngredientController extends Controller
{
    public function index(Request $request): View
    {
        $query = Ingredient::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->boolean('low_stock') || $request->input('status') === 'low') {
            $query->whereColumn('stock', '<=', 'minimum_stock');
        } elseif ($request->input('status') === 'safe') {
            $query->whereColumn('stock', '>', 'minimum_stock');
        }

        $ingredients = $query->orderBy('name')->paginate(10)->withQueryString();

        $lowStockCount = Ingredient::whereColumn('stock', '<=', 'minimum_stock')->count();

        $stats = [
            'total' => Ingredient::count(),
            'low' => $lowStockCount,
            'safe' => Ingredient::whereColumn('stock', '>', 'minimum_stock')->count(),
        ];

        return view('ingredients.index', compact('ingredients', 'lowStockCount', 'stats'));
    }

    public function create(): View
    {
        return view('ingredients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
        ], [
            'name.required' => 'Nama bahan baku wajib diisi.',
            'unit.required' => 'Satuan bahan baku wajib diisi.',
            'stock.required' => 'Jumlah stok awal wajib diisi.',
            'minimum_stock.required' => 'Batas minimum stok wajib diisi.',
        ]);

        Ingredient::create($validated);

        return redirect()
            ->route('ingredients.index')
            ->with('success', 'Bahan baku "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    public function edit(Ingredient $ingredient): View
    {
        return view('ingredients.edit', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
        ]);

        $ingredient->update($validated);

        return redirect()
            ->route('ingredients.index')
            ->with('success', 'Data bahan baku "' . $ingredient->name . '" berhasil diperbarui.');
    }

    public function destroy(Ingredient $ingredient): RedirectResponse
    {
        $name = $ingredient->name;
        $ingredient->delete();

        return redirect()
            ->route('ingredients.index')
            ->with('success', 'Bahan baku "' . $name . '" berhasil dihapus.');
    }

    public function updateStock(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $validated = $request->validate([
            'stock' => ['required', 'numeric', 'min:0'],
        ], [
            'stock.required' => 'Jumlah stok terbaru wajib diisi.',
            'stock.numeric' => 'Jumlah stok harus berupa angka.',
            'stock.min' => 'Jumlah stok tidak boleh kurang dari 0.',
        ]);

        $ingredient->update([
            'stock' => $validated['stock'],
        ]);

        $statusText = $ingredient->isLowStock() ? 'PERINGATAN: Stok Menipis!' : 'Stok Aman';

        return back()->with(
            'success',
            'Stok "' . $ingredient->name . '" diperbarui menjadi ' . rtrim(rtrim(number_format((float) $ingredient->stock, 2, '.', ''), '0'), '.') . ' ' . $ingredient->unit . ' (' . $statusText . ').'
        );
    }

    public function apiIndex(): JsonResponse
    {
        $data = Ingredient::orderBy('name')->get();

        return response()->json([
            'status' => 'success',
            'total' => $data->count(),
            'data' => $data,
        ], 200);
    }

    public function apiShow($id): JsonResponse
    {
        $item = Ingredient::find($id);

        if (! $item) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data bahan baku tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $item,
        ], 200);
    }
}
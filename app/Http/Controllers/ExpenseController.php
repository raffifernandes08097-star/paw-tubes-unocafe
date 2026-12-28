<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Ingredient;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->expenseUser($request);

        return view('expenses.index', [
            'expenses' => Expense::query()
                ->where('branch_id', $user->branch_id)
                ->with('ingredient:id,name,unit')
                ->latest('expense_date')
                ->latest('id')
                ->paginate(15),
            'ingredients' => Ingredient::query()->orderBy('name')->get(['id', 'name', 'unit']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->expenseUser($request);

        $data = $this->validatedData($request);

        DB::transaction(function () use ($user, $data): void {
            if (isset($data['ingredient_id'])) {
                $updated = Ingredient::query()
                    ->whereKey($data['ingredient_id'])
                    ->increment('stock', $data['restock_qty']);

                if ($updated === 0) {
                    throw ValidationException::withMessages([
                        'ingredient_id' => 'Bahan baku yang dipilih sudah tidak tersedia.',
                    ]);
                }
            }

            Expense::query()->create($data + [
                'branch_id' => $user->branch_id,
                'user_id' => $user->getKey(),
            ]);
        });

        return redirect()->route('expenses.index')->with('status', 'Pengeluaran berhasil dicatat.');
    }

    public function edit(Request $request, Expense $expense): View
    {
        $this->authorizeBranch($request, $expense);

        return view('expenses.edit', [
            'expense' => $expense,
            'ingredients' => Ingredient::query()->orderBy('name')->get(['id', 'name', 'unit']),
        ]);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $this->authorizeBranch($request, $expense);
        $data = $this->validatedData($request) + ['ingredient_id' => null, 'restock_qty' => null];

        DB::transaction(function () use ($expense, $data): void {
            // Batalkan restock lama, lalu terapkan restock baru
            $expense = Expense::query()->lockForUpdate()->findOrFail($expense->id);

            $this->adjustStock($expense->ingredient_id, -(float) $expense->restock_qty);
            $this->adjustStock($data['ingredient_id'], (float) $data['restock_qty']);
            $this->ensureStockNotNegative([$expense->ingredient_id, $data['ingredient_id']]);

            $expense->update($data);
        });

        return redirect()->route('expenses.index')->with('status', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Request $request, Expense $expense): RedirectResponse
    {
        $this->authorizeBranch($request, $expense);

        DB::transaction(function () use ($expense): void {
            $expense = Expense::query()->lockForUpdate()->findOrFail($expense->id);

            $this->adjustStock($expense->ingredient_id, -(float) $expense->restock_qty);
            $this->ensureStockNotNegative([$expense->ingredient_id]);

            $expense->delete();
        });

        return redirect()->route('expenses.index')->with('status', 'Pengeluaran berhasil dihapus.');
    }

    private function authorizeBranch(Request $request, Expense $expense): void
    {
        abort_unless((int) $expense->branch_id === (int) $this->expenseUser($request)->branch_id, 404);
    }

    private function adjustStock(int|string|null $ingredientId, float $qty): void
    {
        if ($ingredientId && $qty != 0) {
            Ingredient::query()->whereKey($ingredientId)->increment('stock', $qty);
        }
    }

    private function ensureStockNotNegative(array $ingredientIds): void
    {
        if (Ingredient::query()->whereIn('id', array_filter($ingredientIds))->where('stock', '<', 0)->exists()) {
            throw ValidationException::withMessages([
                'restock_qty' => 'Perubahan ditolak karena stok bahan baku akan menjadi minus.',
            ]);
        }
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:9999999999.99'],
            'expense_date' => ['required', 'date_format:Y-m-d'],
            'ingredient_id' => ['nullable', 'required_with:restock_qty', 'integer', 'exists:ingredients,id'],
            'restock_qty' => ['nullable', 'required_with:ingredient_id', 'numeric', 'decimal:0,3', 'gt:0', 'max:999999999.999'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'required' => ':attribute wajib diisi.',
            'required_with' => ':attribute wajib diisi untuk mencatat restock.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute tidak valid.',
            'exists' => ':attribute yang dipilih tidak ditemukan.',
            'numeric' => ':attribute harus berupa angka.',
            'amount.decimal' => 'Nominal pengeluaran maksimal dua angka desimal.',
            'restock_qty.decimal' => 'Jumlah restock maksimal tiga angka desimal.',
            'amount.max' => 'Nominal pengeluaran maksimal Rp9.999.999.999,99.',
            'restock_qty.max' => 'Jumlah restock maksimal 999.999.999,999.',
            'title.max' => 'Nama pengeluaran maksimal :max karakter.',
            'notes.max' => 'Catatan maksimal :max karakter.',
            'gt' => ':attribute harus lebih dari nol.',
            'date_format' => ':attribute tidak valid.',
        ], [
            'title' => 'Nama pengeluaran',
            'amount' => 'Nominal pengeluaran',
            'expense_date' => 'Tanggal pengeluaran',
            'ingredient_id' => 'Bahan baku',
            'restock_qty' => 'Jumlah restock',
            'notes' => 'Catatan',
        ]);
    }

    public function apiIndex(Request $request): JsonResponse
    {
        $expenses = $this->apiExpenses($request)
            ->latest('expense_date')
            ->latest('id')
            ->get();

        return response()->json([
            'status' => 'success',
            'total' => $expenses->count(),
            'data' => $expenses,
        ]);
    }

    public function apiShow(Request $request, int $id): JsonResponse
    {
        $expense = $this->apiExpenses($request)->find($id);

        if ($expense === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pengeluaran tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $expense,
        ]);
    }

    private function apiExpenses(Request $request): Builder
    {
        return Expense::query()
            ->where('branch_id', $this->expenseUser($request)->branch_id)
            ->select('id', 'ingredient_id', 'title', 'amount', 'restock_qty', 'expense_date', 'notes')
            ->with('ingredient:id,name,unit');
    }

    private function expenseUser(Request $request): User
    {
        $user = $request->user();

        abort_if($user === null, 401, 'Silakan masuk untuk mengakses pengeluaran.');
        abort_unless(
            in_array($user->role, ['owner', 'staff'], true) && $user->branch_id,
            403,
            'Akun ini tidak memiliki akses pengeluaran cabang.',
        );

        return $user;
    }
}
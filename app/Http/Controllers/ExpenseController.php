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

        $data = $request->validate([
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

        DB::transaction(function () use ($user, $data): void {
            if (isset($data['ingredient_id'])) {
                $updated = Ingredient::query()
                    ->whereKey($data['ingredient_id'])
                    ->increment('current_stock', $data['restock_qty']);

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
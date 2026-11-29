<?php

namespace App\Http\Controllers;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_if($user === null, 401, 'Silakan masuk untuk membuka dashboard.');
        abort_unless($user->role === 'owner' && $user->branch_id, 403, 'Dashboard khusus Owner.');

        $dates = $request->validate([
            'from' => ['nullable', 'required_with:to', 'date_format:Y-m-d'],
            'to' => ['nullable', 'required_with:from', 'date_format:Y-m-d', 'after_or_equal:from'],
        ], [
            'from.required_with' => 'Tanggal awal wajib diisi.',
            'to.required_with' => 'Tanggal akhir wajib diisi.',
            'date_format' => 'Gunakan format tanggal yang valid.',
            'to.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal awal.',
        ]);

        $from = $dates['from'] ?? now()->toDateString();
        $to = $dates['to'] ?? $from;
        $start = Carbon::parse($from)->startOfDay();
        $endExclusive = Carbon::parse($to)->addDay()->startOfDay();

        $sales = DB::table('transactions')
            ->where('transactions.branch_id', $user->branch_id)
            ->whereIn(DB::raw('LOWER(transactions.status)'), ['selesai', 'completed'])
            ->where('transactions.created_at', '>=', $start)
            ->where('transactions.created_at', '<', $endExclusive);

        $income = $this->money((clone $sales)->sum('transactions.total_amount'));

        $expenses = $this->money(DB::table('expenses')
            ->where('branch_id', $user->branch_id)
            ->whereBetween('expense_date', [$from, $to])
            ->sum('amount'));

        $lowStock = DB::table('ingredients')
            ->whereColumn('current_stock', '<=', 'minimum_stock')
            ->orderBy('current_stock')
            ->orderBy('name')
            ->get(['name', 'unit', 'current_stock', 'minimum_stock']);

        $topMenus = $sales
            ->join('transaction_details', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('menus', 'menus.id', '=', 'transaction_details.menu_id')
            ->select('menus.name')
            ->selectRaw('SUM(transaction_details.quantity) AS quantity_sold')
            ->groupBy('menus.id', 'menus.name')
            ->orderByDesc('quantity_sold')
            ->orderBy('menus.name')
            ->orderBy('menus.id')
            ->limit(5)
            ->get();

        return view('dashboard.index', [
            'from' => $from,
            'to' => $to,
            'income' => $this->rupiah($income),
            'expenses' => $this->rupiah($expenses),
            'balance' => $this->rupiah($income->minus($expenses)),
            'lowStock' => $lowStock,
            'topMenus' => $topMenus,
        ]);
    }

    private function money(int|float|string $value): BigDecimal
    {
        $decimal = is_float($value) ? sprintf('%.2F', $value) : $value;

        return BigDecimal::of($decimal)->toScale(2, RoundingMode::HalfUp);
    }

    private function rupiah(BigDecimal $amount): string
    {
        [$whole, $cents] = explode('.', (string) $amount->abs());
        $grouped = preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $whole);

        return ($amount->isNegative() ? '-Rp' : 'Rp').$grouped.','.$cents;
    }
}
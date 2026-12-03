<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionApiController extends Controller
{
    /**
     * GET /api/transactions
     * Query opsional: q, status, payment_method, date_from, date_to, per_page (1-50)
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q'              => ['nullable', 'string', 'max:100'],
            'status'         => ['nullable', Rule::in([Transaction::STATUS_MENUNGGU, Transaction::STATUS_DIBUAT, Transaction::STATUS_SELESAI])],
            'payment_method' => ['nullable', Rule::in([Transaction::METHOD_CASH, Transaction::METHOD_TRANSFER])],
            'date_from'      => ['nullable', 'date'],
            'date_to'        => ['nullable', 'date', 'after_or_equal:date_from'],
            'per_page'       => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $query = Transaction::with(['user', 'details.menu'])->latest('id');

        // Jika route diproteksi login, staf hanya melihat data cabangnya.
        $user = $request->user();
        if ($user && $user->role === 'staff' && $user->branch_id) {
            $query->where('branch_id', $user->branch_id);
        }

        if (! empty($filters['q'])) {
            $keyword = $filters['q'];
            $query->where(fn ($q) => $q->where('invoice_code', 'like', "%{$keyword}%")
                ->orWhere('customer_name', 'like', "%{$keyword}%"));
        }
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }
        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $transactions = $query->paginate($filters['per_page'] ?? 10)->withQueryString();

        return TransactionResource::collection($transactions);
    }

    /**
     * GET /api/transactions/{id}
     */
    public function show(Request $request, int $id): JsonResponse|TransactionResource
    {
        $transaction = Transaction::with(['user', 'details.menu'])->find($id);

        $user = $request->user();
        $forbidden = $transaction && $user && $user->role === 'staff' && $user->branch_id
            && (int) $transaction->branch_id !== (int) $user->branch_id;

        if (! $transaction || $forbidden) {
            return response()->json(['message' => 'Transaksi tidak ditemukan.'], 404);
        }

        return new TransactionResource($transaction);
    }
}

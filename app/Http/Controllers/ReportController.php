<?php

namespace App\Http\Controllers;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Dompdf\Dompdf;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function csv(Request $request): StreamedResponse
    {
        [$from, $to, $sales] = $this->sales($request);

        return response()->streamDownload(function () use ($sales): void {
            $file = fopen('php://output', 'w');

            try {
                fwrite($file, "\xEF\xBB\xBF");
                fputcsv($file, ['Tanggal', 'Nomor invoice', 'Metode bayar', 'Total (Rp)'], ',', '"', '');

                foreach ($sales->cursor() as $sale) {
                    fputcsv($file, [
                        $sale->created_at,
                        $this->csvText((string) $sale->invoice_code),
                        $this->csvText((string) $sale->payment_method),
                        (string) $this->money($sale->total_amount),
                    ], ',', '"', '');
                }
            } finally {
                fclose($file);
            }
        }, "laporan-penjualan-{$from}_{$to}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf(Request $request): StreamedResponse
    {
        [$from, $to, $sales] = $this->sales($request);
        $transactions = $sales->get();
        $total = BigDecimal::zero()->toScale(2);

        foreach ($transactions as $transaction) {
            $amount = $this->money($transaction->total_amount);
            $transaction->amount_rupiah = $this->rupiah($amount);
            $total = $total->plus($amount);
        }

        $pdf = new Dompdf(['defaultFont' => 'DejaVu Sans']);
        $pdf->loadHtml(view('reports.pdf', [
            'from' => $from,
            'to' => $to,
            'transactions' => $transactions,
            'total' => $this->rupiah($total),
        ])->render(), 'UTF-8');
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return response()->streamDownload(
            static function () use ($pdf): void {
                echo $pdf->output();
            },
            "laporan-penjualan-{$from}_{$to}.pdf",
            ['Content-Type' => 'application/pdf'],
        );
    }

    /** @return array{string, string, Builder} */
    private function sales(Request $request): array
    {
        $user = $request->user();

        abort_if($user === null, 401, 'Silakan masuk untuk mengunduh laporan.');
        abort_unless($user->role === 'owner' && $user->branch_id, 403, 'Laporan khusus Owner.');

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

        $query = DB::table('transactions')
            ->where('branch_id', $user->branch_id)
            ->whereIn(DB::raw('LOWER(status)'), ['selesai', 'completed'])
            ->where('created_at', '>=', Carbon::parse($from)->startOfDay())
            ->where('created_at', '<', Carbon::parse($to)->addDay()->startOfDay())
            ->orderBy('created_at')
            ->orderBy('id')
            ->select('created_at', 'invoice_code', 'payment_method', 'total_amount');

        return [$from, $to, $query];
    }

    private function csvText(string $text): string
    {
        return preg_match('/^(?:[\t\r\n]|[\s\p{Cf}]*[=+\-@])/u', $text) ? "'".$text : $text;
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
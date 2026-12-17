<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan Uno Cafe</title>
    <style>
        @page { margin: 32px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #292524; }
        h1 { margin: 0 0 8px; font-size: 21px; }
        p { margin: 0 0 14px; }
        table { border-collapse: collapse; width: 100%; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { border: 1px solid #d6d3d1; padding: 8px; }
        th { background: #f5f5f4; text-align: left; }
        .nominal { text-align: right; white-space: nowrap; }
        .total { margin-top: 12px; text-align: right; page-break-inside: avoid; }
    </style>
</head>
<body>
    <h1>Laporan Penjualan Uno Cafe</h1>
    <p>Periode {{ $from }} sampai {{ $to }} · {{ $transactions->count() }} transaksi selesai</p>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nomor invoice</th>
                <th>Metode bayar</th>
                <th class="nominal">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->created_at }}</td>
                    <td>{{ $transaction->invoice_code }}</td>
                    <td>{{ $transaction->payment_method }}</td>
                    <td class="nominal">{{ $transaction->amount_rupiah }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada penjualan selesai pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="total"><strong>Total penjualan {{ $total }}</strong></p>
</body>
</html>
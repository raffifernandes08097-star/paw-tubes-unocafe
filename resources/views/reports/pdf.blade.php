<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan Uno Cafe</title>
    <style>
        @page { margin: 32px; }
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11px;
            color: #1E1E1E;
            margin: 0;
        }
        .brand-bar {
            height: 5px;
            background: #F76B0A;
            margin-bottom: 18px;
        }
        .header {
            margin-bottom: 18px;
            border-bottom: 1px solid #EDEDED;
            padding-bottom: 12px;
        }
        .brand {
            font-size: 11px;
            font-weight: bold;
            color: #F76B0A;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin: 0 0 4px;
        }
        h1 {
            margin: 0 0 6px;
            font-size: 20px;
            color: #1E1E1E;
        }
        .meta {
            margin: 0;
            font-size: 10.5px;
            color: #8C8C8C;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 4px;
        }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td {
            border-bottom: 1px solid #EDEDED;
            padding: 9px 10px;
        }
        th {
            background: #FFF3EA;
            color: #B84700;
            border-top: 1px solid #FFCBA6;
            border-bottom: 1px solid #FFCBA6;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        tbody tr:nth-child(even) td {
            background: #FAFAFA;
        }
        .method {
            text-transform: uppercase;
            font-size: 9.5px;
            color: #B84700;
            font-weight: bold;
        }
        .nominal {
            text-align: right;
            white-space: nowrap;
        }
        .empty {
            text-align: center;
            color: #8C8C8C;
            padding: 22px 10px;
        }
        .total-box {
            margin-top: 16px;
            padding: 12px 14px;
            background: #FFF3EA;
            border: 1px solid #FFCBA6;
            page-break-inside: avoid;
        }
        .total-table {
            margin: 0;
            border: 0;
        }
        .total-table td {
            border: 0;
            background: transparent;
            padding: 0;
            font-size: 12px;
        }
        .total-value {
            text-align: right;
            font-weight: bold;
            font-size: 14px;
            color: #E05A00;
        }
        .footer {
            margin-top: 22px;
            font-size: 9px;
            color: #8C8C8C;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="brand-bar"></div>

    <div class="header">
        <p class="brand">Uno Cafe POS &amp; Inventory System</p>
        <h1>Laporan Penjualan</h1>
        <p class="meta">Periode {{ $from }} sampai {{ $to }} &middot; {{ $transactions->count() }} transaksi selesai</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nomor Invoice</th>
                <th>Metode Bayar</th>
                <th class="nominal">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->created_at }}</td>
                    <td><strong>{{ $transaction->invoice_code }}</strong></td>
                    <td><span class="method">{{ $transaction->payment_method }}</span></td>
                    <td class="nominal">{{ $transaction->amount_rupiah }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty">Belum ada penjualan selesai pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-box">
        <table class="total-table">
            <tr>
                <td><strong>Total Penjualan Periode</strong></td>
                <td class="total-value">{{ $total }}</td>
            </tr>
        </table>
    </div>

    <p class="footer">Dicetak otomatis oleh sistem Uno Cafe POS &amp; Inventory System</p>
</body>
</html>

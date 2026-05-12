<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan SnackJoy</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #333; padding: 20px; }
        .header { text-align: center; border-bottom: 3px solid #FF8C00; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { font-size: 22px; margin: 0; color: #1a1a2e; }
        .header p { margin: 4px 0; font-size: 12px; color: #666; }
        .summary { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .summary-box { text-align: center; border: 1px solid #ddd; border-radius: 8px; padding: 12px 20px; flex: 1; margin: 0 5px; }
        .summary-box .num { font-size: 20px; font-weight: bold; color: #FF8C00; }
        .summary-box .lbl { font-size: 11px; color: #666; margin-top: 2px; }
        h2 { font-size: 16px; color: #1a1a2e; border-bottom: 1px solid #ddd; padding-bottom: 6px; margin: 20px 0 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table th { background: #1a1a2e; color: #fff; padding: 8px 6px; text-align: left; font-size: 10px; text-transform: uppercase; }
        table td { padding: 6px; border-bottom: 1px solid #eee; font-size: 11px; }
        table td:last-child, table th:last-child { text-align: right; }
        table td:nth-child(3), table th:nth-child(3) { text-align: center; }
        .footer { text-align: center; margin-top: 25px; padding-top: 15px; border-top: 2px solid #ddd; font-size: 10px; color: #999; }
        .page-break { page-break-after: always; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 10px; }
        .bg-success { background: #d4edda; color: #155724; }
        .bg-warning { background: #fff3cd; color: #856404; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🍪 SnackJoy - Laporan Penjualan</h1>
        <p>Periode: {{ now()->format('d F Y') }}</p>
    </div>

    <div class="summary">
        <div class="summary-box">
            <div class="num">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="lbl">Total Pendapatan</div>
        </div>
        <div class="summary-box">
            <div class="num">{{ $totalOrders }}</div>
            <div class="lbl">Pesanan Selesai</div>
        </div>
        <div class="summary-box">
            <div class="num">{{ $totalProductsSold }}</div>
            <div class="lbl">Produk Terjual</div>
        </div>
    </div>

    <h2>📦 Produk Terlaris</h2>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Terjual</th>
                <th>Harga</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name }}</td>
                <td>{{ $product->sold_count }}</td>
                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($product->price * $product->sold_count, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>📋 Riwayat Pesanan</h2>
    <table>
        <thead>
            <tr>
                <th>No. Pesanan</th>
                <th>Pembeli</th>
                <th>Tanggal</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            @if($orders->isEmpty())
            <tr><td colspan="4" style="text-align:center;color:#999;">Belum ada pesanan selesai</td></tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dibuat otomatis oleh SnackJoy pada {{ now()->format('d F Y H:i') }}</p>
        <p>&copy; {{ date('Y') }} SnackJoy. All rights reserved.</p>
    </div>
</body>
</html>

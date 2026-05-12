<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Pembelian - {{ $order->order_number }}</title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 13px; color: #333; padding: 20px; }
        .header { text-align: center; border-bottom: 2px dashed #333; padding-bottom: 15px; margin-bottom: 15px; }
        .header h1 { font-size: 22px; margin: 0; }
        .header p { margin: 4px 0; font-size: 12px; color: #555; }
        .info { margin-bottom: 15px; }
        .info table { width: 100%; }
        .info td { padding: 2px 0; font-size: 12px; }
        .info td:last-child { text-align: right; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.items th { border-bottom: 1px solid #333; padding: 6px 4px; text-align: left; font-size: 11px; text-transform: uppercase; }
        table.items td { padding: 6px 4px; border-bottom: 1px dotted #ccc; font-size: 12px; }
        table.items td:last-child, table.items th:last-child { text-align: right; }
        table.items td:nth-child(3), table.items th:nth-child(3) { text-align: center; }
        .total { text-align: right; font-size: 16px; font-weight: bold; margin-top: 10px; padding-top: 10px; border-top: 2px solid #333; }
        .footer { text-align: center; margin-top: 25px; padding-top: 15px; border-top: 2px dashed #333; font-size: 11px; color: #888; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🍪 SnackJoy</h1>
        <p>Jl. Snack Joy No. 1, Jakarta</p>
        <p>Telp: 0812-3456-7890 | Email: hello@snackjoy.id</p>
    </div>

    <div class="info">
        <table>
            <tr><td><strong>No. Pesanan</strong></td><td>{{ $order->order_number }}</td></tr>
            <tr><td><strong>Tanggal</strong></td><td>{{ $order->created_at->format('d/m/Y H:i') }}</td></tr>
            <tr><td><strong>Pembeli</strong></td><td>{{ $order->user->name }}</td></tr>
            <tr><td><strong>Email</strong></td><td>{{ $order->user->email }}</td></tr>
            <tr><td><strong>Pembayaran</strong></td><td>{{ $order->payment_method == 'transfer' ? 'Transfer Bank' : 'COD' }}</td></tr>
        </table>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name ?? 'Produk' }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
    </div>

    <div style="text-align:right;font-size:12px;color:#555;margin-top:5px;">
        Status: {{ ucfirst($order->status) }}
    </div>

    <div class="footer">
        <p>Terima kasih telah berbelanja di SnackJoy! 🍪</p>
        <p>Barang yang sudah dibeli tidak dapat dikembalikan kecuali ada cacat produksi.</p>
        <p>Struk ini adalah bukti pembelian yang sah.</p>
    </div>
</body>
</html>

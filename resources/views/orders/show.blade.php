@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<style>
    .order-detail-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #eee;
        overflow: hidden;
    }
    .order-detail-header {
        padding: 24px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .order-detail-header h1 { font-size: 20px; font-weight: 700; color: #1a1a2e; }
    .order-detail-header .order-num { color: #666; font-size: 14px; margin-top: 4px; }
    .order-detail-body { padding: 24px; }
    .order-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .order-info-item label { font-size: 12px; color: #999; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; }
    .order-info-item p { font-size: 15px; color: #1a1a2e; font-weight: 500; margin-top: 4px; }
    .order-items-table { width: 100%; }
    .order-items-table th { background: #f8f9fa; padding: 12px 16px; font-size: 12px; text-transform: uppercase; color: #666; text-align: left; }
    .order-items-table td { padding: 12px 16px; border-bottom: 1px solid #f0f0f0; }

    .upload-box {
        border: 2px dashed #FF8C00;
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        background: #fffbf5;
        margin-top: 20px;
    }
    .upload-box .icon { font-size: 40px; margin-bottom: 8px; }
    .upload-box p { color: #666; font-size: 14px; margin-bottom: 16px; }
    .upload-box input[type="file"] { margin: 0 auto 12px; display: block; }
    .proof-preview {
        margin-top: 16px;
        max-width: 300px;
        border-radius: 10px;
        border: 1px solid #eee;
        overflow: hidden;
    }
    .proof-preview img { width: 100%; display: block; }
</style>

<div class="order-detail-card">
    <div class="order-detail-header">
        <div>
            <h1>Detail Pesanan</h1>
            <div class="order-num">{{ $order->order_number }}</div>
        </div>
        <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
    </div>
    <div class="order-detail-body">
        <div class="order-info-grid">
            <div class="order-info-item">
                <label>Tanggal Pesan</label>
                <p>{{ $order->created_at->format('d M Y H:i') }}</p>
            </div>
            <div class="order-info-item">
                <label>Metode Pembayaran</label>
                <p>{{ $order->payment_method == 'transfer' ? 'Transfer Bank' : 'COD' }}</p>
            </div>
            <div class="order-info-item">
                <label>Alamat Pengiriman</label>
                <p>{{ $order->shipping_address }}</p>
            </div>
            @if($order->notes)
            <div class="order-info-item">
                <label>Catatan</label>
                <p>{{ $order->notes }}</p>
            </div>
            @endif
        </div>

        <table class="order-items-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td><strong>{{ $item->product->name ?? 'Produk' }}</strong></td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td><strong>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="text-align:right;margin-top:20px;padding-top:20px;border-top:2px solid #eee;">
            <div style="font-size:16px;color:#666;">Total</div>
            <div style="font-size:28px;font-weight:800;color:#FF8C00;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
        </div>

        @if($order->payment_method == 'transfer' && $order->status == 'pending')
        <div class="upload-box">
            <div class="icon">📤</div>
            <h3 style="font-weight:700;color:#1a1a2e;margin-bottom:4px;">Upload Bukti Transfer</h3>
            <p>Upload bukti pembayaranmu agar pesanan segera diproses.</p>

            @if($order->payment_proof)
                <div style="background:#d4edda;color:#155724;padding:10px 14px;border-radius:8px;margin-bottom:12px;font-size:14px;">
                    ✅ Bukti sudah diupload. Menunggu verifikasi admin.
                </div>
                <div class="proof-preview">
                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer">
                </div>
            @else
                <form method="POST" action="/orders/{{ $order->id }}/proof" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="payment_proof" accept="image/*" required style="margin:0 auto 12px;display:block;">
                    <button type="submit" class="btn btn-orange">Upload Bukti</button>
                </form>
            @endif
        </div>
        @endif

        @if($order->status == 'completed')
        <div style="margin-top:20px;padding:16px;background:#d4edda;border-radius:12px;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <strong style="color:#155724;font-size:16px;">✅ Pesanan Selesai</strong>
                <p style="color:#155724;font-size:14px;">Struk pembelian tersedia untuk diunduh.</p>
            </div>
            <a href="/orders/{{ $order->id }}/receipt" class="btn btn-orange">📄 Unduh Struk</a>
        </div>
        @endif

        <div style="margin-top:24px;">
            <a href="/orders" class="btn btn-outline">← Kembali ke Pesanan</a>
            <a href="/shop" class="btn btn-orange" style="margin-left:8px;">Belanja Lagi</a>
        </div>
    </div>
</div>
@endsection

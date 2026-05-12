@extends('admin.layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px;">
    <div class="card">
        <div class="card-title">Informasi Pesanan</div>
        <table>
            <tr><td style="font-weight:600;width:140px;">No. Pesanan</td><td><strong>{{ $order->order_number }}</strong></td></tr>
            <tr><td style="font-weight:600;">Pembeli</td><td>{{ $order->user->name }} ({{ $order->user->email }})</td></tr>
            <tr><td style="font-weight:600;">Tanggal</td><td>{{ $order->created_at->format('d M Y H:i') }}</td></tr>
            <tr><td style="font-weight:600;">Metode</td><td>{{ $order->payment_method == 'transfer' ? 'Transfer Bank' : 'COD' }}</td></tr>
            <tr><td style="font-weight:600;">Status</td><td><span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td></tr>
        </table>
    </div>
    <div class="card">
        <div class="card-title">Alamat & Catatan</div>
        <p><strong>Alamat:</strong><br>{{ $order->shipping_address }}</p>
        @if($order->notes)
            <p style="margin-top:12px;"><strong>Catatan:</strong><br>{{ $order->notes }}</p>
        @endif
    </div>
</div>

@if($order->payment_method == 'transfer' && $order->payment_proof)
<div class="card" style="margin-bottom:24px;">
    <div class="card-title">📎 Bukti Pembayaran</div>
    <div style="max-width:400px;">
        <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Transfer" style="width:100%;border-radius:10px;border:1px solid #eee;">
    </div>
</div>
@endif

<div class="card" style="margin-bottom:24px;">
    <div class="card-title">Item Pesanan</div>
    <div class="table-wrap">
        <table>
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
    </div>
    <div style="text-align:right;margin-top:16px;">
        <div style="font-size:18px;font-weight:800;color:#FF8C00;">
            Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
        </div>
    </div>
</div>

<div class="card">
    <div class="card-title">Update Status</div>
    <form method="POST" action="/admin/orders/{{ $order->id }}/status" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
        @csrf
        @method('PUT')
        <select name="status" class="form-control" style="width:200px;">
            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <button type="submit" class="btn btn-orange">Update Status</button>
        <a href="/admin/orders" class="btn btn-secondary">Kembali</a>
    </form>
    @if($order->payment_method == 'transfer' && $order->payment_proof && $order->status == 'pending')
    <div style="margin-top:12px;padding:12px;background:#fff3cd;border-radius:8px;font-size:14px;color:#856404;">
        ⚠️ Pembeli sudah upload bukti transfer. Verifikasi bukti, lalu update status menjadi "Processing" atau "Completed"
        jika sesuai.
    </div>
    @endif
</div>
@endsection

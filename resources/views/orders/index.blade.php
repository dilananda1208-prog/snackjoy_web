@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<style>
    .order-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #eee;
        margin-bottom: 16px;
        overflow: hidden;
        transition: all 0.3s;
    }
    .order-card:hover { box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
    .order-header {
        padding: 18px 24px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .order-header .order-number { font-weight: 700; color: #1a1a2e; font-size: 16px; }
    .order-header .order-date { font-size: 13px; color: #999; }
    .order-body { padding: 18px 24px; }
    .order-items { margin-bottom: 12px; }
    .order-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
    }
    .order-item .oi-img {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: linear-gradient(135deg, #fff3e0, #ffe0b2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .order-item .oi-img img { width: 100%; height: 100%; object-fit: cover; border-radius: 10px; }
    .order-item .oi-info { flex: 1; font-size: 14px; }
    .order-item .oi-info strong { color: #1a1a2e; }
    .order-item .oi-price { font-weight: 600; color: #FF8C00; }
    .order-footer {
        padding: 14px 24px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .order-footer .total-label { font-size: 14px; color: #666; }
    .order-footer .total-amount { font-size: 20px; font-weight: 800; color: #FF8C00; }
    .empty-orders {
        text-align: center;
        padding: 80px 20px;
    }
    .empty-orders .icon { font-size: 80px; margin-bottom: 16px; }
    .empty-orders h2 { font-size: 24px; color: #1a1a2e; margin-bottom: 8px; }
    .empty-orders p { color: #666; margin-bottom: 24px; }
</style>

<h1 style="font-size:24px;font-weight:700;color:#1a1a2e;margin-bottom:24px;">📦 Pesanan Saya</h1>

@if($orders->isEmpty())
    <div class="empty-orders">
        <div class="icon">📦</div>
        <h2>Belum Ada Pesanan</h2>
        <p>Kamu belum melakukan pemesanan apapun. Yuk, belanja sekarang!</p>
        <a href="/shop" class="btn btn-orange" style="padding:14px 28px;">Mulai Belanja</a>
    </div>
@else
    @foreach($orders as $order)
    <div class="order-card">
        <div class="order-header">
            <div>
                <div class="order-number">{{ $order->order_number }}</div>
                <div class="order-date">{{ $order->created_at->format('d M Y H:i') }}</div>
            </div>
            <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
        </div>
        <div class="order-body">
            @foreach($order->items as $item)
            <div class="order-item">
                <div class="oi-img">
                    @if($item->product && $item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                    @else
                        🍪
                    @endif
                </div>
                <div class="oi-info">
                    <strong>{{ $item->product->name ?? 'Produk' }}</strong>
                    <div style="color:#999;">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                </div>
                <div class="oi-price">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</div>
            </div>
            @endforeach
        </div>
        <div class="order-footer">
            <div>
                <div class="total-label">Total Pesanan</div>
            </div>
            <div style="display:flex;align-items:center;gap:16px;">
                <div class="total-amount">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                <a href="/orders/{{ $order->id }}" class="btn btn-orange btn-sm">Detail</a>
            </div>
        </div>
    </div>
    @endforeach
@endif
@endsection

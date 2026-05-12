@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<style>
    .cart-layout {
        display: grid;
        grid-template-columns: 1fr 360px;
        gap: 30px;
        align-items: start;
    }
    .cart-item {
        display: flex;
        align-items: center;
        gap: 20px;
        background: #fff;
        padding: 20px;
        border-radius: 16px;
        border: 1px solid #eee;
        margin-bottom: 16px;
        transition: all 0.3s;
    }
    .cart-item:hover { box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
    .cart-item .item-img {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        background: linear-gradient(135deg, #fff3e0, #ffe0b2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        flex-shrink: 0;
    }
    .cart-item .item-img img { width: 100%; height: 100%; object-fit: cover; border-radius: 12px; }
    .cart-item .item-info { flex: 1; }
    .cart-item .item-info h3 { font-size: 16px; font-weight: 600; color: #1a1a2e; }
    .cart-item .item-info .item-price { font-size: 15px; color: #FF8C00; font-weight: 600; margin-top: 4px; }
    .cart-item .item-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .cart-item .item-actions form { display: flex; align-items: center; gap: 8px; }
    .cart-item .qty-input {
        width: 60px;
        padding: 6px 10px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        font-family: 'Inter', sans-serif;
        outline: none;
    }
    .cart-item .qty-input:focus { border-color: #FF8C00; }
    .cart-item .item-subtotal {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a2e;
        min-width: 100px;
        text-align: right;
    }

    .cart-summary {
        background: #fff;
        border-radius: 16px;
        padding: 28px;
        border: 1px solid #eee;
        position: sticky;
        top: 100px;
    }
    .cart-summary h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eee;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        font-size: 15px;
        color: #555;
    }
    .summary-total {
        display: flex;
        justify-content: space-between;
        font-size: 20px;
        font-weight: 800;
        color: #1a1a2e;
        padding-top: 16px;
        border-top: 2px solid #eee;
        margin-top: 12px;
    }
    .summary-total .amount { color: #FF8C00; }
    .empty-cart {
        text-align: center;
        padding: 80px 20px;
    }
    .empty-cart .icon { font-size: 80px; margin-bottom: 16px; }
    .empty-cart h2 { font-size: 24px; color: #1a1a2e; margin-bottom: 8px; }
    .empty-cart p { color: #666; margin-bottom: 24px; }

    @media (max-width: 768px) {
        .cart-layout { grid-template-columns: 1fr; }
        .cart-item { flex-wrap: wrap; }
        .cart-item .item-subtotal { min-width: auto; }
    }
</style>

@if($cartItems->isEmpty())
    <div class="empty-cart">
        <div class="icon">🛒</div>
        <h2>Keranjang Kosong</h2>
        <p>Yuk, isi keranjangmu dengan snack favorit!</p>
        <a href="/shop" class="btn btn-orange" style="padding:14px 28px;">Mulai Belanja</a>
    </div>
@else
    <h1 style="font-size:24px;font-weight:700;color:#1a1a2e;margin-bottom:24px;">🛒 Keranjang Belanja</h1>

    <div class="cart-layout">
        <div>
            @foreach($cartItems as $item)
            <div class="cart-item">
                <div class="item-img" style="overflow:hidden;">
                    @if($item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        🍪
                    @endif
                </div>
                <div class="item-info">
                    <h3>{{ $item->product->name }}</h3>
                    <div class="item-price">Rp {{ number_format($item->product->price, 0, ',', '.') }}</div>
                </div>
                <div class="item-actions">
                    <form method="POST" action="/cart/{{ $item->id }}">
                        @csrf
                        @method('PUT')
                        <input type="number" name="quantity" class="qty-input" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" onchange="this.form.submit()">
                    </form>
                    <form method="POST" action="/cart/{{ $item->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                    </form>
                </div>
                <div class="item-subtotal">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</div>
            </div>
            @endforeach
        </div>

        <div>
            <div class="cart-summary">
                <h3>Ringkasan Belanja</h3>
                @foreach($cartItems as $item)
                <div class="summary-row">
                    <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                    <span>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                </div>
                @endforeach
                <div class="summary-total">
                    <span>Total</span>
                    <span class="amount">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="/checkout" class="btn btn-orange btn-block" style="padding:14px;margin-top:20px;font-size:16px;">
                    Lanjut ke Pembayaran →
                </a>
                <a href="/shop" class="btn btn-outline btn-block" style="padding:10px;margin-top:10px;text-align:center;">
                    Lanjut Belanja
                </a>
            </div>
        </div>
    </div>
@endif
@endsection

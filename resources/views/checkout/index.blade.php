@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<style>
    .checkout-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 30px;
        align-items: start;
    }
    .checkout-form {
        background: #fff;
        border-radius: 16px;
        padding: 30px;
        border: 1px solid #eee;
    }
    .checkout-form h2 {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 24px;
    }
    .form-group { margin-bottom: 20px; }
    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #333;
        margin-bottom: 6px;
    }
    .form-control {
        width: 100%;
        padding: 12px 14px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 14px;
        font-family: 'Inter', sans-serif;
        transition: border-color 0.3s;
        outline: none;
    }
    .form-control:focus { border-color: #FF8C00; }
    textarea.form-control { resize: vertical; min-height: 100px; }
    .radio-group { display: flex; gap: 16px; }
    .radio-option {
        flex: 1;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    .radio-option:hover { border-color: #FF8C00; }
    .radio-option input[type="radio"] { display: none; }
    .radio-option:has(input:checked) {
        border-color: #FF8C00;
        background: #fff3e0;
    }
    .radio-option .icon { font-size: 28px; display: block; margin-bottom: 6px; }
    .radio-option .label { font-size: 14px; font-weight: 600; color: #333; }

    .order-summary {
        background: #fff;
        border-radius: 16px;
        padding: 28px;
        border: 1px solid #eee;
        position: sticky;
        top: 100px;
    }
    .order-summary h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eee;
    }
    .summary-item {
        display: flex;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .summary-item .s-img {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        background: linear-gradient(135deg, #fff3e0, #ffe0b2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }
    .summary-item .s-info { flex: 1; }
    .summary-item .s-info h4 { font-size: 14px; font-weight: 600; color: #1a1a2e; }
    .summary-item .s-info p { font-size: 13px; color: #666; }
    .summary-total {
        display: flex;
        justify-content: space-between;
        font-size: 20px;
        font-weight: 800;
        color: #FF8C00;
        padding-top: 16px;
        margin-top: 8px;
    }

    @media (max-width: 768px) {
        .checkout-layout { grid-template-columns: 1fr; }
    }
</style>

<h1 style="font-size:24px;font-weight:700;color:#1a1a2e;margin-bottom:24px;">📋 Checkout</h1>

<div class="checkout-layout">
    <div class="checkout-form">
        <h2>Informasi Pengiriman</h2>
        <form method="POST" action="/checkout/process">
            @csrf
            <div class="form-group">
                <label for="shipping_address">Alamat Lengkap</label>
                <textarea name="shipping_address" id="shipping_address" class="form-control" placeholder="Nama jalan, nomor rumah, kota, kode pos" required>{{ old('shipping_address') }}</textarea>
                @error('shipping_address') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>
                <div class="radio-group">
                    <label class="radio-option">
                        <input type="radio" name="payment_method" value="transfer" checked>
                        <span class="icon">🏦</span>
                        <span class="label">Transfer Bank</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="payment_method" value="cod">
                        <span class="icon">💵</span>
                        <span class="label">COD</span>
                    </label>
                </div>
                @error('payment_method') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="notes">Catatan (Opsional)</label>
                <textarea name="notes" id="notes" class="form-control" placeholder="Catatan untuk penjual">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-orange btn-block" style="padding:14px;font-size:16px;">
                ✅ Konfirmasi Pesanan
            </button>
        </form>
    </div>

    <div>
        <div class="order-summary">
            <h3>Pesanan Anda</h3>
            @foreach($cartItems as $item)
            <div class="summary-item">
                <div class="s-img" style="overflow:hidden;">
                    @if($item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        🍪
                    @endif
                </div>
                <div class="s-info">
                    <h4>{{ $item->product->name }}</h4>
                    <p>{{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                </div>
                <div style="font-weight:600;color:#1a1a2e;">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</div>
            </div>
            @endforeach
            <div class="summary-total">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection

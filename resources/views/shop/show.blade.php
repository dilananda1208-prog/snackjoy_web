@extends('layouts.app')

@section('title', $product->name)

@section('content')
<style>
    .product-detail {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        margin-bottom: 50px;
    }
    .product-image {
        background: linear-gradient(135deg, #fff3e0, #ffe0b2);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 120px;
        min-height: 420px;
        max-height: 420px;
        position: relative;
        overflow: hidden;
    }
    .product-image img { width: 100%; height: 100%; object-fit: cover; position: absolute; top:0;left:0; }
    .product-info h1 { font-size: 32px; font-weight: 800; color: #1a1a2e; margin-bottom: 8px; }
    .product-info .category {
        font-size: 14px;
        color: #FF8C00;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 16px;
    }
    .product-info .price {
        font-size: 36px;
        font-weight: 800;
        color: #FF8C00;
        margin-bottom: 20px;
    }
    .product-info .description {
        font-size: 15px;
        line-height: 1.8;
        color: #555;
        margin-bottom: 24px;
    }
    .product-info .meta {
        display: flex;
        gap: 20px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .product-info .meta-item {
        background: #f8f9fa;
        padding: 10px 18px;
        border-radius: 10px;
        font-size: 14px;
        color: #555;
    }
    .product-info .meta-item strong { color: #1a1a2e; }
    .qty-input {
        width: 70px;
        padding: 10px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        text-align: center;
        font-family: 'Inter', sans-serif;
        outline: none;
    }
    .qty-input:focus { border-color: #FF8C00; }
    .stock-info { font-size: 14px; color: #666; margin-top: 8px; }

    .related-section { margin-top: 40px; }
    .related-section h2 { font-size: 24px; font-weight: 700; color: #1a1a2e; margin-bottom: 24px; }

    @media (max-width: 768px) {
        .product-detail { grid-template-columns: 1fr; gap: 30px; }
        .product-image { min-height: 250px; font-size: 80px; }
    }
</style>

<div class="product-detail">
    <div class="product-image">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
        @else
            @php
                $gradients = ['#FF8C00,#ffa940','#e74c3c,#f39c12','#2ecc71,#27ae60','#3498db,#2980b9','#9b59b6,#8e44ad','#1abc9c,#16a085','#e67e22,#d35400','#FF6B6B,#ee5a24'];
                $gi = $product->id % count($gradients);
            @endphp
            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,{{ $gradients[$gi] }});font-size:100px;">🍪</div>
        @endif
    </div>
    <div class="product-info">
        <div class="category">{{ $product->category->name }}</div>
        <h1>{{ $product->name }}</h1>
        <div class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
        <div class="description">{{ $product->description }}</div>

        <div class="meta">
            <div class="meta-item"><strong>🥗 Diet:</strong>
                @if($product->dietary_tags)
                    @foreach($product->getDietaryTagsArray() as $tag)
                        {{ $tag == 'low_calorie' ? 'Low Calorie' : ($tag == 'gluten_free' ? 'Gluten-Free' : 'High Protein') }}
                        @if(!$loop->last), @endif
                    @endforeach
                @else
                    -
                @endif
            </div>
            <div class="meta-item"><strong>📦 Stok:</strong> {{ $product->stock }}</div>
            <div class="meta-item"><strong>🔥 Terjual:</strong> {{ $product->sold_count }}</div>
        </div>

        @auth
            @if(!Auth::user()->isAdmin())
            <form method="POST" action="/cart/add" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="number" name="quantity" class="qty-input" value="1" min="1" max="{{ $product->stock }}">
                <button type="submit" class="btn btn-orange" style="padding:12px 28px;font-size:16px;">🛒 Tambah ke Keranjang</button>
            </form>
            @else
            <p style="color:#999;font-size:14px;padding:12px 0;">🔒 Halaman untuk pembeli. <a href="/admin/dashboard" style="color:#FF8C00;">Kembali ke Admin</a></p>
            @endif
        @else
        <a href="/login?redirect={{ url()->full() }}" class="btn btn-orange" style="padding:12px 28px;font-size:16px;">🛒 Masuk untuk Membeli</a>
        @endauth
        <div class="stock-info">Tersedia {{ $product->stock }} unit</div>
    </div>
</div>

@if($relatedProducts->isNotEmpty())
<div class="related-section">
    <h2>Produk Terkait</h2>
    <div class="product-grid">
        @foreach($relatedProducts as $product)
        <div class="product-card">
            <a href="/shop/{{ $product->slug }}">
                <div class="img-wrap">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        @php
                            $gradients = ['#FF8C00,#ffa940','#e74c3c,#f39c12','#2ecc71,#27ae60','#3498db,#2980b9','#9b59b6,#8e44ad','#1abc9c,#16a085','#e67e22,#d35400','#FF6B6B,#ee5a24'];
                            $gi = $product->id % count($gradients);
                            $icons = ['🍪','🍫','🥨','🧃','🥜','🍩','🧁','🍿'];
                            $ii = $product->id % count($icons);
                        @endphp
                        <div class="img-placeholder" style="background:linear-gradient(135deg,{{ $gradients[$gi] }});">
                            {{ $icons[$ii] }}
                            <span>{{ $product->category->name }}</span>
                        </div>
                    @endif
                    @if($product->dietary_tags)
                    <div class="dietary-badge">
                        @foreach($product->getDietaryTagsArray() as $tag)
                            {{ $tag == 'low_calorie' ? '🥗' : ($tag == 'gluten_free' ? '🌾' : '💪') }}
                        @endforeach
                    </div>
                    @endif
                </div>
            </a>
            <div class="info">
                <div class="category">{{ $product->category->name }}</div>
                <a href="/shop/{{ $product->slug }}">
                    <h3>{{ $product->name }}</h3>
                </a>
                <div class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                <div class="actions">
                    @auth
                        @if(!Auth::user()->isAdmin())
                        <form method="POST" action="/cart/add">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-orange btn-sm btn-block">🛒 + Keranjang</button>
                        </form>
                        @else
                        <a href="/shop/{{ $product->slug }}" class="btn btn-secondary btn-sm btn-block">🔍 Lihat</a>
                        @endif
                    @else
                    <a href="/login?redirect=/shop/{{ $product->slug }}" class="btn btn-orange btn-sm btn-block">🛒 + Keranjang</a>
                    @endauth
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection

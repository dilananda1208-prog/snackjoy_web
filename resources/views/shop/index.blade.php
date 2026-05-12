@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<style>
    .hero {
        background: linear-gradient(135deg, #FF8C00, #ffa940);
        border-radius: 20px;
        padding: 60px;
        margin: 10px 0 40px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .hero::before {
        content: '🍪';
        position: absolute;
        right: 40px;
        bottom: 20px;
        font-size: 150px;
        opacity: 0.15;
    }
    .hero h1 { font-size: 42px; font-weight: 800; margin-bottom: 12px; }
    .hero p { font-size: 18px; opacity: 0.9; margin-bottom: 24px; max-width: 500px; }
    .hero .btn-white:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.2); }

    .smart-filter {
        background: #fff;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 40px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        border: 1px solid #eee;
    }
    .smart-filter h2 {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .filter-tags {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    .filter-tag {
        padding: 10px 24px;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        border: 2px solid #eee;
        background: #fff;
        color: #555;
    }
    .filter-tag:hover {
        border-color: #FF8C00;
        color: #FF8C00;
    }
    .filter-tag.active {
        background: #FF8C00;
        color: #fff;
        border-color: #FF8C00;
    }
    .filter-tag .emoji { margin-right: 6px; }

    .section { margin-bottom: 50px; }
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .section-header h2 { font-size: 24px; font-weight: 700; color: #1a1a2e; }
    .section-header a {
        color: #FF8C00;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    .empty-state .icon { font-size: 64px; margin-bottom: 16px; }
    .empty-state h3 { font-size: 20px; color: #1a1a2e; margin-bottom: 8px; }
    .empty-state p { color: #666; }
</style>

<div class="hero">
    <h1>Temukan Snack Impianmu! 🍪</h1>
    <p>Jelajahi ribuan camilan lezat dengan Smart Filter. Cari berdasarkan preferensi dietmu - Low Calorie, Gluten-Free, atau High Protein!</p>
    <a href="/shop" class="btn btn-white" style="padding:14px 28px;font-weight:700;">Mulai Belanja →</a>
</div>

<div class="smart-filter">
    <h2>🔍 Smart Filter</h2>
    <p style="color:#666;margin-bottom:16px;font-size:14px;">Cari snack berdasarkan preferensi diet spesifikmu:</p>
    <div class="filter-tags">
        <a href="/shop" class="filter-tag {{ !request('dietary') ? 'active' : '' }}">✨ Semua</a>
        <a href="/shop?dietary=low_calorie" class="filter-tag {{ request('dietary') == 'low_calorie' ? 'active' : '' }}"><span class="emoji">🥗</span> Low Calorie</a>
        <a href="/shop?dietary=gluten_free" class="filter-tag {{ request('dietary') == 'gluten_free' ? 'active' : '' }}"><span class="emoji">🌾</span> Gluten-Free</a>
        <a href="/shop?dietary=high_protein" class="filter-tag {{ request('dietary') == 'high_protein' ? 'active' : '' }}"><span class="emoji">💪</span> High Protein</a>
    </div>
</div>

@if($bestSellers->isNotEmpty())
<div class="section">
    <div class="section-header">
        <h2>🔥 Best Seller</h2>
        <a href="/shop?sort=best_seller">Lihat Semua →</a>
    </div>
    <div class="product-grid">
        @foreach($bestSellers as $product)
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
                    <div class="sold-badge">🔥 {{ $product->sold_count }} terjual</div>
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
</div>@endif

<div class="section">
    <div class="section-header">
        <h2>🆕 Produk Terbaru</h2>
        <a href="/shop">Lihat Semua →</a>
    </div>
    <div class="product-grid">
        @foreach($products as $product)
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

@if($products->isEmpty())
<div class="empty-state">
    <div class="icon">🍪</div>
    <h3>Belum ada produk</h3>
    <p>Produk akan segera hadir. Pantau terus SnackJoy!</p>
</div>
@endif
@endsection

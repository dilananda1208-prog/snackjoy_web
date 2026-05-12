@extends('layouts.app')

@section('title', 'Belanja')

@section('content')
<style>
    .shop-layout { display: flex; gap: 30px; }
    .shop-sidebar {
        width: 260px;
        flex-shrink: 0;
    }
    .shop-main { flex: 1; }
    .filter-section {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #eee;
        position: sticky;
        top: 100px;
    }
    .filter-section h3 {
        font-size: 16px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 16px;
    }
    .filter-group { margin-bottom: 20px; }
    .filter-group h4 {
        font-size: 13px;
        font-weight: 600;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }
    .filter-group a {
        display: block;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 14px;
        color: #555;
        transition: all 0.2s;
        margin-bottom: 2px;
    }
    .filter-group a:hover { background: #fff3e0; color: #FF8C00; }
    .filter-group a.active { background: #FF8C00; color: #fff; font-weight: 600; }
    .shop-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .shop-header h1 { font-size: 24px; font-weight: 700; color: #1a1a2e; }
    .shop-header .result-count { font-size: 14px; color: #666; }
    .sort-select {
        padding: 8px 14px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 14px;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        outline: none;
    }
    .sort-select:focus { border-color: #FF8C00; }

    @media (max-width: 768px) {
        .shop-layout { flex-direction: column; }
        .shop-sidebar { width: 100%; }
        .filter-section { position: static; }
    }
</style>

<div class="shop-layout">
    <aside class="shop-sidebar">
        <div class="filter-section">
            <h3>🔍 Filter</h3>
            <div class="filter-group">
                <h4>Kategori</h4>
                <a href="{{ route('shop', request()->except('category')) }}" class="{{ !$selectedCategory ? 'active' : '' }}">Semua</a>
                @foreach($categories as $category)
                    <a href="{{ route('shop', array_merge(request()->query(), ['category' => $category->id])) }}"
                       class="{{ $selectedCategory == $category->id ? 'active' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
            <div class="filter-group">
                <h4>🧠 Smart Filter</h4>
                <a href="{{ route('shop', request()->except('dietary')) }}" class="{{ !$selectedDietary ? 'active' : '' }}">✨ Semua</a>
                <a href="{{ route('shop', array_merge(request()->query(), ['dietary' => 'low_calorie'])) }}"
                   class="{{ $selectedDietary == 'low_calorie' ? 'active' : '' }}">🥗 Low Calorie</a>
                <a href="{{ route('shop', array_merge(request()->query(), ['dietary' => 'gluten_free'])) }}"
                   class="{{ $selectedDietary == 'gluten_free' ? 'active' : '' }}">🌾 Gluten-Free</a>
                <a href="{{ route('shop', array_merge(request()->query(), ['dietary' => 'high_protein'])) }}"
                   class="{{ $selectedDietary == 'high_protein' ? 'active' : '' }}">💪 High Protein</a>
            </div>
        </div>
    </aside>

    <div class="shop-main">
        <div class="shop-header">
            <div>
                <h1>Semua Produk</h1>
                <div class="result-count">{{ $products->total() }} produk ditemukan</div>
            </div>
            <form method="GET" action="{{ route('shop') }}">
                @foreach(request()->except('sort') as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                <select name="sort" class="sort-select" onchange="this.form.submit()">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="best_seller" {{ request('sort') == 'best_seller' ? 'selected' : '' }}>Terlaris</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama: A-Z</option>
                    <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama: Z-A</option>
                </select>
            </form>
        </div>

        @if($products->isEmpty())
            <div style="text-align:center;padding:60px 20px;">
                <div style="font-size:64px;margin-bottom:16px;">🔍</div>
                <h3 style="font-size:20px;color:#1a1a2e;margin-bottom:8px;">Produk tidak ditemukan</h3>
                <p style="color:#666;">Coba ubah filter atau kata kunci pencarianmu</p>
            </div>
        @endif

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
                    <div style="font-size:12px;color:#999;margin-top:4px;">Stok: {{ $product->stock }}</div>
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
                        <a href="/login?redirect={{ url()->full() }}" class="btn btn-orange btn-sm btn-block">🛒 + Keranjang</a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="pagination">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection

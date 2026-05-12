<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SnackJoy') - SnackJoy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        a { text-decoration: none; color: inherit; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        .navbar {
            background: #FF8C00;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(255, 140, 0, 0.3);
        }
        .navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 800;
            color: #fff;
        }
        .navbar-brand .brand-icon {
            width: 40px;
            height: 40px;
            background: #fff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }
        .nav-search {
            flex: 1;
            max-width: 400px;
            margin: 0 30px;
        }
        .nav-search form {
            display: flex;
            background: rgba(255,255,255,0.2);
            border-radius: 25px;
            overflow: hidden;
            border: 2px solid rgba(255,255,255,0.3);
            transition: all 0.3s;
        }
        .nav-search form:focus-within {
            border-color: #fff;
            background: rgba(255,255,255,0.3);
        }
        .nav-search input {
            flex: 1;
            border: none;
            background: transparent;
            padding: 10px 18px;
            font-size: 14px;
            color: #fff;
            outline: none;
            font-family: 'Inter', sans-serif;
        }
        .nav-search input::placeholder { color: rgba(255,255,255,0.7); }
        .nav-search button {
            border: none;
            background: transparent;
            padding: 10px 18px;
            cursor: pointer;
            color: #fff;
            font-size: 16px;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-links a {
            color: #fff;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .nav-links a:hover { background: rgba(255,255,255,0.2); }
        .nav-links .cart-link {
            position: relative;
            background: rgba(255,255,255,0.15);
        }
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #fff;
            color: #FF8C00;
            font-size: 11px;
            font-weight: 700;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-login {
            background: #fff;
            color: #FF8C00 !important;
            font-weight: 600 !important;
        }
        .btn-login:hover { background: #f0f0f0 !important; }

        .page-content { flex: 1; padding: 30px 0; }

        .footer {
            background: #1a1a2e;
            color: rgba(255,255,255,0.7);
            padding: 50px 0 30px;
            margin-top: auto;
        }
        .footer .container {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
        }
        .footer h3 {
            color: #fff;
            font-size: 18px;
            margin-bottom: 18px;
        }
        .footer p { line-height: 1.8; font-size: 14px; }
        .footer ul { list-style: none; }
        .footer ul li { margin-bottom: 10px; }
        .footer ul li a { color: rgba(255,255,255,0.7); font-size: 14px; transition: color 0.3s; }
        .footer ul li a:hover { color: #FF8C00; }
        .footer-brand {
            font-size: 24px;
            font-weight: 800;
            color: #FF8C00;
            margin-bottom: 12px;
        }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 40px;
            padding-top: 20px;
            text-align: center;
            font-size: 13px;
        }

        .alert {
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .section-title {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 8px;
            color: #1a1a2e;
        }
        .section-subtitle {
            font-size: 15px;
            color: #666;
            margin-bottom: 30px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 24px;
        }
        .product-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s;
            border: 1px solid #eee;
            position: relative;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .product-card .img-wrap {
            height: 220px;
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            position: relative;
            overflow: hidden;
        }
        .product-card .img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
        }
        .product-card .img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 56px;
            flex-direction: column;
            gap: 4px;
        }
        .product-card .img-placeholder span {
            font-size: 12px;
            font-weight: 600;
            color: rgba(0,0,0,0.4);
        }
        .product-card .dietary-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #FF8C00;
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
        }
        .product-card .sold-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(0,0,0,0.6);
            color: #fff;
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 20px;
        }
        .product-card .info {
            padding: 18px;
        }
        .product-card .info .category {
            font-size: 12px;
            color: #FF8C00;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .product-card .info h3 {
            font-size: 17px;
            font-weight: 600;
            margin: 6px 0;
            color: #1a1a2e;
        }
        .product-card .info .price {
            font-size: 20px;
            font-weight: 800;
            color: #FF8C00;
        }
        .product-card .info .actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }
        .product-card .info .actions form { flex: 1; }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-family: 'Inter', sans-serif;
        }
        .btn-orange {
            background: #FF8C00;
            color: #fff;
        }
        .btn-orange:hover { background: #e67e00; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(255,140,0,0.3); }
        .btn-outline {
            background: transparent;
            border: 2px solid #FF8C00;
            color: #FF8C00;
        }
        .btn-outline:hover { background: #FF8C00; color: #fff; }
        .btn-white {
            background: #fff;
            color: #FF8C00;
        }
        .btn-white:hover { background: #f0f0f0; }
        .btn-sm { padding: 8px 14px; font-size: 13px; }
        .btn-block { width: 100%; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #c82333; }
        .btn-secondary { background: #6c757d; color: #fff; }
        .btn-secondary:hover { background: #5a6268; }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 40px;
        }
        .pagination a, .pagination span {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
        }
        .pagination a {
            background: #fff;
            border: 1px solid #ddd;
            color: #333;
            transition: all 0.3s;
        }
        .pagination a:hover {
            border-color: #FF8C00;
            color: #FF8C00;
        }
        .pagination .active span {
            background: #FF8C00;
            color: #fff;
            border: 1px solid #FF8C00;
        }

        @media (max-width: 768px) {
            .navbar .container { flex-wrap: wrap; gap: 12px; }
            .nav-search { order: 3; max-width: 100%; margin: 0; flex: 0 0 100%; }
            .nav-links a { padding: 6px 10px; font-size: 13px; }
            .product-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }
            .footer .container { grid-template-columns: 1fr 1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/" class="navbar-brand">
                <div class="brand-icon">🍪</div>
                SnackJoy
            </a>
            <div class="nav-search">
                <form action="/shop" method="GET">
                    <input type="text" name="search" placeholder="Cari snack favoritmu..." value="{{ request('search') }}">
                    <button type="submit">🔍</button>
                </form>
            </div>
            <div class="nav-links">
                <a href="/">Beranda</a>
                <a href="/shop">Belanja</a>
                @auth
                    @if(!Auth::user()->isAdmin())
                    <a href="/cart" class="cart-link">
                        🛒 Keranjang
                        @php
                            $cartCount = \App\Models\CartItem::where('user_id', Auth::id())->sum('quantity');
                        @endphp
                        @if($cartCount > 0)
                            <span class="cart-badge">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <a href="/orders">📦 Pesanan</a>
                    @else
                    <a href="/admin/dashboard" style="background:rgba(255,255,255,0.2);">🔧 Admin Panel</a>
                    @endif
                    <form method="POST" action="/logout" style="display:inline">
                        @csrf
                        <button type="submit" style="background:none;border:none;color:#fff;cursor:pointer;padding:8px 16px;border-radius:10px;font-weight:500;font-size:14px;font-family:'Inter',sans-serif;display:flex;align-items:center;gap:6px;">🚪 Keluar</button>
                    </form>
                @else
                    <a href="/login" class="btn-login">Masuk</a>
                    <a href="/register" style="background:rgba(255,255,255,0.2);">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="page-content">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div>
                <div class="footer-brand">🍪 SnackJoy</div>
                <p>Platform penjualan snack terpercaya dengan Smart Filter. Temukan camilan sesuai preferensi dietmu dengan mudah dan cepat.</p>
            </div>
            <div>
                <h3>Belanja</h3>
                <ul>
                    <li><a href="/shop">Semua Produk</a></li>
                    <li><a href="/shop?dietary=low_calorie">Low Calorie</a></li>
                    <li><a href="/shop?dietary=gluten_free">Gluten-Free</a></li>
                    <li><a href="/shop?dietary=high_protein">High Protein</a></li>
                </ul>
            </div>
            <div>
                <h3>Bantuan</h3>
                <ul>
                    <li><a href="#">Cara Belanja</a></li>
                    <li><a href="#">Pengiriman</a></li>
                    <li><a href="#">Pembayaran</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h3>Kontak</h3>
                <ul>
                    <li>📧 hello@snackjoy.id</li>
                    <li>📱 0812-3456-7890</li>
                    <li>📍 Jakarta, Indonesia</li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="footer-bottom">
                &copy; {{ date('Y') }} SnackJoy. All rights reserved. Dibuat dengan ❤️
            </div>
        </div>
    </footer>
</body>
</html>

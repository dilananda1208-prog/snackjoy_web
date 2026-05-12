@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#fff3e0;color:#FF8C00;">📦</div>
        <div class="stat-info">
            <h3>{{ $totalProducts }}</h3>
            <p>Total Produk</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#e3f2fd;color:#1976d2;">📋</div>
        <div class="stat-info">
            <h3>{{ $totalOrders }}</h3>
            <p>Total Pesanan</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#e8f5e9;color:#388e3c;">💰</div>
        <div class="stat-info">
            <h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <p>Total Pendapatan</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fce4ec;color:#d32f2f;">👥</div>
        <div class="stat-info">
            <h3>{{ $totalUsers }}</h3>
            <p>Total Pembeli</p>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:30px;">
    <div class="card">
        <div class="card-title">🔥 Produk Terlaris</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Terjual</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bestSellers as $product)
                    <tr>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ $product->sold_count }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;color:#999;">Belum ada data penjualan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-title">📊 Pendapatan per Kategori</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($revenueByCategory as $cat)
                    <tr>
                        <td><strong>{{ $cat->name }}</strong></td>
                        <td>Rp {{ number_format($cat->total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="2" style="text-align:center;color:#999;">Belum ada data penjualan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <div class="card">
        <div class="card-title">📈 Pendapatan Bulanan</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($monthlyRevenue as $mr)
                    <tr>
                        <td>{{ DateTime::createFromFormat('!m', $mr->month)->format('F') }}</td>
                        <td>{{ $mr->year }}</td>
                        <td><strong>Rp {{ number_format($mr->total, 0, ',', '.') }}</strong></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;color:#999;">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-title">🕐 Pesanan Terbaru</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pesanan</th>
                        <th>Pembeli</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->user->name }}</td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td><span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;color:#999;">Belum ada pesanan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div style="margin-top:24px;text-align:right;">
    <a href="/admin/reports/pdf" class="btn btn-orange" style="padding:12px 24px;">📄 Download Laporan Penjualan PDF</a>
</div>
@endsection

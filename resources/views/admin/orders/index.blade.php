@extends('admin.layouts.admin')

@section('title', 'Pesanan')

@section('content')
<div style="margin-bottom:24px;">
    <p style="color:#666;">Total {{ $orders->count() }} pesanan</p>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pembeli</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><strong>{{ $order->order_number }}</strong></td>
                    <td>{{ $order->user->name }}</td>
                    <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                    <td>{{ $order->payment_method == 'transfer' ? 'Transfer' : 'COD' }}</td>
                    <td>
                        @if($order->payment_method == 'transfer' && $order->payment_proof)
                            <span style="color:#28a745;font-weight:600;">✅ Ada</span>
                        @elseif($order->payment_method == 'transfer')
                            <span style="color:#dc3545;font-weight:600;">❌ Belum</span>
                        @else
                            -
                        @endif
                    </td>
                    <td><span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td><a href="/admin/orders/{{ $order->id }}" class="btn btn-primary btn-sm">Detail</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:40px;color:#999;">Belum ada pesanan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

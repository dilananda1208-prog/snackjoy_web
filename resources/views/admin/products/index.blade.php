@extends('admin.layouts.admin')

@section('title', 'Produk')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <p style="color:#666;">Total {{ $products->count() }} produk</p>
    <a href="/admin/products/create" class="btn btn-orange">+ Tambah Produk</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Terjual</th>
                    <th>Diet</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:40px;height:40px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:20px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,#fff3e0,#ffe0b2);">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" style="width:100%;height:100%;object-fit:cover;">
                                @else
                                    🍪
                                @endif
                            </div>
                            <strong>{{ $product->name }}</strong>
                        </div>
                    </td>
                    <td>{{ $product->category->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->sold_count }}</td>
                    <td>
                        @if($product->dietary_tags)
                            @foreach($product->getDietaryTagsArray() as $tag)
                                <span style="display:inline-block;padding:2px 8px;border-radius:12px;font-size:11px;background:#fff3e0;color:#FF8C00;margin:1px;">{{ $tag }}</span>
                            @endforeach
                        @else
                            <span style="color:#999;">-</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="/admin/products/{{ $product->id }}/edit" class="btn btn-primary btn-sm">Edit</a>
                            <form method="POST" action="/admin/products/{{ $product->id }}" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:#999;">
                        Belum ada produk. <a href="/admin/products/create" style="color:#FF8C00;font-weight:600;">Tambah produk sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

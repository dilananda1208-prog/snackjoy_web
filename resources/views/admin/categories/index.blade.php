@extends('admin.layouts.admin')

@section('title', 'Kategori')

@section('content')
<div style="display:grid;grid-template-columns:360px 1fr;gap:24px;align-items:start;">
    <div class="card">
        <div class="card-title">Tambah Kategori</div>
        <form method="POST" action="/admin/categories">
            @csrf
            <div class="form-group">
                <label for="name">Nama Kategori</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Contoh: Keripik" required>
            </div>
            <div class="form-group">
                <label for="description">Deskripsi (Opsional)</label>
                <textarea name="description" id="description" class="form-control" placeholder="Deskripsi kategori" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-orange btn-block">Simpan</button>
        </form>
    </div>

    <div class="card">
        <div class="card-title">Semua Kategori</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td>{{ $category->products_count }} produk</td>
                        <td>
                            <form method="POST" action="/admin/categories/{{ $category->id }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" {{ $category->products_count > 0 ? 'disabled style=opacity:0.5;cursor:not-allowed;' : '' }}>Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@extends('admin.layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<div class="card form-card">
    <form method="POST" action="/admin/products/{{ $product->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Nama Produk</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            @error('name') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (old('category_id', $product->category_id) == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="price">Harga (Rp)</label>
                <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
            </div>
        </div>
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea name="description" id="description" class="form-control" required>{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="stock">Stok</label>
                <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0" required>
            </div>
            <div class="form-group">
                <label for="dietary_tags">Dietary Tags</label>
                <select name="dietary_tags" id="dietary_tags" class="form-control">
                    <option value="">Tidak Ada</option>
                    <option value="low_calorie" {{ (old('dietary_tags', $product->dietary_tags) == 'low_calorie') ? 'selected' : '' }}>Low Calorie</option>
                    <option value="gluten_free" {{ (old('dietary_tags', $product->dietary_tags) == 'gluten_free') ? 'selected' : '' }}>Gluten-Free</option>
                    <option value="high_protein" {{ (old('dietary_tags', $product->dietary_tags) == 'high_protein') ? 'selected' : '' }}>High Protein</option>
                    <option value="low_calorie,gluten_free" {{ (old('dietary_tags', $product->dietary_tags) == 'low_calorie,gluten_free') ? 'selected' : '' }}>Low Calorie + Gluten-Free</option>
                    <option value="low_calorie,high_protein" {{ (old('dietary_tags', $product->dietary_tags) == 'low_calorie,high_protein') ? 'selected' : '' }}>Low Calorie + High Protein</option>
                    <option value="gluten_free,high_protein" {{ (old('dietary_tags', $product->dietary_tags) == 'gluten_free,high_protein') ? 'selected' : '' }}>Gluten-Free + High Protein</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="image">Gambar Produk</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            @if($product->image)
                <div style="margin-top:8px;">
                    <img src="{{ asset('storage/' . $product->image) }}" style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
                </div>
            @endif
            @error('image') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
        </div>
        <div style="display:flex;gap:12px;margin-top:24px;">
            <button type="submit" class="btn btn-orange">Update Produk</button>
            <a href="/admin/products" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

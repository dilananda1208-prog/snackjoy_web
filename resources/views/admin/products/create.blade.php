@extends('admin.layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<div class="card form-card">
    <form method="POST" action="/admin/products" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="name">Nama Produk</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
            @error('name') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="price">Harga (Rp)</label>
                <input type="number" name="price" id="price" class="form-control" value="{{ old('price') }}" step="0.01" min="0" required>
                @error('price') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea name="description" id="description" class="form-control" required>{{ old('description') }}</textarea>
            @error('description') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="stock">Stok</label>
                <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', 0) }}" min="0" required>
                @error('stock') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="dietary_tags">Dietary Tags</label>
                <select name="dietary_tags" id="dietary_tags" class="form-control">
                    <option value="">Tidak Ada</option>
                    <option value="low_calorie" {{ old('dietary_tags') == 'low_calorie' ? 'selected' : '' }}>Low Calorie</option>
                    <option value="gluten_free" {{ old('dietary_tags') == 'gluten_free' ? 'selected' : '' }}>Gluten-Free</option>
                    <option value="high_protein" {{ old('dietary_tags') == 'high_protein' ? 'selected' : '' }}>High Protein</option>
                    <option value="low_calorie,gluten_free" {{ old('dietary_tags') == 'low_calorie,gluten_free' ? 'selected' : '' }}>Low Calorie + Gluten-Free</option>
                    <option value="low_calorie,high_protein" {{ old('dietary_tags') == 'low_calorie,high_protein' ? 'selected' : '' }}>Low Calorie + High Protein</option>
                    <option value="gluten_free,high_protein" {{ old('dietary_tags') == 'gluten_free,high_protein' ? 'selected' : '' }}>Gluten-Free + High Protein</option>
                </select>
                @error('dietary_tags') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="form-group">
            <label for="image">Gambar Produk</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            @error('image') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
        </div>
        <div style="display:flex;gap:12px;margin-top:24px;">
            <button type="submit" class="btn btn-orange">Simpan Produk</button>
            <a href="/admin/products" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

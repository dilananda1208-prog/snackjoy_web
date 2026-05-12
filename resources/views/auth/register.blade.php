@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div style="max-width:420px;margin:40px auto;">
    <div style="background:#fff;border-radius:20px;padding:40px;box-shadow:0 4px 20px rgba(0,0,0,0.08);border:1px solid #eee;">
        <div style="text-align:center;margin-bottom:30px;">
            <div style="width:60px;height:60px;background:#FF8C00;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:30px;margin:0 auto 12px;">🍪</div>
            <h1 style="font-size:24px;font-weight:800;color:#1a1a2e;">Daftar</h1>
            <p style="color:#666;font-size:14px;margin-top:4px;">Buat akun SnackJoy-mu sekarang!</p>
        </div>

        <form method="POST" action="/register">
            @csrf
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                @error('name') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="Masukkan email" required>
                @error('email') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter" required>
                @error('password') <div style="color:#dc3545;font-size:13px;margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ulangi password" required>
            </div>
            <button type="submit" class="btn btn-orange btn-block" style="padding:14px;">Daftar</button>
        </form>

        <div style="text-align:center;margin-top:20px;font-size:14px;color:#666;">
            Sudah punya akun? <a href="/login" style="color:#FF8C00;font-weight:600;">Masuk</a>
        </div>
    </div>
</div>

<style>
    .form-group { margin-bottom: 18px; }
    .form-group label { display: block; font-size: 14px; font-weight: 600; color: #333; margin-bottom: 6px; }
    .form-control {
        width: 100%; padding: 12px 14px; border: 2px solid #e0e0e0; border-radius: 10px;
        font-size: 14px; font-family: 'Inter', sans-serif; transition: border-color 0.3s; outline: none;
    }
    .form-control:focus { border-color: #FF8C00; }
</style>
@endsection

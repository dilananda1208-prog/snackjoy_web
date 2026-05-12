@extends('admin.layouts.admin')

@section('title', 'Pengguna')

@section('content')
<p style="color:#666;margin-bottom:24px;">Total {{ $users->count() }} pengguna</p>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span style="display:inline-block;padding:3px 12px;border-radius:12px;font-size:12px;font-weight:600;{{ $user->role == 'admin' ? 'background:#1a1a2e;color:#fff;' : 'background:#e3f2fd;color:#1976d2;' }}">
                            {{ $user->role == 'admin' ? 'Admin' : 'Buyer' }}
                        </span>
                    </td>
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <form method="POST" action="/admin/users/{{ $user->id }}/role" style="display:flex;gap:6px;align-items:center;">
                            @csrf
                            @method('PUT')
                            <select name="role" class="form-control" style="width:100px;padding:6px 10px;font-size:13px;" onchange="this.form.submit()">
                                <option value="buyer" {{ $user->role == 'buyer' ? 'selected' : '' }}>Buyer</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    <div class="admin-heading">
        <div>
            <h1>Pengguna</h1>
            <p>Kelola akun administrator dan role publik.</p>
        </div>
        <a class="admin-button admin-button-primary" href="{{ route('admin.users.create') }}">Tambah Pengguna</a>
    </div>

    @if (session('success'))
        <div class="admin-alert admin-alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="admin-alert admin-alert-error">{{ $errors->first() }}</div>
    @endif

    <section class="admin-panel">
        <form method="GET" action="{{ route('admin.users.index') }}" class="admin-search">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email">
            <button type="submit" class="admin-button admin-button-secondary">Cari</button>
        </form>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="role-badge {{ $user->role }}">{{ $user->role }}</span></td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.users.edit', $user) }}">Edit</a>
                                    @if (! $user->is(auth()->user()))
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="admin-empty">Tidak ada pengguna ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-pagination">{{ $users->links() }}</div>
    </section>
@endsection

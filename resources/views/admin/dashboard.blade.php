@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="admin-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Ringkasan data situs Desa Singajaya.</p>
        </div>
    </div>

    <section class="admin-stats" aria-label="Ringkasan akun">
        <article class="admin-stat">
            <span>Total Akun</span>
            <strong>{{ $totalUsers }}</strong>
        </article>
        <article class="admin-stat">
            <span>Administrator</span>
            <strong>{{ $totalAdmins }}</strong>
        </article>
        <article class="admin-stat">
            <span>Akun Publik</span>
            <strong>{{ $totalPublicAccounts }}</strong>
        </article>
    </section>

    <section class="admin-panel">
        <div class="admin-panel-heading">
            <h2>Akun Terbaru</h2>
            <a href="{{ route('admin.users.index') }}">Lihat semua</a>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Bergabung</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestUsers as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="role-badge {{ $user->role }}">{{ $user->role }}</span></td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="admin-empty">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="admin-heading">
        <div>
            <h1>Tambah Pengguna</h1>
            <p>Buat akun baru; website publik tetap dapat diakses tanpa login.</p>
        </div>
    </div>

    <section class="admin-panel admin-form-panel">
        <form method="POST" action="{{ route('admin.users.store') }}" class="admin-form">
            @csrf
            @include('admin.users.form', ['submitLabel' => 'Tambah Pengguna'])
        </form>
    </section>
@endsection

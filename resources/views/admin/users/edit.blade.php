@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="admin-heading">
        <div>
            <h1>Edit Pengguna</h1>
            <p>Perbarui informasi akun pengguna.</p>
        </div>
    </div>

    <section class="admin-panel admin-form-panel">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="admin-form">
            @csrf
            @method('PUT')
            @include('admin.users.form', ['submitLabel' => 'Simpan Perubahan'])
        </form>
    </section>
@endsection

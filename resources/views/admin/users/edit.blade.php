@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-5">
        <div>
            <h1 class="m-0 text-[30px] text-[#26352b]">Edit Pengguna</h1>
            <p class="mb-0 mt-1 text-[#7e8981]">Perbarui informasi akun pengguna.</p>
        </div>
    </div>

    <section class="rounded-lg border border-[#e2e8e3] bg-white p-6">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="grid gap-2.5">
            @csrf
            @method('PUT')
            @include('admin.users.form', ['submitLabel' => 'Simpan Perubahan'])
        </form>
    </section>
@endsection

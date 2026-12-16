@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-5">
        <div>
            <h1 class="m-0 text-[30px] text-[#26352b]">Tambah Pengguna</h1>
            <p class="mb-0 mt-1 text-[#7e8981]">Buat akun baru; website publik tetap dapat diakses tanpa login.</p>
        </div>
    </div>

    <section class="rounded-lg border border-[#e2e8e3] bg-white p-6">
        <form method="POST" action="{{ route('admin.users.store') }}" class="grid gap-2.5">
            @csrf
            @include('admin.users.form', ['submitLabel' => 'Tambah Pengguna'])
        </form>
    </section>
@endsection

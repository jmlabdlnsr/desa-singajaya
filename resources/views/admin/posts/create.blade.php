@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-5">
        <div>
            <h1 class="m-0 text-[30px] text-[#26352b]">Tambah Berita</h1>
            <p class="mb-0 mt-1 text-[#7e8981]">Tambahkan informasi atau kegiatan Desa Singajaya.</p>
        </div>
    </div>

    <section class="rounded-lg border border-[#e2e8e3] bg-white p-6">
        <form method="POST" action="{{ route('admin.posts.store') }}" class="grid gap-2.5" enctype="multipart/form-data">
            @csrf
            @include('admin.posts.form', ['submitLabel' => 'Tambah Berita'])
        </form>
    </section>
@endsection

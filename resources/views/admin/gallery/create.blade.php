@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-5">
        <div>
            <h1 class="m-0 text-[30px] text-[#26352b]">Tambah Foto Galeri</h1>
            <p class="mb-0 mt-1 text-[#7e8981]">Unggah foto kegiatan atau keindahan desa.</p>
        </div>
    </div>

    <section class="rounded-lg border border-[#e2e8e3] bg-white p-6">
        <form method="POST" action="{{ route('admin.gallery.store') }}" class="grid gap-2.5" enctype="multipart/form-data">
            @csrf
            @include('admin.gallery.form', ['submitLabel' => 'Tambah Foto'])
        </form>
    </section>
@endsection

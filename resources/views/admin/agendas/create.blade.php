@extends('layouts.admin')

@section('title', 'Tambah Agenda')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-5">
        <div>
            <h1 class="m-0 text-[30px] text-[#26352b]">Tambah Agenda</h1>
            <p class="mb-0 mt-1 text-[#7e8981]">Tambahkan jadwal kegiatan desa.</p>
        </div>
    </div>

    <section class="rounded-lg border border-[#e2e8e3] bg-white p-6">
        <form method="POST" action="{{ route('admin.agendas.store') }}" class="grid gap-2.5">
            @csrf
            @include('admin.agendas.form', ['submitLabel' => 'Tambah Agenda'])
        </form>
    </section>
@endsection

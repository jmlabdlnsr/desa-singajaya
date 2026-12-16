@extends('layouts.admin')

@section('title', 'Galeri')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-5 max-[640px]:flex-col max-[640px]:items-start">
        <div>
            <h1 class="m-0 text-[30px] text-[#26352b]">Galeri</h1>
            <p class="mb-0 mt-1 text-[#7e8981]">Kelola foto kegiatan dan keindahan desa.</p>
        </div>
        <a class="inline-flex min-h-[42px] items-center justify-center rounded-md bg-[#4c8a58] px-4 text-[13px] font-semibold text-white hover:bg-[#397244]" href="{{ route('admin.gallery.create') }}">Tambah Foto</a>
    </div>

    @if (session('success'))
        <div class="mb-[18px] rounded-md border border-[#bee0c4] bg-[#edf8ef] px-3.5 py-3 text-[13px] text-[#397244]">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-[18px] rounded-md border border-[#eccbc4] bg-[#fff2ef] px-3.5 py-3 text-[13px] text-[#a84d40]">{{ $errors->first() }}</div>
    @endif

    <section class="rounded-lg border border-[#e2e8e3] bg-white">
        <form method="GET" action="{{ route('admin.gallery.index') }}" class="flex gap-2 border-b border-[#edf1ed] px-5 py-3.5">
            <input class="mb-0 h-11 w-full max-w-[340px] rounded-md border border-[#dbe3dc] px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" type="search" name="search" value="{{ request('search') }}" placeholder="Cari judul atau deskripsi">
            <button type="submit" class="inline-flex min-h-[42px] items-center justify-center rounded-md border border-[#dbe3dc] bg-white px-4 text-[13px] font-semibold text-[#59665e] hover:bg-[#f7faf7]">Cari</button>
        </form>

        <div class="grid grid-cols-3 gap-4 p-5 max-[800px]:grid-cols-1">
            @forelse ($galleryItems as $galleryItem)
                <article class="overflow-hidden rounded-lg border border-[#edf1ed]">
                    <img class="h-[180px] w-full object-cover" src="{{ asset('storage/' . $galleryItem->image) }}" alt="{{ $galleryItem->title }}">
                    <div class="grid gap-2 p-3.5">
                        <strong>{{ $galleryItem->title }}</strong>
                        <span class="inline-flex w-fit rounded-full px-2 py-1 text-[11px] font-bold uppercase {{ $galleryItem->is_published ? 'bg-[#edf5ee] text-[#397244]' : 'bg-[#f3f0e7] text-[#83734d]' }}">{{ $galleryItem->is_published ? 'Dipublikasi' : 'Draf' }}</span>
                        <small class="text-[#89958c]">Urutan: {{ $galleryItem->sort_order }}</small>
                        <div class="flex gap-3">
                            <a class="text-[#397244] hover:underline" href="{{ route('admin.gallery.edit', $galleryItem) }}">Edit</a>
                            <form class="m-0" method="POST" action="{{ route('admin.gallery.destroy', $galleryItem) }}" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="cursor-pointer border-0 bg-transparent p-0 text-[#b35e4e] hover:underline" type="submit">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-[#919b94]">Belum ada foto galeri.</p>
            @endforelse
        </div>

        <div class="p-3.5">{{ $galleryItems->links() }}</div>
    </section>
@endsection

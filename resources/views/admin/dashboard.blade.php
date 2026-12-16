@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-5 max-[640px]:flex-col max-[640px]:items-start">
        <div>
            <h1 class="m-0 text-[30px] text-[#26352b]">Dashboard</h1>
            <p class="mb-0 mt-1 text-[#7e8981]">Ringkasan data situs Desa Singajaya.</p>
        </div>
    </div>

    <section class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5" aria-label="Ringkasan akun">
        <article class="grid rounded-lg border border-[#e2e8e3] bg-white p-5"><span class="text-[13px] text-[#7e8981]">Total Akun</span><strong class="mt-2 text-[30px] text-[#397244]">{{ $totalUsers }}</strong></article>
        <article class="grid rounded-lg border border-[#e2e8e3] bg-white p-5"><span class="text-[13px] text-[#7e8981]">Administrator</span><strong class="mt-2 text-[30px] text-[#397244]">{{ $totalAdmins }}</strong></article>
        <article class="grid rounded-lg border border-[#e2e8e3] bg-white p-5"><span class="text-[13px] text-[#7e8981]">Akun Publik</span><strong class="mt-2 text-[30px] text-[#397244]">{{ $totalPublicAccounts }}</strong></article>
        <article class="grid rounded-lg border border-[#e2e8e3] bg-white p-5"><span class="text-[13px] text-[#7e8981]">Total Berita</span><strong class="mt-2 text-[30px] text-[#397244]">{{ $totalPosts }}</strong></article>
        <article class="grid rounded-lg border border-[#e2e8e3] bg-white p-5"><span class="text-[13px] text-[#7e8981]">Berita Terpublikasi</span><strong class="mt-2 text-[30px] text-[#397244]">{{ $publishedPosts }}</strong></article>
        <article class="grid rounded-lg border border-[#e2e8e3] bg-white p-5"><span class="text-[13px] text-[#7e8981]">Total Pengumuman</span><strong class="mt-2 text-[30px] text-[#397244]">{{ $totalAnnouncements }}</strong></article>
        <article class="grid rounded-lg border border-[#e2e8e3] bg-white p-5"><span class="text-[13px] text-[#7e8981]">Pengumuman Terpublikasi</span><strong class="mt-2 text-[30px] text-[#397244]">{{ $publishedAnnouncements }}</strong></article>
        <article class="grid rounded-lg border border-[#e2e8e3] bg-white p-5"><span class="text-[13px] text-[#7e8981]">Total Foto Galeri</span><strong class="mt-2 text-[30px] text-[#397244]">{{ $totalGalleryItems }}</strong></article>
        <article class="grid rounded-lg border border-[#e2e8e3] bg-white p-5"><span class="text-[13px] text-[#7e8981]">Foto Terpublikasi</span><strong class="mt-2 text-[30px] text-[#397244]">{{ $publishedGalleryItems }}</strong></article>
        <article class="grid rounded-lg border border-[#e2e8e3] bg-white p-5"><span class="text-[13px] text-[#7e8981]">Total Agenda</span><strong class="mt-2 text-[30px] text-[#397244]">{{ $totalAgendas }}</strong></article>
        <article class="grid rounded-lg border border-[#e2e8e3] bg-white p-5"><span class="text-[13px] text-[#7e8981]">Agenda Terpublikasi</span><strong class="mt-2 text-[30px] text-[#397244]">{{ $publishedAgendas }}</strong></article>
    </section>

    <section class="rounded-lg border border-[#e2e8e3] bg-white">
        <div class="flex items-center justify-between border-b border-[#edf1ed] px-5 py-[18px]">
            <h2 class="m-0 text-[17px]">Akun Terbaru</h2>
            <a class="text-[13px] text-[#4c8a58] hover:text-[#397244]" href="{{ route('admin.users.index') }}">Lihat semua</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr>
                        <th class="border-b border-[#edf1ed] bg-[#fafcfa] px-5 py-3.5 text-left text-xs font-medium text-[#7e8981]">Nama</th>
                        <th class="border-b border-[#edf1ed] bg-[#fafcfa] px-5 py-3.5 text-left text-xs font-medium text-[#7e8981]">Email</th>
                        <th class="border-b border-[#edf1ed] bg-[#fafcfa] px-5 py-3.5 text-left text-xs font-medium text-[#7e8981]">Role</th>
                        <th class="border-b border-[#edf1ed] bg-[#fafcfa] px-5 py-3.5 text-left text-xs font-medium text-[#7e8981]">Bergabung</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestUsers as $user)
                        <tr>
                            <td class="border-b border-[#edf1ed] px-5 py-3.5 text-[13px] text-[#4f5d53]">{{ $user->name }}</td>
                            <td class="border-b border-[#edf1ed] px-5 py-3.5 text-[13px] text-[#4f5d53]">{{ $user->email }}</td>
                            <td class="border-b border-[#edf1ed] px-5 py-3.5 text-[13px] text-[#4f5d53]"><span class="inline-flex rounded-full px-2 py-1 text-[11px] font-bold uppercase {{ $user->role === 'admin' ? 'bg-[#edf5ee] text-[#397244]' : 'bg-[#eef4fb] text-[#55789c]' }}">{{ $user->role }}</span></td>
                            <td class="border-b border-[#edf1ed] px-5 py-3.5 text-[13px] text-[#4f5d53]">{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-[#919b94]">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

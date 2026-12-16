@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-5 max-[640px]:flex-col max-[640px]:items-start">
        <div>
            <h1 class="m-0 text-[30px] text-[#26352b]">Pengguna</h1>
            <p class="mb-0 mt-1 text-[#7e8981]">Kelola akun administrator dan role publik.</p>
        </div>
        <a class="inline-flex min-h-[42px] items-center justify-center rounded-md bg-[#4c8a58] px-4 text-[13px] font-semibold text-white hover:bg-[#397244]" href="{{ route('admin.users.create') }}">Tambah Pengguna</a>
    </div>

    @if (session('success'))
        <div class="mb-[18px] rounded-md border border-[#bee0c4] bg-[#edf8ef] px-3.5 py-3 text-[13px] text-[#397244]">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-[18px] rounded-md border border-[#eccbc4] bg-[#fff2ef] px-3.5 py-3 text-[13px] text-[#a84d40]">{{ $errors->first() }}</div>
    @endif

    <section class="rounded-lg border border-[#e2e8e3] bg-white">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2 border-b border-[#edf1ed] px-5 py-3.5">
            <input class="mb-0 h-11 w-full max-w-[340px] rounded-md border border-[#dbe3dc] px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email">
            <button type="submit" class="inline-flex min-h-[42px] items-center justify-center rounded-md border border-[#dbe3dc] bg-white px-4 text-[13px] font-semibold text-[#59665e] hover:bg-[#f7faf7]">Cari</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr>
                        <th class="border-b border-[#edf1ed] bg-[#fafcfa] px-5 py-3.5 text-left text-xs font-medium text-[#7e8981]">Nama</th>
                        <th class="border-b border-[#edf1ed] bg-[#fafcfa] px-5 py-3.5 text-left text-xs font-medium text-[#7e8981]">Email</th>
                        <th class="border-b border-[#edf1ed] bg-[#fafcfa] px-5 py-3.5 text-left text-xs font-medium text-[#7e8981]">Role</th>
                        <th class="border-b border-[#edf1ed] bg-[#fafcfa] px-5 py-3.5 text-left text-xs font-medium text-[#7e8981]">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="border-b border-[#edf1ed] px-5 py-3.5 text-[13px] text-[#4f5d53]">{{ $user->name }}</td>
                            <td class="border-b border-[#edf1ed] px-5 py-3.5 text-[13px] text-[#4f5d53]">{{ $user->email }}</td>
                            <td class="border-b border-[#edf1ed] px-5 py-3.5 text-[13px] text-[#4f5d53]"><span class="inline-flex rounded-full px-2 py-1 text-[11px] font-bold uppercase {{ $user->role === 'admin' ? 'bg-[#edf5ee] text-[#397244]' : 'bg-[#eef4fb] text-[#55789c]' }}">{{ $user->role }}</span></td>
                            <td class="border-b border-[#edf1ed] px-5 py-3.5 text-[13px] text-[#4f5d53]">
                                <div class="flex gap-3">
                                    <a class="text-[#397244] hover:underline" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                                    @if (! $user->is(auth()->user()))
                                        <form class="m-0" method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="cursor-pointer border-0 bg-transparent p-0 text-[#b35e4e] hover:underline" type="submit">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-[#919b94]">Tidak ada pengguna ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3.5">{{ $users->links() }}</div>
    </section>
@endsection

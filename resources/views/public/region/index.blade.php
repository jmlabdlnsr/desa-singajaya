@extends('layouts.public')

@section('title', 'Wilayah ' . $profile->name)

@section('content')
    @php
        $breadcrumbs = [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Wilayah'],
        ];
    @endphp
    <x-public.page-heading
        title="Wilayah"
        :breadcrumbs="$breadcrumbs"
        :subtitle="'Informasi wilayah administratif dan data ' . $profile->name . '.'"
    />

    <section class="mx-auto w-[calc(100%-96px)] max-w-[1280px] py-16 max-[1100px]:w-[calc(100%-40px)] max-[800px]:py-10 max-[640px]:w-[calc(100%-32px)]">
        <dl class="m-0 grid grid-cols-4 gap-4 max-[800px]:grid-cols-2 max-[380px]:gap-2">
            <div class="rounded-xl border border-[#e2e8e3] bg-white p-5 max-[640px]:p-4">
                <dt class="text-sm text-[#667269]">Luas Wilayah</dt>
                <dd class="mb-0 mt-2 text-xl font-bold text-[#17432a]">
                    {{ $profile->area_hectares !== null ? '± ' . number_format((float) $profile->area_hectares, 0, ',', '.') . ' ha' : 'Belum diisi' }}
                </dd>
            </div>
            <div class="rounded-xl border border-[#e2e8e3] bg-white p-5 max-[640px]:p-4">
                <dt class="text-sm text-[#667269]">Jumlah Dusun</dt>
                <dd class="mb-0 mt-2 text-xl font-bold text-[#17432a]">
                    {{ $profile->hamlet_count !== null ? number_format((int) $profile->hamlet_count, 0, ',', '.') . ' dusun' : 'Belum diisi' }}
                </dd>
            </div>
            <div class="rounded-xl border border-[#e2e8e3] bg-white p-5 max-[640px]:p-4">
                <dt class="text-sm text-[#667269]">Penduduk</dt>
                <dd class="mb-0 mt-2 text-xl font-bold text-[#17432a]">
                    {{ $profile->population_count !== null ? number_format((int) $profile->population_count, 0, ',', '.') . ' jiwa' : 'Belum diisi' }}
                </dd>
            </div>
            <div class="rounded-xl border border-[#e2e8e3] bg-white p-5 max-[640px]:p-4">
                <dt class="text-sm text-[#667269]">Kepala Keluarga</dt>
                <dd class="mb-0 mt-2 text-xl font-bold text-[#17432a]">
                    {{ $profile->family_count !== null ? number_format((int) $profile->family_count, 0, ',', '.') . ' KK' : 'Belum diisi' }}
                </dd>
            </div>
        </dl>

        <section class="mt-8 rounded-xl border border-[#e2e8e3] bg-white p-6 max-[640px]:mt-6 max-[640px]:p-5">
            <h2 class="mb-4 mt-0 text-xl font-semibold text-[#26352b]">Wilayah Administratif</h2>
            <dl class="m-0 grid grid-cols-3 gap-4 max-[640px]:grid-cols-1">
                <div>
                    <dt class="text-sm text-[#89958c]">Kecamatan</dt>
                    <dd class="mb-0 mt-1 font-semibold text-[#26352b]">{{ $profile->district ?: 'Belum diisi' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-[#89958c]">Kabupaten/Kota</dt>
                    <dd class="mb-0 mt-1 font-semibold text-[#26352b]">{{ $profile->regency ?: 'Belum diisi' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-[#89958c]">Provinsi</dt>
                    <dd class="mb-0 mt-1 font-semibold text-[#26352b]">{{ $profile->province ?: 'Belum diisi' }}</dd>
                </div>
            </dl>
        </section>

    </section>
@endsection

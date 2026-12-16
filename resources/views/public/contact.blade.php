@extends('layouts.public')

@section('title', 'Kontak ' . $villageProfile->name)

@section('content')
    @php
        $breadcrumbs = [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Kontak'],
        ];
    @endphp
    <x-public.page-heading
        :title="'Kontak ' . $villageProfile->name"
        :breadcrumbs="$breadcrumbs"
        :subtitle="'Alamat kantor, lokasi peta, dan jam pelayanan ' . $villageProfile->name . '.'"
    />

    <section class="mx-auto w-[calc(100%-96px)] max-w-[1280px] py-16 max-[1100px]:w-[calc(100%-40px)] max-[800px]:py-10 max-[640px]:w-[calc(100%-32px)]">
        <div class="mx-auto grid max-w-[860px] grid-cols-2 gap-5 max-[640px]:grid-cols-1">
            <article class="rounded-xl border border-[#e2e8e3] bg-white p-6 shadow-[0_8px_24px_rgba(35,72,56,0.06)] max-[640px]:p-5">
                <h2 class="mb-2 mt-0 text-lg font-semibold text-[#315a3b]">Alamat Kantor Desa</h2>
                <p class="m-0 leading-relaxed text-[#59645d]">{{ $villageProfile->address ?: 'Dummy dulu' }}</p>
            </article>

            <article class="rounded-xl border border-[#e2e8e3] bg-white p-6 shadow-[0_8px_24px_rgba(35,72,56,0.06)] max-[640px]:p-5">
                <h2 class="mb-2 mt-0 text-lg font-semibold text-[#315a3b]">Jam Pelayanan</h2>
                <p class="m-0 whitespace-pre-line leading-relaxed text-[#59645d]">{{ $villageProfile->service_hours ?: 'Dummy dulu' }}</p>
            </article>

            <article class="rounded-xl border border-[#e2e8e3] bg-white p-6 shadow-[0_8px_24px_rgba(35,72,56,0.06)] max-[640px]:p-5">
                <h2 class="mb-2 mt-0 text-lg font-semibold text-[#315a3b]">Wilayah Administratif</h2>
                <p class="m-0 leading-relaxed text-[#59645d]">{{ collect([$villageProfile->district, $villageProfile->regency, $villageProfile->province])->filter()->implode(', ') ?: 'Informasi wilayah belum tersedia.' }}</p>
            </article>

            <article class="col-span-full rounded-xl border border-[#e2e8e3] bg-white p-6 shadow-[0_8px_24px_rgba(35,72,56,0.06)] max-[640px]:p-5">
                <h2 class="mb-2 mt-0 text-lg font-semibold text-[#315a3b]">Peta Lokasi</h2>
                @if ($villageProfile->map_url)
                    <p class="mb-4 mt-0 text-sm leading-relaxed text-[#59645d]">Lokasi Kantor Desa Singajaya, Raya Cibalong No. 45, Kecamatan Cibalong, Kabupaten Tasikmalaya.</p>
                    <iframe
                        class="mb-4 h-[400px] w-full rounded-lg border-0 max-[640px]:h-[280px]"
                        src="https://www.google.com/maps?q=Kantor+Desa+Singajaya,+Raya+Cibalong+No.45,+Singajaya,+Kec.+Cibalong,+Kabupaten+Tasikmalaya,+Jawa+Barat+46185&amp;output=embed"
                        title="Peta lokasi Kantor Desa Singajaya"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                    <a class="inline-flex min-h-10 items-center justify-center rounded-md bg-[#397a48] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#2e663c]" href="{{ $villageProfile->map_url }}" target="_blank" rel="noopener noreferrer">Buka Google Maps</a>
                @else
                    <p class="m-0 leading-relaxed text-[#59645d]">Link peta belum tersedia.</p>
                @endif
            </article>
        </div>
    </section>
@endsection

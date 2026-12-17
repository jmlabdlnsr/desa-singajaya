@extends('layouts.admin')

@section('title', 'Profil Desa')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-5">
        <div>
            <h1 class="m-0 text-[30px] text-[#26352b]">Profil Desa</h1>
            <p class="mb-0 mt-1 text-[#7e8981]">Kelola identitas dan informasi umum Desa Singajaya.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-[18px] rounded-md border border-[#bee0c4] bg-[#edf8ef] px-3.5 py-3 text-[13px] text-[#397244]">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-[18px] rounded-md border border-[#eccbc4] bg-[#fff2ef] px-3.5 py-3 text-[13px] text-[#a84d40]">{{ $errors->first() }}</div>
    @endif

    <section class="rounded-lg border border-[#e2e8e3] bg-white p-6">
        <form method="POST" action="{{ route('admin.profile.update') }}" class="grid gap-2.5" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4 max-[800px]:grid-cols-1">
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="name">Nama Desa</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="name" type="text" name="name" value="{{ old('name', $profile->name) }}" required>
                    @error('name') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="address">Alamat Kantor Desa</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="address" type="text" name="address" value="{{ old('address', $profile->address) }}">
                    @error('address') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="phone">Telepon Kantor Desa</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="phone" type="tel" name="phone" value="{{ old('phone', $profile->phone) }}" maxlength="50">
                    @error('phone') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="email">Email Desa</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="email" type="email" name="email" value="{{ old('email', $profile->email) }}" maxlength="255">
                    @error('email') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="district">Kecamatan</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="district" type="text" name="district" value="{{ old('district', $profile->district) }}">
                </div>
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="regency">Kabupaten/Kota</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="regency" type="text" name="regency" value="{{ old('regency', $profile->regency) }}">
                </div>
                <div class="col-span-full grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="province">Provinsi</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="province" type="text" name="province" value="{{ old('province', $profile->province) }}">
                </div>
                <div class="col-span-full">
                    <h2 class="mb-1 text-xl text-[#26352b]">Informasi Layanan Desa</h2>
                    <p class="mt-0 text-sm text-[#7e8981]">Ringkasan ditampilkan di beranda, sedangkan informasi lengkap tersedia di halaman Kontak.</p>
                </div>
                <div class="col-span-full grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="map_url">Tautan Peta Lokasi</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="map_url" type="url" name="map_url" value="{{ old('map_url', $profile->map_url) }}" maxlength="2048" placeholder="https://maps.app.goo.gl/...">
                    @error('map_url') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="col-span-full grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="service_hours">Jam Pelayanan</label>
                    <textarea class="w-full resize-y rounded-md border border-[#dbe3dc] bg-white p-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="service_hours" name="service_hours" rows="3" maxlength="1000">{{ old('service_hours', $profile->service_hours) }}</textarea>
                    @error('service_hours') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="col-span-full">
                    <h2 class="mb-1 text-xl text-[#26352b]">Statistik Desa</h2>
                    <p class="mt-0 text-sm text-[#7e8981]">Data ini ditampilkan di halaman Beranda, Profil Desa, dan Wilayah.</p>
                </div>
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="area_hectares">Luas Wilayah (hektare)</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="area_hectares" type="number" name="area_hectares" min="0" max="99999999.99" step="0.01" value="{{ old('area_hectares', $profile->area_hectares) }}" required>
                    @error('area_hectares') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="hamlet_count">Jumlah Dusun</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="hamlet_count" type="number" name="hamlet_count" min="0" max="999999999" step="1" value="{{ old('hamlet_count', $profile->hamlet_count) }}" required>
                    @error('hamlet_count') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="population_count">Jumlah Penduduk</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="population_count" type="number" name="population_count" min="0" max="999999999" step="1" value="{{ old('population_count', $profile->population_count) }}" required>
                    @error('population_count') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="family_count">Jumlah Kepala Keluarga</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="family_count" type="number" name="family_count" min="0" max="999999999" step="1" value="{{ old('family_count', $profile->family_count) }}" required>
                    @error('family_count') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="col-span-full">
                    <h2 class="mb-1 text-xl text-[#26352b]">Sambutan Kepala Desa</h2>
                    <p class="mt-0 text-sm text-[#7e8981]">Informasi ini ditampilkan pada halaman beranda.</p>
                </div>
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="headman_name">Nama Kepala Desa</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="headman_name" type="text" name="headman_name" value="{{ old('headman_name', $profile->headman_name) }}">
                    @error('headman_name') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="headman_position">Jabatan</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="headman_position" type="text" name="headman_position" value="{{ old('headman_position', $profile->headman_position ?: 'Kepala Desa Singajaya') }}">
                    @error('headman_position') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="headman_period">Periode Jabatan (tahun)</label>
                    <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="headman_period" type="text" name="headman_period" value="{{ old('headman_period', $profile->headman_period) }}" placeholder="Isi jika periode telah dikonfirmasi" maxlength="50">
                    @error('headman_period') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="col-span-full grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="headman_greeting">Isi Sambutan</label>
                    <textarea class="w-full resize-y rounded-md border border-[#dbe3dc] bg-white p-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="headman_greeting" name="headman_greeting" rows="5" maxlength="3000">{{ old('headman_greeting', $profile->headman_greeting) }}</textarea>
                    @error('headman_greeting') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="col-span-full grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="headman_photo">Foto Kepala Desa (JPG, PNG, atau WebP, maks. 4 MB)</label>
                    @if ($profile->headman_photo)
                        <img class="h-[120px] w-[180px] rounded-md object-cover" src="{{ asset('storage/' . $profile->headman_photo) }}" alt="Foto kepala desa saat ini">
                    @endif
                    <input class="w-full rounded-md border border-[#dbe3dc] bg-white p-2 text-[#26352b] file:mr-3 file:rounded file:border-0 file:bg-[#edf5ee] file:px-3 file:py-2 file:text-[#397244]" id="headman_photo" type="file" name="headman_photo" accept="image/jpeg,image/png,image/webp">
                    @error('headman_photo') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
                </div>
                <div class="col-span-full grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="history">Sejarah Desa</label>
                    <textarea class="w-full resize-y rounded-md border border-[#dbe3dc] bg-white p-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="history" name="history" rows="8">{{ old('history', $profile->history) }}</textarea>
                </div>
                <div class="col-span-full grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="vision">Visi</label>
                    <textarea class="w-full resize-y rounded-md border border-[#dbe3dc] bg-white p-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="vision" name="vision" rows="5">{{ old('vision', $profile->vision) }}</textarea>
                </div>
                <div class="col-span-full grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="mission">Misi (satu poin per baris)</label>
                    <textarea class="w-full resize-y rounded-md border border-[#dbe3dc] bg-white p-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="mission" name="mission" rows="8">{{ old('mission', $profile->mission) }}</textarea>
                </div>
                <div class="col-span-full grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="geography">Kondisi Geografis</label>
                    <textarea class="w-full resize-y rounded-md border border-[#dbe3dc] bg-white p-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="geography" name="geography" rows="8">{{ old('geography', $profile->geography) }}</textarea>
                </div>
                <div class="col-span-full grid gap-2">
                    <label class="text-[13px] font-semibold text-[#47544b]" for="potential">Potensi Desa</label>
                    <textarea class="w-full resize-y rounded-md border border-[#dbe3dc] bg-white p-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="potential" name="potential" rows="8">{{ old('potential', $profile->potential) }}</textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <button type="submit" class="inline-flex min-h-[42px] cursor-pointer items-center justify-center rounded-md border-0 bg-[#4c8a58] px-4 text-[13px] font-semibold text-white hover:bg-[#397244]">Simpan Profil</button>
            </div>
        </form>
    </section>
@endsection

<div class="grid grid-cols-2 gap-4 max-[800px]:grid-cols-1">
    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="title">Judul Kegiatan</label>
        <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="title" type="text" name="title" value="{{ old('title', $agenda->title ?? '') }}" required>
        @error('title') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="location">Lokasi</label>
        <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="location" type="text" name="location" value="{{ old('location', $agenda->location ?? '') }}" maxlength="255">
        @error('location') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="starts_at">Waktu Mulai</label>
        <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', isset($agenda) ? $agenda->starts_at->format('Y-m-d\TH:i') : '') }}" required>
        @error('starts_at') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="ends_at">Waktu Selesai</label>
        <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at', isset($agenda->ends_at) ? $agenda->ends_at->format('Y-m-d\TH:i') : '') }}">
        @error('ends_at') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="status">Status</label>
        <select class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="status" name="status" required>
            <option value="draft" @selected(old('status', $agenda->status ?? 'draft') === 'draft')>Draf</option>
            <option value="published" @selected(old('status', $agenda->status ?? '') === 'published')>Dipublikasi</option>
        </select>
        @error('status') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="col-span-full grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="description">Deskripsi</label>
        <textarea class="w-full resize-y rounded-md border border-[#dbe3dc] bg-white p-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="description" name="description" rows="8" maxlength="2000">{{ old('description', $agenda->description ?? '') }}</textarea>
        @error('description') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a class="inline-flex min-h-[42px] items-center justify-center rounded-md border border-[#dbe3dc] bg-white px-4 text-[13px] font-semibold text-[#59665e] hover:bg-[#f7faf7]" href="{{ route('admin.agendas.index') }}">Batal</a>
    <button type="submit" class="inline-flex min-h-[42px] cursor-pointer items-center justify-center rounded-md border-0 bg-[#4c8a58] px-4 text-[13px] font-semibold text-white hover:bg-[#397244]">{{ $submitLabel }}</button>
</div>

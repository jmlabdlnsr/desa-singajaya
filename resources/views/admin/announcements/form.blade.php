<div class="grid grid-cols-2 gap-4 max-[800px]:grid-cols-1">
    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="title">Judul</label>
        <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="title" type="text" name="title" value="{{ old('title', $announcement->title ?? '') }}" required>
        @error('title') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="status">Status</label>
        <select class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="status" name="status" required>
            <option value="draft" @selected(old('status', $announcement->status ?? 'draft') === 'draft')>Draf</option>
            <option value="published" @selected(old('status', $announcement->status ?? '') === 'published')>Dipublikasi</option>
        </select>
        @error('status') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="col-span-full grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="excerpt">Ringkasan</label>
        <textarea class="w-full resize-y rounded-md border border-[#dbe3dc] bg-white p-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="excerpt" name="excerpt" rows="3" maxlength="500">{{ old('excerpt', $announcement->excerpt ?? '') }}</textarea>
        @error('excerpt') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="col-span-full grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="content">Isi Pengumuman</label>
        <textarea class="w-full resize-y rounded-md border border-[#dbe3dc] bg-white p-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="content" name="content" rows="12" required>{{ old('content', $announcement->content ?? '') }}</textarea>
        @error('content') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a class="inline-flex min-h-[42px] items-center justify-center rounded-md border border-[#dbe3dc] bg-white px-4 text-[13px] font-semibold text-[#59665e] hover:bg-[#f7faf7]" href="{{ route('admin.announcements.index') }}">Batal</a>
    <button type="submit" class="inline-flex min-h-[42px] cursor-pointer items-center justify-center rounded-md border-0 bg-[#4c8a58] px-4 text-[13px] font-semibold text-white hover:bg-[#397244]">{{ $submitLabel }}</button>
</div>

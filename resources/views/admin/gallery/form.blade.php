<div class="grid grid-cols-2 gap-4 max-[800px]:grid-cols-1">
    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="title">Judul Foto</label>
        <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="title" type="text" name="title" value="{{ old('title', $galleryItem->title ?? '') }}" required>
        @error('title') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="sort_order">Urutan Tampil</label>
        <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $galleryItem->sort_order ?? 0) }}" min="0" max="999999" required>
        @error('sort_order') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="col-span-full grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="description">Deskripsi</label>
        <textarea class="w-full resize-y rounded-md border border-[#dbe3dc] bg-white p-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="description" name="description" rows="4" maxlength="1000">{{ old('description', $galleryItem->description ?? '') }}</textarea>
        @error('description') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="col-span-full grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="image">File Foto {{ isset($galleryItem) ? '(kosongkan jika tidak diubah)' : '' }}</label>
        @if (! empty($galleryItem->image))
            <img class="h-[120px] w-[180px] rounded-md object-cover" src="{{ asset('storage/' . $galleryItem->image) }}" alt="Foto saat ini">
        @endif
        <input class="w-full rounded-md border border-[#dbe3dc] bg-white p-2 text-[#26352b] file:mr-3 file:rounded file:border-0 file:bg-[#edf5ee] file:px-3 file:py-2 file:text-[#397244]" id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" @unless(isset($galleryItem)) required @endunless>
        @error('image') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="col-span-full">
        <label class="my-1 flex items-center gap-2 text-[13px] font-semibold text-[#47544b]">
            <input class="m-0 h-4 w-4" type="checkbox" name="is_published" value="1" @checked(old('is_published', $galleryItem->is_published ?? false))>
            Publikasikan foto ini
        </label>
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a class="inline-flex min-h-[42px] items-center justify-center rounded-md border border-[#dbe3dc] bg-white px-4 text-[13px] font-semibold text-[#59665e] hover:bg-[#f7faf7]" href="{{ route('admin.gallery.index') }}">Batal</a>
    <button type="submit" class="inline-flex min-h-[42px] cursor-pointer items-center justify-center rounded-md border-0 bg-[#4c8a58] px-4 text-[13px] font-semibold text-white hover:bg-[#397244]">{{ $submitLabel }}</button>
</div>

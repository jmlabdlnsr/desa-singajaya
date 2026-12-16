<div class="grid grid-cols-2 gap-4 max-[800px]:grid-cols-1">
    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="name">Nama</label>
        <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="name" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required>
        @error('name') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="email">Email</label>
        <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
        @error('email') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="role">Role</label>
        <select class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="role" name="role" required>
            <option value="public" @selected(old('role', $user->role ?? 'public') === 'public')>Publik</option>
            <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin</option>
        </select>
        @error('role') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="password">Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="password" type="password" name="password" @unless(isset($user)) required @endunless>
        @error('password') <small class="text-[#b35e4e]">{{ $message }}</small> @enderror
    </div>

    <div class="grid gap-2">
        <label class="text-[13px] font-semibold text-[#47544b]" for="password_confirmation">Konfirmasi Password</label>
        <input class="h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="password_confirmation" type="password" name="password_confirmation" @unless(isset($user)) required @endunless>
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a class="inline-flex min-h-[42px] items-center justify-center rounded-md border border-[#dbe3dc] bg-white px-4 text-[13px] font-semibold text-[#59665e] hover:bg-[#f7faf7]" href="{{ route('admin.users.index') }}">Batal</a>
    <button type="submit" class="inline-flex min-h-[42px] cursor-pointer items-center justify-center rounded-md border-0 bg-[#4c8a58] px-4 text-[13px] font-semibold text-white hover:bg-[#397244]">{{ $submitLabel }}</button>
</div>

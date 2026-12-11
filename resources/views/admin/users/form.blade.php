<div class="form-grid">
    <div class="form-field">
        <label for="name">Nama</label>
        <input id="name" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required>
        @error('name') <small class="form-error">{{ $message }}</small> @enderror
    </div>

    <div class="form-field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
        @error('email') <small class="form-error">{{ $message }}</small> @enderror
    </div>

    <div class="form-field">
        <label for="role">Role</label>
        <select id="role" name="role" required>
            <option value="public" @selected(old('role', $user->role ?? 'public') === 'public')>Publik</option>
            <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin</option>
        </select>
        @error('role') <small class="form-error">{{ $message }}</small> @enderror
    </div>

    <div class="form-field">
        <label for="password">Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <input id="password" type="password" name="password" @unless(isset($user)) required @endunless>
        @error('password') <small class="form-error">{{ $message }}</small> @enderror
    </div>

    <div class="form-field">
        <label for="password_confirmation">Konfirmasi Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" @unless(isset($user)) required @endunless>
    </div>
</div>

<div class="admin-form-actions">
    <a class="admin-button admin-button-secondary" href="{{ route('admin.users.index') }}">Batal</a>
    <button type="submit" class="admin-button admin-button-primary">{{ $submitLabel }}</button>
</div>

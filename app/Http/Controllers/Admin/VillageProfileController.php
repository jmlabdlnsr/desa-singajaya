<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class VillageProfileController extends Controller
{
    public function edit(): View
    {
        $profile = VillageProfile::firstOrCreate(['id' => 1], [
            'name' => 'Desa Singajaya',
            'district' => 'Cibalong',
            'regency' => 'Kabupaten Tasikmalaya',
            'province' => 'Jawa Barat',
            'address' => 'Dummy dulu',
            'map_url' => 'https://maps.app.goo.gl/G6mfGfeVgJM3dWrJ9',
            'service_hours' => 'Dummy dulu',
            'area_hectares' => 531.26,
            'hamlet_count' => 5,
            'population_count' => 5405,
            'family_count' => 1989,
            'headman_name' => 'Jamal Abdul Nasir',
            'headman_period' => '2021–2027',
        ]);

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'regency' => ['nullable', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'map_url' => ['nullable', 'url', 'max:2048'],
            'service_hours' => ['nullable', 'string', 'max:1000'],
            'area_hectares' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'hamlet_count' => ['required', 'integer', 'min:0', 'max:999999999'],
            'population_count' => ['required', 'integer', 'min:0', 'max:999999999'],
            'family_count' => ['required', 'integer', 'min:0', 'max:999999999'],
            'headman_name' => ['nullable', 'string', 'max:255'],
            'headman_position' => ['nullable', 'string', 'max:255'],
            'headman_period' => ['nullable', 'string', 'max:50'],
            'headman_greeting' => ['nullable', 'string', 'max:3000'],
            'headman_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'history' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'geography' => ['nullable', 'string'],
            'potential' => ['nullable', 'string'],
        ]);

        $profile = VillageProfile::firstOrCreate(['id' => 1]);
        $previousPhoto = $profile->headman_photo;

        if ($request->hasFile('headman_photo')) {
            $photo = $request->file('headman_photo')->store('village-profile', 'public');

            if (! is_string($photo)) {
                throw new RuntimeException('Foto kepala desa gagal disimpan.');
            }

            $validated['headman_photo'] = $photo;
        }

        $profile->update($validated);

        if (isset($validated['headman_photo']) && $previousPhoto) {
            Storage::disk('public')->delete($previousPhoto);
        }

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profil desa berhasil diperbarui.');
    }
}

<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\View\View;

class VillageProfileController extends Controller
{
    public function index(): View
    {
        return view('public.profile.index', ['profile' => $this->profile()]);
    }

    public function region(): View
    {
        return view('public.region.index', ['profile' => $this->profile()]);
    }

    private function profile(): VillageProfile
    {
        return VillageProfile::firstOrCreate(['id' => 1], [
            'name' => 'Desa Singajaya',
            'district' => 'Cibalong',
            'regency' => 'Kabupaten Tasikmalaya',
            'province' => 'Jawa Barat',
            'address' => 'Dummy dulu',
            'map_url' => 'https://maps.app.goo.gl/G6mfGfeVgJM3dWrJ9',
            'service_hours' => 'Dummy dulu',
            'headman_name' => 'Jamal Abdul Nasir',
            'headman_period' => '2021–2027',
        ]);
    }
}

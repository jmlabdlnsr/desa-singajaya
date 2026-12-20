<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\View\View;

class VillageGovernmentController extends Controller
{
    public function index(): View
    {
        $profile = VillageProfile::firstOrCreate(
            ['id' => 1],
            VillageProfile::defaultProfileAttributes(),
        );

        $defaults = VillageProfile::defaultGovernmentOfficials();
        $secretary = $profile->secretary ?: $defaults['secretary'];
        $secretariatOfficials = $profile->secretariat_officials ?? $defaults['secretariat_officials'];
        $technicalOfficials = $profile->technical_officials ?? $defaults['technical_officials'];
        $hamletHeads = $profile->hamlet_heads ?? $defaults['hamlet_heads'];

        return view('public.pemerintahan.index', compact(
            'profile',
            'secretary',
            'secretariatOfficials',
            'technicalOfficials',
            'hamletHeads',
        ));
    }
}

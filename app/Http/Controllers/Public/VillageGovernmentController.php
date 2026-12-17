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

        return view('public.pemerintahan.index', compact('profile'));
    }
}

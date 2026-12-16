<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\VillageProfile;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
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

        $latestPosts = Post::published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.home', compact('profile', 'latestPosts'));
    }
}

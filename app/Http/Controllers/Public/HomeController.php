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
        $profile = VillageProfile::firstOrCreate(
            ['id' => 1],
            VillageProfile::defaultProfileAttributes(),
        );

        $latestPosts = Post::published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.beranda', compact('profile', 'latestPosts'));
    }
}

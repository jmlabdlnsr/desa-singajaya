<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\Post;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalAdmins' => User::where('role', 'admin')->count(),
            'totalPublicAccounts' => User::where('role', 'public')->count(),
            'latestUsers' => User::latest()->limit(5)->get(),
            'totalPosts' => Post::count(),
            'publishedPosts' => Post::published()->count(),
            'totalGalleryItems' => GalleryItem::count(),
            'publishedGalleryItems' => GalleryItem::published()->count(),
        ]);
    }
}

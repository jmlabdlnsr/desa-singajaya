<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $galleryItems = GalleryItem::published()
            ->orderBy('sort_order')
            ->latest()
            ->paginate(12);

        return view('public.gallery.index', compact('galleryItems'));
    }
}

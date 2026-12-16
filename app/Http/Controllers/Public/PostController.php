<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::published()
            ->with('author')
            ->latest('published_at')
            ->paginate(9);

        return view('public.posts.index', compact('posts'));
    }

    public function show(Post $post): View
    {
        abort_unless($post->status === 'published' && $post->published_at && $post->published_at->lte(now()), 404);

        $relatedPosts = Post::published()
            ->whereKeyNot($post->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.posts.show', compact('post', 'relatedPosts'));
    }
}

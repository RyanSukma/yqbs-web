<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class PostController extends Controller
{
    /**
     * Display a paginated list of published posts.
     */
    public function index(): View
    {
        $posts = Post::published()
            ->latest('published_at')
            ->with('user')
            ->paginate(9);

        return view('berita.index', ['posts' => $posts]);
    }

    /**
     * Display a single published post by slug.
     */
    public function show(string $slug): View
    {
        $post = Post::published()
            ->where('slug', $slug)
            ->with('user')
            ->firstOrFail();

        $recentPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->with('user')
            ->take(3)
            ->get();

        return view('berita.show', [
            'post'        => $post,
            'recentPosts' => $recentPosts,
        ]);
    }
}

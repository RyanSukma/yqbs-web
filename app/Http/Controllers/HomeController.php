<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Program;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index(): View
    {
        $sambutan = Page::where('slug', 'sambutan-pengasuh')->first();

        $featuredPrograms = Program::query()
            ->published()
            ->featured()
            ->orderBy('sort_order', 'asc')
            ->take(3)
            ->get();

        // Fallback if not enough featured programs
        if ($featuredPrograms->count() < 3) {
            $featuredPrograms = Program::query()
                ->published()
                ->orderBy('sort_order', 'asc')
                ->take(3)
                ->get();
        }

        $latestPosts = Post::query()
            ->published()
            ->latest('published_at')
            ->with('user')
            ->take(3)
            ->get();

        return view('home', [
            'sambutan' => $sambutan,
            'featuredPrograms' => $featuredPrograms,
            'latestPosts' => $latestPosts,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display the gallery page with optional category filter.
     */
    public function index(Request $request): View
    {
        $categories = GalleryCategory::orderBy('sort_order', 'asc')->get();

        $activeCategory = null;
        $galleriesQuery = Gallery::published()
            ->with('category')
            ->orderBy('sort_order', 'asc');

        $categorySlug = $request->query('kategori');
        if ($categorySlug) {
            $activeCategory = $categories->firstWhere('slug', $categorySlug);

            if ($activeCategory) {
                $galleriesQuery->where('gallery_category_id', $activeCategory->id);
            }
        }

        $galleries = $galleriesQuery->get();

        return view('galeri.index', [
            'categories'     => $categories,
            'galleries'      => $galleries,
            'activeCategory' => $activeCategory,
        ]);
    }
}

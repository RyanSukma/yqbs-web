<?php

namespace App\Http\Controllers;

use App\Models\GalleryCategory;
use App\Models\Post;
use App\Models\Program;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate the XML sitemap for public pages and published content.
     */
    public function index(): Response
    {
        $staticUrls = [
            ['loc' => url('/'),                         'priority' => '1.0',  'changefreq' => 'weekly'],
            ['loc' => url('/profil/sejarah'),           'priority' => '0.8',  'changefreq' => 'monthly'],
            ['loc' => url('/profil/visi-misi'),         'priority' => '0.8',  'changefreq' => 'monthly'],
            ['loc' => url('/profil/kepengurusan'),      'priority' => '0.7',  'changefreq' => 'monthly'],
            ['loc' => url('/profil/fasilitas'),         'priority' => '0.7',  'changefreq' => 'monthly'],
            ['loc' => url('/akademik/tahfidz'),         'priority' => '0.8',  'changefreq' => 'monthly'],
            ['loc' => url('/akademik/kurikulum'),       'priority' => '0.7',  'changefreq' => 'monthly'],
            ['loc' => url('/akademik/ekstrakurikuler'), 'priority' => '0.7',  'changefreq' => 'monthly'],
            ['loc' => url('/berita'),                   'priority' => '0.8',  'changefreq' => 'daily'],
            ['loc' => url('/galeri'),                   'priority' => '0.6',  'changefreq' => 'weekly'],
            ['loc' => url('/kontak'),                   'priority' => '0.6',  'changefreq' => 'yearly'],
        ];

        $posts = Post::published()
            ->select('slug', 'updated_at', 'published_at')
            ->latest('published_at')
            ->get();

        $content = view('sitemap', [
            'staticUrls' => $staticUrls,
            'posts'      => $posts,
        ])->render();

        return response($content, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}

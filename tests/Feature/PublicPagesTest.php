<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_routes_return_ok(): void
    {
        $this->seed();

        $urls = [
            '/',
            '/profil/sejarah',
            '/profil/visi-misi',
            '/profil/kepengurusan',
            '/profil/fasilitas',
            '/akademik/tahfidz',
            '/akademik/kurikulum',
            '/akademik/ekstrakurikuler',
            '/berita',
            '/galeri',
            '/galeri?kategori=fasilitas',
            '/kontak',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_invalid_profile_and_academic_slugs_return_404(): void
    {
        $this->get('/profil/tidak-ada')->assertStatus(404);
        $this->get('/akademik/tidak-ada')->assertStatus(404);
    }

    public function test_post_visibility_respects_status_and_published_at(): void
    {
        $user = User::factory()->create();

        $publishedPost = Post::create([
            'user_id' => $user->id,
            'title' => 'Berita Tayang',
            'slug' => 'berita-tayang',
            'content' => '<p>Isi berita tayang.</p>',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $draftPost = Post::create([
            'user_id' => $user->id,
            'title' => 'Berita Draft',
            'slug' => 'berita-draft',
            'content' => '<p>Isi draft.</p>',
            'status' => 'draft',
            'published_at' => now()->subDay(),
        ]);

        $futurePost = Post::create([
            'user_id' => $user->id,
            'title' => 'Berita Terjadwal',
            'slug' => 'berita-terjadwal',
            'content' => '<p>Isi terjadwal.</p>',
            'status' => 'published',
            'published_at' => now()->addDays(3),
        ]);

        $this->get(route('berita.show', $publishedPost->slug))->assertStatus(200);
        $this->get(route('berita.show', $draftPost->slug))->assertStatus(404);
        $this->get(route('berita.show', $futurePost->slug))->assertStatus(404);
    }

    public function test_sitemap_and_robots_routes(): void
    {
        $this->seed();

        $publishedPost = Post::published()->firstOrFail();
        $draftPost = Post::where('status', 'draft')->firstOrFail();

        $sitemapResponse = $this->get('/sitemap.xml');
        $sitemapResponse->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $sitemapResponse->headers->get('Content-Type'));
        $sitemapResponse->assertSee(route('berita.show', $publishedPost->slug), false);
        $sitemapResponse->assertDontSee(route('berita.show', $draftPost->slug), false);

        $robotsResponse = $this->get('/robots.txt');
        $robotsResponse->assertStatus(200);
        $this->assertStringContainsString('text/plain', (string) $robotsResponse->headers->get('Content-Type'));
        $robotsResponse->assertSee('Disallow: /admin', false);
    }

    public function test_contact_page_uses_synced_maps_settings_and_blocks_raw_script(): void
    {
        SiteSetting::set('maps_link', 'https://maps.google.com/?q=YQBS+Pati', 'contact');
        SiteSetting::set('maps_embed_url', 'https://www.google.com/maps?q=YQBS+Pati&output=embed', 'contact');

        $response = $this->get('/kontak');
        $response->assertStatus(200);
        $response->assertSee('https://maps.google.com/?q=YQBS+Pati', false);
        $response->assertSee('https://www.google.com/maps?q=YQBS+Pati&amp;output=embed', false);

        SiteSetting::where('key', 'maps_embed_url')->delete();
        SiteSetting::set('google_maps_embed', '<script>alert("xss")</script>', 'contact');

        $safeResponse = $this->get('/kontak');
        $safeResponse->assertStatus(200);
        $safeResponse->assertDontSee('<script>alert("xss")</script>', false);
    }

    public function test_security_headers_are_present_on_homepage(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }
}

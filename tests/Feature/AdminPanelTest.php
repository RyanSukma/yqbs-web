<?php

namespace Tests\Feature;

use App\Filament\Resources\Galleries\GalleryResource;
use App\Filament\Resources\GalleryCategories\GalleryCategoryResource;
use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Programs\ProgramResource;
use App\Filament\Resources\SiteSettings\SiteSettingResource;
use App\Filament\Resources\Staff\StaffResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
    }

    public function test_editor_can_access_dashboard(): void
    {
        $editor = User::factory()->create([
            'role' => 'editor',
        ]);

        $response = $this->actingAs($editor)->get('/admin');

        $response->assertStatus(200);
    }

    public function test_admin_can_access_all_filament_resources(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $resources = [
            PostResource::class,
            GalleryResource::class,
            GalleryCategoryResource::class,
            PageResource::class,
            ProgramResource::class,
            StaffResource::class,
            SiteSettingResource::class,
            UserResource::class,
        ];

        $this->actingAs($admin);

        foreach ($resources as $resource) {
            $this->get($resource::getUrl('index', panel: 'admin'))
                ->assertStatus(200);
        }
    }

    public function test_editor_can_only_access_posts_and_gallery_resources(): void
    {
        $editor = User::factory()->create([
            'role' => 'editor',
        ]);

        $allowedResources = [
            PostResource::class,
            GalleryResource::class,
            GalleryCategoryResource::class,
        ];

        $forbiddenResources = [
            PageResource::class,
            ProgramResource::class,
            StaffResource::class,
            SiteSettingResource::class,
            UserResource::class,
        ];

        $this->actingAs($editor);

        foreach ($allowedResources as $resource) {
            $this->get($resource::getUrl('index', panel: 'admin'))
                ->assertStatus(200);
        }

        foreach ($forbiddenResources as $resource) {
            $this->get($resource::getUrl('index', panel: 'admin'))
                ->assertStatus(403);
        }
    }
}


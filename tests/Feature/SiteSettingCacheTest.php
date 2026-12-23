<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_cache_is_invalidated_on_create_update_and_delete(): void
    {
        $this->assertSame([], SiteSetting::allKeyed());
        $this->assertNull(SiteSetting::get('school_name'));

        $setting = SiteSetting::create([
            'key' => 'school_name',
            'value' => "Yanbu'ul Quran 1 Pati",
            'group' => 'general',
        ]);

        $this->assertSame("Yanbu'ul Quran 1 Pati", SiteSetting::get('school_name'));
        $this->assertSame("Yanbu'ul Quran 1 Pati", SiteSetting::allKeyed()['school_name']);

        $setting->update(['value' => 'YQBS Pati Updated']);

        $this->assertSame('YQBS Pati Updated', SiteSetting::get('school_name'));
        $this->assertSame('YQBS Pati Updated', SiteSetting::allKeyed()['school_name']);

        $setting->delete();

        $this->assertNull(SiteSetting::get('school_name'));
        $this->assertArrayNotHasKey('school_name', SiteSetting::allKeyed());
    }

    public function test_cache_is_invalidated_when_key_is_renamed(): void
    {
        $setting = SiteSetting::create([
            'key' => 'old_key',
            'value' => 'nilai-awal',
            'group' => 'general',
        ]);

        $this->assertSame('nilai-awal', SiteSetting::get('old_key'));
        $this->assertSame('nilai-awal', SiteSetting::allKeyed()['old_key']);

        $setting->update(['key' => 'new_key']);

        $this->assertNull(SiteSetting::get('old_key'));
        $this->assertSame('nilai-awal', SiteSetting::get('new_key'));
        $this->assertArrayNotHasKey('old_key', SiteSetting::allKeyed());
        $this->assertSame('nilai-awal', SiteSetting::allKeyed()['new_key']);
    }
}

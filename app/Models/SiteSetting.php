<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * Automatically invalidate cached site settings on save or delete.
     */
    protected static function booted(): void
    {
        static::saved(function (self $setting): void {
            $originalKey = $setting->getOriginal('key');

            if ($originalKey && $originalKey !== $setting->key) {
                Cache::forget("site_setting_{$originalKey}");
            }

            Cache::forget("site_setting_{$setting->key}");
            Cache::forget('site_settings_all');
        });

        static::deleted(function (self $setting): void {
            Cache::forget("site_setting_{$setting->key}");
            Cache::forget('site_settings_all');
        });
    }

    /**
     * Get a setting value by key with optional default.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $setting = Cache::rememberForever("site_setting_{$key}", function () use ($key) {
            return static::where('key', $key)->first();
        });

        return $setting?->value ?? $default;
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, ?string $value, string $group = 'general'): self
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }

    /**
     * Get all settings as key-value array.
     *
     * @return array<string, string|null>
     */
    public static function allKeyed(): array
    {
        return Cache::rememberForever('site_settings_all', function () {
            return static::pluck('value', 'key')->toArray();
        });
    }
}

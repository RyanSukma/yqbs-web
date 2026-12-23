<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Gallery extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'gallery_category_id',
        'title',
        'description',
        'image_path',
        'thumbnail_path',
        'sort_order',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Gallery $gallery) {
            if (empty($gallery->thumbnail_path) && !empty($gallery->image_path)) {
                $gallery->thumbnail_path = $gallery->image_path;
            }
        });
    }

    /**
     * Get the category that this gallery belongs to.
     *
     * @return BelongsTo<GalleryCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    /**
     * Resolve a stored or local gallery image path into a public URL.
     */
    public function getImageUrlAttribute(): string
    {
        return $this->resolvePublicUrl($this->image_path);
    }

    /**
     * Resolve a stored or local gallery thumbnail path into a public URL.
     */
    public function getThumbnailUrlAttribute(): string
    {
        return $this->resolvePublicUrl($this->thumbnail_path ?: $this->image_path);
    }

    private function resolvePublicUrl(?string $path): string
    {
        if (empty($path)) {
            return '';
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $normalized = ltrim($path, '/');
        if (Str::startsWith($normalized, 'images/')) {
            return asset($normalized);
        }

        return asset('storage/' . $normalized);
    }

    /**
     * Scope a query to only include published gallery items.
     *
     * @param  Builder<Gallery>  $query
     * @return Builder<Gallery>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}


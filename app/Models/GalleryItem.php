<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GalleryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'image_path',
        'images',
        'video_url',
        'category',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'images' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (GalleryItem $item): void {
            if ($item->type !== 'image') {
                return;
            }

            $images = is_array($item->images)
                ? array_values(array_filter($item->images, fn ($path) => is_string($path) && $path !== ''))
                : [];

            if ($images !== []) {
                $item->images = $images;
                $item->image_path = $images[0];
            } elseif (! $item->isDirty('images') && ! empty($item->image_path)) {
                $item->images = [$item->image_path];
            } else {
                $item->images = [];
                $item->image_path = null;
            }
        });
    }

    /**
     * Return all image paths for this gallery item, falling back to image_path.
     *
     * @return array<int, string>
     */
    public function getGalleryImagesAttribute(): array
    {
        if (is_array($this->images)) {
            $paths = array_values(array_filter($this->images, fn ($path) => is_string($path) && $path !== ''));
            if ($paths !== []) {
                return $paths;
            }
        }

        if (! empty($this->image_path)) {
            return [$this->image_path];
        }

        return [];
    }

    public function getCoverImageAttribute(): ?string
    {
        return $this->gallery_images[0] ?? null;
    }

    /**
     * @return array<int, string>
     */
    public function getImageUrlsAttribute(): array
    {
        return array_map(
            fn (string $path): string => Storage::url($path),
            $this->gallery_images
        );
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeImages($query)
    {
        return $query->where('type', 'image');
    }

    public function scopeVideos($query)
    {
        return $query->where('type', 'video');
    }

    public function getYoutubeIdAttribute(): ?string
    {
        if (empty($this->video_url)) {
            return null;
        }

        $url = $this->video_url;
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';

        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $id = $this->youtube_id;
        return $id ? "https://www.youtube.com/embed/{$id}?autoplay=1" : null;
    }

    public function getYoutubeThumbnailUrlAttribute(): ?string
    {
        $id = $this->youtube_id;
        return $id ? "https://img.youtube.com/vi/{$id}/hqdefault.jpg" : null;
    }
}

<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

/**
 * Turns a stored image value into a full URL.
 *  - "treks/abc.jpg"  -> uploaded through the admin panel, served from storage/app/public
 *  - "everest.jpg"    -> one of the original images in the React app's public/images/hero folder
 *  - "https://..."    -> used as is
 */
trait HasImage
{
    public static function imageUrlFor(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        if (str_starts_with($path, '/images/')) {
            return config('frontend.url').$path;
        }
        if (str_starts_with($path, '/')) {
            return url($path);
        }
        if (str_contains($path, '/')) {
            return url(Storage::disk('public')->url($path));
        }

        return config('frontend.url').'/images/hero/'.$path;
    }

    public function getImageUrlAttribute(): ?string
    {
        return static::imageUrlFor($this->image);
    }

    /** Delete an uploaded file (never the bundled hero images). */
    public static function deleteUploadedImage(?string $path): void
    {
        if ($path && str_contains($path, '/') && ! str_starts_with($path, 'http')) {
            Storage::disk('public')->delete($path);
        }
    }
}

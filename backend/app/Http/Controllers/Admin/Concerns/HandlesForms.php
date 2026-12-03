<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait HandlesForms
{
    /** "one item per line" textarea -> array */
    protected function lines(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($l) => trim($l))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Store an uploaded image (if any) and delete the old one.
     * Returns the value to save in the column.
     */
    protected function storeImage(Request $request, string $field, string $folder, ?Model $model = null): ?string
    {
        $current = $model?->{$field};

        if ($request->boolean("remove_{$field}")) {
            $model?->deleteUploadedImage($current);
            $current = null;
        }

        if ($request->hasFile($field)) {
            $model?->deleteUploadedImage($current);

            return $request->file($field)->store($folder, 'public');
        }

        return $current;
    }

    /** Make a unique slug for the given model class. */
    protected function uniqueSlug(string $modelClass, string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: Str::random(6);
        $slug = $base;
        $i = 2;
        while ($modelClass::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}

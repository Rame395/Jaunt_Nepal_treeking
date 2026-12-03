<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasImage;

    protected $fillable = ['slug', 'title', 'category', 'image', 'excerpt', 'body', 'meta_title', 'meta_description', 'published_at', 'is_published'];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return ['published_at' => 'date:Y-m-d', 'is_published' => 'boolean'];
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)->orderByDesc('published_at')->orderByDesc('id');
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    use HasImage;

    protected $fillable = ['name', 'slug', 'description', 'content', 'image', 'sort_order'];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function treks(): HasMany
    {
        return $this->hasMany(Trek::class);
    }
}

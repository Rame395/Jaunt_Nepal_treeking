<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasImage;

    protected $fillable = ['slug', 'name', 'tagline', 'image', 'text', 'highlights', 'meta_title', 'meta_description', 'sort_order'];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return ['highlights' => 'array', 'sort_order' => 'integer'];
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasImage;

    protected $fillable = ['slug', 'name', 'days', 'level', 'place', 'price', 'image', 'description', 'meta_title', 'meta_description', 'is_active'];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return ['price' => 'float', 'days' => 'integer', 'is_active' => 'boolean'];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['slug', 'name', 'icon', 'meta', 'price', 'text', 'meta_title', 'meta_description', 'sort_order'];

    protected function casts(): array
    {
        return ['price' => 'float', 'sort_order' => 'integer'];
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    use HasImage;

    protected $fillable = ['name', 'role', 'years', 'langs', 'focus', 'bio', 'photo', 'meta_title', 'meta_description', 'sort_order'];

    protected $appends = ['photo_url'];

    protected function casts(): array
    {
        return ['years' => 'integer', 'sort_order' => 'integer'];
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return static::imageUrlFor($this->photo);
    }
}

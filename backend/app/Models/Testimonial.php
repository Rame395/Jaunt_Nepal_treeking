<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['name', 'email', 'country', 'trip', 'text', 'rating', 'source', 'is_active'];

    // Reviewer emails are for the admin only, never sent to the public API.
    protected $hidden = ['email'];

    protected function casts(): array
    {
        return ['rating' => 'integer', 'is_active' => 'boolean'];
    }
}

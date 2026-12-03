<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripRequest extends Model
{
    public const STATUSES = ['new', 'in_progress', 'quoted', 'closed'];

    protected $fillable = [
        'user_id', 'name', 'email', 'phone', 'destination', 'duration', 'travelers',
        'month', 'budget', 'interests', 'notes', 'status',
    ];

    protected function casts(): array
    {
        return ['interests' => 'array', 'travelers' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

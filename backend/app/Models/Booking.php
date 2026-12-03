<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Booking extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    protected $fillable = [
        'reference', 'user_id', 'contact_name', 'contact_email', 'contact_phone', 'trek_id', 'trek_name', 'travel_date', 'travelers',
        'price_per_person', 'total_price', 'notes', 'status', 'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date:Y-m-d',
            'travelers' => 'integer',
            'price_per_person' => 'float',
            'total_price' => 'float',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $b) {
            $b->reference ??= 'JN-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trek(): BelongsTo
    {
        return $this->belongsTo(Trek::class);
    }

    public function canBeCancelled(): bool
    {
        return $this->status === 'pending';
    }
}

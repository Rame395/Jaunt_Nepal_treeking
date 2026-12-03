<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trek extends Model
{
    use HasImage;

    public const DEFAULT_INCLUDES = [
        'Airport pickup and drop',
        'Licensed English-speaking guide and porter',
        'Teahouse accommodation with meals during the trek',
        'Trekking permits and national park fees',
        'Guide and porter insurance',
    ];

    public const DEFAULT_EXCLUDES = [
        'International flights and visa',
        'Travel and rescue insurance',
        'Personal gear and tips',
        'Hot showers, charging and bottled drinks',
        'Meals in Kathmandu',
    ];

    public const DIFFICULTIES = ['Easy', 'Easy–Moderate', 'Moderate', 'Challenging', 'Strenuous'];

    protected $fillable = [
        'slug', 'name', 'destination', 'region', 'region_id', 'days', 'altitude', 'difficulty', 'season', 'price',
        'image', 'summary', 'description', 'itinerary', 'includes', 'excludes', 'details', 'meta_title', 'meta_description', 'is_featured', 'is_active',
    ];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'itinerary' => 'array',
            'includes' => 'array',
            'excludes' => 'array',
            'details' => 'array',
            'price' => 'float',
            'days' => 'integer',
            'altitude' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function trekRegion(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'region_id');
    }
}

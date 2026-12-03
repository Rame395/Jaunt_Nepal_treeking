<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    public const KEY = 'site';

    protected $fillable = ['key', 'settings'];

    protected function casts(): array
    {
        return ['settings' => 'array'];
    }

    public static function defaults(): array
    {
        return [
            'site_name' => 'Jaunt Nepal',
            'tagline' => 'Journey Beyond Limits',
            'email' => 'info@jauntnepal.com',
            'phone' => '+977 980 000 0000',
            'whatsapp' => '9779800000000',
            'address' => 'Kathmandu, Nepal',
            'logo' => '/images/logo/jaunt-nepal-logo.png',
            'favicon' => '',
            'header_notice' => '',
            'header_menu' => [
                ['key' => 'trekking', 'label' => 'Trekking', 'url' => '/trekking'],
                ['key' => 'destinations', 'label' => 'Destinations', 'url' => '/destinations', 'children' => [
                    ['label' => 'Nepal', 'url' => '/destinations#nepal'],
                    ['label' => 'Bhutan', 'url' => '/destinations#bhutan'],
                    ['label' => 'Tibet', 'url' => '/destinations#tibet'],
                ]],
                ['key' => 'tours', 'label' => 'Tours', 'url' => '/tours'],
                ['key' => 'activities', 'label' => 'Activities', 'url' => '/activities'],
                ['key' => 'about', 'label' => 'About', 'url' => '/about', 'children' => [
                    ['label' => 'About Jaunt Nepal', 'url' => '/about'],
                    ['label' => 'Our Vision', 'url' => '/about/our-vision'],
                    ['label' => 'Why Jaunt Nepal', 'url' => '/about/why-jaunt-nepal'],
                    ['label' => 'Responsible Travel', 'url' => '/about/responsible-travel'],
                ]],
                ['key' => 'guides', 'label' => 'Guides', 'url' => '/guides'],
                ['key' => 'blog', 'label' => 'Blog', 'url' => '/blog'],
                ['key' => 'contact', 'label' => 'Contact', 'url' => '/contact'],
            ],
            'footer_about' => 'A Kathmandu-based team of guides and planners. We run treks, tours and activities across Nepal, and we answer our own emails.',
            'footer_columns' => [
                ['title' => 'Trips', 'links' => [
                    ['label' => 'Trekking in Nepal', 'url' => '/trekking'],
                    ['label' => 'Tour packages', 'url' => '/tours'],
                    ['label' => 'Activities', 'url' => '/activities'],
                    ['label' => 'Destinations', 'url' => '/destinations'],
                    ['label' => 'Custom trips', 'url' => '/customize-trip'],
                ]],
                ['title' => 'Company', 'links' => [
                    ['label' => 'About us', 'url' => '/about'],
                    ['label' => 'Our guides', 'url' => '/guides'],
                    ['label' => 'Blog', 'url' => '/blog'],
                ]],
                ['title' => 'Help', 'links' => [
                    ['label' => 'Contact us', 'url' => '/contact'],
                    ['label' => 'Payment procedure', 'url' => '/about/payment-procedure'],
                    ['label' => 'Terms and conditions', 'url' => '/about/terms-and-conditions'],
                    ['label' => 'Privacy policy', 'url' => '/about/privacy-policy'],
                ]],
            ],
            'social_links' => [
                ['label' => 'Facebook', 'url' => ''],
                ['label' => 'Instagram', 'url' => ''],
                ['label' => 'TikTok', 'url' => ''],
                ['label' => 'YouTube', 'url' => ''],
            ],
            'theme' => [
                'brand' => '#013b84',
                'brand_dark' => '#012a5e',
                'brand_deep' => '#021d42',
                'accent' => '#f5b432',
                'accent_dark' => '#d99412',
                'font' => 'Poppins',
            ],
            'seo' => [
                'title' => 'Jaunt Nepal | Trekking & Adventures',
                'description' => 'Explore Nepal with local guides. Discover Himalayan treks, tours, and adventures with Jaunt Nepal.',
                'routes' => [],
            ],
            'footer_copyright' => '',
        ];
    }

    public static function current(): self
    {
        $record = static::firstOrCreate(
            ['key' => self::KEY],
            ['settings' => self::defaults()],
        );
        $defaults = self::defaults();

$stored = is_array($record->settings)
    ? $record->settings
    : [];

// Merge general settings
$settings = array_replace($defaults, $stored);

// Merge theme settings
$settings['theme'] = array_replace(
    $defaults['theme'] ?? [],
    $stored['theme'] ?? []
);

// Merge SEO settings
$settings['seo'] = array_replace(
    $defaults['seo'] ?? [],
    $stored['seo'] ?? []
);

// Assign the complete array back to the model
$record->settings = $settings;

return $record;
    }

    public function publicSettings(): array
    {
        $settings = $this->settings ?? self::defaults();
        foreach (['logo', 'favicon'] as $field) {
            $path = $settings[$field] ?? '';
            if ($path && str_starts_with($path, '/images/')) {
                $settings[$field] = rtrim(config('frontend.url'), '/').$path;
            } elseif ($path && !str_starts_with($path, 'http') && !str_starts_with($path, '/')) {
                $settings[$field] = url(Storage::disk('public')->url($path));
            }
        }

        return $settings;
    }
}

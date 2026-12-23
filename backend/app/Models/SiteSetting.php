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
                    ['label' => 'Why with us?', 'url' => '/why-jaunt-nepal'],
                    ['label' => 'Our Vision', 'url' => '/our-vision'],
                    ['label' => 'Review', 'url' => '/reviews'],
                    ['label' => 'Who we are?', 'url' => '/about'],
                    ['label' => 'Certificate & Permit', 'url' => '/legal-documents'],
                    ['label' => 'Our Blog', 'url' => '/blog'],
                    ['label' => 'Our Team', 'url' => '/guides'],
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
                    ['label' => 'Traveller reviews', 'url' => '/reviews'],
                    ['label' => 'Our guides', 'url' => '/guides'],
                    ['label' => 'Blog', 'url' => '/blog'],
                ]],
                ['title' => 'Help', 'links' => [
                    ['label' => 'Contact us', 'url' => '/contact'],
                    ['label' => 'Payment procedure', 'url' => '/payment-procedure'],
                    ['label' => 'Terms and conditions', 'url' => '/terms-and-conditions'],
                    ['label' => 'Privacy policy', 'url' => '/privacy-policy'],
                ]],
            ],
            'social_links' => [
                ['label' => 'Facebook', 'url' => ''],
                ['label' => 'Instagram', 'url' => ''],
                ['label' => 'TikTok', 'url' => ''],
                ['label' => 'YouTube', 'url' => ''],
            ],
            'theme' => self::themeDefaults(),
            'home_sections' => self::homeSectionDefaults(),
            'seo' => [
                'title' => 'Jaunt Nepal | Trekking & Adventures',
                'description' => 'Explore Nepal with local guides. Discover Himalayan treks, tours, and adventures with Jaunt Nepal.',
                'routes' => [],
            ],
            'footer_copyright' => '',
        ];
    }

    /**
     * Every colour / typography / layout control the admin can change.
     * One source of truth: the admin form, validation, defaults and the public API all read this list.
     * type: color | select
     */
    public static function themeFields(): array
    {
        return [
            'Brand colours' => [
                'brand' => ['Primary brand', 'color', '#243010', 'Main brand colour (dark green by default).'],
                'brand_dark' => ['Dark brand', 'color', '#243010', 'Hover / gradient partner of the primary colour.'],
                'brand_deep' => ['Deep brand', 'color', '#243010', 'Top bar and very dark surfaces.'],
                'accent' => ['Accent', 'color', '#c6a15b', 'Gold highlights, eyebrows, small details.'],
                'accent_dark' => ['Dark accent', 'color', '#a98243', 'Accent on light backgrounds.'],
                'page_bg' => ['Page background', 'color', '#ffffff', 'Background behind all sections.'],
            ],
            'Navigation bar' => [
                'topbar_bg' => ['Top contact strip', 'color', '#243010', 'Thin strip above the menu (if shown).'],
                'nav_bg' => ['Menu background (after scroll)', 'color', '#ffffff', 'Menu background once the visitor scrolls.'],
                'nav_text' => ['Menu text (after scroll)', 'color', '#243010', 'Link colour on the solid menu.'],
                'nav_active' => ['Active page link', 'color', '#a98243', 'The link of the page you are currently on.'],
                'nav_hover' => ['Menu link hover', 'color', '#c6a15b', 'Colour when a menu link is hovered.'],
                'nav_dropdown_bg' => ['Dropdown background', 'color', '#ffffff', 'Mega menu and dropdown panels.'],
            ],
            'Titles and text' => [
                'title' => ['Title colour', 'color', '#243010', 'Headings (H1–H6).'],
                'title_hover' => ['Title hover', 'color', '#a98243', 'Linked titles (cards, lists) on hover.'],
                'text' => ['Body text', 'color', '#1b2a25', 'Paragraph text.'],
                'muted' => ['Muted text', 'color', '#66726a', 'Captions, meta lines, helper text.'],
                'link_hover' => ['Text link hover', 'color', '#a98243', 'Links inside text on hover.'],
            ],
            'Buttons' => [
                'button_bg' => ['Button background', 'color', '#243010', 'Primary buttons.'],
                'button_text' => ['Button text', 'color', '#ffffff', 'Primary button label.'],
                'button_hover_bg' => ['Button hover background', 'color', '#c6a15b', 'Primary buttons on hover.'],
                'button_hover_text' => ['Button hover text', 'color', '#243010', 'Primary button label on hover.'],
                'button_alt_bg' => ['Gold button background', 'color', '#c6a15b', 'Secondary (gold) buttons.'],
                'button_alt_text' => ['Gold button text', 'color', '#243010', 'Secondary button label.'],
            ],
            'Arrows and sliders' => [
                'arrow' => ['Arrow icon', 'color', '#243010', 'Arrow icon colour on cards and sliders.'],
                'arrow_bg' => ['Arrow background', 'color', '#eef2df', 'Circle behind the arrow.'],
                'arrow_hover' => ['Arrow icon hover', 'color', '#ffffff', 'Arrow icon on hover.'],
                'arrow_hover_bg' => ['Arrow background hover', 'color', '#243010', 'Circle behind the arrow on hover.'],
            ],
            'Footer' => [
                'footer_bg' => ['Footer background', 'color', '#243010', 'Footer panel.'],
                'footer_text' => ['Footer text', 'color', '#d4e0f5', 'Paragraphs and links.'],
                'footer_heading' => ['Footer headings', 'color', '#ffffff', 'Column titles.'],
                'footer_hover' => ['Footer link hover', 'color', '#c6a15b', 'Footer links on hover.'],
            ],
            'Typography and layout' => [
                'font' => ['Body font', 'select', 'Poppins', 'Used for paragraphs, buttons and menus.', [
                    'Poppins' => 'Poppins', 'Inter' => 'Inter', 'Roboto' => 'Roboto', 'Open Sans' => 'Open Sans', 'Montserrat' => 'Montserrat', 'Lato' => 'Lato',
                ]],
                'heading_font' => ['Title font', 'select', 'Cormorant', 'Used for all titles.', [
                    'Cormorant' => 'Cormorant (elegant serif)', 'Playfair Display' => 'Playfair Display (serif)', 'DM Serif Display' => 'DM Serif Display (serif)',
                    'Poppins' => 'Poppins', 'Inter' => 'Inter', 'Montserrat' => 'Montserrat', 'Roboto' => 'Roboto',
                ]],
                'base_font_size' => ['Text size', 'select', '16', 'One size for all body text across the website.', [
                    '15' => '15 px – compact', '16' => '16 px – standard', '17' => '17 px – comfortable', '18' => '18 px – large',
                ]],
                'title_scale' => ['Title size', 'select', 'balanced', 'All headings follow one consistent scale.', [
                    'compact' => 'Compact', 'balanced' => 'Balanced', 'bold' => 'Bold',
                ]],
                'section_spacing' => ['Section spacing', 'select', 'comfortable', 'Space between page sections.', [
                    'compact' => 'Compact', 'comfortable' => 'Comfortable', 'spacious' => 'Spacious',
                ]],
                'radius' => ['Corner style', 'select', 'soft', 'Cards, images and buttons.', [
                    'sharp' => 'Sharp', 'soft' => 'Soft', 'round' => 'Very round',
                ]],
                'motion' => ['Animations', 'select', 'smooth', 'Scroll reveal and hover effects.', [
                    'off' => 'Off', 'subtle' => 'Subtle', 'smooth' => 'Smooth', 'lively' => 'Lively',
                ]],
            ],
        ];
    }

    public static function themeDefaults(): array
    {
        $defaults = [];
        foreach (self::themeFields() as $fields) {
            foreach ($fields as $key => $field) {
                $defaults[$key] = $field[2];
            }
        }

        return $defaults;
    }

    /** Sections of the home page, in default order. */
    public static function homeSectionCatalog(): array
    {
        return [
            'hero' => 'Hero slider',
            'associations' => 'Associated with (logos)',
            'categories' => 'Top adventure categories',
            'about' => 'About intro',
            'packages' => 'Best selling packages',
            'regions' => 'Popular trekking regions',
            'activities' => 'Activities',
            'why' => 'Why choose us',
            'testimonials' => 'Testimonials',
            'blog' => 'Latest blog posts',
            'faq' => 'FAQs',
            'cta' => 'Call-to-action banner',
        ];
    }

    public static function homeSectionDefaults(): array
    {
        return collect(self::homeSectionCatalog())
            ->map(fn ($label, $key) => ['key' => $key, 'label' => $label, 'enabled' => true])
            ->values()
            ->all();
    }

    /** Stored list -> complete list: unknown keys dropped, missing ones appended. */
    public static function normalizeHomeSections(?array $stored): array
    {
        $catalog = self::homeSectionCatalog();
        $result = [];
        $seen = [];
        foreach ($stored ?? [] as $row) {
            $key = $row['key'] ?? null;
            if (!$key || !isset($catalog[$key]) || isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $result[] = ['key' => $key, 'label' => $catalog[$key], 'enabled' => (bool) ($row['enabled'] ?? true)];
        }
        foreach ($catalog as $key => $label) {
            if (!isset($seen[$key])) {
                $result[] = ['key' => $key, 'label' => $label, 'enabled' => true];
            }
        }

        return $result;
    }

    public static function current(): self
    {
        $record = static::firstOrCreate(
            ['key' => self::KEY],
            ['settings' => self::defaults()],
        );

        $defaults = self::defaults();
        $stored = is_array($record->settings) ? $record->settings : [];

        $settings = array_replace($defaults, $stored);
        $settings['theme'] = self::mergeTheme($stored['theme'] ?? []);
        $settings['seo'] = array_replace($defaults['seo'], $stored['seo'] ?? []);
        $settings['home_sections'] = self::normalizeHomeSections($stored['home_sections'] ?? null);

        $record->settings = $settings;

        return $record;
    }

    /** Stored theme (possibly from an older version) merged over the defaults. */
    public static function mergeTheme(array $stored): array
    {
        // Older installs saved the body font as "Cormorant Garamond" (Poppins text + Cormorant titles).
        if (($stored['font'] ?? null) === 'Cormorant Garamond') {
            $stored['font'] = 'Poppins';
            $stored['heading_font'] = $stored['heading_font'] ?? 'Cormorant';
        }

        $theme = array_replace(self::themeDefaults(), array_filter($stored, fn ($v) => $v !== null && $v !== ''));

        // Keep derived colours in step with older saves that only set the brand colours.
        if (isset($stored['brand'])) {
            foreach (['brand_dark', 'brand_deep'] as $key) {
                if (!isset($stored[$key]) || strtolower((string) $stored[$key]) === '#243010') {
                    $theme[$key] = $stored['brand'];
                }
            }
        }
        foreach (['title' => 'brand', 'button_bg' => 'brand', 'nav_text' => 'brand', 'arrow' => 'brand', 'footer_bg' => 'brand', 'topbar_bg' => 'brand_deep', 'arrow_hover_bg' => 'brand'] as $key => $from) {
            if (!isset($stored[$key]) && isset($stored[$from])) {
                $theme[$key] = $stored[$from];
            }
        }
        if (!isset($stored['topbar_bg']) || strtolower((string) $stored['topbar_bg']) === '#243010') {
            $theme['topbar_bg'] = $theme['brand_deep'];
        }
        if (!isset($stored['button_hover_bg']) && isset($stored['accent'])) {
            $theme['button_hover_bg'] = $stored['accent'];
        }
        if (!isset($stored['nav_hover']) && isset($stored['accent'])) {
            $theme['nav_hover'] = $stored['accent'];
        }
        if (!isset($stored['nav_active']) && isset($stored['accent_dark'])) {
            $theme['nav_active'] = $stored['accent_dark'];
        }

        return $theme;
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
        $settings['theme'] = self::mergeTheme($settings['theme'] ?? []);
        $settings['home_sections'] = self::normalizeHomeSections($settings['home_sections'] ?? null);

        return $settings;
    }
}

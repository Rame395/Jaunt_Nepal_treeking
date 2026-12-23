<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Guide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Region;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\Trek;
use App\Models\TripRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = require __DIR__.'/data/content.php';

        $regionIdsByName = [];
        foreach ($data['regions'] as $i => $regionData) {
            $region = Region::firstOrNew(['name' => $regionData['name']]);
            $region->slug = $region->slug ?: $regionData['slug'];
            $region->description = $region->description ?: $regionData['description'];
            $region->content = $region->content ?: $regionData['content'];
            if (!$region->exists) {
                $region->sort_order = $i;
            }
            $region->save();
            $regionIdsByName[Str::lower(trim($region->name))] = $region->id;
        }

        // ---- Accounts --------------------------------------------------------
        $admin = User::updateOrCreate(['email' => 'admin@jauntnepal.com'], [
            'name' => 'Jaunt Nepal Admin',
            'password' => 'password',
            'city' => 'Kathmandu',
            'country' => 'Nepal',
        ]);
        $admin->forceFill(['role' => 'admin'])->save();

        $demo = User::updateOrCreate(['email' => 'traveler@example.com'], [
            'name' => 'Demo Traveler',
            'password' => 'password',
            'phone' => '+977 980 000 0001',
            'city' => 'Pokhara',
            'country' => 'Nepal',
            'bio' => 'Weekend hiker planning my first high-altitude trek.',
        ]);

        // ---- Content ---------------------------------------------------------
        $featured = 0;
        foreach ($data['treks'] as $slug => $t) {
            $regionName = Str::lower(trim($t['region']));
            if (!isset($regionIdsByName[$regionName])) {
                throw new \LogicException("No seeded region matches trek region '{$t['region']}'.");
            }

            Trek::updateOrCreate(['slug' => $slug], [
                'name' => $t['name'],
                'destination' => 'nepal',
                'region' => $t['region'],
                'region_id' => $regionIdsByName[$regionName],
                'days' => $t['days'],
                'altitude' => $t['altitude'],
                'difficulty' => $t['difficulty'],
                'season' => $t['season'],
                'price' => $t['price'],
                'image' => $t['image'],
                'summary' => $t['summary'],
                'itinerary' => $t['itinerary'],
                'includes' => $data['includes'],
                'excludes' => $data['excludes'],
                'is_featured' => $featured++ < 4,
                'is_active' => true,
            ]);
        }

        foreach ($data['tours'] as $t) {
            Tour::updateOrCreate(['slug' => Str::slug($t['name'])], [
                'name' => $t['name'],
                'days' => $t['days'],
                'level' => $t['level'],
                'place' => $t['place'],
                'price' => $t['price'],
                'image' => $t['image'],
            ]);
        }

        foreach ($data['activities'] as $i => $a) {
            Activity::updateOrCreate(['slug' => $a['id']], [
                'name' => $a['name'],
                'icon' => $a['icon'],
                'meta' => $a['meta'],
                'price' => $a['price'],
                'text' => $a['text'],
                'sort_order' => $i,
            ]);
        }

        foreach ($data['destinations'] as $i => $d) {
            Destination::updateOrCreate(['slug' => $d['id']], [
                'name' => $d['name'],
                'tagline' => $d['tagline'],
                'image' => $d['image'],
                'text' => $d['text'],
                'highlights' => $d['highlights'],
                'sort_order' => $i,
            ]);
        }

        foreach ($data['guides'] as $i => $g) {
            Guide::updateOrCreate(['name' => $g['name']], [
                'role' => $g['role'],
                'years' => $g['years'],
                'langs' => $g['langs'],
                'focus' => $g['focus'],
                'sort_order' => $i,
            ]);
        }

        foreach ($data['posts'] as $p) {
            Post::updateOrCreate(['slug' => Str::slug($p['title'])], [
                'title' => $p['title'],
                'category' => $p['cat'],
                'image' => $p['image'],
                'excerpt' => $p['text'],
                'body' => $p['text'],
                'published_at' => Carbon::parse($p['date']),
                'is_published' => true,
            ]);
        }

        foreach ($data['testimonials'] as $t) {
            Testimonial::updateOrCreate(['name' => $t['name']], [
                'country' => $t['from'],
                'trip' => $t['trip'],
                'text' => $t['text'],
                'rating' => 5,
            ]);
        }

        foreach ($data['faqs'] as $i => [$q, $a]) {
            Faq::updateOrCreate(['question' => $q], ['answer' => $a, 'sort_order' => $i]);
        }

        Page::seedDefaults();

        // ---- Sample activity so the dashboard isn't empty ----------------------
        if (Booking::count() === 0) {
            $ebc = Trek::where('slug', 'everest-base-camp')->first();
            $abc = Trek::where('slug', 'annapurna-base-camp')->first();
            foreach ([[$ebc, 2, 'confirmed', 45], [$abc, 1, 'pending', 70]] as [$trek, $people, $status, $inDays]) {
                Booking::create([
                    'user_id' => $demo->id,
                    'trek_id' => $trek->id,
                    'trek_name' => $trek->name,
                    'travel_date' => now()->addDays($inDays),
                    'travelers' => $people,
                    'price_per_person' => $trek->price,
                    'total_price' => $trek->price * $people,
                    'status' => $status,
                ]);
            }

            TripRequest::create([
                'user_id' => $demo->id,
                'name' => $demo->name,
                'email' => $demo->email,
                'destination' => 'Bhutan',
                'duration' => '6 – 10 days',
                'travelers' => 2,
                'budget' => '$1,500 – $3,000',
                'interests' => ['Culture', 'Photography'],
                'notes' => 'Would love to see a festival if the dates work.',
            ]);

            ContactMessage::create([
                'name' => 'Priya S.',
                'email' => 'priya@example.com',
                'subject' => 'Group discount',
                'message' => 'Do you offer discounts for a group of 8 on the Langtang trek?',
            ]);
        }
    }
}

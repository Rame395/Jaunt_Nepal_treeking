<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180);
            $table->string('slug', 120)->unique();
            $table->string('badge', 100)->nullable();
            $table->string('duration_label', 100)->nullable();
            $table->string('summary_line', 255)->nullable();
            $table->string('cta_label', 80)->nullable();
            $table->string('eyebrow', 120)->nullable();
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('image')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::table('treks', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('region_id')->constrained('categories')->nullOnDelete();
        });

        $now = now();
        $trekkingId = DB::table('categories')->insertGetId([
            'name' => 'Trekking',
            'slug' => 'trekking',
            'badge' => '4+ Routes',
            'duration_label' => '5–18 Days',
            'summary_line' => 'Routes: 4+ Treks · Duration: 5–18 Days · Max Alt.: 5,545 m',
            'cta_label' => 'Explore Routes',
            'eyebrow' => 'TREKKING ADVENTURES',
            'description' => 'From short valley walks to high Himalayan passes — filter by region, length and difficulty.',
            'content' => null,
            'image' => '/images/everest.jpg',
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('categories')->insert([
            [
                'name' => 'VIP & Private',
                'slug' => 'vip-private',
                'badge' => 'Bespoke Luxury',
                'duration_label' => 'Boutique',
                'summary_line' => 'Style: Private · Stay: Boutique · Guide: Dedicated',
                'cta_label' => 'Explore VIP',
                'eyebrow' => 'BESPOKE LUXURY',
                'description' => 'Tailor-made private Himalayan journeys with boutique lodges, flexible pacing, and dedicated senior guides.',
                'content' => null,
                'image' => '/images/annapurna.jpg',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Heli & Adventures',
                'slug' => 'heli-adventures',
                'badge' => 'Experiences',
                'duration_label' => '3 Hrs–3 Days',
                'summary_line' => 'Trips: Active · Duration: 3 Hrs–3 Days · Pace: All Levels',
                'cta_label' => 'Explore Charters',
                'eyebrow' => 'HELI & ADVENTURES',
                'description' => 'Scenic helicopter charters, high-mountain fly-ins, and thrilling Himalayan day adventures.',
                'content' => null,
                'image' => '/images/mustang.jpg',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Tours & Wildlife',
                'slug' => 'tours-wildlife',
                'badge' => '4+ Packages',
                'duration_label' => '1–7 Days',
                'summary_line' => 'Tours: 4+ Trips · Duration: 1–7 Days · Focus: Culture & Safari',
                'cta_label' => 'Explore Tours',
                'eyebrow' => 'TOURS & WILDLIFE',
                'description' => 'UNESCO heritage city tours, Pokhara retreats, and Chitwan jungle safaris across Nepal.',
                'content' => null,
                'image' => '/images/annapurna.jpg',
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // Link existing treks to the Trekking category by default so the category page is immediately populated.
        DB::table('treks')->whereNull('category_id')->update(['category_id' => $trekkingId]);
    }

    public function down(): void
    {
        Schema::table('treks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });

        Schema::dropIfExists('categories');
    }
};

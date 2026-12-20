<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('badge')->nullable();
            $table->string('title');
            $table->text('subtitle')->nullable();
            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();
            $table->string('secondary_button_text')->nullable();
            $table->string('secondary_button_url')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('hero_slides')->insert([
            [
                'badge' => 'Everest Base Camp · 5,364 m',
                'title' => 'Walk beneath the world’s highest peaks',
                'subtitle' => 'Sherpa villages, monastery trails and the Khumbu Glacier, led by local guides.',
                'button_text' => 'Explore this trek',
                'button_url' => '/trekking',
                'secondary_button_text' => 'Customize my trip',
                'secondary_button_url' => '/customize-trip',
                'image' => 'everest.jpg',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'badge' => 'Annapurna Circuit · Thorong La 5,416 m',
                'title' => 'Cross high passes, find your wild',
                'subtitle' => 'Follow ancient trails through mountain villages, deep valleys and the Annapurna range.',
                'button_text' => 'Explore this region',
                'button_url' => '/trekking?region=annapurna',
                'secondary_button_text' => 'Customize my trip',
                'secondary_button_url' => '/customize-trip',
                'image' => 'annapurna.jpg',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'badge' => 'Upper Mustang · The forbidden kingdom',
                'title' => 'Discover Nepal’s hidden kingdom',
                'subtitle' => 'Explore wind-carved canyons, cliffside monasteries and the timeless culture of Mustang.',
                'button_text' => 'Explore Mustang',
                'button_url' => '/destinations',
                'secondary_button_text' => 'Customize my trip',
                'secondary_button_url' => '/customize-trip',
                'image' => 'mustang.jpg',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};

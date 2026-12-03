<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('treks', function (Blueprint $table) {
            $table->foreignId('region_id')->nullable()->after('region')->constrained()->restrictOnDelete();
        });

        $now = now();
        $regionsByName = [];
        foreach (DB::table('treks')->whereNotNull('region')->distinct()->orderBy('region')->pluck('region') as $legacyName) {
            $name = trim($legacyName);
            if ($name === '') {
                continue;
            }

            $normalizedName = strtolower($name);
            if (!isset($regionsByName[$normalizedName])) {
                $baseSlug = Str::slug($name) ?: 'region';
                $slug = $baseSlug;
                $suffix = 2;
                while (DB::table('regions')->where('slug', $slug)->exists()) {
                    $slug = $baseSlug.'-'.$suffix++;
                }

                $regionsByName[$normalizedName] = DB::table('regions')->insertGetId([
                    'name' => $name,
                    'slug' => $slug,
                    'sort_order' => count($regionsByName),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::table('treks')
                ->whereRaw('LOWER(TRIM(region)) = ?', [$normalizedName])
                ->update([
                    'region' => $name,
                    'region_id' => $regionsByName[$normalizedName],
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('treks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('region_id');
        });

        Schema::dropIfExists('regions');
    }
};

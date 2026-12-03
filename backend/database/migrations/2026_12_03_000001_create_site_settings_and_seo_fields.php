<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('settings');
            $table->timestamps();
        });

        foreach (['treks', 'tours', 'activities', 'destinations', 'guides', 'posts'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('meta_title', 255)->nullable();
                $table->text('meta_description')->nullable();
            });
        }
        Schema::table('guides', function (Blueprint $table) {
            $table->longText('bio')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('guides', function (Blueprint $table) {
            $table->dropColumn('bio');
        });
        foreach (['posts', 'guides', 'destinations', 'activities', 'tours', 'treks'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn(['meta_title', 'meta_description']);
            });
        }

        Schema::dropIfExists('site_settings');
    }
};

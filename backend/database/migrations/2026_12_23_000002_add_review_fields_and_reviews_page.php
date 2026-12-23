<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->string('email')->nullable()->after('name');
            $table->string('source', 20)->default('admin')->after('rating');
        });

        // Add the Reviews page to sites that already have their pages set up.
        if (Schema::hasTable('pages') && Page::query()->exists() && ! Page::where('slug', 'reviews')->exists()) {
            foreach (Page::defaults() as $item) {
                if ($item['slug'] === 'reviews') {
                    Page::create($item);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropColumn(['email', 'source']);
        });
    }
};

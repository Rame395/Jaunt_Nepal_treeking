<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A logged-in user books a specific trek.
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('trek_id')->nullable()->constrained()->nullOnDelete();
            $table->string('trek_name'); // kept even if the trek is deleted later
            $table->date('travel_date');
            $table->unsignedSmallInteger('travelers')->default(1);
            $table->decimal('price_per_person', 10, 2);
            $table->decimal('total_price', 10, 2);
            $table->text('notes')->nullable();
            $table->string('status')->default('pending'); // pending | confirmed | completed | cancelled
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        // "Customize your trip" form. Guests can send it too.
        Schema::create('trip_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('destination');
            $table->string('duration');
            $table->unsignedSmallInteger('travelers')->default(1);
            $table->string('month')->nullable();
            $table->string('budget')->nullable();
            $table->json('interests')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('new'); // new | in_progress | quoted | closed
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('trip_requests');
        Schema::dropIfExists('bookings');
    }
};

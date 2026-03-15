<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cruises', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('name', 200);
            $table->integer('star_class')->default(5);
            $table->text('desc_vi')->nullable();
            $table->text('desc_en')->nullable();
            $table->text('long_desc_vi')->nullable();
            $table->text('long_desc_en')->nullable();
            $table->string('price_from', 50)->nullable();
            $table->integer('cabin_count')->nullable();
            $table->integer('year_launched')->nullable();
            $table->string('route_vi', 200)->nullable();
            $table->string('route_en', 200)->nullable();
            $table->decimal('rating', 3, 1)->default(0);
            $table->integer('review_count')->default(0);
            $table->string('theme_color', 20)->nullable();
            $table->string('image', 300)->nullable();
            $table->json('gallery')->nullable();
            $table->json('highlights_vi')->nullable();
            $table->json('highlights_en')->nullable();
            $table->json('amenities_vi')->nullable();
            $table->json('amenities_en')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('cruise_cabins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cruise_id')->constrained()->cascadeOnDelete();
            $table->string('name_vi', 150);
            $table->string('name_en', 150);
            $table->string('size', 50)->nullable();
            $table->string('bed_vi', 200)->nullable();
            $table->string('bed_en', 200)->nullable();
            $table->string('price', 100)->nullable();
            $table->text('desc_vi')->nullable();
            $table->text('desc_en')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('cruise_itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cruise_id')->constrained()->cascadeOnDelete();
            $table->integer('day_number');
            $table->string('title_vi', 200);
            $table->string('title_en', 200);
            $table->json('items_vi');
            $table->json('items_en');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tourist_services', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('name_vi', 150);
            $table->string('name_en', 150);
            $table->text('desc_vi')->nullable();
            $table->text('desc_en')->nullable();
            $table->integer('price_adult')->nullable();
            $table->integer('price_child')->nullable();
            $table->string('image', 300)->nullable();
            $table->string('icon', 100)->nullable();
            $table->json('highlights_vi')->nullable();
            $table->json('highlights_en')->nullable();
            $table->string('category_vi', 100)->nullable();
            $table->string('category_en', 100)->nullable();
            $table->decimal('rating', 3, 1)->default(0);
            $table->integer('review_count')->default(0);
            $table->boolean('is_combo')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tourist_services');
        Schema::dropIfExists('cruise_itineraries');
        Schema::dropIfExists('cruise_cabins');
        Schema::dropIfExists('cruises');
    }
};

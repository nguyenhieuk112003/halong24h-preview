<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('name_vi', 100);
            $table->string('name_en', 100);
            $table->string('icon', 100)->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_type_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 50)->unique();
            $table->string('name_vi', 100);
            $table->string('name_en', 100);
            $table->integer('bedroom_count')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('view_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('name_vi', 100);
            $table->string('name_en', 100);
            $table->string('icon', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_type_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 100)->unique();
            $table->string('name_vi', 200);
            $table->string('name_en', 200);
            $table->string('short_name', 100)->nullable();
            $table->string('address', 400);
            $table->string('ward', 100)->nullable();
            $table->string('district', 100)->default('Bãi Cháy');
            $table->string('city', 100)->default('Hạ Long, Quảng Ninh');
            $table->integer('total_floors')->nullable();
            $table->text('description_vi')->nullable();
            $table->text('description_en')->nullable();
            $table->string('gmap_url', 500)->nullable();
            $table->text('gmap_iframe')->nullable();
            $table->json('nearby_landmarks')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('amenity_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('name_vi', 100);
            $table->string('name_en', 100);
            $table->string('icon', 100)->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('amenity_categories')->nullOnDelete();
            $table->string('icon', 100)->default('fa-check');
            $table->string('name_vi', 100);
            $table->string('name_en', 100);
            $table->string('description_vi', 300)->nullable();
            $table->string('description_en', 300)->nullable();
            $table->boolean('is_common')->default(false);
            $table->timestamps();
        });

        Schema::create('features', function (Blueprint $table) {
            $table->id();
            $table->string('name_vi', 50);
            $table->string('name_en', 50);
            $table->string('icon', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('paid_services', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('name_vi', 150);
            $table->string('name_en', 150);
            $table->string('description_vi', 300)->nullable();
            $table->string('description_en', 300)->nullable();
            $table->integer('price_min')->nullable();
            $table->integer('price_max')->nullable();
            $table->string('price_unit', 50)->nullable();
            $table->string('icon', 100)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paid_services');
        Schema::dropIfExists('features');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('amenity_categories');
        Schema::dropIfExists('buildings');
        Schema::dropIfExists('view_types');
        Schema::dropIfExists('room_types');
        Schema::dropIfExists('property_types');
    }
};

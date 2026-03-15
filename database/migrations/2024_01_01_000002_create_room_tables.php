<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_type_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('room_type_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('building_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('view_type_id')->nullable()->constrained()->nullOnDelete();

            $table->string('name_vi', 150);
            $table->string('name_en', 150);
            $table->string('slug', 200)->unique();
            $table->string('code', 50)->nullable();
            $table->text('description_vi')->nullable();
            $table->text('description_en')->nullable();
            $table->string('tagline_vi', 300)->nullable();
            $table->string('tagline_en', 300)->nullable();

            // Room specs
            $table->integer('bedroom_count')->nullable();
            $table->integer('bed_count')->nullable();
            $table->integer('bathroom_count')->nullable();
            $table->integer('wc_count')->nullable();
            $table->integer('area')->nullable();
            $table->integer('area_max')->nullable();
            $table->string('floor', 50)->nullable();

            // Capacity
            $table->integer('adult')->default(2);
            $table->integer('children')->default(0);
            $table->integer('standard_adults')->nullable();
            $table->integer('standard_children')->nullable();
            $table->integer('free_children_age')->default(6);
            $table->integer('max_guests')->nullable();

            // Surcharges
            $table->integer('surcharge_adult_price')->default(250000);
            $table->integer('surcharge_adult_from_age')->default(12);
            $table->integer('surcharge_child_price')->default(150000);
            $table->integer('surcharge_child_age_min')->default(6);
            $table->integer('surcharge_child_age_max')->default(11);

            // Time
            $table->time('checkin_time')->default('14:00');
            $table->time('checkout_time')->default('12:00');
            $table->integer('extra_hour_fee')->default(500000);

            // Pricing
            $table->integer('price')->default(0);
            $table->integer('price_weekend')->nullable();
            $table->integer('price_holiday')->nullable();
            $table->integer('deposit_amount')->default(0);

            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('room_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('image', 150);
            $table->boolean('is_thumb')->default(false);
            $table->integer('sort_order')->default(0);
            $table->string('caption', 200)->nullable();
            $table->timestamps();
        });

        Schema::create('bedroom_layouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('label_vi', 100)->nullable();
            $table->string('label_en', 100)->nullable();
            $table->string('bed_config_vi', 200);
            $table->string('bed_config_en', 200);
            $table->integer('area')->nullable();
            $table->boolean('has_ensuite')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('room_amenities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->foreignId('facility_id')->constrained('facilities')->cascadeOnDelete();
            $table->boolean('is_free')->default(true);
            $table->string('note', 200)->nullable();
            $table->unique(['room_id', 'facility_id']);
        });

        Schema::create('room_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->foreignId('feature_id')->constrained('features')->cascadeOnDelete();
            $table->unique(['room_id', 'feature_id']);
        });

        Schema::create('room_paid_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->foreignId('paid_service_id')->constrained()->cascadeOnDelete();
            $table->integer('price_override_min')->nullable();
            $table->integer('price_override_max')->nullable();
            $table->string('note', 200)->nullable();
            $table->unique(['room_id', 'paid_service_id']);
        });

        Schema::create('room_calendars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('status', 20)->default('available');
            $table->string('note', 255)->nullable();
            $table->timestamps();
            $table->unique(['room_id', 'date']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_calendars');
        Schema::dropIfExists('room_paid_services');
        Schema::dropIfExists('room_features');
        Schema::dropIfExists('room_amenities');
        Schema::dropIfExists('bedroom_layouts');
        Schema::dropIfExists('room_images');
        Schema::dropIfExists('rooms');
    }
};

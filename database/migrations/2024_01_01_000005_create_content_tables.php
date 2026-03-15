<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carousels', function (Blueprint $table) {
            $table->id();
            $table->string('image', 300);
            $table->string('title_vi', 200)->nullable();
            $table->string('title_en', 200)->nullable();
            $table->string('subtitle_vi', 300)->nullable();
            $table->string('subtitle_en', 300)->nullable();
            $table->string('link', 300)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_details', function (Blueprint $table) {
            $table->id();
            $table->string('address', 200);
            $table->string('gmap_url', 300)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('facebook', 200)->nullable();
            $table->string('instagram', 200)->nullable();
            $table->string('zalo', 200)->nullable();
            $table->string('twitter', 200)->nullable();
            $table->text('gmap_iframe')->nullable();
            $table->timestamps();
        });

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('role_vi', 100)->nullable();
            $table->string('role_en', 100)->nullable();
            $table->string('picture', 150);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150);
            $table->string('subject', 200);
            $table->text('message');
            $table->boolean('seen')->default(false);
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('title_vi', 200);
            $table->string('title_en', 200);
            $table->longText('content_vi')->nullable();
            $table->longText('content_en')->nullable();
            $table->string('meta_title_vi', 200)->nullable();
            $table->string('meta_title_en', 200)->nullable();
            $table->string('meta_description_vi', 300)->nullable();
            $table->string('meta_description_en', 300)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('contact_details');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('carousels');
    }
};

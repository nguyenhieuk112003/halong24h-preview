<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->json('name'); // translatable
            $table->string('slug')->unique();
            $table->json('description')->nullable(); // translatable
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_category_id')->nullable()->constrained()->nullOnDelete();
            $table->json('title'); // translatable
            $table->string('slug')->unique();
            $table->json('excerpt')->nullable(); // translatable
            $table->json('content'); // translatable
            $table->string('featured_image')->nullable();
            $table->json('gallery')->nullable();
            $table->json('seo_title')->nullable(); // translatable
            $table->json('seo_description')->nullable(); // translatable
            $table->json('seo_keywords')->nullable(); // translatable
            $table->unsignedInteger('views')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->string('author_name')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('blog_post_blog_post_tags', function (Blueprint $table) {
            $table->id();
            $table->json('name'); // translatable
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('blog_post_blog_post_tag', function (Blueprint $table) {
            $table->foreignId('blog_post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('blog_post_tag_id')->constrained('blog_post_tags')->cascadeOnDelete();
            $table->primary(['blog_post_id', 'blog_post_tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_post_blog_post_tag');
        Schema::dropIfExists('blog_post_blog_post_tags');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('blog_categories');
    }
};

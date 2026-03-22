<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBlogPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|array',
            'title.vi' => 'required|string|max:255',
            'title.en' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_posts,slug,' . $this->route('blog')->id,
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'excerpt' => 'nullable|array',
            'excerpt.vi' => 'nullable|string|max:500',
            'excerpt.en' => 'nullable|string|max:500',
            'content' => 'required|array',
            'content.vi' => 'required|string',
            'content.en' => 'nullable|string',
            'featured_image' => 'nullable|string|max:500',
            'gallery' => 'nullable|array',
            'seo_title' => 'nullable|array',
            'seo_title.vi' => 'nullable|string|max:255',
            'seo_title.en' => 'nullable|string|max:255',
            'seo_description' => 'nullable|array',
            'seo_description.vi' => 'nullable|string|max:500',
            'seo_description.en' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|array',
            'seo_keywords.vi' => 'nullable|string|max:500',
            'seo_keywords.en' => 'nullable|string|max:500',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'author_name' => 'nullable|string|max:100',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
        ];
    }
}

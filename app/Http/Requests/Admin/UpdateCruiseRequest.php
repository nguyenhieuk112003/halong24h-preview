<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCruiseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Required fields
            'name' => 'required|string|max:200',
            'slug' => 'required|string|max:100|unique:cruises,slug,' . $this->route('cruise')->id,

            // Specs
            'star_class' => 'nullable|integer|min:1|max:10',
            'cabin_count' => 'nullable|integer',
            'year_launched' => 'nullable|integer',
            'theme_color' => 'nullable|string|max:20',

            // Descriptions (translatable)
            'desc' => 'nullable|array',
            'desc.vi' => 'nullable|string',
            'desc.en' => 'nullable|string',
            'long_desc' => 'nullable|array',
            'long_desc.vi' => 'nullable|string',
            'long_desc.en' => 'nullable|string',

            // Route (translatable)
            'route' => 'nullable|array',
            'route.vi' => 'nullable|string|max:200',
            'route.en' => 'nullable|string|max:200',

            // Pricing
            'price_from' => 'nullable|string|max:50',
            'price_2d1n' => 'nullable|string|max:50',
            'price_3d2n' => 'nullable|string|max:50',

            // Rating
            'rating' => 'nullable|numeric|min:0|max:5',
            'review_count' => 'nullable|integer|min:0',

            // Media
            'image' => 'nullable|string|max:300',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:25600',
            'gallery' => 'nullable|array',

            // Translatable arrays
            'highlights' => 'nullable|array',
            'highlights.vi' => 'nullable|array',
            'highlights.en' => 'nullable|array',
            'amenities' => 'nullable|array',
            'amenities.vi' => 'nullable|array',
            'amenities.en' => 'nullable|array',

            // Status & ordering
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',

            // Nested relationships
            'cabins' => 'nullable|array',
            'itineraries' => 'nullable|array',
        ];
    }
}

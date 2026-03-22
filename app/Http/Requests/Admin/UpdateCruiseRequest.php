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
            'star_class' => 'nullable|integer|min:1|max:5',
            'cabin_count' => 'nullable|integer',
            'year_launched' => 'nullable|integer',
            'theme_color' => 'nullable|string|max:20',

            // Descriptions (bilingual)
            'desc_vi' => 'nullable|string',
            'desc_en' => 'nullable|string',
            'long_desc_vi' => 'nullable|string',
            'long_desc_en' => 'nullable|string',

            // Route (bilingual)
            'route_vi' => 'nullable|string|max:200',
            'route_en' => 'nullable|string|max:200',

            // Pricing
            'price_from' => 'nullable|string|max:50',
            'price_2d1n' => 'nullable|string|max:50',
            'price_3d2n' => 'nullable|string|max:50',

            // Rating
            'rating' => 'nullable|numeric|min:0|max:5',
            'review_count' => 'nullable|integer|min:0',

            // Media
            'image' => 'nullable|string|max:300',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'gallery' => 'nullable|array',

            // Bilingual arrays
            'highlights_vi' => 'nullable|array',
            'highlights_en' => 'nullable|array',
            'amenities_vi' => 'nullable|array',
            'amenities_en' => 'nullable|array',

            // Status & ordering
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',

            // Nested relationships
            'cabins' => 'nullable|array',
            'itineraries' => 'nullable|array',
        ];
    }
}

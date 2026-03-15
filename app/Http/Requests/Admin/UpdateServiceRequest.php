<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Required fields
            'name_vi' => 'required|string|max:150',
            'name_en' => 'nullable|string|max:150',
            'slug' => 'required|string|max:100|unique:tourist_services,slug,' . $this->route('service')->id,

            // Descriptions (bilingual)
            'desc_vi' => 'nullable|string',
            'desc_en' => 'nullable|string',

            // Pricing
            'price_adult' => 'nullable|integer|min:0',
            'price_child' => 'nullable|integer|min:0',

            // Media
            'image' => 'nullable|string|max:300',
            'icon' => 'nullable|string|max:100',

            // Bilingual arrays
            'highlights_vi' => 'nullable|array',
            'highlights_en' => 'nullable|array',

            // Category (bilingual)
            'category_vi' => 'nullable|string|max:100',
            'category_en' => 'nullable|string|max:100',

            // Rating
            'rating' => 'nullable|numeric|min:0|max:5',
            'review_count' => 'nullable|integer|min:0',

            // Status & ordering
            'is_combo' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ];
    }
}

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
            // Translatable fields
            'name' => 'required|array',
            'name.vi' => 'required|string|max:150',
            'name.en' => 'nullable|string|max:150',
            'desc' => 'nullable|array',
            'desc.vi' => 'nullable|string',
            'desc.en' => 'nullable|string',
            'highlights' => 'nullable|array',
            'highlights.vi' => 'nullable|string',
            'highlights.en' => 'nullable|string',
            'category' => 'nullable|array',
            'category.vi' => 'nullable|string|max:100',
            'category.en' => 'nullable|string|max:100',

            // Non-translatable
            'slug' => 'required|string|max:100|unique:tourist_services,slug,' . $this->route('service')->id,
            'price_adult' => 'nullable|integer|min:0',
            'price_child' => 'nullable|integer|min:0',
            'image' => 'nullable|string|max:300',
            'icon' => 'nullable|string|max:100',
            'rating' => 'nullable|numeric|min:0|max:5',
            'review_count' => 'nullable|integer|min:0',
            'is_combo' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer',
        ];
    }
}

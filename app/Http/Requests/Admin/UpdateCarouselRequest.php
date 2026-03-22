<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarouselRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image' => 'required|string|max:300',
            'title_vi' => 'nullable|string|max:200',
            'title_en' => 'nullable|string|max:200',
            'subtitle_vi' => 'nullable|string|max:300',
            'subtitle_en' => 'nullable|string|max:300',
            'link' => 'nullable|string|max:300',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ];
    }
}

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
            'title' => 'nullable|array',
            'title.vi' => 'nullable|string|max:200',
            'title.en' => 'nullable|string|max:200',
            'subtitle' => 'nullable|array',
            'subtitle.vi' => 'nullable|string|max:300',
            'subtitle.en' => 'nullable|string|max:300',
            'link' => 'nullable|string|max:300',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ];
    }
}

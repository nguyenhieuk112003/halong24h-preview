<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Required fields (translatable)
            'name' => 'required|array',
            'name.vi' => 'required|string|max:255',
            'name.en' => 'nullable|string|max:255',
            'property_type_id' => 'required|exists:property_types,id',
            'room_type_id' => 'required|exists:room_types,id',

            // Foreign keys
            'view_type_id' => 'nullable|exists:view_types,id',
            'building_id' => 'nullable|exists:buildings,id',

            // Specs
            'floor' => 'nullable|string|max:50',
            'area' => 'nullable|numeric',
            'bedroom_count' => 'nullable|integer',
            'bathroom_count' => 'nullable|integer',

            // Capacity
            'adult' => 'nullable|integer',
            'children' => 'nullable|integer',

            // Pricing
            'price' => 'required|numeric|min:0',
            'price_weekend' => 'nullable|numeric|min:0',
            'price_holiday' => 'nullable|numeric|min:0',
            'surcharge_adult_price' => 'nullable|numeric|min:0',
            'surcharge_child_price' => 'nullable|numeric|min:0',

            // Time
            'checkin_time' => 'nullable|string',
            'checkout_time' => 'nullable|string',

            // Descriptions (translatable)
            'description' => 'nullable|array',
            'description.vi' => 'nullable|string',
            'description.en' => 'nullable|string',

            // Status
            'status' => 'boolean',

            // Relationships
            'facilities' => 'nullable|array',
            'features' => 'nullable|array',
            'paid_services' => 'nullable|array',
            'paid_services.*.id' => 'required_with:paid_services|integer',
            'paid_services.*.price' => 'nullable|numeric|min:0',
        ];
    }
}

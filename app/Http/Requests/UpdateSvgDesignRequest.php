<?php

namespace App\Http\Requests;

use App\Enums\ShapeType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSvgDesignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'width' => ['required', 'integer', 'min:1', 'max:5000'],
            'height' => ['required', 'integer', 'min:1', 'max:5000'],
            'corner_radius' => ['nullable', 'integer', 'min:0', 'max:2500'],
            'color' => ['required', 'string', 'max:50'],
            'shape_type' => ['required', Rule::enum(ShapeType::class)],
        ];
    }
}

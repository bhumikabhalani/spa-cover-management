<?php

namespace App\Http\Requests;

use App\Enums\ShapeType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExportSvgRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'width' => ['required', 'integer', 'min:1', 'max:5000'],
            'height' => ['required', 'integer', 'min:1', 'max:5000'],
            'corner_radius' => ['nullable', 'integer', 'min:0', 'max:2500'],
            'color' => ['required', 'string', 'max:50'],
            'shape_type' => ['required', Rule::enum(ShapeType::class)],
        ];
    }

    /**
     * @return array{width: int, height: int, corner_radius: int, color: string, shape_type: string}
     */
    public function exportParameters(): array
    {
        $validated = $this->validated();

        return [
            'width' => (int) $validated['width'],
            'height' => (int) $validated['height'],
            'corner_radius' => (int) ($validated['corner_radius'] ?? 0),
            'color' => (string) $validated['color'],
            'shape_type' => ShapeType::toValue($validated['shape_type']),
        ];
    }
}

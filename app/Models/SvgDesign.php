<?php

namespace App\Models;

use App\Enums\ShapeType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SvgDesign extends Model
{
    /** @use HasFactory<\Database\Factories\SvgDesignFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'width',
        'height',
        'corner_radius',
        'color',
        'shape_type',
    ];

    protected function casts(): array
    {
        return [
            'width' => 'integer',
            'height' => 'integer',
            'corner_radius' => 'integer',
            'shape_type' => ShapeType::class,
        ];
    }
}

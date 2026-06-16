<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ShapeType: string implements HasLabel
{
    case Rectangle = 'rectangle';
    case RoundedRectangle = 'rounded_rectangle';
    case Circle = 'circle';

    public function getLabel(): string
    {
        return match ($this) {
            self::Rectangle => 'Rectangle',
            self::RoundedRectangle => 'Rounded Rectangle',
            self::Circle => 'Circle',
        };
    }

    /**
     * Normalize form or request input to a backed enum value string.
     */
    public static function toValue(mixed $value): string
    {
        if ($value instanceof self) {
            return $value->value;
        }

        return self::tryFrom((string) $value)?->value ?? self::Rectangle->value;
    }
}

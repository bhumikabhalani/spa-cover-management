<?php

namespace App\Services;

use App\Enums\ShapeType;
use InvalidArgumentException;

/**
 * Generates SVG markup for dynamic shape previews.
 */
class SvgGeneratorService
{
    /**
     * Generate SVG markup for the requested shape and dimensions.
     */
    public function generate(
        int $width,
        int $height,
        int $cornerRadius,
        string $color,
        string $shapeType = ShapeType::Rectangle->value,
    ): string {
        $shape = ShapeType::tryFrom($shapeType) ?? ShapeType::Rectangle;
        $safeColor = htmlspecialchars($color, ENT_QUOTES, 'UTF-8');
        $viewBoxWidth = max($width, 1);
        $viewBoxHeight = max($height, 1);

        $shapeMarkup = match ($shape) {
            ShapeType::Rectangle => $this->buildRectangle(
                $viewBoxWidth,
                $viewBoxHeight,
                0,
                $safeColor,
            ),
            ShapeType::RoundedRectangle => $this->buildRectangle(
                $viewBoxWidth,
                $viewBoxHeight,
                $this->normalizeCornerRadius($cornerRadius, $viewBoxWidth, $viewBoxHeight),
                $safeColor,
            ),
            ShapeType::Circle => $this->buildCircle(
                $viewBoxWidth,
                $viewBoxHeight,
                $safeColor,
            ),
        };

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %d %d" preserveAspectRatio="xMidYMid meet" class="spa-cover-svg">%s</svg>',
            $viewBoxWidth,
            $viewBoxHeight,
            $shapeMarkup,
        );
    }

    /**
     * Build a rectangle (optionally rounded via rx/ry).
     */
    private function buildRectangle(int $width, int $height, int $radius, string $color): string
    {
        return sprintf(
            '<rect x="0" y="0" width="%d" height="%d" rx="%d" ry="%d" fill="%s" stroke="#374151" stroke-width="2"/>',
            $width,
            $height,
            $radius,
            $radius,
            $color,
        );
    }

    /**
     * Build a circle centered within the view box.
     */
    private function buildCircle(int $width, int $height, string $color): string
    {
        $diameter = min($width, $height);
        $radius = (int) floor($diameter / 2);
        $centerX = (int) floor($width / 2);
        $centerY = (int) floor($height / 2);

        return sprintf(
            '<circle cx="%d" cy="%d" r="%d" fill="%s" stroke="#374151" stroke-width="2"/>',
            $centerX,
            $centerY,
            $radius,
            $color,
        );
    }

    /**
     * Clamp corner radius so it never exceeds half of the shortest side.
     */
    private function normalizeCornerRadius(int $cornerRadius, int $width, int $height): int
    {
        return min($cornerRadius, (int) floor(min($width, $height) / 2));
    }

    /**
     * Resolve a shape type string to a backed enum value.
     */
    public function resolveShapeType(string $shapeType): ShapeType
    {
        return ShapeType::tryFrom($shapeType)
            ?? throw new InvalidArgumentException("Unsupported shape type [{$shapeType}].");
    }
}

<?php

namespace App\Services;

use App\Enums\ShapeType;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Handles SVG and PNG export for dynamic shape previews.
 */
class SvgExportService
{
    public function __construct(
        private readonly SvgGeneratorService $svgGenerator,
    ) {}

    /**
     * Build export parameters from primitive values.
     *
     * @return array{width: int, height: int, corner_radius: int, color: string, shape_type: string}
     */
    public function buildParameters(
        int $width,
        int $height,
        int $cornerRadius,
        string $color,
        string $shapeType,
    ): array {
        return [
            'width' => $width,
            'height' => $height,
            'corner_radius' => $cornerRadius,
            'color' => $color,
            'shape_type' => $this->svgGenerator->resolveShapeType($shapeType)->value,
        ];
    }

    /**
     * Download the generated SVG markup.
     */
    public function downloadSvg(
        int $width,
        int $height,
        int $cornerRadius,
        string $color,
        string $shapeType,
        ?string $filename = null,
    ): StreamedResponse {
        $svg = $this->svgGenerator->generate($width, $height, $cornerRadius, $color, $shapeType);
        $filename ??= sprintf('svg-preview-%dx%d.svg', $width, $height);

        return response()->streamDownload(
            static function () use ($svg): void {
                echo $svg;
            },
            $filename,
            ['Content-Type' => 'image/svg+xml'],
        );
    }

    /**
     * Determine whether PNG export is available in the current PHP environment.
     */
    public static function canExportPng(): bool
    {
        return extension_loaded('gd');
    }

    /**
     * Export the shape as a PNG image using GD.
     */
    public function downloadPng(
        int $width,
        int $height,
        int $cornerRadius,
        string $color,
        string $shapeType,
        ?string $filename = null,
    ): StreamedResponse {
        if (! extension_loaded('gd')) {
            throw new RuntimeException('The GD extension is required to export PNG images.');
        }

        $shape = $this->svgGenerator->resolveShapeType($shapeType);
        $filename ??= sprintf('svg-preview-%dx%d.png', $width, $height);
        $binary = $this->renderPng($width, $height, $cornerRadius, $color, $shape);

        return response()->streamDownload(
            static function () use ($binary): void {
                echo $binary;
            },
            $filename,
            ['Content-Type' => 'image/png'],
        );
    }

    /**
     * Render a PNG binary string for the requested shape.
     */
    private function renderPng(
        int $width,
        int $height,
        int $cornerRadius,
        string $color,
        ShapeType $shapeType,
    ): string {
        $canvasWidth = max($width, 1);
        $canvasHeight = max($height, 1);

        $image = imagecreatetruecolor($canvasWidth, $canvasHeight);
        imagesavealpha($image, true);

        $background = imagecolorallocatealpha($image, 255, 255, 255, 127);
        imagefill($image, 0, 0, $background);

        [$red, $green, $blue] = $this->parseHexColor($color);
        $fillColor = imagecolorallocate($image, $red, $green, $blue);
        $strokeColor = imagecolorallocate($image, 55, 65, 81);

        match ($shapeType) {
            ShapeType::Rectangle => $this->drawRectangle($image, $canvasWidth, $canvasHeight, 0, $fillColor, $strokeColor),
            ShapeType::RoundedRectangle => $this->drawRoundedRectangle(
                $image,
                $canvasWidth,
                $canvasHeight,
                min($cornerRadius, (int) floor(min($canvasWidth, $canvasHeight) / 2)),
                $fillColor,
                $strokeColor,
            ),
            ShapeType::Circle => $this->drawCircle($image, $canvasWidth, $canvasHeight, $fillColor, $strokeColor),
        };

        ob_start();
        imagepng($image);
        imagedestroy($image);

        return (string) ob_get_clean();
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    private function parseHexColor(string $color): array
    {
        $hex = ltrim($color, '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        if (strlen($hex) !== 6 || ! ctype_xdigit($hex)) {
            return [30, 41, 59];
        }

        return [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2)),
        ];
    }

    private function drawRectangle(
        \GdImage $image,
        int $width,
        int $height,
        int $radius,
        int $fillColor,
        int $strokeColor,
    ): void {
        if ($radius <= 0) {
            imagefilledrectangle($image, 1, 1, $width - 2, $height - 2, $fillColor);
            imagerectangle($image, 0, 0, $width - 1, $height - 1, $strokeColor);

            return;
        }

        $this->drawRoundedRectangle($image, $width, $height, $radius, $fillColor, $strokeColor);
    }

    private function drawRoundedRectangle(
        \GdImage $image,
        int $width,
        int $height,
        int $radius,
        int $fillColor,
        int $strokeColor,
    ): void {
        imagefilledrectangle($image, $radius, 0, $width - $radius, $height, $fillColor);
        imagefilledrectangle($image, 0, $radius, $width, $height - $radius, $fillColor);
        imagefilledellipse($image, $radius, $radius, $radius * 2, $radius * 2, $fillColor);
        imagefilledellipse($image, $width - $radius, $radius, $radius * 2, $radius * 2, $fillColor);
        imagefilledellipse($image, $radius, $height - $radius, $radius * 2, $radius * 2, $fillColor);
        imagefilledellipse($image, $width - $radius, $height - $radius, $radius * 2, $radius * 2, $fillColor);

        imagerectangle($image, $radius, 0, $width - $radius, $height - 1, $strokeColor);
        imagerectangle($image, 0, $radius, $width - 1, $height - $radius, $strokeColor);
        imagearc($image, $radius, $radius, $radius * 2, $radius * 2, 180, 270, $strokeColor);
        imagearc($image, $width - $radius, $radius, $radius * 2, $radius * 2, 270, 360, $strokeColor);
        imagearc($image, $radius, $height - $radius, $radius * 2, $radius * 2, 90, 180, $strokeColor);
        imagearc($image, $width - $radius, $height - $radius, $radius * 2, $radius * 2, 0, 90, $strokeColor);
    }

    private function drawCircle(
        \GdImage $image,
        int $width,
        int $height,
        int $fillColor,
        int $strokeColor,
    ): void {
        $diameter = min($width, $height) - 2;
        $centerX = (int) floor($width / 2);
        $centerY = (int) floor($height / 2);

        imagefilledellipse($image, $centerX, $centerY, $diameter, $diameter, $fillColor);
        imageellipse($image, $centerX, $centerY, $diameter, $diameter, $strokeColor);
    }
}

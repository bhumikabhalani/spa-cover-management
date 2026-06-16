<?php

namespace Tests\Unit;

use App\Enums\ShapeType;
use App\Services\SvgGeneratorService;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SvgGeneratorServiceTest extends TestCase
{
    #[Test]
    public function it_generates_a_rectangle_without_rounded_corners(): void
    {
        $service = new SvgGeneratorService;

        $svg = $service->generate(84, 96, 8, '#1e293b', ShapeType::Rectangle->value);

        $this->assertStringContainsString('<rect', $svg);
        $this->assertStringContainsString('rx="0"', $svg);
        $this->assertStringContainsString('fill="#1e293b"', $svg);
        $this->assertStringNotContainsString('<circle', $svg);
    }

    #[Test]
    public function it_generates_a_rounded_rectangle_using_rx_and_ry(): void
    {
        $service = new SvgGeneratorService;

        $svg = $service->generate(84, 96, 8, '#1e293b', ShapeType::RoundedRectangle->value);

        $this->assertStringContainsString('<rect', $svg);
        $this->assertStringContainsString('rx="8"', $svg);
        $this->assertStringContainsString('ry="8"', $svg);
    }

    #[Test]
    public function it_generates_a_circle(): void
    {
        $service = new SvgGeneratorService;

        $svg = $service->generate(100, 100, 0, '#ff0000', ShapeType::Circle->value);

        $this->assertStringContainsString('<circle', $svg);
        $this->assertStringContainsString('r="50"', $svg);
        $this->assertStringNotContainsString('<rect', $svg);
    }

    #[Test]
    public function it_escapes_color_values(): void
    {
        $service = new SvgGeneratorService;

        $svg = $service->generate(100, 100, 0, '"><script>', ShapeType::Rectangle->value);

        $this->assertStringNotContainsString('"><script>', $svg);
        $this->assertStringContainsString('fill="&quot;&gt;&lt;script&gt;"', $svg);
    }
}

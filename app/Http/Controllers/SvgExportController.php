<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExportSvgRequest;
use App\Models\SvgDesign;
use App\Services\SvgExportService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SvgExportController extends Controller
{
    public function __construct(
        private readonly SvgExportService $svgExportService,
    ) {}

    public function downloadSvg(ExportSvgRequest $request): StreamedResponse
    {
        $parameters = $request->exportParameters();

        return $this->svgExportService->downloadSvg(...array_values($parameters));
    }

    public function downloadPng(ExportSvgRequest $request): StreamedResponse
    {
        $parameters = $request->exportParameters();

        return $this->svgExportService->downloadPng(...array_values($parameters));
    }

    public function downloadDesignSvg(SvgDesign $svgDesign): StreamedResponse
    {
        $this->authorize('view', $svgDesign);

        return $this->svgExportService->downloadSvg(
            $svgDesign->width,
            $svgDesign->height,
            $svgDesign->corner_radius,
            $svgDesign->color,
            $svgDesign->shape_type->value,
            sprintf('svg-design-%d.svg', $svgDesign->id),
        );
    }

    public function downloadDesignPng(SvgDesign $svgDesign): StreamedResponse
    {
        $this->authorize('view', $svgDesign);

        return $this->svgExportService->downloadPng(
            $svgDesign->width,
            $svgDesign->height,
            $svgDesign->corner_radius,
            $svgDesign->color,
            $svgDesign->shape_type->value,
            sprintf('svg-design-%d.png', $svgDesign->id),
        );
    }
}

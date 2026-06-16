<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\OrderResource;
use App\Filament\Resources\Orders\Schemas\OrderInfolist;
use App\Services\SvgExportService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadSvg')
                ->label('Download SVG')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->url(fn (): string => route('svg.export.svg', $this->previewParameters()))
                ->openUrlInNewTab(),
            Action::make('exportPng')
                ->label('Export PNG')
                ->icon('heroicon-o-photo')
                ->color('info')
                ->url(fn (): string => route('svg.export.png', $this->previewParameters()))
                ->openUrlInNewTab()
                ->visible(fn (): bool => SvgExportService::canExportPng()),
            Action::make('downloadQuote')
                ->label('Download Quote PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->url(fn (): string => route('orders.quote.download', $this->record)),
            EditAction::make(),
            DeleteAction::make(),
        ];
    }

    /**
     * @return array{width: int, height: int, corner_radius: int, color: string, shape_type: string}
     */
    protected function previewParameters(): array
    {
        $this->record->loadMissing('spaModel');
        $state = OrderInfolist::previewState($this->record);

        return [
            'width' => $state['width'],
            'height' => $state['height'],
            'corner_radius' => $state['corner_radius'],
            'color' => $state['color'],
            'shape_type' => $state['shape_type'],
        ];
    }
}

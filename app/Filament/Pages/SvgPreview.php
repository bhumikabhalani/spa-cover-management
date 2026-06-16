<?php

namespace App\Filament\Pages;

use App\Enums\ShapeType;
use App\Http\Requests\StoreSvgDesignRequest;
use App\Models\SvgDesign;
use App\Services\SvgExportService;
use App\Services\SvgGeneratorService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class SvgPreview extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $navigationLabel = 'SVG Preview';

    protected static ?string $title = 'Dynamic SVG Preview';

    protected static ?int $navigationSort = 4;

    public ?array $data = [];

    public ?int $selectedDesignId = null;

    public function mount(): void
    {
        $defaultDesign = SvgDesign::query()->first();

        if ($defaultDesign) {
            $this->selectedDesignId = $defaultDesign->id;
            $this->form->fill($this->designToFormState($defaultDesign));

            return;
        }

        $this->form->fill($this->defaultFormState());
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Shape Configuration')
                    ->description('Adjust values below — the SVG preview updates instantly via Livewire.')
                    ->columns(2)
                    ->schema([
                        Select::make('design_id')
                            ->label('Load Saved Design')
                            ->options(fn (): array => SvgDesign::query()
                                ->latest()
                                ->get()
                                ->mapWithKeys(fn (SvgDesign $design): array => [
                                    $design->id => $design->name ?? "Design #{$design->id}",
                                ])
                                ->all())
                            ->placeholder('Start from defaults')
                            ->live()
                            ->afterStateUpdated(function (?int $state): void {
                                if (! $state) {
                                    $this->selectedDesignId = null;
                                    $this->form->fill($this->defaultFormState());

                                    return;
                                }

                                $design = SvgDesign::query()->find($state);

                                if ($design) {
                                    $this->selectedDesignId = $design->id;
                                    $this->form->fill($this->designToFormState($design));
                                }
                            })
                            ->dehydrated(false)
                            ->columnSpanFull(),
                        TextInput::make('name')
                            ->label('Design Name')
                            ->maxLength(255)
                            ->placeholder('Optional label when saving')
                            ->columnSpanFull(),
                        TextInput::make('width')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->maxValue(5000)
                            ->live(debounce: 300),
                        TextInput::make('height')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->maxValue(5000)
                            ->live(debounce: 300),
                        TextInput::make('corner_radius')
                            ->label('Corner Radius')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(2500)
                            ->default(0)
                            ->visible(fn (Get $get): bool => ShapeType::toValue($get('shape_type')) === ShapeType::RoundedRectangle->value)
                            ->dehydrated(fn (Get $get): bool => ShapeType::toValue($get('shape_type')) === ShapeType::RoundedRectangle->value)
                            ->live(debounce: 300),
                        ColorPicker::make('color')
                            ->required()
                            ->live(debounce: 300),
                        Select::make('shape_type')
                            ->label('Shape Type')
                            ->options(ShapeType::class)
                            ->required()
                            ->live(),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Form::make([
                    EmbeddedSchema::make('form'),
                ])
                    ->footer([
                        Actions::make([
                            Action::make('saveDesign')
                                ->label('Save to Database')
                                ->icon('heroicon-o-bookmark')
                                ->action('saveDesign'),
                            Action::make('downloadSvg')
                                ->label('Download SVG')
                                ->icon('heroicon-o-arrow-down-tray')
                                ->color('success')
                                ->url(fn (): string => $this->getExportUrl('svg.export.svg'))
                                ->openUrlInNewTab(),
                            Action::make('exportPng')
                                ->label('Export PNG')
                                ->icon('heroicon-o-photo')
                                ->color('info')
                                ->url(fn (): string => $this->getExportUrl('svg.export.png'))
                                ->openUrlInNewTab()
                                ->visible(fn (): bool => SvgExportService::canExportPng())
                                ->tooltip(fn (): ?string => SvgExportService::canExportPng()
                                    ? null
                                    : 'Enable the PHP GD extension to export PNG images.'),
                        ]),
                    ]),
                Section::make('Live SVG Preview')
                    ->description('Rendered dynamically from backend service logic.')
                    ->schema([
                        View::make('filament.pages.partials.svg-preview')
                            ->viewData(fn (): array => [
                                'svg' => $this->getSvgPreview(),
                                'parameters' => $this->getPreviewParameters(),
                            ]),
                    ]),
            ]);
    }

    public function saveDesign(): void
    {
        $data = validator(
            $this->form->getState(),
            app(StoreSvgDesignRequest::class)->rules(),
        )->validate();

        $design = SvgDesign::query()->updateOrCreate(
            ['id' => $this->selectedDesignId],
            [
                'name' => $data['name'] ?? null,
                'width' => (int) $data['width'],
                'height' => (int) $data['height'],
                'corner_radius' => (int) ($data['corner_radius'] ?? 0),
                'color' => (string) $data['color'],
                'shape_type' => ShapeType::toValue($data['shape_type']),
            ],
        );

        $this->selectedDesignId = $design->id;

        Notification::make()
            ->title('Design saved')
            ->body('SVG configuration stored in the database.')
            ->success()
            ->send();
    }

    protected function getSvgPreview(): string
    {
        $parameters = $this->getPreviewParameters();

        return app(SvgGeneratorService::class)->generate(...array_values($parameters));
    }

    /**
     * @return array{width: int, height: int, corner_radius: int, color: string, shape_type: string}
     */
    protected function getPreviewParameters(): array
    {
        $state = $this->form->getState();
        $shapeType = ShapeType::toValue($state['shape_type'] ?? null);

        return [
            'width' => (int) ($state['width'] ?? 84),
            'height' => (int) ($state['height'] ?? 96),
            'corner_radius' => $shapeType === ShapeType::RoundedRectangle->value
                ? (int) ($state['corner_radius'] ?? 0)
                : 0,
            'color' => (string) ($state['color'] ?? '#1e293b'),
            'shape_type' => $shapeType,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultFormState(): array
    {
        return [
            'name' => 'Default Rectangle',
            'width' => 84,
            'height' => 96,
            'corner_radius' => 8,
            'color' => '#1e293b',
            'shape_type' => ShapeType::Rectangle->value,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function designToFormState(SvgDesign $design): array
    {
        return [
            'design_id' => $design->id,
            'name' => $design->name,
            'width' => $design->width,
            'height' => $design->height,
            'corner_radius' => $design->corner_radius,
            'color' => $design->color,
            'shape_type' => $design->shape_type->value,
        ];
    }

    protected function getExportUrl(string $routeName): string
    {
        return route($routeName, $this->getPreviewParameters());
    }
}

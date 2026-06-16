<?php

use App\Http\Controllers\OrderQuoteController;
use App\Http\Controllers\SvgExportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['web', 'auth'])->group(function (): void {
    Route::get('/admin/orders/{order}/quote', [OrderQuoteController::class, 'download'])
        ->name('orders.quote.download');

    Route::get('/admin/svg/export/svg', [SvgExportController::class, 'downloadSvg'])
        ->name('svg.export.svg');
    Route::get('/admin/svg/export/png', [SvgExportController::class, 'downloadPng'])
        ->name('svg.export.png');
    Route::get('/admin/svg-designs/{svgDesign}/svg', [SvgExportController::class, 'downloadDesignSvg'])
        ->name('svg-designs.export.svg');
    Route::get('/admin/svg-designs/{svgDesign}/png', [SvgExportController::class, 'downloadDesignPng'])
        ->name('svg-designs.export.png');
});

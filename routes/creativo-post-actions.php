<?php

use App\Http\Controllers\PortfolioPostActionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::post('/postingan/{item}/report', [PortfolioPostActionController::class, 'report'])
        ->name('portfolio.report');

    Route::post('/postingan/{item}/not-interested', [PortfolioPostActionController::class, 'notInterested'])
        ->name('portfolio.not-interested');

    Route::post('/postingan/{item}/take-down', [PortfolioPostActionController::class, 'takeDown'])
        ->name('portfolio.take-down');
});

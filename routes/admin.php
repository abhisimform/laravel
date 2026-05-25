<?php

use App\Http\Controllers\Admin\JourneyController;
use App\Http\Controllers\Admin\JourneyDashboardController;
use App\Http\Controllers\Admin\LocationController;
use Illuminate\Support\Facades\Route;

Route::resource('locations', LocationController::class)->except('show');

Route::get('journeys/dashboard', [JourneyDashboardController::class, 'dashboard'])
    ->name('journeys.dashboard');

Route::get('journeys/stays', [JourneyDashboardController::class, 'stays'])
    ->name('journeys.stays');

Route::get('journeys/analytics', [JourneyDashboardController::class, 'analytics'])
    ->name('journeys.analytics');

Route::get('journeys/tiles', [JourneyDashboardController::class, 'tiles'])
    ->name('journeys.tiles');

Route::get('journeys/where-was-i', [JourneyDashboardController::class, 'whereWasI'])
    ->name('journeys.where-was-i');

Route::delete(
    'journeys/{journey}/attachments/{attachment}',
    [JourneyController::class, 'destroyAttachment']
)->name('journeys.attachments.destroy');

Route::resource('journeys', JourneyController::class)->except('show');

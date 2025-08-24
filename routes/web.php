<?php

use Illuminate\Support\Facades\Route;
use Rayhan\Settings\Http\Controllers\SettingsController;

Route::group([
    'prefix' => config('settings.ui.prefix'),
    'as' => config('settings.ui.route_name_prefix'),
    'middleware' => config('settings.ui.middleware'),
], function () {
    Route::get('/', [SettingsController::class, 'index'])->name('index');
    Route::post('/', [SettingsController::class, 'update'])->name('update');
});

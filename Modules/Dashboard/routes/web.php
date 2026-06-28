<?php

use Illuminate\Support\Facades\Route;
use Modules\Dashboard\Http\Controllers\DashboardController;

Route::middleware('auth')->group(function () {
    Route::get('dashboards', [DashboardController::class, 'index'])->name('dashboards.index');
});

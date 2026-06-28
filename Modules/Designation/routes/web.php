<?php

use Illuminate\Support\Facades\Route;
use Modules\Designation\Http\Controllers\DesignationController;

Route::middleware('auth')->group(function () {
    Route::resource('designations', DesignationController::class)
        ->except(['create', 'show'])
        ->names('designation');
});

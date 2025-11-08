<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\LoginController;

Route::middleware([])->prefix('v1')->group(function () {
    Route::post('login', LoginController::class)->name('login');
});

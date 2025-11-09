<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\VerifyEmailController;

Route::get('/email/verify/{hash}', VerifyEmailController::class)
    ->middleware(['web', 'signed'])->name('verification.verify');

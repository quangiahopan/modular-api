<?php

use Illuminate\Support\Facades\Route;
use Modules\Media\Http\Controllers\MediaController;

Route::middleware(['auth:api'])->prefix('v1')->group(function () {
    Route::apiResource('{model}/{modelId}/media', MediaController::class)->names('media');
    Route::get('media/{media}', [MediaController::class, 'show'])->name('media.show');
    Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
});

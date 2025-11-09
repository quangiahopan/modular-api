<?php

use Illuminate\Support\Facades\Route;
use Modules\Tag\Http\Controllers\TagController;

Route::middleware(['auth:api'])->prefix('v1')->group(function () {
    Route::apiResource('{taggable}/{taggableId}/tags', TagController::class)
        ->names('tag')
        ->only(['store'])
    ;
    Route::apiResource('tags', TagController::class)
        ->names('tag')
        ->except(['create', 'store']
    );
});

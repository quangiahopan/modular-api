<?php

use Illuminate\Support\Facades\Route;
use Modules\Comment\Http\Controllers\CommentController;

Route::middleware(['auth:api'])->prefix('v1')->group(function () {
    Route::apiResource('{commentable}/{commentableId}/comments', CommentController::class)
        ->names('comment')
        ->except(['index'])
    ;
    Route::get('{commentable}/{commentableId}/comments', [CommentController::class, 'commentables'])
        ->name('commentable.index');
    Route::apiResource('comments', CommentController::class)
        ->names('comment')
        ->except(['create', 'store']
    );
});

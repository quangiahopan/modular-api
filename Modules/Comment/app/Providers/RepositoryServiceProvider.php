<?php

namespace Modules\Comment\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Comment\Repositories\Comment\CommentDatabaseRepository;
use Modules\Comment\Repositories\Comment\CommentRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void {
        $this->app->singleton(CommentRepository::class, CommentDatabaseRepository::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [
            CommentRepository::class
        ];
    }
}

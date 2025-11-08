<?php

namespace Modules\Post\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Post\Repositories\Post\PostDatabaseRepository;
use Modules\Post\Repositories\Post\PostRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void {
        $this->app->singleton(PostRepository::class, PostDatabaseRepository::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [
            PostRepository::class
        ];
    }
}

<?php

namespace Modules\Tag\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Tag\Repositories\Tag\TagDatabaseRepository;
use Modules\Tag\Repositories\Tag\TagRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void {
        $this->app->singleton(TagRepository::class, TagDatabaseRepository::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [
            TagRepository::class
        ];
    }
}

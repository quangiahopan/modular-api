<?php

namespace Modules\Media\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Media\Repositories\Media\MediaDatabaseRepository;
use Modules\Media\Repositories\Media\MediaRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void {
        $this->app->singleton(MediaRepository::class, MediaDatabaseRepository::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [
            MediaRepository::class
        ];
    }
}

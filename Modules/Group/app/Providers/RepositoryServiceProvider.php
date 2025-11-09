<?php

namespace Modules\Group\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Group\Repositories\Group\GroupDatabaseRepository;
use Modules\Group\Repositories\Group\GroupRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void {
        $this->app->singleton(GroupRepository::class, GroupDatabaseRepository::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [
            GroupRepository::class
        ];
    }
}

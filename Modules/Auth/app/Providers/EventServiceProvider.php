<?php

namespace Modules\Auth\Providers;

use Illuminate\Auth\Events\Verified;
use Modules\Auth\Events\UserRegistered;
use Modules\Auth\Listeners\SendUserRegisteredNotification;
use Modules\Auth\Listeners\SendUserVerifiedNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array<string, array<int, string>>
     */
    protected $listen = [
        UserRegistered::class => [
            SendUserRegisteredNotification::class,
        ],
        Verified::class => [
            SendUserVerifiedNotification::class,
        ],
    ];

    /**
     * Indicates if events should be discovered.
     *
     * @var bool
     */
    protected static $shouldDiscoverEvents = true;

    /**
     * Configure the proper event listeners for email verification.
     */
    protected function configureEmailVerification(): void {}
}

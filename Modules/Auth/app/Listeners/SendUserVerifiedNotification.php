<?php

namespace Modules\Auth\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Auth\Enums\RolesEnum;
use Modules\Auth\Models\User;
use Modules\Auth\Notifications\UserVerified as UserVerifiedNotification;
use Modules\Auth\Notifications\WelcomeEmail;
use Illuminate\Auth\Events\Verified;

class SendUserVerifiedNotification implements ShouldQueue
{
    public function handle(Verified $event): void
    {
        $itManager = User::role(RolesEnum::IT_MANAGER)->first();
        if (!$itManager) {
            $itManager = User::role(RolesEnum::SUPER_ADMIN)->first();
        }

        if ($itManager) {
            $itManager->notify(new UserVerifiedNotification($event->user->email));
        }
        $event->user->notify(new WelcomeEmail());
    }
}

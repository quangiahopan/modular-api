<?php

namespace Modules\Auth\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Auth\Enums\RolesEnum;
use Modules\Auth\Events\UserRegistered;
use Modules\Auth\Models\User;
use Modules\Auth\Notifications\UserRegistered as UserRegisteredNotification;

class SendUserRegisteredNotification implements ShouldQueue
{
    public function handle(UserRegistered $event): void {
        $itManager = User::role(RolesEnum::IT_MANAGER)->first();
        if (!$itManager) {
            $itManager = User::role(RolesEnum::SUPER_ADMIN)->first();
        }

        if ($itManager) {
            $itManager->notify(new UserRegisteredNotification($event->userId, $event->email));
        }
    }
}

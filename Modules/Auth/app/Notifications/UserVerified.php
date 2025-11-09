<?php

namespace Modules\Auth\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Modules\Auth\Models\User;

class UserVerified extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private string $email) {
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('User verified')
            ->line('Email: ' . $this->email);
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'to' => $notifiable->email,
            'email' => $this->email,
        ];
    }
}

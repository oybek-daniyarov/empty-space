<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\UserInvite;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserInviteNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public UserInvite $invite,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('invites.accept', ['token' => $this->invite->token]);

        return (new MailMessage)
            ->subject('You have been invited to join '.config('app.name'))
            ->greeting('Hello!')
            ->line('You have been invited to create an account on '.config('app.name').'.')
            ->line('This invite was sent by '.$this->invite->inviter->name.'.')
            ->action('Accept Invitation', $url)
            ->line('This invitation will expire on '.$this->invite->expires_at->format('F j, Y').'.')
            ->line('If you did not expect to receive this invitation, you can ignore this email.');
    }
}

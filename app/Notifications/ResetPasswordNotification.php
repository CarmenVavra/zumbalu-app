<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * German, queued password reset mail.
 */
class ResetPasswordNotification extends ResetPassword implements ShouldQueue
{
    use Queueable;

    /**
     * @param  mixed  $notifiable
     */
    public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $minutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('Zumbalu – Passwort zurücksetzen')
            ->greeting('Hallo!')
            ->line('Du hast angefragt, dein Zumbalu-Passwort zurückzusetzen.')
            ->action('Neues Passwort festlegen', $url)
            ->line("Der Link ist {$minutes} Minuten gültig.")
            ->line('Falls du das nicht warst, kannst du diese E-Mail einfach ignorieren.')
            ->salutation('Bis gleich beim Tanzen – dein Zumbalu');
    }
}

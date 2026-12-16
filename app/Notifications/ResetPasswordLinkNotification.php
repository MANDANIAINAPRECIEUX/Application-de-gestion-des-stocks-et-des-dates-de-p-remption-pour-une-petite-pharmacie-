<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordLinkNotification extends Notification
{
    public function __construct(public string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = url(
            '/reinitialiser-mot-de-passe?token=' . $this->token
            . '&email=' . urlencode($notifiable->getEmailForPasswordReset())
        );

        $minutes = config(
            'auth.passwords.' . config('auth.defaults.passwords') . '.expire'
        );

        return (new MailMessage)
            ->subject('Réinitialisation de votre mot de passe - Pharma Stock')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Une demande de réinitialisation du mot de passe de votre compte Pharma Stock a été effectuée.')
            ->action('Choisir un nouveau mot de passe', $url)
            ->line('Ce lien expire dans ' . $minutes . ' minutes.')
            ->line('Si vous n\'êtes pas à l\'origine de cette demande, ignorez simplement cet e-mail : votre mot de passe ne sera pas modifié.');
    }
}

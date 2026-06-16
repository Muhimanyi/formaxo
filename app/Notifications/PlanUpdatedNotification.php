<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PlanUpdatedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    // app/Notifications/PlanUpdatedNotification.php
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('💎 Votre statut a évolué !')
            ->line('Félicitations, votre abonnement a été mis à jour.')
            ->line('Nouveau Plan : **' . $notifiable->plan->name . '**')
            ->line('Vous avez maintenant accès à plus de ressources et de quotas.')
            ->action('Accéder à mon espace', url('/Client/dashboard'))
            ->line('Merci pour votre confiance.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}

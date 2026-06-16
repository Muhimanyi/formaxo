<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FormationUnlockedNotification extends Notification
{
    use Queueable;


    public $formation;

    /**
     * 2. On injecte la formation dans le constructeur
     */
    public function __construct($formation)
    {
        $this->formation = $formation;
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
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🎓 Formation Débloquée : ' . $this->formation->title)
            ->greeting('Félicitations ' . $notifiable->full_name . ' !')
            ->line('L\'admin a validé votre accès.')
            ->line('La formation **' . $this->formation->title . '** est désormais disponible dans votre espace personnel.')
            ->action('Commencer à étudier', url('/formations/' . $this->formation->id))
            ->line('Bon apprentissage sur Formaxo !');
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

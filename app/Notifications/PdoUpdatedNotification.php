<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PdoUpdatedNotification extends Notification
{
    use Queueable;
    public $pdo;
    public $actor;

    /**
     * Create a new notification instance.
     */
    public function __construct($pdo, $actor)
    {
        $this->pdo = $pdo;
        $this->actor = $actor;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $actorName = $this->actor->name ?? 'Seseorang';

        return [
            'type' => 'pdo_update',
            'category' => 'info',
            'title' => "Update Dokumen PDO 📝",
            'message' => "PDO {$this->pdo->no_pdo} telah diperbarui oleh {$actorName}",
            'pdo_id' => $this->pdo->id,
            'action_url' => "/pdos/{$this->pdo->id}",
            'created_at' => now(),
        ];
    }
}

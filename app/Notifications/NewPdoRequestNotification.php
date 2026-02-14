<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewPdoRequestNotification extends Notification
{
    use Queueable;
    public $pdo;

    /**
     * Create a new notification instance.
     */
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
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
        $requesterName = $this->pdo->pemohon_name;
        $projectName = $this->pdo->project->job_name ?? 'Unknown Project';

        $amount = "Rp " . number_format($this->pdo->total_jumlah, 0, ',', '.');

        return [
            'type' => 'pdo_request',
            'category' => 'finance',
            'title' => "Pengajuan PDO Baru 💰",
            'message' => "{$requesterName} mengajukan PDO sebesar {$amount} untuk project {$projectName}",
            'pdo_id' => $this->pdo->id,
            'no_pdo' => $this->pdo->no_pdo,
            'amount' => $this->pdo->total_jumlah,
            'action_url' => "/pdos/{$this->pdo->id}",
            'created_at' => now(),
        ];
    }
}

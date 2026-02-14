<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewProjectAssignedNotification extends Notification
{
    use Queueable;
    public $project;

    /**
     * Create a new notification instance.
     */
    public function __construct($project)
    {
        $this->project = $project;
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
        $clientName = $this->project->client->client_name ?? 'Unknown Client';

        return [
            'type' => 'project_assignment',
            'category' => 'project',
            'title' => "Penugasan Project Baru 🏗️",
            'message' => "Anda ditugaskan sebagai PM di project {$this->project->job_name} ({$clientName})",
            'project_id' => $this->project->id,
            'contract_num' => $this->project->contract_num,
            'action_url' => "/projects/{$this->project->id}",
            'created_at' => now(),
        ];
    }
}

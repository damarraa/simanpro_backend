<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewAllocationRequestNotification extends Notification
{
    use Queueable;

    public $requestData;
    public $category;

    /**
     * Create a new notification instance.
     */
    public function __construct($requestData, string $category = 'material')
    {
        $this->requestData = $requestData;
        $this->category = $category;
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
        $refNumber = match ($this->category) {
            'material' => $this->requestData->mr_number,
            'tool' => $this->requestData->tr_number,
            'vehicle' => $this->requestData->vr_number,
            default => 'UNKNOWN-REF',
        };

        $urlSegment = match ($this->category) {
            'material' => 'material-requisitions',
            'tool' => 'tool-requisitions',
            'vehicle' => 'vehicle-requisitions',
            default => 'material-requisitions',
        };

        $label = match ($this->category) {
            'material' => 'Material',
            'tool' => 'Alat',
            'vehicle' => 'Kendaraan',
            default => 'Barang',
        };

        $projectName = $this->requestData->project->job_name ?? 'Unknown Project';
        $requesterName = $this->requestData->requester->name ?? 'Unknown User';

        return [
            'type' => 'request_' . $this->category,
            'category' => $this->category,
            'title' => "Permintaan {$label} Baru",
            'message' => "PM {$requesterName} membuat request #{$refNumber} untuk {$projectName}",
            'request_id' => $this->requestData->id,
            'action_url' => "/{$urlSegment}/{$this->requestData->id}",
            'created_at' => now(),
        ];
    }
}

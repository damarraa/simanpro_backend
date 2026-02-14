<?php

namespace App\Notifications;

use App\Models\Vehicle;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VehicleExpiryNotification extends Notification
{
    use Queueable;

    protected $vehicle;
    protected $type;
    protected $daysLeft;

    /**
     * Create a new notification instance.
     */
    public function __construct(Vehicle $vehicle, string $type, int $daysLeft)
    {
        $this->vehicle = $vehicle;
        $this->type = $type;
        $this->daysLeft = $daysLeft;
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
        $titleType = $this->type === 'stnk' ? 'STNK' : 'Pajak';
        
        return [
            'type' => 'vehicle_expiry',
            'category' => 'logistic',
            'title' => "Peringatan {$titleType} ⚠️",
            'message' => "Masa berlaku {$titleType} untuk {$this->vehicle->license_plate} akan habis dalam {$this->daysLeft} hari.",
            'vehicle_id' => $this->vehicle->id,
            'license_plate' => $this->vehicle->license_plate,
            'days_left' => $this->daysLeft,
            'expiry_type' => $this->type,
            'action_url' => "/vehicles/{$this->vehicle->id}",
            'created_at' => now(),
        ];
    }
}

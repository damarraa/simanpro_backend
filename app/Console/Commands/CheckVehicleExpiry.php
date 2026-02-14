<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Vehicle;
use App\Notifications\VehicleExpiryNotification;
use App\Services\FcmService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class CheckVehicleExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vehicle:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cek expired STNK dan Pajak kendaraan serta kirim notifikasi.';

    /**
     * Inject service FRM.
     */
    protected $fcmService;

    /**
     * Execute the console command.
     */
    public function handle(FcmService $fcmService)
    {
        $this->fcmService = $fcmService;
        $this->info('Memulai pengecekan expiry kendaraan...');

        $notifyDays = [30, 7];
        $recipients = User::role(['Admin', 'Logistic'])->get();
        if ($recipients->isEmpty()) {
            $this->warn('Tidak ada user dengan role Logistic/Admin yang ditemukan.');
            return;
        }

        foreach ($notifyDays as $days) {
            $vehiclesLicense = Vehicle::licenseExpiringIn($days)->with('pic')->get();

            foreach ($vehiclesLicense as $vehicle) {
                if ($vehicle->pic) {
                    $vehicle->pic->notify(new VehicleExpiryNotification($vehicle, 'stnk', $days));
                }

                Notification::send($recipients, new VehicleExpiryNotification($vehicle, 'stnk', $days));

                $this->info("Notif STNK dikirim untuk: {$vehicle->license_plate} (H-{$days})");
            }

            $vehiclesTax = Vehicle::taxDueIn($days)->with('pic')->get();

            foreach ($vehiclesTax as $vehicle) {
                if ($vehicle->pic) {
                    $vehicle->pic->notify(new VehicleExpiryNotification($vehicle, 'pajak', $days));
                }

                Notification::send($recipients, new VehicleExpiryNotification($vehicle, 'pajak', $days));

                $this->info("Notif Pajak dikirim untuk: {$vehicle->license_plate} (H-{$days})");
            }
        }

        $this->info('Pengecekan selesai.');
    }

    /**
     * Helper function notification.
     */
    private function sendNotifications($vehicle, $type, $daysLeft, $recipients)
    {
        $title = $type === 'stnk' ? 'Peringatan STNK' : 'Peringatan Pajak';
        $item = $type === 'stnk' ? 'STNK' : "Pajak";
        $body = "Masa berlaku {$item} {$vehicle->license_plate} habis dalam {$daysLeft} hari.";

        Notification::send($recipients, new VehicleExpiryNotification($vehicle, $type, $daysLeft));

        if ($vehicle->pic && !$recipients->contains('id', $vehicle->pic->id)) {
            $vehicle->pic->notify(new VehicleExpiryNotification($vehicle, $type, $daysLeft));
        }

        $this->info("Web Notif {$type} dikirim untuk: {$vehicle->license_plate}");

        $fcmTargets = $recipients;
        if ($vehicle->pic) {
            if (!$vehicle->pic->relationLoaded('fcmTokens')) {
                $vehicle->pic->load('fcmTokens');
            }
            $fcmTargets = $fcmTargets->push($vehicle->pic)->unique('id');
        }

        $notificationPayload = [
            'title' => "{$title} ⚠️",
            'body' => $body,
        ];

        $dataPayload = [
            'type' => 'vehicle_expiry',
            'id' => (string) $vehicle->id,
            'action' => 'view_detail',
            'days_left' => (string) $daysLeft
        ];

        foreach ($fcmTargets as $user) {
            $tokens = $user->fcmTokens->pluck('token')->toArray();

            if (!empty($tokens)) {
                foreach ($tokens as $token) {
                    try {
                        $this->fcmService->sendToDevice($token, $notificationPayload, $dataPayload);
                    } catch (\Exception $e) {
                        Log::warning("FCM Fail to {$user->name}: " . $e->getMessage());
                    }
                }
            }
        }
    }
}

<?php

namespace App\Services;

use Google\Client as GoogleClient;
use Illuminate\Support\Facades\Http;

class FcmService
{
    protected $client;
    protected $projectId;

    public function __construct()
    {
        $this->projectId = env('FIREBASE_PROJECT_ID');

        $this->client = new GoogleClient();
        $this->client->setAuthConfig(storage_path('app/simanpro-8a67c-firebase-adminsdk-fbsvc-4ae3f68b6e.json'));
        $this->client->addScope('https://www.googleapis.com/auth/firebase.messaging');
    }

    private function getAccessToken()
    {
        $token = $this->client->fetchAccessTokenWithAssertion();
        return $token['access_token'];
    }

    public function sendToDevice($deviceToken, array $notification, array $data =[])
    {
        $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

        $body = [
            "message" => [
                "token" => $deviceToken,
                "notification" => $notification,
                "data" => $data,
            ],
        ];

        $response = Http::withToken($this->getAccessToken())
            ->post($url, $body);

        return $response->json();
    }
}
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppNotificationService
{
    protected string $apiUrl;
    protected string $apiToken;

    public function __construct()
    {
        $this->apiUrl = env('WHATSAPP_API_URL', 'https://api.example-whatsapp.com/send');
        $this->apiToken = env('WHATSAPP_API_TOKEN', 'YOUR_WHATSAPP_TOKEN_HERE');
    }

    public function sendMessage(string $phoneNumber, string $message): bool
    {
        try {
            $response = Http::withToken($this->apiToken)
                ->post($this->apiUrl, [
                    'to'      => $phoneNumber,
                    'message' => $message,
                ]);

            if (! $response->successful()) {
                Log::error('WhatsApp API error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('WhatsApp API request failed', ['exception' => $e]);
            return false;
        }
    }
}

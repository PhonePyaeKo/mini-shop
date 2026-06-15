<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class TelegramService
{
    public static function send(string $message): void
    {
        $response = Http::post(
            'https://api.telegram.org/bot'
                . config('services.telegram.bot_token')
                . '/sendMessage',
            [
                'chat_id' => config('services.telegram.chat_id'),
                'text' => $message,
            ]
        );

         // Too Many Requests

        if ($response->status() === 429) {

            $retryAfter = $response->json(
                'parameters.retry_after',
                2
            );

            throw new Exception(
                "RETRY_AFTER:{$retryAfter}"
            );
        }

        // Other Telegram errors

        if (! $response->successful()) {

            throw new Exception(
                'Telegram error: ' . $response->body()
            );
        }
    }
}

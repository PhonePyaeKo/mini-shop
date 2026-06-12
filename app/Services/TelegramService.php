<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TelegramService
{
    public static function send($message)
    {
        // $token = env('TELEGRAM_BOT_TOKEN');
        // $chatId = env('TELEGRAM_CHAT_ID');
        // $chatIds = explode(',', env('TELEGRAM_CHAT_IDS'));
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            return ['error' => 'Telegram config missing'];
        }

        $url = "https://api.telegram.org/bot{$token}/sendMessage";

        $response = Http::post($url, [
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'HTML'
        ]);

        return $response->json();
    }
}

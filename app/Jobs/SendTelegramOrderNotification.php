<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\TelegramService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class SendTelegramOrderNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 10;

    public function __construct(
        public Order $order
    ) {}

    public function handle(): void
    {
        $this->order->load('items.product');

        $itemsText = '';

        foreach ($this->order->items as $item) {
            $itemsText .= "• {$item->product->name} x {$item->qty}\n";
        }

        $message =
            "🆕 New Order Received\n" .
            "Order: {$this->order->order_no}\n" .
            "Customer: {$this->order->customer_name}\n" .
            "Phone: {$this->order->phone}\n\n" .
            "🛒 Items:\n" .
            $itemsText . "\n" .
            "💰 Total: {$this->order->total_amount}\n" .
            "📌 Status: {$this->order->status}";

        try {
            TelegramService::send($message);
        } catch (Throwable $e) {

            if (preg_match('/RETRY_AFTER:(\d+)/', $e->getMessage(), $matches)) {

                $retryAfter = (int) $matches[1];

                logger()->warning(
                    "Telegram rate limited. Releasing job for {$retryAfter} seconds."
                );

                $this->release($retryAfter);

                return;
            }

            throw $e;
        }
    }

    public function failed(?Throwable $exception): void
    {
        logger()->error('Telegram notification failed', [
            'order_id' => $this->order->id,
            'error' => $exception?->getMessage(),
        ]);
    }
}

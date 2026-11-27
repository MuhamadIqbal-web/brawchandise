<?php

namespace App\Services;

use App\Models\Order;
use App\Notifications\OrderUpdate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class OrderNotifier
{
    /** Kirim email status pesanan. Gagal kirim tidak boleh menggagalkan proses pesanan. */
    public static function send(Order $order, string $event): void
    {
        if (! $order->customer_email) {
            return;
        }

        try {
            Notification::route('mail', [$order->customer_email => $order->customer_name])
                ->notify(new OrderUpdate($order, $event));
        } catch (\Throwable $e) {
            Log::warning("Email pesanan {$order->invoice_number} ({$event}) gagal: ".$e->getMessage());
        }
    }
}
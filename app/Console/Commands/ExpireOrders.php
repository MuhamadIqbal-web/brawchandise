<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class ExpireOrders extends Command
{
    protected $signature = 'shop:expire-orders';

    protected $description = 'Batalkan pesanan yang belum dibayar melewati batas waktu';

    public function handle(): int
    {
        $hours = (int) config('shop.order_expiry_hours', 24);

        if ($hours <= 0) {
            $this->info('Kedaluwarsa otomatis dimatikan.');

            return self::SUCCESS;
        }

        $count = Order::where('status', 'pending_payment')
            ->where('updated_at', '<', now()->subHours($hours))
            ->update(['status' => 'cancelled']);

        $this->info("{$count} pesanan dibatalkan.");

        return self::SUCCESS;
    }
}
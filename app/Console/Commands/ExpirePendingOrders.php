<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\RechargeKey;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpirePendingOrders extends Command
{
    protected $signature = 'orders:expire';

    protected $description = 'Hết hạn đơn hàng chờ thanh toán quá 20 phút';

    public function handle(): int
    {
        $expiredBefore = now()->subMinutes(20);

        $orders = Order::query()
            ->where('status', 'pending')
            ->whereNotNull('pending_since')
            ->where('pending_since', '<=', $expiredBefore)
            ->get();

        $count = 0;

        foreach ($orders as $order) {
            $expired = DB::transaction(function () use ($order) {

                $lockedOrder = Order::query()
                    ->where('id', $order->id)
                    ->where('status', 'pending')
                    ->lockForUpdate()
                    ->first();

                if (!$lockedOrder) {
                    return false;
                }

                $key = RechargeKey::query()
                    ->where('CardId', $lockedOrder->recharge_key_id)
                    ->where('Status', 1)
                    ->lockForUpdate()
                    ->first();

                if ($key) {
                    $key->update([
                        'Status' => 0,
                        'SoldUserId' => null,
                        'PendingSince' => null,
                    ]);
                }

                $lockedOrder->update([
                    'status' => 'expired',
                ]);

                return true;
            });

            if ($expired) {
                $count++;
            }
        }

        $this->info("Đã hết hạn {$count} đơn hàng.");

        return self::SUCCESS;
    }
}

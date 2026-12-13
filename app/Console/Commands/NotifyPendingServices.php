<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class NotifyPendingServices extends Command
{
    protected $signature = 'telegram:notify-pending-services';

    protected $description = 'Gui thong bao Telegram cho cac don dich vu chua xac nhan';

    public function handle(): int
    {
        $botToken = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        if (empty($botToken) || empty($chatId)) {
            $this->error('Chua cau hinh Telegram bot token hoac chat ID.');

            Log::error('Telegram notification: missing bot token or chat ID.');

            return self::FAILURE;
        }

        try {
            // Lay danh sach ma don da gui tu MySQL cua Laravel.
            $sentIds = DB::connection('mysql')
                ->table('telegram_notified_service_orders')
                ->pluck('service_detail_id')
                ->all();

            // Lay don chua xac nhan tu may chu CSM.
            $orders = DB::connection('csm')
                ->table('servicedetailtb as sd')
                ->join(
                    'servicetb as s',
                    's.ServiceId',
                    '=',
                    'sd.ServiceId'
                )
                ->where('sd.Accept', 0)
                ->when(!empty($sentIds), function ($query) use ($sentIds) {
                    $query->whereNotIn(
                        'sd.ServiceDetailId',
                        $sentIds
                    );
                })
                ->select([
                    'sd.ServiceDetailId',
                    'sd.UserId',
                    'sd.ServiceId',
                    'sd.ServiceDate',
                    'sd.ServiceTime',
                    'sd.ServiceQuantity',
                    'sd.ServiceAmount',
                    's.ServiceName',
                    's.Unit',
                ])
                ->orderBy('sd.ServiceDate')
                ->orderBy('sd.ServiceTime')
                ->orderBy('sd.ServiceDetailId')
                ->get();

            if ($orders->isEmpty()) {
                $this->info('Khong co don dich vu moi can thong bao.');

                return self::SUCCESS;
            }

            $sentCount = 0;
            $failedCount = 0;

            foreach ($orders as $order) {
                try {
                    $orderTime = $order->ServiceDate . ' ' . $order->ServiceTime;

                    $text = implode("\n", [
                        '🛎️ DON DICH VU CICI GAMING',
                        '━━━━━━━━━━━━━━━━━━',
                        '📋 Ma don: #' . $order->ServiceDetailId,
                        '🍜 Dich vu: ' . $order->ServiceName,
                        '🔢 So luong: ' . $order->ServiceQuantity
                            . (!empty($order->Unit) ? ' ' . $order->Unit : ''),
                        '💰 Thanh tien: ' . number_format(
                            (float) $order->ServiceAmount
                        ) . ' VND',
                        '🕒 Thoi gian order: ' . $orderTime,
                        '👤 User ID: ' . $order->UserId,
                        '⏳ Trang thai: Cho xac nhan (Accept = 0)',
                    ]);

                    // Gui thong bao Telegram.
                    $response = Http::timeout(15)->post(
                        "https://api.telegram.org/bot{$botToken}/sendMessage",
                        [
                            'chat_id' => $chatId,
                            'text' => $text,
                        ]
                    );

                    if (
                        !$response->successful()
                        || !$response->json('ok')
                    ) {
                        $failedCount++;

                        Log::error('Telegram gui thong bao don dich vu that bai.', [
                            'service_detail_id' => $order->ServiceDetailId,
                            'http_status' => $response->status(),
                            'response' => $response->body(),
                        ]);

                        $this->error(
                            'Gui that bai don #' . $order->ServiceDetailId
                        );

                        // Khong ghi nhan don that bai, de lan sau thu lai.
                        continue;
                    }

                    // Chi ghi nhan sau khi Telegram bao gui thanh cong.
                    DB::connection('mysql')
                        ->table('telegram_notified_service_orders')
                        ->insertOrIgnore([
                            'service_detail_id' => $order->ServiceDetailId,
                            'sent_at' => now(),
                        ]);

                    $sentCount++;

                    $this->info(
                        'Da gui thong bao don #' . $order->ServiceDetailId
                    );
                } catch (Throwable $e) {
                    $failedCount++;

                    Log::error('Loi xu ly thong bao don dich vu.', [
                        'service_detail_id' => $order->ServiceDetailId,
                        'error' => $e->getMessage(),
                    ]);

                    $this->error(
                        'Loi don #' . $order->ServiceDetailId
                        . ': ' . $e->getMessage()
                    );
                }
            }

            $this->info("Hoan tat. Da gui: {$sentCount}; Loi: {$failedCount}.");

            return $failedCount > 0 ? self::FAILURE : self::SUCCESS;
        } catch (Throwable $e) {
            Log::error('Telegram notify pending services failed.', [
                'error' => $e->getMessage(),
            ]);

            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}

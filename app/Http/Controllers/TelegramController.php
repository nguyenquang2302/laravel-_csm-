<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramController extends Controller
{
   
    

public function send(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'message' => ['required', 'string', 'max:4000'],
    ]);

    // Lấy IP máy khách
    $clientIp = $request->ip();

    // Chỉ cho phép IP trong dải 192.168.1.0 - 192.168.1.255
    $ipLong = filter_var(
        $clientIp,
        FILTER_VALIDATE_IP,
        FILTER_FLAG_IPV4
    ) ? ip2long($clientIp) : false;

    $minIp = ip2long('192.168.1.0');
    $maxIp = ip2long('192.168.1.255');

    if ($ipLong === false || $ipLong < $minIp || $ipLong > $maxIp) {
        return response()->json([
            'success' => false,
            'message' => 'Chỉ cho phép gửi yêu cầu từ mạng nội bộ.',
        ], 403);
    }

    // Lấy cấu hình Telegram
    $botToken = config('services.telegram.bot_token');
    $chatId = config('services.telegram.chat_id');

    if (!$botToken || !$chatId) {
        return response()->json([
            'success' => false,
            'message' => 'Telegram chưa được cấu hình.',
        ], 500);
    }

    // Tạo nội dung tin nhắn
    $text = "🔔 YÊU CẦU HỖ TRỢ CICI GAMING\n"
          . "👤 Khách hàng: " . $validated['name'] . "\n"
          . "🌐 IP máy: " . $clientIp . "\n"
          . "💬 Nội dung: " . $validated['message'];

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(10)->post(
            "https://api.telegram.org/bot{$botToken}/sendMessage",
            [
                'chat_id' => $chatId,
                'text' => $text,
            ]
        );

        if (!$response->successful() || !$response->json('ok')) {
            \Illuminate\Support\Facades\Log::error(
                'Telegram send failed',
                [
                    'status' => $response->status(),
                    'response' => $response->json(),
                ]
            );

            return response()->json([
                'success' => false,
                'message' => 'Không gửi được tin nhắn Telegram.',
            ], 502);
        }

        return response()->json([
            'success' => true,
            'message' => 'Gửi yêu cầu thành công.',
        ]);
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error(
            'Telegram exception',
            [
                'class' => get_class($e),
                'error' => $e->getMessage(),
            ]
        );

        return response()->json([
            'success' => false,
            'message' => 'Lỗi kết nối Telegram.',
        ], 502);
    }
}



}

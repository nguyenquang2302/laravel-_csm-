<?php

namespace App\Http\Controllers;

use App\Events\PaymentCompleted;
use App\Models\Order;
use App\Models\RechargeKey;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MbPaymentController extends Controller
{
    public function webhook(Request $request): JsonResponse
    {
        /*
         * ==========================================
         * 1. KIỂM TRA SECRET
         * ==========================================
         */

        $expectedToken = config('services.mb.webhook_secret');

        $authorization = $request->header('Authorization');

        $token = null;

        if ($authorization && str_starts_with($authorization, 'Bearer ')) {
            $token = substr($authorization, 7);
        }

        if (
            !$expectedToken ||
            !$token ||
            !hash_equals($expectedToken, $token)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }


        /*
         * ==========================================
         * 2. LẤY DỮ LIỆU WEBHOOK
         * ==========================================
         */

        $payment = $request->input('payment', []);

        $transactionId = $payment['transaction_id'] ?? null;
        $amount = $payment['amount'] ?? null;
        $content = $payment['content'] ?? null;

        if (
            !$transactionId ||
            !$amount ||
            !$content
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Thiếu dữ liệu giao dịch.',
            ], 422);
        }


        /*
         * ==========================================
         * 3. TÌM CICIKEY + 12 SỐ
         * ==========================================
         */

        if (
            !preg_match(
                '/CICIKEY([0-9]{12})/',
                $content,
                $matches
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy mã đơn.',
            ], 422);
        }

        $orderCode = $matches[1];


        /*
         * ==========================================
         * 4. XỬ LÝ TRANSACTION
         * ==========================================
         */

        $result = DB::transaction(function () use (
            $orderCode,
            $amount,
            $transactionId
        ) {

            $order = Order::query()
                ->where('order_code', $orderCode)
                ->lockForUpdate()
                ->first();

            if (!$order) {
                return [
                    'success' => false,
                    'message' => 'Không tìm thấy đơn hàng.',
                    'status' => 404,
                    'order_id' => null,
                ];
            }


            /*
             * ======================================
             * ĐÃ THANH TOÁN
             * ======================================
             */

            if ($order->status === 'paid') {

                return [
                    'success' => true,
                    'message' => 'Đơn hàng đã được thanh toán.',
                    'status' => 200,
                    'order_id' => $order->id,
                    'already_paid' => true,
                ];
            }


            /*
             * ======================================
             * CHỈ NHẬN ĐƠN PENDING
             * ======================================
             */

            if ($order->status !== 'pending') {

                return [
                    'success' => false,
                    'message' => 'Đơn hàng không còn chờ thanh toán.',
                    'status' => 409,
                    'order_id' => $order->id,
                ];
            }


            /*
             * ======================================
             * KIỂM TRA SỐ TIỀN
             * ======================================
             */

            if ((int) $amount !== (int) $order->amount) {

                return [
                    'success' => false,
                    'message' => 'Số tiền thanh toán không đúng.',
                    'status' => 422,
                    'order_id' => $order->id,
                ];
            }


            /*
             * ======================================
             * LẤY KEY
             * ======================================
             */

            $key = RechargeKey::query()
                ->where('CardId', $order->recharge_key_id)
                ->lockForUpdate()
                ->first();

            if (!$key) {

                return [
                    'success' => false,
                    'message' => 'Không tìm thấy key.',
                    'status' => 404,
                    'order_id' => $order->id,
                ];
            }


            /*
             * ======================================
             * KIỂM TRA KEY ĐANG PENDING
             * ======================================
             */

            if ((int) $key->Status !== 1) {

                return [
                    'success' => false,
                    'message' => 'Key không ở trạng thái chờ thanh toán.',
                    'status' => 409,
                    'order_id' => $order->id,
                ];
            }


            /*
             * ======================================
             * KIỂM TRA TRANSACTION ID TRÙNG
             * ======================================
             */

            $transactionExists = Order::query()
                ->where('bank_transaction_id', $transactionId)
                ->exists();

            if ($transactionExists) {

                return [
                    'success' => false,
                    'message' => 'Giao dịch ngân hàng đã được xử lý.',
                    'status' => 409,
                    'order_id' => $order->id,
                ];
            }


            /*
             * ======================================
             * THANH TOÁN THÀNH CÔNG
             * ======================================
             */

            $paidAt = now();

            $order->update([
                'status' => 'paid',
                'paid_at' => $paidAt,
                'bank_transaction_id' => $transactionId,
            ]);

            $key->update([
                'Status' => 2,
                'PaidAt' => $paidAt,
                'SoldDate' => $paidAt->toDateString(),
                'SoldTime' => $paidAt->toTimeString(),
                'PendingSince' => null,
            ]);


            return [
                'success' => true,
                'message' => 'Thanh toán thành công.',
                'status' => 200,
                'order_id' => $order->id,
                'already_paid' => false,
            ];
        });


        /*
         * ==========================================
         * 5. BROADCAST SAU KHI TRANSACTION COMMIT
         * ==========================================
         */

        if (
            $result['success'] &&
            !empty($result['order_id']) &&
            empty($result['already_paid'])
        ) {

            $order = Order::query()
                ->with('rechargeKey')
                ->find($result['order_id']);

            if ($order) {
                broadcast(new PaymentCompleted($order));
            }
        }


        /*
         * ==========================================
         * 6. RESPONSE
         * ==========================================
         */

        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
        ], $result['status']);
    }
}
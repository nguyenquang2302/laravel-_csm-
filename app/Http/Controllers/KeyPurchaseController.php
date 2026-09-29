<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RechargeCard;
use App\Models\RechargeKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KeyPurchaseController extends Controller
{
    /**
     * Trang chọn mệnh giá.
     */
    public function index(): View
    {
        $amounts = RechargeKey::query()
            ->where('Status', 0)
            ->select('CardValue')
            ->selectRaw('COUNT(*) as stock')
            ->groupBy('CardValue')
            ->orderBy('CardValue')
            ->get();

        return view('purchase', [
            'amounts' => $amounts,
        ]);
    }

    /**
     * Tạo Order và giữ một Key trong 20 phút.
     */
    public function purchase(Request $request): RedirectResponse
    {
        $data = $request->validate(['amount' => ['required', 'integer', 'in:10000,20000,30000,40000,50000,100000',],], ['amount.required' => 'Vui lòng chọn mệnh giá.', 'amount.integer' => 'Mệnh giá không hợp lệ.', 'amount.in' => 'Mệnh giá không được hỗ trợ.',]);
        $userId = $request->user()->id;
        $amount = (int) $data['amount'];
        $order = DB::transaction(function () use ($amount, $userId) { /* * Mỗi khách chỉ được tối đa 3 đơn * đang chờ thanh toán cùng lúc. */
            $pendingCount = Order::query()->where('user_id', $userId)->where('status', 'pending')->lockForUpdate()->count();
            if ($pendingCount >= 3) {
                return 'LIMIT_REACHED';
            } /* * Tìm key còn khả dụng. */
            $keys = RechargeKey::query()->where('CardValue', $amount)->where('Status', 0)->orderBy('CardId')->lockForUpdate()->get();
            foreach ($keys as $key) { /* * Kiểm tra lại Card cũ của CSM. * * UserId NULL = key chưa được sử dụng. */
                $card = RechargeCard::query()->where('CardId', $key->CardId)->whereNull('UserId')->lockForUpdate()->first();
                if (!$card) {
                    continue;
                } /* * Sinh mã Order 12 số. */
                do {
                    $orderCode = '';
                    for ($i = 0; $i < 12; $i++) {
                        $orderCode .= random_int(0, 9);
                    }
                } while (Order::query()->where('order_code', $orderCode)->exists());
                $paymentReference = 'CICIKEY' . $orderCode;
                $pendingSince = now(); /* * Giữ key. */
                $key->update(['Status' => 1, 'SoldUserId' => $userId, 'PendingSince' => $pendingSince,]); /* * Tạo Order. */
                $order = Order::create(['order_code' => $orderCode, 'user_id' => $userId, 'recharge_key_id' => $key->CardId, 'amount' => $amount, 'status' => 'pending', 'payment_reference' => $paymentReference, 'pending_since' => $pendingSince,]);
                return $order->fresh();
            }
            return null;
        }); /* * Đã có 3 đơn pending. */
        if ($order === 'LIMIT_REACHED') {
            return back()->withErrors(['amount' => 'Bạn chỉ được tạo tối đa 3 đơn chờ thanh toán cùng lúc. Vui lòng thanh toán hoặc chờ đơn hết hạn.',])->withInput();
        } /* * Không còn key. */
        if (!$order) {
            return back()->withErrors(['amount' => 'Mệnh giá này hiện không còn key khả dụng.',])->withInput();
        }
        return redirect()->route('purchase.show', $order);
    }

    /**
     * Trang thanh toán của Order.
     */
    public function show(Order $order): View
    {
        /*
         * Chỉ chủ Order mới được xem.
         */
        abort_unless(
            $order->user_id === auth()->id(),
            403
        );

        $order->load('rechargeKey');

        return view('purchase-show', [
            'order' => $order,
        ]);
    }

    /**
     * Danh sách Key đã thanh toán.
     */
   public function myKeys(): View
    {
        $orders = Order::query()
            ->where('user_id', auth()->id())
            ->where('status', 'paid')
            ->with('rechargeKey.rechargeCard')
            ->latest('paid_at')
            ->get();

        return view('my-keys', [
            'orders' => $orders,
        ]);
    }

    public function myOrders(): View
    {
        $orders = Order::query()
            ->where('user_id', auth()->id())
            ->with('rechargeKey')
            ->latest()
            ->get();

        return view('my-orders', [
            'orders' => $orders,
        ]);
    }
}

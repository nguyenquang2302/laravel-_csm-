<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Thanh toán - CICI GAMING</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600&display=swap"
        rel="stylesheet"
    >

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 30px 15px;

            font-family: 'Chakra Petch', sans-serif;

            background:
                radial-gradient(
                    circle at top left,
                    #1b1b1b,
                    #0a0a0a
                );

            color: #fff;
        }

        .container {
            width: 100%;
            max-width: 650px;
            margin: auto;
        }

        .box {
            background:
                linear-gradient(
                    145deg,
                    #181818,
                    #0c0c0c
                );

            border: 2px solid #ff3333;
            border-radius: 20px;

            padding: 30px;

            box-shadow:
                0 0 30px rgba(255, 0, 0, .35);
        }

        h1 {
            text-align: center;
            color: #ffcc00;
            margin: 0 0 10px;
        }

        .subtitle {
            text-align: center;
            color: #aaa;
            margin-bottom: 25px;
        }

        .order-info {
            background: #111;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 15px;

            padding: 10px 0;

            border-bottom: 1px solid #333;
        }

        .row:last-child {
            border-bottom: none;
        }

        .label {
            color: #aaa;
        }

        .value {
            font-weight: bold;
            text-align: right;
        }

        .amount {
            color: #00ff88;
            font-size: 24px;
        }

        .reference {
            color: #ffcc00;
            font-size: 20px;
            letter-spacing: 1px;
        }

        .qr-box {
            text-align: center;
            margin: 25px 0;
        }

        .qr-box img {
            width: 300px;
            max-width: 90%;

            background: #fff;
            padding: 10px;

            border-radius: 15px;

            box-shadow:
                0 0 30px rgba(255, 255, 255, .2);
        }

        .transfer-title {
            color: #ffcc00;
            font-size: 20px;
            text-align: center;
        }

        .warning {
            background: rgba(255, 100, 0, .12);
            border: 1px solid #ff6600;
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;

            color: #ffb366;
        }

        .timer-box {
            text-align: center;
            margin: 20px 0;
        }

        .timer {
            font-size: 32px;
            font-weight: bold;
            color: #00ff88;
        }

        .timer.expired {
            color: #ff3333;
        }

        .status {
            text-align: center;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .status-pending {
            background: rgba(255, 152, 0, .15);
            border: 1px solid #ff9800;
            color: #ffb74d;
        }

        .status-paid {
            background: rgba(0, 200, 83, .15);
            border: 1px solid #00c853;
            color: #00ff88;
        }

        .status-expired {
            background: rgba(255, 0, 0, .15);
            border: 1px solid #ff3333;
            color: #ff5555;
        }

        .key-result {
            margin-top: 20px;
            padding: 20px;

            text-align: center;

            background: #061a0e;

            border: 2px solid #00c853;
            border-radius: 15px;

            box-shadow:
                0 0 25px rgba(0, 200, 83, .25);
        }

        .key-result h2 {
            color: #00ff88;
        }

        .card-key {
            display: block;

            margin-top: 15px;

            padding: 15px;

            background: #000;

            color: #00ff88;

            border-radius: 10px;

            font-size: 24px;
            font-weight: bold;

            letter-spacing: 2px;

            user-select: all;
            word-break: break-all;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;

            margin-top: 25px;
        }

        .button {
            display: inline-block;

            padding: 11px 18px;

            border-radius: 8px;

            background: #ff3333;

            color: #fff;

            text-decoration: none;

            font-weight: bold;
        }

        .button:hover {
            background: #ff5555;
        }

        .button.green {
            background: #00a844;
        }

        .hidden {
            display: none !important;
        }

        @media(max-width:600px) {

            .box {
                padding: 20px 15px;
            }

            .row {
                flex-direction: column;
                gap: 4px;
            }

            .value {
                text-align: left;
            }

            .amount {
                font-size: 21px;
            }

            .reference {
                font-size: 18px;
            }

            .timer {
                font-size: 28px;
            }

            .card-key {
                font-size: 18px;
            }

        }

    </style>
</head>

<body>

<div class="container">

    <div class="box">

        <h1>💳 THANH TOÁN KEY</h1>

        <div class="subtitle">
            CICI GAMING
        </div>


        {{-- =====================================================
             TRẠNG THÁI PAID TỪ SERVER
        ====================================================== --}}

        @if($order->status === 'paid')

            <div
                id="paid-state"
            >

                <div class="status status-paid">
                    🎉 Thanh toán thành công!
                </div>

                <div class="key-result">

                    <h2>🔑 KEY CỦA BẠN</h2>

                    @if($order->rechargeKey)

                        <span class="card-key">
                            {{ $order->rechargeKey->CardKey }}
                        </span>

                    @else

                        <p>Không tìm thấy Key.</p>

                    @endif

                </div>

                <div class="order-info">

                    <div class="row">

                        <span class="label">
                            Mã đơn
                        </span>

                        <span class="value">
                            #{{ $order->id }}
                        </span>

                    </div>

                    <div class="row">

                        <span class="label">
                            Mệnh giá
                        </span>

                        <span class="value amount">
                            {{ number_format($order->amount, 0, ',', '.') }}đ
                        </span>

                    </div>

                    <div class="row">

                        <span class="label">
                            Thanh toán
                        </span>

                        <span
                            id="paid-at"
                            class="value"
                        >
                            {{ $order->paid_at?->format('d/m/Y H:i:s') }}
                        </span>

                    </div>

                </div>

                <div class="buttons">

                    <a
                        href="{{ route('purchase.my-keys') }}"
                        class="button green"
                    >
                        🎫 Key đã mua
                    </a>

                    <a
                        href="{{ route('home') }}"
                        class="button"
                    >
                        🏠 Trang chủ
                    </a>

                </div>

            </div>


        {{-- =====================================================
             HẾT HẠN
        ====================================================== --}}

        @elseif($order->status === 'expired')

            <div
                id="expired-state"
            >

                <div class="status status-expired">
                    ❌ Đơn hàng đã hết hạn.
                </div>

                <div class="buttons">

                    <a
                        href="{{ route('purchase') }}"
                        class="button"
                    >
                        🔑 Mua Key mới
                    </a>

                </div>

            </div>


        {{-- =====================================================
             ĐANG CHỜ THANH TOÁN
        ====================================================== --}}

        @elseif($order->status === 'pending')

            <div id="pending-state">

                <div class="order-info">

                    <div class="row">

                        <span class="label">
                            Mã đơn
                        </span>

                        <span class="value">
                            #{{ $order->id }}
                        </span>

                    </div>

                    <div class="row">

                        <span class="label">
                            Số tiền
                        </span>

                        <span class="value amount">
                            {{ number_format($order->amount, 0, ',', '.') }}đ
                        </span>

                    </div>

                    <div class="row">

                        <span class="label">
                            Nội dung CK
                        </span>

                        <span class="value reference">
                            {{ $order->payment_reference }}
                        </span>

                    </div>

                </div>

                <div class="transfer-title">
                    📱 QUÉT QR ĐỂ THANH TOÁN
                </div>

                <div class="qr-box">

                    <img
                        src="https://img.vietqr.io/image/MB-0342234522-compact2.png?amount={{ (int) $order->amount }}&addInfo={{ urlencode($order->payment_reference) }}"
                        alt="QR thanh toán"
                    >

                </div>

                <div class="warning">

                    ⚠️ <strong>Lưu ý:</strong>

                    <br><br>

                    Chuyển đúng số tiền:

                    <strong>
                        {{ number_format($order->amount, 0, ',', '.') }}đ
                    </strong>

                    <br>

                    Nội dung chuyển khoản:

                    <strong>
                        {{ $order->payment_reference }}
                    </strong>

                    <br><br>

                    Hệ thống sẽ tự động xác nhận giao dịch sau khi nhận được tiền.

                </div>

                @php

                    $expireAt = $order->pending_since
                        ? $order->pending_since->copy()->addMinutes(20)
                        : now();

                @endphp

                <div
                    id="timer-box"
                    class="timer-box"
                >

                    <div>
                        ⏱ Thời gian giữ Key còn:
                    </div>

                    <div
                        id="countdown"
                        class="timer"
                        data-expire="{{ $expireAt->timestamp }}"
                    >
                        --:--
                    </div>

                </div>

                <div
                    id="payment-status"
                    class="status status-pending"
                >

                    ⏳ Đang chờ thanh toán...

                    <br>

                    <small>
                        Đang chờ hệ thống xác nhận giao dịch.
                    </small>

                </div>

                <div class="buttons">

                    <a
                        href="{{ route('purchase') }}"
                        class="button"
                    >
                        ← Quay lại
                    </a>

                    <a
                        href="{{ route('purchase.my-keys') }}"
                        class="button green"
                    >
                        🎫 Key đã mua
                    </a>

                </div>

            </div>


            {{-- =================================================
                 HIDDEN PAID STATE
                 Sẽ hiện bằng JavaScript khi Reverb push event
            ================================================== --}}

            <div
                id="paid-state"
                class="hidden"
            >

                <div class="status status-paid">
                    🎉 Thanh toán thành công!
                </div>

                <div class="key-result">

                    <h2>🔑 KEY CỦA BẠN</h2>

                    <span
                        id="realtime-key"
                        class="card-key"
                    >
                    </span>

                </div>

                <div class="order-info">

                    <div class="row">

                        <span class="label">
                            Mã đơn
                        </span>

                        <span class="value">
                            #{{ $order->id }}
                        </span>

                    </div>

                    <div class="row">

                        <span class="label">
                            Mệnh giá
                        </span>

                        <span class="value amount">
                            {{ number_format($order->amount, 0, ',', '.') }}đ
                        </span>

                    </div>

                    <div class="row">

                        <span class="label">
                            Thanh toán
                        </span>

                        <span
                            id="realtime-paid-at"
                            class="value"
                        >
                            Vừa xong
                        </span>

                    </div>

                </div>

                <div class="buttons">

                    <a
                        href="{{ route('purchase.my-keys') }}"
                        class="button green"
                    >
                        🎫 Key đã mua
                    </a>

                    <a
                        href="{{ route('home') }}"
                        class="button"
                    >
                        🏠 Trang chủ
                    </a>

                </div>

            </div>

        @else

            <div class="status status-expired">
                Đơn hàng không còn hiệu lực.
            </div>

            <div class="buttons">

                <a
                    href="{{ route('purchase') }}"
                    class="button"
                >
                    🔑 Mua Key
                </a>

            </div>

        @endif

    </div>

</div>


@if($order->status === 'pending')

<script>

    /*
     * ==========================================================
     * COUNTDOWN
     * ==========================================================
     */

    const countdown =
        document.getElementById('countdown');

    if (countdown) {

        const expireTimestamp =
            Number(
                countdown.dataset.expire
            ) * 1000;

        function updateCountdown() {

            const now =
                Date.now();

            const remaining =
                Math.max(
                    0,
                    expireTimestamp - now
                );

            const totalSeconds =
                Math.floor(
                    remaining / 1000
                );

            const minutes =
                Math.floor(
                    totalSeconds / 60
                );

            const seconds =
                totalSeconds % 60;

            countdown.textContent =
                String(minutes).padStart(2, '0')
                + ':'
                + String(seconds).padStart(2, '0');

            if (remaining <= 0) {

                countdown.textContent =
                    '00:00';

                countdown.classList.add(
                    'expired'
                );

                const status =
                    document.getElementById(
                        'payment-status'
                    );

                if (status) {

                    status.className =
                        'status status-expired';

                    status.innerHTML =
                        '❌ Đơn hàng đã hết hạn.';

                }

            }

        }

        updateCountdown();

        setInterval(
            updateCountdown,
            1000
        );

    }


    /*
     * ==========================================================
     * REALTIME PAYMENT
     * ==========================================================
     */

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            /*
             * Laravel Echo phải tồn tại.
             */

            if (!window.Echo) {

                console.error(
                    '❌ Laravel Echo chưa được khởi tạo.'
                );

                return;
            }


            console.log(
                '🔌 Kết nối Reverb...'
            );


            /*
             * Subscribe private channel:
             *
             * orders.{order_id}
             */

            const channel =
                window.Echo.private(
                    'orders.{{ $order->id }}'
                );


            channel.listen(
                '.payment.completed',
                function (event) {

                    console.log(
                        '💰 Nhận payment.completed:',
                        event
                    );


                    /*
                     * Chỉ xử lý đúng order hiện tại.
                     */

                    if (
                        Number(event.order_id)
                        !==
                        Number({{ $order->id }})
                    ) {

                        return;
                    }


                    /*
                     * Chỉ xử lý PAID.
                     */

                    if (
                        event.status !== 'paid'
                    ) {

                        return;
                    }


                    /*
                     * Lấy các element.
                     */

                    const pendingState =
                        document.getElementById(
                            'pending-state'
                        );

                    const paidState =
                        document.getElementById(
                            'paid-state'
                        );

                    const realtimeKey =
                        document.getElementById(
                            'realtime-key'
                        );

                    const realtimePaidAt =
                        document.getElementById(
                            'realtime-paid-at'
                        );


                    /*
                     * Hiển thị Key.
                     */

                    if (realtimeKey) {

                        realtimeKey.textContent =
                            event.key || 'Không tìm thấy Key';

                    }


                    /*
                     * Hiển thị thời gian.
                     */

                    if (
                        realtimePaidAt &&
                        event.paid_at
                    ) {

                        const date =
                            new Date(
                                event.paid_at
                            );

                        realtimePaidAt.textContent =
                            date.toLocaleString(
                                'vi-VN'
                            );

                    }


                    /*
                     * Ẩn màn hình thanh toán.
                     */

                    if (pendingState) {

                        pendingState.classList.add(
                            'hidden'
                        );

                    }


                    /*
                     * Hiện màn hình thành công.
                     */

                    if (paidState) {

                        paidState.classList.remove(
                            'hidden'
                        );

                    }


                    /*
                     * Dừng countdown.
                     */

                    if (countdown) {

                        countdown.textContent =
                            '✓ ĐÃ THANH TOÁN';

                        countdown.classList.remove(
                            'expired'
                        );

                    }


                    /*
                     * Log.
                     */

                    console.log(
                        '✅ Thanh toán realtime thành công!'
                    );

                }
            );


            /*
             * Debug kết nối.
             */

            console.log(
                '✅ Đã subscribe orders.{{ $order->id }}'
            );

        }
    );

</script>

@endif

</body>
</html>
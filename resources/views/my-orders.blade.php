<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Đơn hàng - CICI GAMING</title>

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
                    #080808
                );

            color: #fff;
        }

        .container {
            width: 100%;
            max-width: 900px;

            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;

            color: #ffcc00;

            font-size: 32px;
        }

        .header p {
            color: #999;
        }

        .orders {
            display: grid;

            gap: 15px;
        }

        .order {
            padding: 20px;

            background:
                linear-gradient(
                    145deg,
                    #181818,
                    #0d0d0d
                );

            border-radius: 15px;

            border: 1px solid #333;
        }

        .order.pending {
            border-color: #ff9800;

            box-shadow:
                0 0 18px rgba(255, 152, 0, .15);
        }

        .order.paid {
            border-color: #00c853;

            box-shadow:
                0 0 18px rgba(0, 200, 83, .12);
        }

        .order.expired {
            border-color: #444;

            opacity: .7;
        }

        .top {
            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 15px;

            margin-bottom: 15px;
        }

        .order-code {
            color: #ffcc00;

            font-size: 19px;

            font-weight: bold;
        }

        .status {
            padding: 6px 12px;

            border-radius: 20px;

            font-size: 13px;

            font-weight: bold;
        }

        .status.pending {
            color: #ffb74d;

            background: rgba(255, 152, 0, .15);

            border: 1px solid #ff9800;
        }

        .status.paid {
            color: #00ff88;

            background: rgba(0, 200, 83, .15);

            border: 1px solid #00c853;
        }

        .status.expired {
            color: #999;

            background: #222;

            border: 1px solid #444;
        }

        .info {
            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 10px;

            margin-bottom: 15px;
        }

        .info-item {
            padding: 10px;

            background: #111;

            border-radius: 8px;
        }

        .label {
            display: block;

            color: #777;

            font-size: 13px;

            margin-bottom: 3px;
        }

        .value {
            font-weight: bold;
        }

        .amount {
            color: #00ff88;

            font-size: 18px;
        }

        .reference {
            color: #ffcc00;

            word-break: break-all;
        }

        .actions {
            display: flex;

            gap: 10px;

            flex-wrap: wrap;
        }

        .button {
            display: inline-block;

            padding: 10px 16px;

            border-radius: 8px;

            color: #fff;

            text-decoration: none;

            font-weight: bold;

            background: #333;
        }

        .button:hover {
            background: #444;
        }

        .button.pay {
            background: #ff9800;

            color: #000;
        }

        .button.pay:hover {
            background: #ffb300;
        }

        .button.key {
            background: #00a844;
        }

        .empty {
            padding: 50px 20px;

            text-align: center;

            background: #111;

            border-radius: 15px;

            border: 1px solid #333;

            color: #888;
        }

        .bottom {
            text-align: center;

            margin-top: 25px;
        }

        @media(max-width: 600px) {

            .top {
                align-items: flex-start;

                flex-direction: column;
            }

            .info {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 26px;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <h1>📋 ĐƠN HÀNG CỦA TÔI</h1>

        <p>
            Xem lại đơn hàng và tiếp tục thanh toán nếu chưa hoàn tất.
        </p>

    </div>


    @if($orders->isEmpty())

        <div class="empty">

            <div style="font-size: 45px;">
                📦
            </div>

            <p>
                Bạn chưa có đơn hàng nào.
            </p>

            <a
                href="{{ route('purchase') }}"
                class="button pay"
            >
                🔑 Mua Key
            </a>

        </div>

    @else

        <div class="orders">

            @foreach($orders as $order)

                @php

                    $statusClass = match ($order->status) {
                        'pending' => 'pending',
                        'paid' => 'paid',
                        'expired' => 'expired',
                        default => '',
                    };

                    $statusText = match ($order->status) {
                        'pending' => '⏳ Chờ thanh toán',
                        'paid' => '✅ Đã thanh toán',
                        'expired' => '⌛ Hết hạn',
                        default => $order->status,
                    };

                @endphp

                <div class="order {{ $statusClass }}">

                    <div class="top">

                        <div class="order-code">

                            #{{ $order->order_code }}

                        </div>

                        <div class="status {{ $statusClass }}">

                            {{ $statusText }}

                        </div>

                    </div>


                    <div class="info">

                        <div class="info-item">

                            <span class="label">
                                Mệnh giá
                            </span>

                            <span class="value amount">
                                {{ number_format($order->amount, 0, ',', '.') }}đ
                            </span>

                        </div>


                        <div class="info-item">

                            <span class="label">
                                Ngày tạo
                            </span>

                            <span class="value">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </span>

                        </div>


                        @if($order->status === 'pending')

                            <div class="info-item">

                                <span class="label">
                                    Nội dung chuyển khoản
                                </span>

                                <span class="value reference">
                                    {{ $order->payment_reference }}
                                </span>

                            </div>

                        @endif


                        @if($order->status === 'paid')

                            <div class="info-item">

                                <span class="label">
                                    Thanh toán lúc
                                </span>

                                <span class="value">
                                    {{ $order->paid_at?->format('d/m/Y H:i:s') }}
                                </span>

                            </div>

                        @endif

                    </div>


                    <div class="actions">

                        @if($order->status === 'pending')

                            <a
                                href="{{ route('purchase.show', $order) }}"
                                class="button pay"
                            >
                                💳 Tiếp tục thanh toán
                            </a>

                        @elseif($order->status === 'paid')

                            <a
                                href="{{ route('purchase.show', $order) }}"
                                class="button key"
                            >
                                🔑 Xem Key
                            </a>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    @endif


    <div class="bottom">

        <a
            href="{{ route('home') }}"
            class="button"
        >
            🏠 Trang chủ
        </a>

        <a
            href="{{ route('purchase') }}"
            class="button"
        >
            🔑 Mua Key
        </a>

        <a
            href="{{ route('purchase.my-keys') }}"
            class="button"
        >
            🎫 Key đã mua
        </a>

    </div>

</div>

</body>

</html>

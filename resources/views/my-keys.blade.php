<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Key đã mua - CICI GAMING</title>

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
            padding: 40px 20px;
            font-family: 'Chakra Petch', sans-serif;
            background: radial-gradient(
                circle at top left,
                #1b1b1b,
                #0a0a0a
            );
            color: #fff;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: #ffcc00;
            margin-bottom: 10px;
        }

        .user {
            text-align: center;
            color: #aaa;
            margin-bottom: 30px;
        }

        .key-card {
            background: linear-gradient(
                145deg,
                #171717,
                #0d0d0d
            );

            border: 2px solid #00c853;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;

            box-shadow:
                0 0 20px rgba(0, 200, 83, .25);
        }

        .key-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 8px 0;
            border-bottom: 1px solid #333;
        }

        .key-row:last-child {
            border-bottom: none;
        }

        .label {
            color: #aaa;
        }

        .value {
            color: #fff;
            font-weight: bold;
            text-align: right;
        }

        .card-key {
            color: #00ff88;
            font-size: 20px;
            letter-spacing: 1px;
            user-select: all;
        }

        /* =========================
           TRẠNG THÁI KEY
           ========================= */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-used {
            color: #ff6b6b;
            background: rgba(255, 51, 51, .12);
            border: 1px solid rgba(255, 51, 51, .35);
        }

        .status-unused {
            color: #00ff88;
            background: rgba(0, 200, 83, .12);
            border: 1px solid rgba(0, 200, 83, .35);
        }

        .empty {
            text-align: center;
            padding: 50px 20px;
            background: #151515;
            border-radius: 15px;
            color: #aaa;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 18px;
            border-radius: 8px;
            background: #ff3333;
            color: #fff;
            text-decoration: none;
        }

        .back:hover {
            background: #ff5555;
        }

        @media(max-width:600px) {
            .key-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 3px;
            }

            .value {
                text-align: left;
            }

            .card-key {
                font-size: 17px;
                word-break: break-all;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>🔑 KEY ĐÃ MUA</h1>

    <div class="user">
        👤 {{ auth()->user()->name }}
    </div>

    @forelse($orders as $order)

        @php
            $card = $order->rechargeKey?->rechargeCard;

            // rechargecardtb.UserId:
            // NULL    = chưa sử dụng
            // NOT NULL = đã sử dụng
            $isUsed = !is_null($card?->UserId);
        @endphp

        <div class="key-card">

            <div class="key-row">
                <span class="label">Mã đơn</span>

                <span class="value">
                    #{{ $order->id }}
                </span>
            </div>

            <div class="key-row">
                <span class="label">Mệnh giá</span>

                <span class="value">
                    {{ number_format($order->amount, 0, ',', '.') }}đ
                </span>
            </div>

            <div class="key-row">
                <span class="label">Key</span>

                <span class="value card-key">
                    {{ $order->rechargeKey->CardKey ?? 'Không tìm thấy key' }}
                </span>
            </div>

            <div class="key-row">
                <span class="label">Trạng thái</span>

                <span class="value">
                    @if($isUsed)
                        <span class="status status-used">
                            🔴 Đã sử dụng
                        </span>
                    @else
                        <span class="status status-unused">
                            🟢 Chưa sử dụng
                        </span>
                    @endif
                </span>
            </div>

            <div class="key-row">
                <span class="label">Thanh toán</span>

                <span class="value">
                    {{ $order->paid_at?->format('d/m/Y H:i:s') }}
                </span>
            </div>

        </div>

    @empty

        <div class="empty">
            <div style="font-size:45px;">🔑</div>

            <h2>Chưa có key đã mua</h2>

            <p>
                Bạn chưa có giao dịch nào hoàn tất.
            </p>

            <a href="{{ route('purchase') }}" class="back">
                🔑 Mua Key
            </a>
        </div>

    @endforelse

    <div style="text-align:center;">
        <a href="{{ route('home') }}" class="back">
            ← Về trang chủ
        </a>
    </div>

</div>

</body>
</html>

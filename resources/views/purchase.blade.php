<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mua Key - CICI GAMING</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #0b0b0f;
            color: #fff;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #aaa;
            margin-bottom: 35px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: #15151c;
            border: 1px solid #292933;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
        }

        .amount {
            font-size: 28px;
            font-weight: bold;
            color: #ff3b30;
            margin-bottom: 12px;
        }

        .stock {
            color: #aaa;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            border: 0;
            border-radius: 10px;
            padding: 12px;
            background: linear-gradient(135deg, #ff3b30, #ff7a18);
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            opacity: .9;
        }

        .error {
            background: #3b1515;
            border: 1px solid #8b2929;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: #ffb3b3;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: #aaa;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>MUA KEY</h1>

    <div class="subtitle">
        Chọn mệnh giá bạn muốn mua
    </div>

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid">

        @foreach ($amounts as $item)
            <div class="card">

                <div class="amount">
                    {{ number_format($item->CardValue, 0, ',', '.') }}đ
                </div>

                <div class="stock">
                    Còn {{ number_format($item->stock) }} key
                </div>

                <form method="POST" action="{{ route('purchase.store') }}">
                    @csrf

                    <input
                        type="hidden"
                        name="amount"
                        value="{{ $item->CardValue }}"
                    >

                    <button type="submit">
                        MUA NGAY
                    </button>
                </form>

            </div>
        @endforeach

    </div>

    <a href="{{ route('home') }}" class="back">
        ← Quay về CICI GAMING
    </a>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tài khoản - CICI GAMING</title>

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
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Chakra Petch', sans-serif;
            background: radial-gradient(
                circle at top left,
                #1b1b1b,
                #0a0a0a
            );
            color: #fff;
        }

        .account-box {
            width: 90%;
            max-width: 450px;
            background: linear-gradient(
                145deg,
                #171717,
                #0d0d0d
            );
            border: 2px solid #ff3333;
            border-radius: 20px;
            padding: 35px;
            box-shadow:
                0 0 25px rgba(255, 0, 0, .45);
        }

        h1 {
            text-align: center;
            color: #ffcc00;
            margin-bottom: 10px;
        }

        .username {
            text-align: center;
            color: #aaa;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #ffcc00;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 18px;
            border: none;
            border-radius: 9px;
            background: #222;
            color: #fff;
            outline: none;
        }

        input:focus {
            box-shadow: 0 0 0 2px #ff3333;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(
                90deg,
                #ff0000,
                #ff9900
            );
            color: #fff;
            font-family: inherit;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            transform: scale(1.02);
        }

        .success {
            background: #00a844;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        .error {
            color: #ff5555;
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 12px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #aaa;
            text-decoration: none;
        }

        .back:hover {
            color: #ffcc00;
        }
    </style>
</head>

<body>

<div class="account-box">

    <h1>⚙️ TÀI KHOẢN</h1>

    <div class="username">
        👤 {{ auth()->user()->name }}
        <br>
        {{ auth()->user()->email }}
    </div>

    @if(session('success'))
        <div class="success">
            ✅ {{ session('success') }}
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('account.password.update') }}"
    >
        @csrf

        <label>Mật khẩu hiện tại</label>

        <input
            type="password"
            name="current_password"
            required
            autocomplete="current-password"
        >

        @error('current_password')
            <div class="error">{{ $message }}</div>
        @enderror


        <label>Mật khẩu mới</label>

        <input
            type="password"
            name="password"
            required
            minlength="8"
            autocomplete="new-password"
        >

        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror


        <label>Nhập lại mật khẩu mới</label>

        <input
            type="password"
            name="password_confirmation"
            required
            minlength="8"
            autocomplete="new-password"
        >

        <button type="submit">
            🔐 Cập nhật mật khẩu
        </button>
    </form>

    <a href="{{ route('home') }}" class="back">
        ← Quay lại CICI GAMING
    </a>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Đăng ký - CICI GAMING</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&display=swap"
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
            align-items: center;
            justify-content: center;
            font-family: 'Chakra Petch', sans-serif;
            background:
                radial-gradient(circle at top, #ff3b30 0%, transparent 35%),
                linear-gradient(135deg, #080808, #1b1b1b);
            color: #fff;
            padding: 20px;
        }

        .register-box {
            width: 100%;
            max-width: 430px;
            background: rgba(20, 20, 20, .96);
            border: 1px solid rgba(255, 70, 50, .35);
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .55);
        }

        .logo {
            text-align: center;
            font-size: 30px;
            font-weight: 700;
            color: #ff453a;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #aaa;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #444;
            border-radius: 10px;
            background: #111;
            color: #fff;
            outline: none;
            font-family: inherit;
            margin-bottom: 18px;
        }

        input:focus {
            border-color: #ff453a;
        }

        button {
            width: 100%;
            padding: 14px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, #ff453a, #ff7a18);
            color: #fff;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover {
            opacity: .9;
        }

        .error {
            background: rgba(255, 69, 58, .12);
            border: 1px solid rgba(255, 69, 58, .3);
            color: #ff8a83;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 20px;
        }

        .error ul {
            margin: 0;
            padding-left: 20px;
        }

        .login {
            text-align: center;
            margin-top: 25px;
            color: #aaa;
        }

        a {
            color: #ff6258;
            text-decoration: none;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
        }

        .home {
            text-align: center;
            margin-top: 18px;
        }
    </style>
</head>

<body>

<div class="register-box">

    <div class="logo">🔥 CICI GAMING 🔥</div>

    <div class="subtitle">
        Tạo tài khoản mới
    </div>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label for="name">Tên</label>

        <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name') }}"
            required
            autofocus
            autocomplete="name"
            placeholder="Nhập tên"
        >

        <label for="email">Email</label>

        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            autocomplete="email"
            placeholder="Nhập email"
        >

        <label for="password">Mật khẩu</label>

        <input
            id="password"
            type="password"
            name="password"
            required
            minlength="8"
            autocomplete="new-password"
            placeholder="Tối thiểu 8 ký tự"
        >

        <label for="password_confirmation">
            Xác nhận mật khẩu
        </label>

        <input
            id="password_confirmation"
            type="password"
            name="password_confirmation"
            required
            minlength="8"
            autocomplete="new-password"
            placeholder="Nhập lại mật khẩu"
        >

        <button type="submit">
            📝 Đăng ký
        </button>
    </form>

    <div class="login">
        Đã có tài khoản?
        <a href="{{ route('login') }}">Đăng nhập</a>
    </div>

    <div class="home">
        <a href="{{ route('home') }}">← Về trang chủ</a>
    </div>

</div>

</body>
</html>

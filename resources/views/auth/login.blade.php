
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LaundryBook</title>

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
            background: #071522;
            font-family: Arial, sans-serif;
            color: #ffffff;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 35px;
            background: #102638;
            border: 1px solid #244257;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .login-container h1 {
            text-align: center;
            margin-bottom: 8px;
            color: #ffffff;
        }

        .subtitle {
            text-align: center;
            color: #a9bdcc;
            margin-bottom: 28px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #dce8ef;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #35546a;
            border-radius: 7px;
            background: #071b2a;
            color: white;
            outline: none;
        }

        input:focus {
            border-color: #48a6d8;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #1976a8;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #228fc5;
        }

        .error {
            color: #ff8585;
            margin-top: -12px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .error-box {
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 7px;
            background: #4a2028;
            color: #ffc4c4;
        }

        .footer {
            text-align: center;
            color: #829baa;
            font-size: 12px;
            margin-top: 25px;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h1>LaundryBook</h1>
        <p class="subtitle">Silakan masuk ke akun Anda</p>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
                required
            >

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Masuk</button>
        </form>

        <div class="footer">
            &copy; {{ date('Y') }} LaundryBook
        </div>
    </div>
</body>
</html>

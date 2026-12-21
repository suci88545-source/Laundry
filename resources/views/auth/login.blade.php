
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LaundryBook</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="login-page">

    <div class="login-card">

        <div class="login-logo">
            Laundry<span>Book.</span>
        </div>

        <p class="login-subtitle">
            Sistem Informasi Manajemen Laundry
        </p>

        <div style="text-align:center; margin-bottom:25px;">
            <div style="
                display:inline-flex;
                align-items:center;
                justify-content:center;
                width:65px;
                height:65px;
                background:#e7f1ff;
                color:#102b4e;
                border-radius:18px;
                font-size:30px;
            ">
                🧺
            </div>
        </div>

        <h2 style="text-align:center; font-size:21px;">
            Selamat Datang!
        </h2>

        <p style="text-align:center; color:#8290a3; margin-bottom:25px;">
            Silakan masuk ke akun Anda
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <label>Email</label>
            <input
                type="email"
                name="email"
                placeholder="Masukkan email Anda"
                value="{{ old('email') }}"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit" class="btn btn-primary">
                MASUK SEKARANG →
            </button>
        </form>

        <p style="
            text-align:center;
            color:#8290a3;
            font-size:11px;
            margin-top:30px;
        ">
            © {{ date('Y') }} LaundryBook. All Rights Reserved.
        </p>

    </div>

</div>

</body>
</html>
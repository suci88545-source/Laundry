
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'LaundryBook')</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <aside class="sidebar">

        <div class="brand">
            Laundry<span>Book.</span>
        </div>

        <div class="sidebar-label">MENU UTAMA</div>

        <a href="{{ route('dashboard') }}">
            🏠 Dashboard
        </a>

        <a href="{{ route('pesanan.index') }}">
            📋 Pesanan Laundry
        </a>

        @can('create-orders')
            <a href="{{ route('pesanan.create') }}">
                ➕ Tambah Pesanan
            </a>
        @endcan

        @can('manage-orders')
            <div class="sidebar-label">MANAJEMEN OWNER</div>

            <a href="{{ route('pesanan.index') }}">
                ⚙️ Kelola Pesanan
            </a>
        @endcan

        <div class="sidebar-label">AKUN</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-danger" style="width:100%">
                ↪ Logout
            </button>
        </form>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <strong>LAUNDRYBOOK</strong>

                <div style="color:#8290a3;font-size:12px;">
                    Sistem Informasi Manajemen Laundry
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:15px;flex-wrap:wrap;">

                <div class="user-info">
                    {{ auth()->user()->name }}

                    @if(auth()->user()->role === 'owner')
                        <span class="role-badge">OWNER</span>
                    @else
                        <span class="role-badge">ADMIN</span>
                    @endif
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-danger">
                        ↪ Logout
                    </button>
                </form>

            </div>

        </header>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>

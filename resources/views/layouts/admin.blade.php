<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin Panel - Naina Camila')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <style>
        .flash-message {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 1000;
            padding: 15px 25px;
            border-radius: 8px;
            font-size: 0.9rem;
            animation: slideInRight 0.3s ease-out;
        }
        .flash-success { background: #22C55E; color: white; }
        .flash-error { background: #EF4444; color: white; }
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .admin-header-custom {
            padding: 16px 60px;
            background: var(--cream);
        }
        .admin-header-custom .logo {
            font-family: var(--font-display);
            font-size: 1.35rem;
            font-weight: 600;
            color: var(--ink);
            text-decoration: none;
            position: static;
        }
    </style>
</head>
<body>

    @if(session('success'))
        <div class="flash-message flash-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="flash-message flash-error">{{ session('error') }}</div>
    @endif

    <div class="admin-header-custom">
        <a href="{{ route('admin.dashboard') }}" class="logo">Admin Panel</a>
    </div>

    <main>
        @yield('content')
    </main>

    <script>
        setTimeout(() => {
            document.querySelectorAll('.flash-message').forEach(el => el.remove());
        }, 3000);
    </script>
</body>
</html>
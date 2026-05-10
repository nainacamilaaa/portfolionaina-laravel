<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Naina Camila — Portfolio')</title>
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
        nav ul li a.active {
            color: var(--ink);
        }
        nav ul li a.active::after {
            width: 100%;
            background: var(--accent);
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

    <header>
        <a href="{{ route('home') }}" class="logo">Naina Camila</a>
        <nav>
            <ul>
                <li><a href="{{ route('home') }}" class="@if(Route::is('home')) active @endif">Home</a></li>
                <li><a href="{{ route('about') }}" class="@if(Route::is('about')) active @endif">About</a></li>
                <li><a href="{{ route('skill') }}" class="@if(Route::is('skill')) active @endif">Skills</a></li>
                <li><a href="{{ route('project') }}" class="@if(Route::is('project')) active @endif">Project</a></li>
                <li><a href="{{ route('contact') }}" class="@if(Route::is('contact')) active @endif">Contact</a></li>
            </ul>
        </nav>
        <button class="theme-toggle light-mode" id="themeToggle" title="Toggle dark mode">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="5"></circle>
                <line x1="12" y1="1" x2="12" y2="3"></line>
                <line x1="12" y1="21" x2="12" y2="23"></line>
                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                <line x1="1" y1="12" x2="3" y2="12"></line>
                <line x1="21" y1="12" x2="23" y2="12"></line>
                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
            </svg>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
            </svg>
        </button>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; 2026 Naina Camila. All rights reserved.</p>
        <div class="footer-links">
            <a href="https://github.com/nainacamilaaa" target="_blank">GitHub</a>
            <a href="https://www.linkedin.com/in/naina-camila-934b8a161/" target="_blank">LinkedIn</a>
            <a href="https://www.youtube.com/@nainacamila2617" target="_blank">YouTube</a>
        </div>
    </footer>

    <script>
        const themeToggle = document.getElementById('themeToggle');
        const htmlElement = document.documentElement;
        const currentTheme = localStorage.getItem('theme') || 'light';

        if (currentTheme === 'dark') {
            htmlElement.setAttribute('data-theme', 'dark');
            themeToggle.classList.remove('light-mode');
            themeToggle.classList.add('dark-mode');
        } else {
            htmlElement.removeAttribute('data-theme');
            themeToggle.classList.add('light-mode');
            themeToggle.classList.remove('dark-mode');
        }

        themeToggle.addEventListener('click', () => {
            const isDark = htmlElement.getAttribute('data-theme') === 'dark';
            if (isDark) {
                htmlElement.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
                themeToggle.classList.remove('dark-mode');
                themeToggle.classList.add('light-mode');
            } else {
                htmlElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                themeToggle.classList.remove('light-mode');
                themeToggle.classList.add('dark-mode');
            }
        });

        setTimeout(() => {
            document.querySelectorAll('.flash-message').forEach(el => el.remove());
        }, 3000);
    </script>
</body>
</html>
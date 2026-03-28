<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Blog')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>

    {{-- Dark overlay (shown when sidebar is open) --}}
    <div class="overlay" id="overlay"></div>

    {{-- Sliding Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <span class="sidebar-logo">✦ Zidan's Blog ✦</span>
            <button class="close-btn" id="closeBtn" aria-label="Close menu">✕</button>
        </div>
        <nav class="sidebar-nav">
            <p class="nav-label">Articles</p>
            <ul>
                {{-- <li><a href="{{ route('home') }}">Hello World</a></li>
                <li><a href="{{ route('laravel.tips') }}">Laravel Tips</a></li>
                <li><a href="{{ route('about') }}">About</a></li> --}}
                <li><a href="{{ url('/kegiatan-ramadan') }}">Kegiatan Ramadan</a></li>
            </ul>
        </nav>
        <div class="sidebar-footer">
            <p>✦ Built with Calm ✦</p>
        </div>
    </aside>

    {{-- Header --}}
    <header class="site-header">
        <button class="menu-btn" id="menuBtn" aria-label="Open menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <a href="{{ url('/') }}" class="site-title">✦ Zidan's Blog ✦</a>
        <nav class="header-nav">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/laravel-tips') }}">Tips</a>
            {{-- <a href="{{ url('/about') }}">About</a> --}}

            <!-- Profile Picture Placeholder -->
            <a href="{{ url('/about') }}" class="profile-link">
                <img src="{{ asset('images/image.png') }}" alt="Profile" class="profile-pic">
            </a>
        </nav>
    </header>

    {{-- Main Content --}}
    <main class="main-content">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="site-footer">
        <div class="footer-inner">
            <span class="footer-logo">✦ Zidan's Blog ✦</span>
            <p>&copy; {{ date('Y') }} · Is me yall</p>
        </div>
    </footer>

    {{-- Sidebar JavaScript --}}
    <script>
        const sidebar  = document.getElementById('sidebar');
        const overlay  = document.getElementById('overlay');
        const menuBtn  = document.getElementById('menuBtn');
        const closeBtn = document.getElementById('closeBtn');

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('show');
            document.body.classList.add('sidebar-open');
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            document.body.classList.remove('sidebar-open');
        }

        menuBtn.addEventListener('click', openSidebar);
        closeBtn.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);

        // Close sidebar with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeSidebar();
        });
    </script>
</body>
</html>

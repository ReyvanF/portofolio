<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - ReyvanF Portfolio</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Vite (jika menggunakan Laravel Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <!-- Background gradient dan glowing orbs (sama seperti tema) -->
    <div class="bg-gradient"></div>
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>
    <div class="glow-orb orb-3"></div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-code"></i>
                </div>
                <span class="logo-text">ReyvanF</span>
            </div>

            <div class="nav-links">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                    <i class="fas fa-user"></i> Tentang Saya
                </a>
                <a href="{{ route('projects') }}" class="nav-link {{ request()->routeIs('projects') ? 'active' : '' }}">
                    <i class="fas fa-code-branch"></i> Projek
                </a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                    <i class="fas fa-envelope"></i> Kontak
                </a>
                <a href="{{ route('achievements') }}" class="nav-link {{ request()->routeIs('achievements') ? 'active' : '' }}">
                    <i class="fas fa-award"></i> Pencapaian
                </a>
            </div>

            <!-- Mobile menu toggle -->
            <div class="mobile-menu-toggle" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu (hidden by default) -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ route('home') }}" class="mobile-nav-link">
            <i class="fas fa-home"></i> Beranda
        </a>
        <a href="{{ route('about') }}" class="mobile-nav-link">
            <i class="fas fa-user"></i> Tentang Saya
        </a>
        <a href="{{ route('projects') }}" class="mobile-nav-link">
            <i class="fas fa-code-branch"></i> Projek
        </a>
        <a href="{{ route('contact') }}" class="mobile-nav-link">
            <i class="fas fa-envelope"></i> Kontak
        </a>
        <a href="{{ route('achievements') }}" class="mobile-nav-link">
            <i class="fas fa-award"></i> Pencapaian
        </a>
    </div>

    <!-- Main Content Slot -->
    <main class="main-content">
        @yield('content')
    </main>

    <style>
        /* ========== TEMA UNGU GELAP ========== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Space Grotesk', 'Inter', sans-serif;
            background: radial-gradient(circle at 0% 0%, #1a0b2e 0%, #0e0a1a 100%);
            color: #e4d8f5;
            line-height: 1.6;
            min-height: 100vh;
            position: relative;
        }

        /* Animated background */
        .bg-gradient {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(138, 43, 226, 0.08) 0%, transparent 30%),
                radial-gradient(circle at 80% 70%, rgba(123, 31, 162, 0.08) 0%, transparent 30%),
                radial-gradient(circle at 40% 80%, rgba(106, 13, 173, 0.08) 0%, transparent 30%),
                radial-gradient(circle at 70% 20%, rgba(186, 104, 200, 0.08) 0%, transparent 30%);
            pointer-events: none;
            z-index: 0;
            animation: gradientShift 20s ease-in-out infinite alternate;
        }

        @keyframes gradientShift {
            0% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        /* Glowing orbs */
        .glow-orb {
            position: fixed;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle at center, rgba(156, 39, 176, 0.2), transparent 70%);
            filter: blur(60px);
            pointer-events: none;
            z-index: 0;
            animation: float 20s infinite alternate;
        }

        .orb-1 {
            top: -100px;
            left: -100px;
            background: radial-gradient(circle at center, rgba(170, 0, 255, 0.2), transparent 70%);
            animation-delay: -2s;
        }

        .orb-2 {
            bottom: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle at center, rgba(106, 13, 173, 0.15), transparent 70%);
            animation-delay: -5s;
        }

        .orb-3 {
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 500px;
            height: 500px;
            background: radial-gradient(circle at center, rgba(123, 31, 162, 0.1), transparent 70%);
            animation-delay: -8s;
            filter: blur(80px);
        }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(50px, 30px) scale(1.1); }
        }

        /* Navbar Styles */
        .navbar {
            position: relative;
            z-index: 100;
            background: rgba(20, 10, 35, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(156, 39, 176, 0.3);
            padding: 1rem 0;
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #9c27b0, #6a1b9a);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: rotate(45deg);
            transition: transform 0.5s ease;
            box-shadow: 0 0 20px rgba(156, 39, 176, 0.3);
        }

        .logo-icon i {
            transform: rotate(-45deg);
            font-size: 24px;
            color: white;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #e1bee7, #ce93d8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.95rem;
            color: #e4d8f5;
            text-decoration: none;
            transition: all 0.3s ease;
            background: transparent;
            border: none;
            cursor: pointer;
        }

        .nav-link i {
            font-size: 1rem;
        }

        .nav-link:hover {
            background: rgba(156, 39, 176, 0.15);
            color: #e1bee7;
            transform: translateY(-2px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, rgba(156, 39, 176, 0.2), rgba(106, 27, 154, 0.2));
            border: 1px solid rgba(156, 39, 176, 0.5);
            color: white;
        }

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            background: rgba(156, 39, 176, 0.1);
            border: 1px solid rgba(156, 39, 176, 0.3);
        }

        .logout-btn:hover {
            background: rgba(156, 39, 176, 0.3);
            border-color: #9c27b0;
        }

        /* Mobile menu */
        .mobile-menu-toggle {
            display: none;
            font-size: 28px;
            cursor: pointer;
            color: #ce93d8;
            transition: color 0.3s;
        }

        .mobile-menu-toggle:hover {
            color: #e1bee7;
        }

        .mobile-menu {
            display: none;
            position: fixed;
            top: 70px;
            left: 0;
            width: 100%;
            background: rgba(20, 10, 35, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(156, 39, 176, 0.3);
            z-index: 99;
            flex-direction: column;
            padding: 1rem 0;
        }

        .mobile-menu.active {
            display: flex;
        }

        .mobile-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 24px;
            color: #e4d8f5;
            text-decoration: none;
            font-size: 1rem;
            transition: background 0.3s;
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        .mobile-nav-link:hover {
            background: rgba(156, 39, 176, 0.2);
        }

        /* Main Content */
        .main-content {
            position: relative;
            z-index: 10;
            max-width: 1280px;
            margin: 2rem auto;
            padding: 0 24px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            .mobile-menu-toggle {
                display: block;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #0e0a1a;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #9c27b0, #6a1b9a);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #ba68c8, #7b1fa2);
        }
    </style>

    <script>
        // Mobile menu toggle
        const toggleBtn = document.getElementById('mobileMenuToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        if (toggleBtn && mobileMenu) {
            toggleBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('active');
            });

            // Close mobile menu when clicking a link
            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.remove('active');
                });
            });
        }
    </script>
</body>
</html>
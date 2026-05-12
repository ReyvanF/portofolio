<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ReyvanF - Fullstack Programmer Portfolio">
    
    <title>ReyvanF | Fullstack Programmer</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700|inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Font Awesome 6 (for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">

</head>
<body>
    <!-- Animated Background Orbs -->
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>
    <div class="glow-orb orb-3"></div>

    <div class="container">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-code"></i>
                </div>
                <span class="logo-text">ReyvanF</span>
            </div>
            
            @if (Route::has('login'))
                <div class="nav-links">
                    @auth
                        <a href="{{ route('home') }}" class="btn-login">
                            <i class="fas fa-dashboard"></i> Home
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-login">
                            <i class="fas fa-sign-in-alt"></i> Log in
                        </a>
                        
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-register">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </nav>

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <div class="badge">
                    <i class="fas fa-crown"></i> Fullstack Developer
                </div>
                <h1 class="hero-title">
                    Coding <span>is Cool</span><br>
                </h1>
                <p class="hero-description">
                    Halo semua, saya ReyvanF, seorang programmer fullstack dengan pengalaman lebih dari 1 tahun dalam perkodingan
                </p>
                <a href="#contact" class="btn-primary">
                    Ayo mulai register! <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="hero-image">
                <div class="code-card">
                    <div class="code-line">
                        <i class="fas fa-chevron-right"></i>
                        <span>ReyvanF@portfolio:~$</span>
                        <span style="color: #ba68c8;">whoami</span>
                    </div>
                    <div class="code-line">
                        <i class="fas fa-chevron-right"></i>
                        <span>> Fullstack Programmer</span>
                    </div>
                    <div class="code-line">
                        <i class="fas fa-chevron-right"></i>
                        <span>> Laravel Artisan</span>
                    </div>
                    <div class="code-line">
                        <i class="fas fa-chevron-right"></i>
                        <span>> MySQL Specialist</span>
                    </div>
                    
                </div>
            </div>
        </section>
       

        <!-- CTA Section -->
        <section class="cta" id="contact">
            <div class="cta-content">
                <h2 class="cta-title">Siap untuk register?</h2>
                <p class="cta-text">Anda dapat melihat apa saja yang sudah saya lakukan dalam pengembangan web.</p>
                <a href="{{ route('register') }}" class="btn-primary" style="padding: 16px 50px;">
                    Register <i class="fas fa-rocket"></i>
                </a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-content">
                <div>© 2026 ReyvanF. All rights reserved.</div>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-github"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-x-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </footer>
    </div>
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                }
            });
        });
    </script>
</body>
</html>
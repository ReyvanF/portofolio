<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts: menggunakan Space Grotesk & Inter sesuai tema -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Scripts (Vite) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased" style="font-family: 'Space Grotesk', 'Inter', sans-serif;">
        <!-- Background gradient dan orbs (sama seperti tema) -->
        <div class="bg-gradient"></div>
        <div class="glow-orb orb-1"></div>
        <div class="glow-orb orb-2"></div>
        <div class="glow-orb orb-3"></div>

        <!-- Konten utama -->
        <div class="min-h-screen flex items-center justify-center p-4">
            <div class="w-full max-w-md">
                {{ $slot }}
            </div>
        </div>

        <style>
            /* ========== TEMA UNGU GELAP ========== */
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                background: radial-gradient(circle at 0% 0%, #1a0b2e 0%, #0e0a1a 100%);
                color: #e4d8f5;
                position: relative;
                min-height: 100vh;
            }

            /* Animated background gradient */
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

            /* Custom scrollbar */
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
    </body>
</html>
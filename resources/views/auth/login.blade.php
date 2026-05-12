<x-guest-layout>
    <!-- Decorative glowing orbs (from the theme) -->
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>
    <div class="glow-orb orb-3"></div>

    <!-- Login Card Container -->
    <div class="login-container">
        <div class="login-card">
            <!-- Header / Logo (optional, matches theme) -->
            <div class="login-header">
                <div class="logo-icon">
                    <i class="fas fa-code"></i>
                </div>
                <h2 class="login-title">Welcome Back</h2>
                <p class="login-subtitle">Ayo login agar tau Reyvan sudah ngapain aja</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="form-group">
                    <x-input-label for="email" :value="__('Email')" class="form-label" />
                    <x-text-input id="email" class="form-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="form-error" />
                </div>

                <!-- Password -->
                <div class="form-group mt-4">
                    <x-input-label for="password" :value="__('Password')" class="form-label" />
                    <x-text-input id="password" class="form-input" type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="form-error" />
                </div>

                <!-- Remember Me -->
                <div class="form-group remember-group">
                    <label for="remember_me" class="remember-label">
                        <input id="remember_me" type="checkbox" name="remember" class="remember-checkbox">
                        <span class="remember-text">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="submit" class="login-button">
                        {{ __('Log in') }}
                    </button>
                </div>
            </form>
            <div class="signup-link">
                Don't have an account?
                <a href="{{ route('register') }}">Sign up</a>
            </div>
        </div>
    </div>

    <style>
        /* ========== Custom Dark Purple Theme - ReyvanF Portfolio ========== */
        /* Import Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap');

        /* Base Styles */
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
            overflow-x: hidden;
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Animated background gradient */
        body::before {
            content: '';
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
            50% { opacity: 1; }
            100% { opacity: 0.5; }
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

        /* Login Container */
        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 480px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* Glassmorphism Card */
        .login-card {
            background: rgba(30, 15, 45, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(156, 39, 176, 0.3);
            border-radius: 32px;
            padding: 2rem 2rem 2.5rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #9c27b0, #6a1b9a, #4a148c, #9c27b0);
            border-radius: 32px;
            z-index: -1;
            animation: borderGlow 3s linear infinite;
            opacity: 0.5;
        }

        @keyframes borderGlow {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        /* Header */
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #9c27b0, #6a1b9a);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            transform: rotate(45deg);
            transition: transform 0.5s ease;
            box-shadow: 0 0 30px rgba(156, 39, 176, 0.3);
        }

        .logo-icon i {
            transform: rotate(-45deg);
            font-size: 28px;
            color: white;
        }

        .login-title {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #e1bee7, #ce93d8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            color: #b39ddb;
            font-size: 14px;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #ce93d8;
            font-size: 0.9rem;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(20, 10, 35, 0.7);
            border: 1px solid rgba(156, 39, 176, 0.3);
            border-radius: 12px;
            color: #e4d8f5;
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #9c27b0;
            box-shadow: 0 0 0 3px rgba(156, 39, 176, 0.2);
            background: rgba(30, 15, 45, 0.9);
        }

        .form-input::placeholder {
            color: rgba(180, 140, 200, 0.5);
        }

        .form-error {
            color: #ff6b6b;
            font-size: 0.8rem;
            margin-top: 0.25rem;
            display: block;
        }

        /* Remember Me */
        .remember-group {
            display: flex;
            align-items: center;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            cursor: pointer;
        }

        .remember-checkbox {
            width: 18px;
            height: 18px;
            background: rgba(20, 10, 35, 0.7);
            border: 1px solid rgba(156, 39, 176, 0.5);
            border-radius: 4px;
            margin-right: 8px;
            cursor: pointer;
            accent-color: #9c27b0;
        }

        .remember-text {
            color: #b39ddb;
            font-size: 0.9rem;
        }

        /* Actions */
        .form-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 1.75rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .forgot-link {
            color: #ce93d8;
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s ease;
        }

        .forgot-link:hover {
            color: #e1bee7;
            text-decoration: underline;
        }

        .login-button {
            background: linear-gradient(135deg, #9c27b0, #6a1b9a);
            border: none;
            border-radius: 50px;
            padding: 12px 28px;
            font-weight: 600;
            font-size: 0.9rem;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(106, 27, 154, 0.3);
            position: relative;
            overflow: hidden;
        }

        .login-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(156, 39, 176, 0.5);
        }

        .login-button:hover::before {
            left: 100%;
        }

        .signup-link a {
            color: #ce93d8;
            text-decoration: none;
            text-align: center;
            font-weight: 600;
            margin-top: 20px;
            margin-left: 5px;
            transition: color 0.3s;
        }
        .signup-link a:hover {
            color: #e1bee7;
            text-decoration: underline;
        }

        /* Session status styling */
        .mb-4 {
            margin-bottom: 1rem;
        }

        /* Override default Breeze component styles to blend with theme */
        .text-sm {
            font-size: 0.875rem;
        }

        .text-gray-600 {
            color: #b39ddb;
        }

        .hover\:text-gray-900:hover {
            color: #e1bee7;
        }

        .focus\:ring-indigo-500:focus {
            --tw-ring-color: #9c27b0;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-card {
                padding: 1.5rem;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .forgot-link {
                text-align: center;
            }

            .login-button {
                width: 100%;
            }
        }

        /* Custom Scrollbar (optional) */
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

    <!-- Font Awesome for icons (optional, but used in the header) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</x-guest-layout>
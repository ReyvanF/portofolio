<x-guest-layout>
    <!-- Decorative glowing orbs -->
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>
    <div class="glow-orb orb-3"></div>

    <!-- Register Card Container -->
    <div class="register-container">
        <div class="register-card">
            <!-- Header -->
            <div class="register-header">
                <div class="logo-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h2 class="register-title">Create Account</h2>
                <p class="register-subtitle">Ayo buat akun anda dan lihat Reyvan lagi ngapain</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="form-group">
                    <x-input-label for="name" :value="__('Full Name')" class="form-label" />
                    <x-text-input id="name" class="form-input" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" />
                    <x-input-error :messages="$errors->get('name')" class="form-error" />
                </div>

                <!-- Email Address -->
                <div class="form-group mt-4">
                    <x-input-label for="email" :value="__('Email')" class="form-label" />
                    <x-text-input id="email" class="form-input" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
                    <x-input-error :messages="$errors->get('email')" class="form-error" />
                </div>

                <!-- Password -->
                <div class="form-group mt-4">
                    <x-input-label for="password" :value="__('Password')" class="form-label" />
                    <x-text-input id="password" class="form-input" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="form-error" />
                    <!-- Optional: password strength indicator -->
                    <div class="password-strength">
                        <span class="strength-text">Use 8+ characters with letters & numbers</span>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="form-group mt-4">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="form-label" />
                    <x-text-input id="password_confirmation" class="form-input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="form-error" />
                </div>

                <!-- Register Button -->
                <div class="form-actions">
                    <button type="submit" class="register-button">
                        {{ __('Create Account') }}
                    </button>
                </div>
            </form>
            <!-- Sign In Link -->
            <div class="signin-link">
                Already have an account?
                <a href="{{ route('login') }}">Sign in</a>
            </div>
        </div>
    </div>

    <style>
        /* ========== Same Base Styles as Login ========== */
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap');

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

        /* Register Container */
        .register-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 540px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* Glassmorphism Card */
        .register-card {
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

        .register-card::before {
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
        .register-header {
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

        .register-title {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #e1bee7, #ce93d8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .register-subtitle {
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

        /* Password strength hint */
        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.7rem;
            color: #b39ddb;
        }

        /* Terms & Conditions */
        .terms-group {
            display: flex;
            align-items: center;
            margin: 1rem 0;
        }

        .terms-label {
            display: inline-flex;
            align-items: center;
            cursor: pointer;
        }

        .terms-checkbox {
            width: 18px;
            height: 18px;
            background: rgba(20, 10, 35, 0.7);
            border: 1px solid rgba(156, 39, 176, 0.5);
            border-radius: 4px;
            margin-right: 10px;
            cursor: pointer;
            accent-color: #9c27b0;
        }

        .terms-text {
            color: #b39ddb;
            font-size: 0.85rem;
        }

        .terms-text a {
            color: #ce93d8;
            text-decoration: none;
            transition: color 0.3s;
        }

        .terms-text a:hover {
            color: #e1bee7;
            text-decoration: underline;
        }

        /* Register Button */
        .register-button {
            width: 100%;
            background: linear-gradient(135deg, #9c27b0, #6a1b9a);
            border: none;
            border-radius: 50px;
            padding: 12px 28px;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(106, 27, 154, 0.3);
            position: relative;
            overflow: hidden;
        }

        .register-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s ease;
        }

        .register-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(156, 39, 176, 0.5);
        }

        .register-button:hover::before {
            left: 100%;
        }

        /* Separator */
        .separator {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0 1rem;
            color: #b39ddb;
            font-size: 0.8rem;
        }
        .separator::before,
        .separator::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(156, 39, 176, 0.3);
        }
        .separator-text {
            margin: 0 10px;
        }

        /* Social Login Buttons */
        .social-login {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .social-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: rgba(20, 10, 35, 0.6);
            border: 1px solid rgba(156, 39, 176, 0.3);
            border-radius: 50px;
            padding: 10px 0;
            font-size: 0.9rem;
            font-weight: 500;
            color: #e4d8f5;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .social-btn i {
            font-size: 1.1rem;
        }
        .social-btn:hover {
            background: rgba(156, 39, 176, 0.2);
            border-color: #9c27b0;
            transform: translateY(-2px);
        }
        .google-btn:hover i { color: #ea4335; }
        .github-btn:hover i { color: #f5f5f5; }

        /* Sign In Link */
        .signin-link {
            text-align: center;
            margin: 1rem 0;
            color: #b39ddb;
            font-size: 0.9rem;
        }
        .signin-link a {
            color: #ce93d8;
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
            transition: color 0.3s;
        }
        .signin-link a:hover {
            color: #e1bee7;
            text-decoration: underline;
        }

        /* Secure Badge */
        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 1rem;
            font-size: 0.7rem;
            color: #b39ddb;
            border-top: 1px solid rgba(156, 39, 176, 0.2);
            padding-top: 1rem;
        }
        .secure-badge i {
            font-size: 0.8rem;
            color: #9c27b0;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .register-card {
                padding: 1.5rem;
            }
            .social-login {
                flex-direction: column;
            }
            .social-btn {
                width: 100%;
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

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</x-guest-layout>
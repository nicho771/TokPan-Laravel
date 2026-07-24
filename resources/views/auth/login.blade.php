<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Masuk - Toko Pancing Pak Haji</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background-color: #111827;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .bg-pattern {
            position: fixed;
            inset: 0;
            opacity: 0.04;
            background-image: radial-gradient(circle, #f59e0b 1px, transparent 1px);
            background-size: 24px 24px;
            pointer-events: none;
        }

        .login-card {
            background: #1f2937;
            border-radius: 0.75rem;
            padding: 2.5rem 2rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            border: 1px solid #374151;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: #111827;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            color: #f3f4f6;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }

        .form-input::placeholder {
            color: #6b7280;
        }

        .form-label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #d1d5db;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .submit-btn {
            width: 100%;
            padding: 0.875rem 1.5rem;
            background: #f59e0b;
            color: #111827;
            font-weight: 700;
            font-size: 0.9375rem;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .submit-btn:hover {
            background: #fbbf24;
        }

        .submit-btn:active {
            transform: scale(0.98);
        }

        /* Google Button */
        .google-btn {
            width: 100%;
            padding: 0.75rem 1.5rem;
            background: #ffffff;
            color: #374151;
            font-weight: 600;
            font-size: 0.9375rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .google-btn:hover {
            background: #f9fafb;
            border-color: #9ca3af;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .google-btn:active {
            transform: scale(0.98);
        }

        .google-btn svg {
            width: 1.25rem;
            height: 1.25rem;
            flex-shrink: 0;
        }

        .checkbox-input {
            width: 1.1rem;
            height: 1.1rem;
            border: 1px solid #4b5563;
            border-radius: 0.25rem;
            accent-color: #f59e0b;
            cursor: pointer;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .session-status {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #6ee7b7;
            padding: 0.875rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
            color: #6b7280;
            font-size: 0.8125rem;
            text-transform: uppercase;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #374151;
        }

        /* Error alert */
        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            padding: 0.875rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="bg-pattern"></div>

    <div style="position: relative; z-index: 10; width: 100%; max-width: 440px; padding: 1.5rem;">
        {{-- Logo --}}
        <div style="text-align: center; margin-bottom: 2rem;">
            <div style="display: inline-flex; align-items: center; gap: 0.75rem;">
                <div style="width: 3rem; height: 3rem; background: #f59e0b; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;">
                    <svg style="width: 1.5rem; height: 1.5rem; color: #111827;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <span style="font-size: 1.5rem; font-weight: 800; color: #f3f4f6; letter-spacing: -0.02em;">
                    PAK HAJI <span style="color: #f59e0b; font-size: 0.875rem; font-weight: 500;">PANCING</span>
                </span>
            </div>
        </div>

        {{-- Card --}}
        <div class="login-card">
            <h1 style="font-size: 1.5rem; font-weight: 700; color: #f3f4f6; text-align: center; margin-bottom: 0.5rem;">
                Selamat Datang
            </h1>
            <p style="font-size: 0.875rem; color: #9ca3af; text-align: center; margin-bottom: 2rem;">
                Silakan masuk ke akun Anda
            </p>

            {{-- Session Status --}}
            @if (session('status'))
            <div class="session-status">
                {{ session('status') }}
            </div>
            @endif

            {{-- Error Alert (untuk error dari Google callback) --}}
            @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
            @endif

            {{-- Google Login Button --}}
            <a href="{{ route('google.login') }}" class="google-btn">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
                </svg>
                Masuk dengan Google
            </a>

            {{-- Divider --}}
            <div class="divider">atau</div>

            {{-- Login Form --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div style="margin-bottom: 1.5rem;">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="contoh@email.com"
                        class="form-input">
                    @error('email')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="form-input">
                    @error('password')
                    <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            class="checkbox-input">
                        <span style="margin-left: 0.5rem; font-size: 0.875rem; color: #9ca3af;">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size: 0.875rem; color: #6b7280; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#f59e0b'" onmouseout="this.style.color='#6b7280'">
                        Lupa kata sandi?
                    </a>
                    @endif
                </div>

                <button type="submit" class="submit-btn">
                    Masuk
                </button>
            </form>

            @if (Route::has('register'))
            <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #374151; font-size: 0.875rem; color: #9ca3af;">
                Belum punya akun?
                <a href="{{ route('register') }}" style="color: #f59e0b; font-weight: 600; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#fbbf24'" onmouseout="this.style.color='#f59e0b'">
                    Daftar sekarang
                </a>
            </div>
            @endif
        </div>

        <div style="text-align: center; margin-top: 1.25rem;">
            <a href="{{ url('/') }}" style="font-size: 0.875rem; color: #6b7280; text-decoration: none; display: inline-flex; align-items: center; gap: 0.375rem; transition: color 0.2s;" onmouseover="this.style.color='#f59e0b'" onmouseout="this.style.color='#6b7280'">
                <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>

</html>
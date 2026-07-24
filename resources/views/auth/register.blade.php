<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Daftar - Toko Pancing Pak Haji</title>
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

        .register-card {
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

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>

    <div style="position: relative; z-index: 10; width: 100%; max-width: 460px; padding: 1.5rem;">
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
        <div class="register-card">
            <h1 style="font-size: 1.5rem; font-weight: 700; color: #f3f4f6; text-align: center; margin-bottom: 0.5rem;">
                Buat Akun Baru
            </h1>
            <p style="font-size: 0.875rem; color: #9ca3af; text-align: center; margin-bottom: 2rem;">
                Daftar untuk mulai berbelanja
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Nama -->
                <div style="margin-bottom: 1.25rem;">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input 
                        id="name" 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        autofocus 
                        autocomplete="name"
                        placeholder="Masukkan nama lengkap"
                        class="form-input"
                    >
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div style="margin-bottom: 1.25rem;">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autocomplete="username"
                        placeholder="contoh@email.com"
                        class="form-input"
                    >
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div style="margin-bottom: 1.25rem;">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="form-input"
                    >
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div style="margin-bottom: 1.5rem;">
                    <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        placeholder="Ulangi kata sandi"
                        class="form-input"
                    >
                    @error('password_confirmation')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="submit-btn">
                    Daftar
                </button>
            </form>

            {{-- Link ke Login --}}
            <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #374151; font-size: 0.875rem; color: #9ca3af;">
                Sudah punya akun?
                <a href="{{ route('login') }}" style="color: #f59e0b; font-weight: 600; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#fbbf24'" onmouseout="this.style.color='#f59e0b'">
                    Masuk sekarang
                </a>
            </div>
        </div>

        {{-- Kembali ke Beranda --}}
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
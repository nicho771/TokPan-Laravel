<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Verifikasi Email - Toko Pancing Pak Haji</title>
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

        .auth-card {
            background: #1f2937;
            border-radius: 0.75rem;
            padding: 2.5rem 2rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            border: 1px solid #374151;
        }

        .btn-primary {
            padding: 0.75rem 1.5rem;
            background: #f59e0b;
            color: #111827;
            font-weight: 700;
            font-size: 0.875rem;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            background: #fbbf24;
        }

        .btn-secondary {
            padding: 0.75rem 1.5rem;
            background: transparent;
            color: #9ca3af;
            font-size: 0.875rem;
            border: none;
            cursor: pointer;
            transition: color 0.2s ease;
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .btn-secondary:hover {
            color: #f59e0b;
        }

        .status-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #6ee7b7;
            padding: 0.875rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>

    <div style="position: relative; z-index: 10; width: 100%; max-width: 480px; padding: 1.5rem;">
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
        <div class="auth-card">
            <h1 style="font-size: 1.5rem; font-weight: 700; color: #f3f4f6; text-align: center; margin-bottom: 0.5rem;">
                Verifikasi Email
            </h1>
            <p style="font-size: 0.875rem; color: #9ca3af; text-align: center; margin-bottom: 2rem; line-height: 1.6;">
                Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi alamat email Anda dengan mengeklik tautan yang baru saja kami kirimkan. Jika Anda tidak menerima email, kami akan mengirimkan lagi.
            </p>

            @if (session('status') == 'verification-link-sent')
                <div class="status-success">
                    Tautan verifikasi baru telah dikirim ke alamat email yang Anda gunakan saat mendaftar.
                </div>
            @endif

            <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn-primary">
                        Kirim Ulang Verifikasi
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-secondary">
                        Keluar
                    </button>
                </form>
            </div>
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
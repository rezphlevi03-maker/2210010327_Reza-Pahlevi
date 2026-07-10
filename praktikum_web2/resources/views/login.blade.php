@extends('layouts.main')

@section('title', 'Login - Portal Praktikum')

@section('content')
<style>
    /* Styling khusus halaman Login Futuristik */
    .login-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.08), transparent 35%),
                    radial-gradient(circle at bottom left, rgba(236, 72, 153, 0.08), transparent 35%);
    }

    .login-container {
        width: 100%;
        max-width: 480px;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* Glassmorphism Card Premium */
    .login-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        border-radius: 24px;
        box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.05);
        padding: 40px;
    }

    /* Glow Input Field */
    .form-control-modern {
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        color: #334155;
    }

    .form-control-modern:focus {
        background: #ffffff;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        outline: none;
    }

    .input-label-modern {
        font-weight: 500;
        color: #64748b;
        font-size: 0.85rem;
        margin-bottom: 6px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Animasi fade in */
    .animate-login {
        animation: fadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="login-wrapper">
    <div class="login-container animate-login">
        <div class="login-card">
            
            <!-- Header Brand & Title -->
            <div class="text-center mb-4">
                <span class="badge bg-indigo-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-semibold mb-2" style="font-size: 0.75rem; background-color: rgba(99, 102, 241, 0.1); color: #4f46e5;">
                    PRAKTIKUM WEB 2
                </span>
                <h3 class="fw-bold text-dark mt-2" style="letter-spacing: -0.5px;">Selamat Datang</h3>
                <p class="text-secondary small">Gunakan akun Anda untuk masuk ke sistem portal</p>
            </div>

            <!-- Form login -->
            <form action="{{ route('feed') }}" method="GET">
                <!-- Username Input -->
                <div class="mb-3">
                    <label for="username" class="input-label-modern">Username / NIM</label>
                    <input type="text" id="username" class="form-control form-control-modern w-100" placeholder="Contoh: 2110010052" required autocomplete="off">
                </div>

                <!-- Password Input -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="password" class="input-label-modern">Kata Sandi</label>
                        <a href="#" class="text-decoration-none small text-indigo" style="color: #6366f1; font-weight: 500; font-size: 0.8rem; margin-bottom: 6px;">Lupa Sandi?</a>
                    </div>
                    <input type="password" id="password" class="form-control form-control-modern w-100" placeholder="••••••••" required>
                </div>

                <!-- Remember Me Checkbox -->
                <div class="form-check mb-4 d-flex align-items-center">
                    <input class="form-check-input" type="checkbox" id="rememberMe" style="border-radius: 4px; border-color: #cbd5e1; cursor: pointer;">
                    <label class="form-check-label small text-secondary ms-2" for="rememberMe" style="cursor: pointer; user-select: none;">
                        Ingat saya di perangkat ini
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-modern w-100 py-3 d-flex align-items-center justify-content-center">
                    Masuk Sekarang 
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ms-2"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </button>
            </form>

            <!-- Footer Section -->
            <div class="text-center mt-4">
                <p class="text-secondary small mb-0">Belum memiliki akun? <a href="#" class="text-indigo fw-semibold text-decoration-none" style="color: #6366f1;">Hubungi Admin Lab</a></p>
            </div>

        </div>
    </div>
</div>
@endsection
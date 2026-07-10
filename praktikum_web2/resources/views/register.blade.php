@extends('layouts.app')

@section('title', 'Daftar Akun Baru')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 65vh;">
    <div class="col-lg-5 col-md-8 col-sm-10 animate-fade-in">

        <!-- Card Auth Register -->
        <div class="card card-glass p-4">
            <div class="card-body p-sm-4">

                <!-- Title Header -->
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-dark mb-2" style="letter-spacing: -0.5px;">Halaman Register</h2>
                    <p class="text-muted small mb-0">Lengkapi formulir pendaftaran akun praktikum Anda</p>
                </div>

                <!-- Form Register -->
                <form action="{{ route('auth.registerStore') }}" method="POST">
                    @csrf

                    <!-- Nama Lengkap Input -->
                    <div class="mb-4">
                        <label for="nama" class="input-label-modern">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" 
                               class="form-control form-control-modern @error('nama') is-invalid @enderror" 
                               placeholder="silahkan masukkan nama anda" 
                               value="{{ old('nama') }}" required autocomplete="off">
                        @error('nama')
                            <div class="invalid-feedback mt-2" style="font-weight: 500;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Username Input -->
                    <div class="mb-4">
                        <label for="username" class="input-label-modern">Username</label>
                        <input type="text" name="username" id="username" 
                               class="form-control form-control-modern @error('username') is-invalid @enderror" 
                               placeholder="silahkan masukkan username anda" 
                               value="{{ old('username') }}" required autocomplete="off">
                        @error('username')
                            <div class="invalid-feedback mt-2" style="font-weight: 500;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div class="mb-5">
                        <label for="password" class="input-label-modern">Password</label>
                        <input type="password" name="password" id="password" 
                               class="form-control form-control-modern @error('password') is-invalid @enderror" 
                               placeholder="silahkan masukkan password anda, minimal 6 karakter" required>
                        @error('password')
                            <div class="invalid-feedback mt-2" style="font-weight: 500;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit Buttons Group -->
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('auth.loginView') }}" class="btn btn-modern-secondary px-4">
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-modern-indigo px-4">
                            Register
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
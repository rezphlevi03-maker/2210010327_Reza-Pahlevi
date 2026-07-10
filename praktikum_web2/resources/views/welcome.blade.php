@extends('layouts.app')

@section('title', 'Selamat Datang')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 65vh;">
    <div class="col-lg-5 col-md-8 col-sm-10 animate-fade-in">
        
        <!-- Modernized Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-modern shadow-sm border-start border-success border-4 mb-4" role="alert">
                <span>✨ {{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-modern shadow-sm border-start border-danger border-4 mb-4" role="alert">
                <span>⚠️ {{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-modern shadow-sm border-start border-danger border-4 mb-4">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card Auth Login -->
        <div class="card card-glass p-4">
            <div class="card-body p-sm-4">
                
                <!-- Welcome Header -->
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-dark mb-2" style="letter-spacing: -0.5px;">Selamat Datang</h2>
                    <p class="text-muted small mb-0">Silakan Login dengan username dan password Anda</p>
                </div>

                <!-- Form Login -->
                <form action="{{ route('auth.loginStore') }}" method="POST">
                    @csrf
                    
                    <!-- Username Input -->
                    <div class="mb-4">
                        <label for="username" class="input-label-modern">Username</label>
                        <input type="text" name="username" id="username" 
                               class="form-control form-control-modern @error('username') is-invalid @enderror" 
                               placeholder="silahkan masukan username anda" 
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
                               placeholder="silahkan masukan password anda" required>
                        @error('password')
                            <div class="invalid-feedback mt-2" style="font-weight: 500;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action Buttons Group -->
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('auth.registerView') }}" class="btn btn-modern-secondary px-4">
                            Daftar
                        </a>
                        <button type="submit" class="btn btn-modern-indigo px-4">
                            Masuk
                        </button>
                    </div>

                </form>

            </div>
        </div>
        
    </div>
</div>
@endsection
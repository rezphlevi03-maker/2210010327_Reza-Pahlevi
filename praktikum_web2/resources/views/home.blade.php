@extends('layouts.app')

@section('title', 'Beranda Utama')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 animate-fade-in">
        
        <!-- Welcome Hero Banner -->
        <div class="card card-glass p-4 mb-4 border-0" style="background: linear-gradient(135deg, #ffffff, #f8fafc);">
            <div class="card-body">
                <span class="badge bg-primary-subtle text-primary mb-3 px-3 py-1 rounded-pill">Portal Dashboard</span>
                <h2 class="fw-bold text-dark mb-2">Halo, Selamat Datang {{ Auth::user()->nama }}!</h2>
                <p class="text-muted w-75">Ini adalah halaman utama portal praktikum Web Anda. Seluruh modul data, materi, dan relasi antar tabel telah terintegrasi dengan database.</p>
            </div>
        </div>

        <!-- Section Materi (5 Poin Utama) -->
        <div class="card card-glass p-4 mb-4 border-0">
            <h5 class="fw-bold mb-4 text-primary">📖 Modul Pembelajaran Praktikum Web 2</h5>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <h6 class="fw-bold text-dark">1. Pengenalan MVC</h6>
                    <p class="text-muted small">Arsitektur yang memisahkan aplikasi menjadi Model (data), View (tampilan), dan Controller (logika).</p>
                </div>
                <div class="col-md-6 mb-3">
                    <h6 class="fw-bold text-dark">2. Routing & Controller</h6>
                    <p class="text-muted small">Mengatur alur permintaan URL dan menghubungkan request user ke fungsi yang tepat di Controller.</p>
                </div>
                <div class="col-md-6 mb-3">
                    <h6 class="fw-bold text-dark">3. Blade Templating</h6>
                    <p class="text-muted small">Mesin template Laravel yang memungkinkan penulisan logika PHP di dalam HTML dengan sintaks yang elegan.</p>
                </div>
                <div class="col-md-6 mb-3">
                    <h6 class="fw-bold text-dark">4. Eloquent ORM</h6>
                    <p class="text-muted small">Abstraksi database yang memudahkan kita berinteraksi dengan tabel database menggunakan model PHP.</p>
                </div>
                <div class="col-md-6 mb-3">
                    <h6 class="fw-bold text-dark">5. Autentikasi & Sesi</h6>
                    <p class="text-muted small">Mengelola keamanan akses aplikasi menggunakan middleware `auth` dan manajemen sesi pengguna.</p>
                </div>
            </div>
        </div>

        <!-- Section Relasi Data -->
        <div class="card card-glass p-4 mb-4 border-0">
            <h5 class="fw-bold mb-3 text-dark">🔗 Relasi Database di Feed System</h5>
            <p class="text-muted small">Implementasi relasi Eloquent dalam project ini:</p>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Relasi</th>
                            <th>Tipe</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>User ke Post</td>
                            <td>One to Many</td>
                            <td>Satu user dapat memiliki banyak postingan.</td>
                        </tr>
                        <tr>
                            <td>Post ke Comment</td>
                            <td>One to Many</td>
                            <td>Satu postingan dapat memiliki banyak komentar.</td>
                        </tr>
                        <tr>
                            <td>Post ke Like</td>
                            <td>One to Many</td>
                            <td>Satu postingan dapat disukai oleh banyak user.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Access Widgets -->
        <div class="row">
            <!-- Feed Aktivitas -->
            <div class="col-md-6 mb-4">
                <div class="card card-glass h-100 p-3">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3 d-flex align-items-center text-dark">
                            <span class="me-2">📢</span> Aktivitas Feed
                        </h5>
                        <p class="text-muted small">Cek update terbaru dan diskusi dari lab praktikum Anda langsung di sini.</p>
                        <a href="{{ route('feed.index') }}" class="btn btn-sm btn-modern-indigo mt-3">Buka Feed</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .card-glass {
        background: #ffffff;
        border: 1px solid rgba(241, 245, 249, 0.9);
        border-radius: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .btn-modern-indigo {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        border-radius: 8px;
    }
</style>
@endsection
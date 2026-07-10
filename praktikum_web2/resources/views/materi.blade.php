@extends('layouts.app')

@section('title', 'Materi & Relasi Data')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 animate-fade-in">
        
        <!-- Header & Navigasi -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark">Materi & Relasi Data</h3>
            <a href="{{ route('home') }}" class="btn btn-modern-secondary">Kembali ke Beranda</a>
        </div>

        <!-- Section Materi (5 Poin Utama) -->
        <div class="card card-glass p-4 mb-4">
            <h5 class="fw-bold mb-4 text-primary">Modul Pembelajaran Praktikum Web 2</h5>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <h6 class="fw-bold">1. Pengenalan MVC</h6>
                    <p class="text-muted small">Arsitektur yang memisahkan aplikasi menjadi Model (data), View (tampilan), dan Controller (logika).</p>
                </div>
                <div class="col-md-6 mb-3">
                    <h6 class="fw-bold">2. Routing & Controller</h6>
                    <p class="text-muted small">Mengatur alur permintaan URL dan menghubungkan request user ke fungsi yang tepat di Controller.</p>
                </div>
                <div class="col-md-6 mb-3">
                    <h6 class="fw-bold">3. Blade Templating</h6>
                    <p class="text-muted small">Mesin template Laravel yang memungkinkan penulisan logika PHP di dalam HTML dengan sintaks yang elegan.</p>
                </div>
                <div class="col-md-6 mb-3">
                    <h6 class="fw-bold">4. Eloquent ORM</h6>
                    <p class="text-muted small">Abstraksi database yang memudahkan kita berinteraksi dengan tabel database menggunakan model PHP.</p>
                </div>
                <div class="col-md-6 mb-3">
                    <h6 class="fw-bold">5. Autentikasi & Sesi</h6>
                    <p class="text-muted small">Mengelola keamanan akses aplikasi menggunakan middleware `auth` dan manajemen sesi pengguna.</p>
                </div>
            </div>
        </div>

        <!-- Section Relasi Data -->
        <div class="card card-glass p-4">
            <h5 class="fw-bold mb-3">Relasi Database di Feed System</h5>
            <p class="text-muted">Implementasi relasi Eloquent dalam project ini:</p>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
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

    </div>
</div>
@endsection
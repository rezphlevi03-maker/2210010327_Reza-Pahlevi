@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 animate-fade-in">
        
        <!-- Header Profil -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <p class="text-uppercase text-primary small fw-bold tracking-wider mb-1">Akun Sesi Aktif</p>
                <h3 class="fw-bold text-dark mb-0">Informasi Profil</h3>
            </div>
            
        </div>

        <!-- Detail Profile Card (Table Layout) -->
        <div class="card card-glass p-4">
            <div class="card-body">
                
                <div class="d-flex align-items-center pb-4 mb-4 border-bottom">
                    <!-- Dynamic avatar based on username -->
                    <img src="https://api.dicebear.com/7.x/bottts/svg?seed={{ urlencode($profile->username) }}&backgroundColor=c7d2fe" alt="Profile" class="rounded-circle bg-light border p-1" style="width: 80px; height: 80px;">
                    <div class="ms-4">
                        <h4 class="fw-bold text-dark mb-1">{{ $profile->nama }}</h4>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill" style="font-size: 0.8rem; background-color: rgba(34, 197, 94, 0.08);">Verified Student</span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0" style="font-size: 0.95rem;">
                        <tbody>
                            <tr class="border-bottom" style="border-color: #f1f5f9 !important;">
                                <td class="fw-semibold text-secondary py-3" style="width: 30%;">Nama Lengkap</td>
                                <td class="text-dark py-3 fw-medium">{{ $profile->nama }}</td>
                            </tr>
                            <tr class="border-bottom" style="border-color: #f1f5f9 !important;">
                                <td class="fw-semibold text-secondary py-3">Username</td>
                                <td class="text-dark py-3 fw-medium">
                                    <code class="px-2 py-1 bg-light text-primary rounded" style="font-size: 0.9rem;">{{ $profile->username }}</code>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-secondary py-3">Tanggal Register</td>
                                <td class="text-dark py-3 fw-medium">
                                    {{ $profile->created_at ? $profile->created_at->format('d F Y (H:i:s)') : 'Data Tidak Tersedia' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
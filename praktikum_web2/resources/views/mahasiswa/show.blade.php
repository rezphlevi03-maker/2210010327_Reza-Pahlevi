@extends('layouts.app')

@section('title', 'Detail Data Mahasiswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 animate-fade-in">
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <p class="text-uppercase text-primary small fw-bold tracking-wider mb-1">Informasi Akademik</p>
                <h3 class="fw-bold text-dark mb-0">Detail Data Mahasiswa</h3>
            </div>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-modern-secondary d-flex align-items-center py-2 px-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="me-2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali
            </a>
        </div>

        <!-- Detail Card -->
        <div class="card card-glass p-4 border-0">
            <div class="card-body">
                
                <div class="d-flex align-items-center pb-4 mb-4 border-bottom">
                    <!-- Foto / Avatar Dinamis -->
                    @if($mahasiswa->foto)
                        <img src="{{ asset($mahasiswa->foto) }}" alt="Profile" class="rounded-circle border p-1 shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                    @else
                        <!-- Jika tidak ada foto, tampilkan avatar inisial nama secara otomatis -->
                        <img src="https://api.dicebear.com/7.x/initials/svg?seed={{ urlencode($mahasiswa->nama) }}&backgroundColor=6366f1&textColor=ffffff" alt="Avatar" class="rounded-circle border p-1 shadow-sm" style="width: 80px; height: 80px;">
                    @endif
                    
                    <div class="ms-4">
                        <h4 class="fw-bold text-dark mb-1">{{ $mahasiswa->nama }}</h4>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill" style="font-size: 0.8rem; background-color: rgba(99, 102, 241, 0.08);">
                            {{ $mahasiswa->jurusan }}
                        </span>
                    </div>
                </div>

                <!-- Info Table -->
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0" style="font-size: 0.95rem;">
                        <tbody>
                            <tr class="border-bottom" style="border-color: #f1f5f9 !important;">
                                <td class="fw-semibold text-secondary py-3" style="width: 35%;">NIM (Nomor Induk)</td>
                                <td class="text-dark py-3 fw-medium">
                                    <code class="px-3 py-1 bg-light text-primary rounded font-monospace" style="font-size: 0.9rem; border: 1px solid #e2e8f0;">{{ $mahasiswa->nim }}</code>
                                </td>
                            </tr>
                            <tr class="border-bottom" style="border-color: #f1f5f9 !important;">
                                <td class="fw-semibold text-secondary py-3">Nama Lengkap</td>
                                <td class="text-dark py-3 fw-medium">{{ $mahasiswa->nama }}</td>
                            </tr>
                            <tr class="border-bottom" style="border-color: #f1f5f9 !important;">
                                <td class="fw-semibold text-secondary py-3">Jenis Kelamin</td>
                                <td class="text-dark py-3 fw-medium">{{ $mahasiswa->jenis_kelamin }}</td>
                            </tr>
                            <tr class="border-bottom" style="border-color: #f1f5f9 !important;">
                                <td class="fw-semibold text-secondary py-3">Tempat, Tanggal Lahir</td>
                                <td class="text-dark py-3 fw-medium">
                                    <!-- Menggunakan Carbon untuk format tanggal yang lebih cantik (Contoh: 01 Januari 2000) -->
                                    {{ $mahasiswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($mahasiswa->tanggal_lahir)->translatedFormat('d F Y') }}
                                </td>
                            </tr>
                            <tr class="border-bottom" style="border-color: #f1f5f9 !important;">
                                <td class="fw-semibold text-secondary py-3">Jurusan</td>
                                <td class="text-dark py-3 fw-medium">{{ $mahasiswa->jurusan }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-secondary py-3 align-top">Alamat Lengkap</td>
                                <td class="text-dark py-3 fw-medium" style="line-height: 1.6;">{{ $mahasiswa->alamat }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Tombol Aksi Bawah -->
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-modern-indigo px-4 d-flex align-items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                        Ubah Data
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
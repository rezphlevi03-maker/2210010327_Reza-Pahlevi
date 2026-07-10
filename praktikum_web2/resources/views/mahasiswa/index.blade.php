@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
<div class="container mt-4 mb-5 animate-fade-in">
    
    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Card Utama -->
    <div class="card card-modern border-0">
        <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">Daftar Data Mahasiswa</h5>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-modern">Tambah Data</a>
        </div>
        
        <div class="card-body p-4">
            
            <!-- Form Pencarian -->
            <form action="{{ route('mahasiswa.index') }}" method="GET" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-10 col-sm-9">
                        <!-- Menggunakan value dari request('search') agar teks pencarian tidak hilang -->
                        <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan NIM atau Nama..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 col-sm-3">
                        <button type="submit" class="btn btn-primary w-100 h-100 fw-medium">Cari</button>
                    </div>
                </div>
            </form>

            <!-- Tabel Data Mahasiswa -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th class="ps-3" style="width: 5%;">No.</th>
                            <th style="width: 15%;">NIM</th>
                            <th style="width: 25%;">Nama Lengkap</th>
                            <th style="width: 15%;">Jenis Kelamin</th>
                            <th style="width: 20%;">Jurusan</th>
                            <th class="text-center" style="width: 20%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($datas as $index => $item)
                            <tr>
                                <td class="ps-3 fw-medium text-secondary">
                                    {{ ($datas->currentPage() - 1) * $datas->perPage() + $index + 1 }}
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $item->nim }}</span></td>
                                <td class="fw-semibold text-dark">{{ $item->nama }}</td>
                                <td>{{ $item->jenis_kelamin }}</td>
                                <td>{{ $item->jurusan }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <!-- Tombol Lihat -->
                                        <a href="{{ route('mahasiswa.show', $item->id) }}" class="btn btn-info btn-sm text-white px-3" title="Lihat Detail">
                                            Lihat
                                        </a>
                                        <!-- Tombol Edit -->
                                        <a href="{{ route('mahasiswa.edit', $item->id) }}" class="btn btn-warning btn-sm text-white px-3" title="Edit Data">
                                            Edit
                                        </a>
                                        <!-- Tombol Hapus dengan Form -->
                                        <form action="{{ route('mahasiswa.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm px-3" title="Hapus Data">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Data mahasiswa tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Navigasi Pagination -->
            <div class="d-flex justify-content-end mt-4">
                <!-- appends(['search' => request('search')]) digunakan agar saat pindah halaman, parameter pencarian tidak hilang -->
                {{ $datas->appends(['search' => request('search')])->links() }}
            </div>
            
        </div>
    </div>
</div>
@endsection
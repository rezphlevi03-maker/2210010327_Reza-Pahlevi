@extends('layouts.app')

@section('title', 'Data Nilai')

@section('content')
<div class="container mt-4 mb-5 animate-fade-in">
    
    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Card Utama -->
    <div class="card card-glass border-0">
        <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">Daftar Data Nilai</h5>
            <a href="{{ route('nilai.create') }}" class="btn btn-modern-indigo">Tambah Nilai</a>
        </div>
        
        <div class="card-body p-4">
            
            <!-- Form Pencarian -->
            <form action="{{ route('nilai.index') }}" method="GET" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-10 col-sm-9">
                        <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama mahasiswa, NIM, atau mata kuliah..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 col-sm-3">
                        <button type="submit" class="btn btn-primary w-100 h-100 fw-medium">Cari</button>
                    </div>
                </div>
            </form>

            <!-- Tabel Data Nilai -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th class="ps-3" style="width: 5%;">No.</th>
                            <th style="width: 25%;">Mahasiswa</th>
                            <th style="width: 20%;">Mata Kuliah</th>
                            <th style="width: 10%;">Nilai</th>
                            <th style="width: 10%;">Grade</th>
                            <th class="text-center" style="width: 20%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($datas as $index => $item)
                            <tr>
                                <td class="ps-3 fw-medium text-secondary">
                                    {{ ($datas->currentPage() - 1) * $datas->perPage() + $index + 1 }}
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->mahasiswa->nama }}</div>
                                    <small class="text-muted">{{ $item->mahasiswa->nim }}</small>
                                </td>
                                <td class="text-secondary">{{ $item->mata_kuliah }}</td>
                                <td class="fw-bold text-primary">{{ $item->nilai }}</td>
                                <td>
                                    <span class="badge 
                                        @if($item->klasifikasi == 'A') bg-success 
                                        @elseif($item->klasifikasi == 'B') bg-info 
                                        @elseif($item->klasifikasi == 'C') bg-warning text-dark 
                                        @else bg-danger @endif">
                                        {{ $item->klasifikasi }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <!-- Aksi -->
                                        <a href="{{ route('nilai.show', $item->id) }}" class="btn btn-sm btn-outline-primary" title="Lihat">Detail</a>
                                        <a href="{{ route('nilai.edit', $item->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">Edit</a>
                                        <form action="{{ route('nilai.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Data nilai belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-end mt-4">
                {{ $datas->appends(['search' => request('search')])->links() }}
            </div>
            
        </div>
    </div>
</div>
@endsection
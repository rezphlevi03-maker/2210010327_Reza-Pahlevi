@extends('layouts.app')

@section('title', 'Tambah Data Nilai')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 animate-fade-in">
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <p class="text-uppercase text-primary small fw-bold tracking-wider mb-1">Administrasi Nilai</p>
                <h3 class="fw-bold text-dark mb-0">Tambah Data Nilai</h3>
            </div>
            <a href="{{ route('nilai.index') }}" class="btn btn-modern-secondary d-flex align-items-center py-2 px-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="me-2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali
            </a>
        </div>

        <!-- Form Card -->
        <div class="card card-glass p-4 border-0">
            <div class="card-body">
                
                <form action="{{ route('nilai.store') }}" method="POST">
                    @csrf

                    <!-- Pilih Mahasiswa -->
                    <div class="mb-4">
                        <label for="mahasiswa_id" class="form-label fw-semibold text-secondary small text-uppercase">Pilih Mahasiswa</label>
                        <select name="mahasiswa_id" id="mahasiswa_id" class="form-select form-control-modern @error('mahasiswa_id') is-invalid @enderror" required>
                            <option value="" disabled selected>-- Pilih Mahasiswa --</option>
                            @foreach($mahasiswas as $mhs)
                                <option value="{{ $mhs->id }}" {{ old('mahasiswa_id') == $mhs->id ? 'selected' : '' }}>
                                    {{ $mhs->nim }} - {{ $mhs->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('mahasiswa_id')
                            <div class="invalid-feedback fw-medium">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Mata Kuliah -->
                    <div class="mb-4">
                        <label for="mata_kuliah" class="form-label fw-semibold text-secondary small text-uppercase">Mata Kuliah</label>
                        <input type="text" name="mata_kuliah" id="mata_kuliah" class="form-control form-control-modern @error('mata_kuliah') is-invalid @enderror" placeholder="Contoh: Pemrograman Web 2" value="{{ old('mata_kuliah') }}" required>
                        @error('mata_kuliah')
                            <div class="invalid-feedback fw-medium">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nilai -->
                    <div class="mb-5">
                        <label for="nilai" class="form-label fw-semibold text-secondary small text-uppercase">Angka Nilai (0-100)</label>
                        <input type="number" name="nilai" id="nilai" class="form-control form-control-modern @error('nilai') is-invalid @enderror" placeholder="Contoh: 85" value="{{ old('nilai') }}" min="0" max="100" required>
                        @error('nilai')
                            <div class="invalid-feedback fw-medium">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-end gap-3">
                        <button type="reset" class="btn btn-modern-secondary px-4">Reset</button>
                        <button type="submit" class="btn btn-modern-indigo px-5">Simpan Data</button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection

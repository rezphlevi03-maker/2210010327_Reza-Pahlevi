@extends('layouts.app')

@section('title', 'Edit Data Nilai')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 animate-fade-in">
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <p class="text-uppercase text-primary small fw-bold tracking-wider mb-1">Manajemen Nilai</p>
                <h3 class="fw-bold text-dark mb-0">Edit Data Nilai</h3>
            </div>
            <a href="{{ route('nilai.index') }}" class="btn btn-modern-secondary d-flex align-items-center py-2 px-3">
                Kembali
            </a>
        </div>

        <!-- Form Card -->
        <div class="card card-glass p-4 border-0">
            <div class="card-body">
                
                <form action="{{ route('nilai.update', $nilai->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="mahasiswa_id" class="form-label fw-semibold text-secondary small text-uppercase">Pilih Mahasiswa</label>
                        <select name="mahasiswa_id" id="mahasiswa_id" class="form-select form-control @error('mahasiswa_id') is-invalid @enderror" required>
                            @foreach($mahasiswas as $mhs)
                                <option value="{{ $mhs->id }}" {{ $nilai->mahasiswa_id == $mhs->id ? 'selected' : '' }}>
                                    {{ $mhs->nim }} - {{ $mhs->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('mahasiswa_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="mata_kuliah" class="form-label fw-semibold text-secondary small text-uppercase">Mata Kuliah</label>
                        <input type="text" name="mata_kuliah" id="mata_kuliah" class="form-control @error('mata_kuliah') is-invalid @enderror" value="{{ old('mata_kuliah', $nilai->mata_kuliah) }}" required>
                        @error('mata_kuliah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="nilai" class="form-label fw-semibold text-secondary small text-uppercase">Nilai (0-100)</label>
                        <input type="number" name="nilai" id="nilai" class="form-control @error('nilai') is-invalid @enderror" value="{{ old('nilai', $nilai->nilai) }}" required min="0" max="100">
                        @error('nilai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-end gap-3">
                        <a href="{{ route('nilai.index') }}" class="btn btn-secondary px-4">Batal</a>
                        <button type="submit" class="btn btn-modern-indigo px-5">Simpan Perubahan</button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
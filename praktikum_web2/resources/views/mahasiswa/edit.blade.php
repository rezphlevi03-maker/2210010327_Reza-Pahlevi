@extends('layouts.app')

@section('title', 'Edit Data Mahasiswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 animate-fade-in">
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <p class="text-uppercase text-primary small fw-bold tracking-wider mb-1">Administrasi Akademik</p>
                <h3 class="fw-bold text-dark mb-0">Edit Data Mahasiswa</h3>
            </div>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-modern-secondary d-flex align-items-center py-2 px-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="me-2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali
            </a>
        </div>

        <!-- Form Card -->
        <div class="card card-glass p-4 border-0">
            <div class="card-body">
                
                <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <!-- NIM Input -->
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="nim" class="form-label fw-semibold text-secondary small text-uppercase">NIM (Nomor Induk Mahasiswa)</label>
                            <input type="text" name="nim" id="nim" class="form-control form-control-modern @error('nim') is-invalid @enderror" placeholder="Contoh: 2110010052" value="{{ old('nim', $mahasiswa->nim) }}" required autocomplete="off">
                            @error('nim')
                                <div class="invalid-feedback fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Nama Input -->
                        <div class="col-md-6">
                            <label for="nama" class="form-label fw-semibold text-secondary small text-uppercase">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="form-control form-control-modern @error('nama') is-invalid @enderror" placeholder="Nama lengkap tanpa gelar" value="{{ old('nama', $mahasiswa->nama) }}" required autocomplete="off">
                            @error('nama')
                                <div class="invalid-feedback fw-medium">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <!-- Jenis Kelamin Input -->
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="jenis_kelamin" class="form-label fw-semibold text-secondary small text-uppercase">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="form-select form-control-modern @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="" disabled>-- Pilih Jenis Kelamin --</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                                <div class="invalid-feedback fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Jurusan Input -->
                        <div class="col-md-6">
                            <label for="jurusan" class="form-label fw-semibold text-secondary small text-uppercase">Jurusan</label>
                            <input type="text" name="jurusan" id="jurusan" class="form-control form-control-modern @error('jurusan') is-invalid @enderror" placeholder="Contoh: Teknik Informatika" value="{{ old('jurusan', $mahasiswa->jurusan) }}" required>
                            @error('jurusan')
                                <div class="invalid-feedback fw-medium">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <!-- Tempat Lahir Input -->
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="tempat_lahir" class="form-label fw-semibold text-secondary small text-uppercase">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control form-control-modern @error('tempat_lahir') is-invalid @enderror" placeholder="Contoh: Banjarmasin" value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir) }}" required>
                            @error('tempat_lahir')
                                <div class="invalid-feedback fw-medium">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tanggal Lahir Input -->
                        <div class="col-md-6">
                            <label for="tanggal_lahir" class="form-label fw-semibold text-secondary small text-uppercase">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control form-control-modern @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir) }}" required>
                            @error('tanggal_lahir')
                                <div class="invalid-feedback fw-medium">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Alamat Input -->
                    <div class="mb-4">
                        <label for="alamat" class="form-label fw-semibold text-secondary small text-uppercase">Alamat Lengkap</label>
                        <textarea name="alamat" id="alamat" rows="3" class="form-control form-control-modern @error('alamat') is-invalid @enderror" placeholder="Masukkan alamat domisili saat ini..." required>{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback fw-medium">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Upload Foto -->
                    <div class="mb-5 pb-3 border-bottom">
                        <label for="foto" class="form-label fw-semibold text-secondary small text-uppercase">Ganti Foto Profil (Opsional)</label>
                        
                        <!-- Pratinjau Foto Lama -->
                        @if($mahasiswa->foto)
                            <div class="mb-3 d-flex align-items-center gap-3">
                                <img src="{{ asset($mahasiswa->foto) }}" alt="Foto Saat Ini" class="rounded-circle border p-1" style="width: 60px; height: 60px; object-fit: cover;">
                                <span class="text-secondary small fw-medium">Foto profil terpasang saat ini</span>
                            </div>
                        @endif

                        <input type="file" name="foto" id="foto" class="form-control form-control-modern @error('foto') is-invalid @enderror">
                        <small class="text-muted mt-2 d-block">Format file yang diizinkan: JPG, JPEG, PNG (Maksimal ukuran 2MB). Biarkan kosong jika tidak ingin mengubah foto.</small>
                        @error('foto')
                            <div class="invalid-feedback fw-medium">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-end gap-3">
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-modern-secondary px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-modern-indigo px-5">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
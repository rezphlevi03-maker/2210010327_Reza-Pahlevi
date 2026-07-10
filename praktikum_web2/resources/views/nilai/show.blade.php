@extends('layouts.app')

@section('title', 'Detail Data Nilai')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 animate-fade-in">
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <p class="text-uppercase text-primary small fw-bold tracking-wider mb-1">Manajemen Nilai</p>
                <h3 class="fw-bold text-dark mb-0">Detail Data Nilai</h3>
            </div>
            <a href="{{ route('nilai.index') }}" class="btn btn-modern-secondary d-flex align-items-center py-2 px-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="me-2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali
            </a>
        </div>

        <!-- Detail Card -->
        <div class="card card-glass p-4 border-0">
            <div class="card-body">
                
                <div class="d-flex align-items-center pb-4 mb-4 border-bottom">
                    <div class="rounded-circle bg-primary-subtle p-3 text-primary d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    </div>
                    <div class="ms-4">
                        <h4 class="fw-bold text-dark mb-1">{{ $nilai->mahasiswa->nama }}</h4>
                        <span class="text-muted small">NIM: {{ $nilai->mahasiswa->nim }}</span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0" style="font-size: 0.95rem;">
                        <tbody>
                            <tr class="border-bottom" style="border-color: #f1f5f9 !important;">
                                <td class="fw-semibold text-secondary py-3" style="width: 35%;">Mata Kuliah</td>
                                <td class="text-dark py-3 fw-bold">{{ $nilai->mata_kuliah }}</td>
                            </tr>
                            <tr class="border-bottom" style="border-color: #f1f5f9 !important;">
                                <td class="fw-semibold text-secondary py-3">Nilai Angka</td>
                                <td class="text-dark py-3 fw-medium">
                                    <span class="badge bg-primary text-white px-3 py-2 rounded-pill fs-6">{{ $nilai->nilai }}</span>
                                </td>
                            </tr>
                            <tr class="border-bottom" style="border-color: #f1f5f9 !important;">
                                <td class="fw-semibold text-secondary py-3">Klasifikasi Grade</td>
                                <td class="text-dark py-3 fw-bold fs-5 text-primary">{{ $nilai->klasifikasi }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-secondary py-3">Terakhir Diupdate</td>
                                <td class="text-muted py-3 small">{{ $nilai->updated_at->format('d F Y, H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('nilai.edit', $nilai->id) }}" class="btn btn-modern-indigo px-4">
                        Edit Data
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
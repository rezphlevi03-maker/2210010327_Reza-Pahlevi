@extends('layouts.app')

@section('title', 'Aktivitas Feed')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        
        <!-- Form Buat Postingan Baru -->
        <div class="card card-glass p-4 mb-4 border-0">
            <form action="{{ route('feed.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="input-label-modern mb-2">Buat Postingan Baru</label>
                    <textarea name="content" class="form-control form-control-modern" rows="3" placeholder="Apa yang sedang Anda pikirkan untuk praktikum ini?" required></textarea>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-modern-indigo px-4">Posting</button>
                </div>
            </form>
        </div>

        <!-- Daftar Feed/Postingan -->
        @foreach($posts as $post)
        <div class="card card-glass p-4 mb-4 border-0 animate-fade-in">
            
            <!-- Header Postingan -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center">
                    <img src="https://api.dicebear.com/7.x/bottts/svg?seed={{ urlencode($post->user->username) }}&backgroundColor=e2e8f0" alt="Avatar" class="rounded-circle me-3" style="width: 45px; height: 45px; object-fit: cover;">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark">{{ $post->user->nama }}</h6>
                        <small class="text-muted">{{ '@'.$post->user->username }} • {{ $post->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                
                <!-- Tombol Hapus: Hanya muncul jika post_id sama dengan Auth::id() -->
                @if($post->user_id === Auth::id())
                <form action="{{ route('feed.destroy', $post->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-circle p-2" onclick="return confirm('Apakah Anda yakin ingin menghapus postingan ini?')" title="Hapus Postingan">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                    </button>
                </form>
                @endif
            </div>

            <!-- Isi Postingan -->
            <p class="mb-4 text-dark" style="font-size: 0.95rem; line-height: 1.6;">
                {{ $post->content }}
            </p>

            <!-- Bagian Interaksi: Like & Comment -->
            <div class="d-flex align-items-center gap-4 mb-3 pb-3 border-bottom">
                
                <!-- Form Toggle Like -->
                <form action="{{ route('feed.like', $post->id) }}" method="POST" class="m-0">
                    @csrf
                    <!-- Pengecekan Like menggunakan Contains -->
                    @php
                        $isLiked = $post->likes->contains('user_id', Auth::id());
                    @endphp
                    <button type="submit" class="btn btn-sm text-decoration-none d-flex align-items-center gap-1 p-0 {{ $isLiked ? 'text-danger fw-bold' : 'text-muted' }}" style="background: none; border: none; transition: 0.2s;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                        <span class="ms-1" style="font-size: 0.9rem;">{{ $post->likes->count() }} Suka</span>
                    </button>
                </form>
                
                <!-- Info Jumlah Comment -->
                <div class="text-muted d-flex align-items-center gap-1">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
                    <span class="ms-1" style="font-size: 0.9rem;">{{ $post->comments->count() }} Komentar</span>
                </div>
            </div>

            <!-- List Komentar -->
            <div class="comments-section mt-3">
                @foreach($post->comments as $comment)
                <div class="d-flex align-items-start mb-3">
                    <img src="https://api.dicebear.com/7.x/bottts/svg?seed={{ urlencode($comment->user->username) }}&backgroundColor=f8fafc" alt="Avatar" class="rounded-circle me-3 border" style="width: 36px; height: 36px;">
                    <div class="bg-light p-2 px-3 rounded-4" style="font-size: 0.85rem; flex-grow: 1;">
                        <strong class="text-dark">{{ $comment->user->nama }}</strong>
                        <span class="text-muted ms-1" style="font-size: 0.75rem;">{{ $comment->created_at->diffForHumans() }}</span>
                        <p class="mb-0 mt-1 text-secondary" style="line-height: 1.5;">{{ $comment->content }}</p>
                    </div>
                </div>
                @endforeach

                <!-- Form Tambah Komentar -->
                <form action="{{ route('feed.comment', $post->id) }}" method="POST" class="mt-3">
                    @csrf
                    <div class="input-group shadow-sm" style="border-radius: 20px;">
                        <input type="text" name="content" class="form-control form-control-modern py-2 border-end-0" placeholder="Tulis komentar..." required style="border-radius: 20px 0 0 20px; font-size: 0.85rem; box-shadow: none;">
                        <button class="btn btn-modern-indigo py-2 px-3" type="submit" style="border-radius: 0 20px 20px 0;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
        @endforeach

        @if($posts->isEmpty())
        <div class="text-center text-muted py-5 mt-4 card card-glass border-0">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mb-3 opacity-50"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="9" y1="9" x2="15" y2="15"></line><line x1="15" y1="9" x2="9" y2="15"></line></svg>
            <h5>Belum ada aktivitas feed</h5>
            <p class="small">Jadilah yang pertama membuat postingan di sistem ini!</p>
        </div>
        @endif

    </div>
</div>
@endsection
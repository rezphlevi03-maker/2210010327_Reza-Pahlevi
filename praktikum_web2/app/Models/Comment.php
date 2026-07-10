<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    // Mengizinkan mass assignment untuk kolom berikut
    protected $fillable = ['user_id', 'post_id', 'content'];

    // Relasi: Komentar ditulis oleh seorang User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Komentar berada di sebuah Post
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
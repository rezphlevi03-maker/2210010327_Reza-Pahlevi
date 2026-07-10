<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Like extends Model
{
    // Karena tabel likes tidak memiliki kolom timestamps (created_at/updated_at), 
    // kita set ke false.
    public $timestamps = false;

    protected $fillable = ['post_id', 'user_id'];

    // Relasi ke Post
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    // Relasi ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
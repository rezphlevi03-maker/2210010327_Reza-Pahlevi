<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Comment;
use App\Models\Like;

class Post extends Model 
{
    protected $fillable = ['user_id', 'content'];

    // Relasi ke User (Pemilik Post)
    public function user(): BelongsTo 
    { 
        return $this->belongsTo(User::class); 
    }
    
    // Relasi ke Komentar
    public function comments(): HasMany 
    { 
        return $this->hasMany(Comment::class); 
    }
    
    // Relasi ke Likes
    public function likes(): HasMany 
    { 
        return $this->hasMany(Like::class); 
    }
}
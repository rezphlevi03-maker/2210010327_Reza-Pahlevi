<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedController extends Controller
{
    public function index()
    {
        // Mengambil semua post dengan relasi user, komentar, dan likes
        $posts = Post::with(['user', 'comments.user', 'likes'])->latest()->get();
        return view('feed', compact('posts'));
    }

    public function store(Request $request)
    {
        $request->validate(['content' => 'required']);
        
        Post::create([
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        return back()->with('success', 'Postingan berhasil dibuat!');
    }

    public function destroy(Post $post)
    {
        if ($post->user_id === Auth::id()) {
            $post->delete();
        }
        return back();
    }

    // Method Like yang benar sesuai rute
    public function like(Post $post)
    {
        $like = Like::where('post_id', $post->id)
                    ->where('user_id', Auth::id())
                    ->first();

        if ($like) {
            $like->delete();
        } else {
            Like::create([
                'post_id' => $post->id,
                'user_id' => Auth::id(),
            ]);
        }

        return back();
    }

    public function comment(Request $request, Post $post)
    {
        $request->validate(['content' => 'required']);

        Comment::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        return back();
    }
}
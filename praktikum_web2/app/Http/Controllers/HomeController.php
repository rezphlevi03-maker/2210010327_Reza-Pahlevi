<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Tambahkan ini

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function materi()
    {
        return view('materi'); 
    }

    public function profile()
    {
        // Ambil data user yang sedang login
        $profile = Auth::user(); 
        // Kirim variabel $profile ke view
        return view('profile', compact('profile')); 
    }
}
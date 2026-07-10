<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Melindungi kolom id agar tidak bisa dimanipulasi mass-assignment
    protected $guarded = ['id'];
}
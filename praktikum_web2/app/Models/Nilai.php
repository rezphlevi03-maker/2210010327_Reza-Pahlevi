<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi ke tabel Mahasiswa (Satu nilai dimiliki oleh satu mahasiswa)
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}
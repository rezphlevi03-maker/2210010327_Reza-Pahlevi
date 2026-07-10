<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $request->flash();

        // Mengambil data nilai beserta relasi mahasiswanya
        $query = Nilai::with('mahasiswa');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('mahasiswa', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            })->orWhere('mata_kuliah', 'like', "%{$search}%");
        }

        $datas = $query->paginate(10);
        return view('nilai.index', compact('datas'));
    }

    public function create()
    {
        // Mengirim data mahasiswa untuk dipilih di dropdown form
        $mahasiswas = Mahasiswa::all();
        return view('nilai.create', compact('mahasiswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah' => 'required',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        $data = $request->all();
        // Hitung klasifikasi A/B/C/D/E otomatis
        $data['klasifikasi'] = $this->hitungKlasifikasi($data['nilai']);

        Nilai::create($data);

        return redirect()->route('nilai.index')->with('success', 'Data Nilai Berhasil Ditambahkan');
    }

    public function show(Nilai $nilai)
    {
        $nilai->load('mahasiswa');
        return view('nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai)
    {
        $mahasiswas = Mahasiswa::all();
        return view('nilai.edit', compact('nilai', 'mahasiswas'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah' => 'required',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        $data = $request->all();
        $data['klasifikasi'] = $this->hitungKlasifikasi($data['nilai']);

        $nilai->update($data);

        return redirect()->route('nilai.index')->with('success', 'Data Nilai Berhasil Diupdate !');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return redirect()->route('nilai.index')->with('success', 'Data Nilai Berhasil Dihapus !');
    }

    // Fungsi Private untuk klasifikasi otomatis
    private function hitungKlasifikasi($nilai)
    {
        if ($nilai >= 85) {
            return 'A';
        } elseif ($nilai >= 78) {
            return 'B';
        } elseif ($nilai >= 68) {
            return 'C';
        } elseif ($nilai >= 50) {
            return 'D';
        } else {
            return 'E';
        }
    }
}
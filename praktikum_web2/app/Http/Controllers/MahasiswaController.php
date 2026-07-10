<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan daftar data mahasiswa beserta fitur pencarian.
     */
    public function index(Request $request)
    {
        // Menyimpan input pencarian agar tetap tampil di form setelah disubmit
        $request->flash(); 
        
        $query = Mahasiswa::query();

        // Logika pencarian berdasarkan nama atau NIM
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
        }

        // Menampilkan 10 data per halaman
        $datas = $query->paginate(10);

        return view('mahasiswa.index', compact('datas'));
    }

    /**
     * Menampilkan form untuk menambah data mahasiswa baru.
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Menyimpan data mahasiswa yang baru disubmit dari form ke database.
     */
    public function store(Request $request)
    {
        // Validasi input data
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|unique:mahasiswas,nim|max:50',
            'jenis_kelamin' => 'required|string',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'jurusan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // Validasi foto opsional
        ]);

        $data = $request->except('foto');

        // Logika untuk menyimpan file foto jika ada yang diupload
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/mahasiswa'), $filename);
            $data['foto'] = 'uploads/mahasiswa/' . $filename;
        }

        Mahasiswa::create($data);

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa Berhasil Ditambahkan');
    }

    /**
     * Menampilkan detail informasi satu mahasiswa spesifik.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Menampilkan form untuk mengedit data mahasiswa yang sudah ada.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Memperbarui data mahasiswa di database berdasarkan input form edit.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        // Validasi input data (Perhatikan pengecualian unique NIM untuk ID saat ini)
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:50|unique:mahasiswas,nim,' . $mahasiswa->id,
            'jenis_kelamin' => 'required|string',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'jurusan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except('foto');

        // Logika untuk mengganti file foto lama dengan foto baru jika diupload
        if ($request->hasFile('foto')) {
            // Hapus file foto lama secara fisik dari server jika ada
            if ($mahasiswa->foto && file_exists(public_path($mahasiswa->foto))) {
                @unlink(public_path($mahasiswa->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/mahasiswa'), $filename);
            $data['foto'] = 'uploads/mahasiswa/' . $filename;
        }

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa Berhasil Diupdate');
    }

    /**
     * Menghapus data mahasiswa dari database beserta file fotonya.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        // Hapus file foto terkait dari server sebelum menghapus record di database
        if ($mahasiswa->foto && file_exists(public_path($mahasiswa->foto))) {
            @unlink(public_path($mahasiswa->foto));
        }

        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa Berhasil Dihapus');
    }
}
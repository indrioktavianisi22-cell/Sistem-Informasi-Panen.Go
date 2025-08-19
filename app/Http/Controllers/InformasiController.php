<?php

namespace App\Http\Controllers;
use App\Models\Informasi;
use Illuminate\Http\Request;

class InformasiController extends Controller
{
    /**
     * Menampilkan daftar informasi penyuluhan ke halaman frontend.
     */
    public function index()
    {
        // Bisa juga menggunakan paginate jika datanya banyak
        $informasi = Informasi::orderBy('created_at', 'desc')->paginate(6);

        // Kirim data ke view penyuluhan/index.blade.php
        return view('informasi.index', compact('informasi'));
    }

     // Menampilkan form tambah informasi
    public function create()
    {
        return view('informasi.create');
    }

    // Menyimpan data dari form ke database
    public function store(Request $request)

    {
        // Validasi data input
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'link_video' => [
                'nullable',
                'url',
                'regex:/^(https?\:\/\/)?(www\.)?(youtube\.com|youtu\.be)\/.+$/'
                ],
        ]);

        // Simpan ke database
        Informasi::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'link_video' => $request->link_video,
        ]);

        return redirect()->route('informasi.index')->with('success', 'Konten berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $informasi = Informasi::findOrFail($id);
        return view('informasi.edit', compact('informasi'));
    }

    /**
     * Update data informasi yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'link_video' => [
                'nullable',
                'url',
                'regex:/^(https?\:\/\/)?(www\.)?(youtube\.com|youtu\.be)\/.+$/'
            ],
        ]);

        // Cari data dan update
        $informasi = Informasi::findOrFail($id);
        $informasi->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'link_video' => $request->link_video,
        ]);

        return redirect()->route('informasi.index')->with('success', 'Konten berhasil diperbarui.');
    }

    /**
     * (Opsional) Hapus data informasi.
     */
    public function destroy($id)
    {
        $informasi = Informasi::findOrFail($id);
        $informasi->delete();

        return redirect()->route('informasi.index')->with('success', 'Konten berhasil dihapus.');
    }


}
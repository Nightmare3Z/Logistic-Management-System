<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use Illuminate\Http\Request;

class GudangController extends Controller
{
    /**
     * Menampilkan daftar semua gudang.
     */
    public function index()
    {
        $gudangs = Gudang::all();
        // Mengirim data gudang ke view 'gudang.index'
        return view('gudang.index', compact('gudangs'));
    }

    /**
     * Menampilkan form untuk membuat gudang baru.
     */
    public function create()
    {
        // Hanya menampilkan halaman form
        return view('gudang.create');
    }

    /**
     * Menyimpan gudang baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'kodegudang' => 'required|string|max:20|unique:gudangs,kodegudang',
            'namagudang' => 'required|string|max:100',
            'alamat' => 'required|string|max:200',
            'kontak' => 'required|string|max:50',
            'kapasitas' => 'required|numeric',
        ]);

        // 2. Jika validasi berhasil, buat data baru
        Gudang::create($request->all());

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('gudang.index')
                         ->with('success', 'Gudang berhasil ditambahkan.');
    }

    /**
     * Menampilkan data gudang spesifik (kita gunakan 'edit' saja).
     */
    public function show(Gudang $gudang)
    {
        // Redirect ke halaman edit
        return redirect()->route('gudang.edit', $gudang);
    }

    /**
     * Menampilkan form untuk mengedit gudang.
     */
    public function edit(Gudang $gudang)
    {
        // $gudang otomatis diambil oleh Laravel berdasarkan primary key (kodegudang)
        // Mengirim data gudang yang mau diedit ke view 'gudang.edit'
        return view('gudang.edit', compact('gudang'));
    }

    /**
     * Mengupdate data gudang di database.
     */
    public function update(Request $request, Gudang $gudang)
    {
        // 1. Validasi input
        $request->validate([
            // kodegudang tidak divalidasi unique karena sedang diupdate
            'namagudang' => 'required|string|max:100',
            'alamat' => 'required|string|max:200',
            'kontak' => 'required|string|max:50',
            'kapasitas' => 'required|numeric',
        ]);

        // 2. Update data
        $gudang->update($request->all());

        // 3. Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('gudang.index')
                         ->with('success', 'Gudang berhasil diperbarui.');
    }

    /**
     * Menghapus data gudang dari database.
     */
    public function destroy(Gudang $gudang)
    {
        // Hapus data
        $gudang->delete();

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('gudang.index')
                         ->with('success', 'Gudang berhasil dihapus.');
    }
}
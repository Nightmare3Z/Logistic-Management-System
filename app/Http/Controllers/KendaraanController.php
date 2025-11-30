<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Penting untuk mengelola file

class KendaraanController extends Controller
{
    /**
     * Menampilkan daftar semua kendaraan.
     */
    public function index()
    {
        $kendaraans = Kendaraan::all();
        return view('kendaraan.index', compact('kendaraans'));
    }

    /**
     * Menampilkan form untuk membuat kendaraan baru.
     */
    public function create()
    {
        return view('kendaraan.create');
    }

    /**
     * Menyimpan kendaraan baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi input, termasuk file foto
        $request->validate([
            'nopol' => 'required|string|max:10|unique:kendaraans,nopol',
            'namakendaraan' => 'required|string|max:100',
            'jeniskendaraan' => 'required|string|max:100',
            'namadriver' => 'required|string|max:40',
            'kontakdriver' => 'required|string|max:15',
            'tahun' => 'required|date',
            'kapasitas' => 'required|string|max:10',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // foto opsional, maks 2MB
        ]);

        $data = $request->all();
        $pathFoto = null;

        // 2. Cek apakah ada file foto yang di-upload
        if ($request->hasFile('foto')) {
            // Simpan file ke storage/app/public/kendaraan
            // 'public' disk akan menyimpan ke storage/app/public
            $pathFoto = $request->file('foto')->store('kendaraan', 'public');
            $data['foto'] = $pathFoto;
        }

        // 3. Buat data baru
        Kendaraan::create($data);

        // 4. Redirect
        return redirect()->route('kendaraan.index')
                         ->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit kendaraan.
     */
    public function edit(Kendaraan $kendaraan)
    {
        return view('kendaraan.edit', compact('kendaraan'));
    }

    /**
     * Mengupdate data kendaraan di database.
     */
    public function update(Request $request, Kendaraan $kendaraan)
    {
        // 1. Validasi
        $request->validate([
            // nopol tidak divalidasi unique karena sedang diupdate
            'namakendaraan' => 'required|string|max:100',
            'jeniskendaraan' => 'required|string|max:100',
            'namadriver' => 'required|string|max:40',
            'kontakdriver' => 'required|string|max:15',
            'tahun' => 'required|date',
            'kapasitas' => 'required|string|max:10',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        
        // 2. Cek jika ada file foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($kendaraan->foto) {
                Storage::disk('public')->delete($kendaraan->foto);
            }

            // Simpan foto baru
            $pathFoto = $request->file('foto')->store('kendaraan', 'public');
            $data['foto'] = $pathFoto;
        }

        // 3. Update data
        $kendaraan->update($data);

        // 4. Redirect
        return redirect()->route('kendaraan.index')
                         ->with('success', 'Kendaraan berhasil diperbarui.');
    }

    /**
     * Menghapus data kendaraan dari database.
     */
    public function destroy(Kendaraan $kendaraan)
    {
        // 1. Hapus file foto dari storage jika ada
        if ($kendaraan->foto) {
            Storage::disk('public')->delete($kendaraan->foto);
        }

        // 2. Hapus data dari database
        $kendaraan->delete();

        // 3. Redirect
        return redirect()->route('kendaraan.index')
                         ->with('success', 'Kendaraan berhasil dihapus.');
    }

    /**
     * Menampilkan data kendaraan spesifik.
     */
    public function show(Kendaraan $kendaraan)
    {
        // Arahkan ke edit saja
        return redirect()->route('kendaraan.edit', $kendaraan);
    }
}
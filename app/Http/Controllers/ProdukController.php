<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Gudang; // Penting: Ambil model Gudang
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Menampilkan daftar semua produk.
     */
    public function index()
    {
        // 'with('gudang')' mengambil relasi gudang (Eager Loading)
        // agar efisien saat menampilkan nama gudang di tabel
        $produks = Produk::with('gudang')->get();
        return view('produk.index', compact('produks'));
    }

    /**
     * Menampilkan form untuk membuat produk baru.
     */
    public function create()
    {
        // Ambil semua data gudang untuk dropdown
        $gudangs = Gudang::all();
        return view('produk.create', compact('gudangs'));
    }

    /**
     * Menyimpan produk baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'kodeproduk' => 'required|string|max:20|unique:produks,kodeproduk',
            'nama' => 'required|string|max:200',
            'satuan' => 'required|string|max:15',
            'harga' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kodegudang' => 'required|string|exists:gudangs,kodegudang', // Validasi foreign key
        ]);

        $data = $request->all();

        // 2. Logika upload file (sesuai setup Anda)
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $tujuanFolder = 'uploads/produk'; // Folder baru untuk produk
            
            $file->move($tujuanFolder, $fileName);
            $data['gambar'] = $tujuanFolder . '/' . $fileName;
        }

        // 3. Buat data baru
        Produk::create($data);

        // 4. Redirect
        return redirect()->route('produk.index')
                         ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit produk.
     */
    public function edit(Produk $produk)
    {
        // Ambil juga data gudang untuk dropdown di form edit
        $gudangs = Gudang::all();
        return view('produk.edit', compact('produk', 'gudangs'));
    }

    /**
     * Mengupdate data produk di database.
     */
    public function update(Request $request, Produk $produk)
    {
        // 1. Validasi
        $request->validate([
            'nama' => 'required|string|max:200',
            'satuan' => 'required|string|max:15',
            'harga' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kodegudang' => 'required|string|exists:gudangs,kodegudang',
        ]);

        $data = $request->all();

        // 2. Logika update file (sesuai setup Anda)
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($produk->gambar && file_exists(public_path($produk->gambar))) {
                unlink(public_path($produk->gambar));
            }

            // Simpan gambar baru
            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $tujuanFolder = 'uploads/produk';
            $file->move($tujuanFolder, $fileName);
            $data['gambar'] = $tujuanFolder . '/' . $fileName;
        }

        // 3. Update data
        $produk->update($data);

        // 4. Redirect
        return redirect()->route('produk.index')
                         ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus data produk dari database.
     */
    public function destroy(Produk $produk)
    {
        // 1. Hapus file gambar (sesuai setup Anda)
        if ($produk->gambar && file_exists(public_path($produk->gambar))) {
            unlink(public_path($produk->gambar));
        }

        // 2. Hapus data dari database
        $produk->delete();

        // 3. Redirect
        return redirect()->route('produk.index')
                         ->with('success', 'Produk berhasil dihapus.');
    }
    
    /**
     * Menampilkan data produk spesifik.
     */
    public function show(Produk $produk)
    {
        // Arahkan ke edit saja
        return redirect()->route('produk.edit', $produk);
    }
}
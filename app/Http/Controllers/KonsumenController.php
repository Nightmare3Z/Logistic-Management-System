<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Konsumen; // Menggunakan model Konsumen
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class KonsumenController extends Controller
{
    /**
     * Menampilkan semua data konsumen.
     */
    public function index()
    {
        $konsumens = Konsumen::all();
        return response()->json($konsumens, Response::HTTP_OK);
    }

    /**
     * Membuat data konsumen baru.
     */
    public function store(Request $request)
    {
        // Validasi input dari request
        $validatedData = $request->validate([
            'kode_konsumen' => 'required|string|max:20|unique:konsumens,kode_konsumen',
            'nama'        => 'required|string|max:100',
            'alamat'      => 'nullable|string',
            'telp'        => 'nullable|string|max:20',
            'perusahaan'  => 'nullable|string|max:100',
            'keterangan'  => 'nullable|string',
        ]);

        // Membuat data baru
        $konsumen = Konsumen::create($validatedData);
        return response()->json($konsumen, Response::HTTP_CREATED);
    }

    /**
     * Menampilkan satu data konsumen spesifik.
     */
    public function show(Konsumen $konsumen)
    {
        return response()->json($konsumen, Response::HTTP_OK);
    }

    /**
     * Memperbarui data konsumen.
     */
    public function update(Request $request, Konsumen $konsumen)
    {
        // Validasi input dari request
        $validatedData = $request->validate([
            'kode_konsumen' => 'required|string|max:20|unique:konsumens,kode_konsumen,'.$konsumen->id,
            'nama'        => 'required|string|max:100',
            'alamat'      => 'nullable|string',
            'telp'        => 'nullable|string|max:20',
            'perusahaan'  => 'nullable|string|max:100',
            'keterangan'  => 'nullable|string',
        ]);

        // Memperbarui data yang ada
        $konsumen->update($validatedData);
        return response()->json($konsumen, Response::HTTP_OK);
    }

    /**
     * Menghapus data konsumen.
     */
    public function destroy(Konsumen $konsumen)
    {
        $konsumen->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
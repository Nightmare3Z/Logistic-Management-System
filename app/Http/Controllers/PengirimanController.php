<?php

namespace App\Http\Controllers;

use App\Models\MasterKirim;
use App\Models\DetailKirim;
use App\Models\Kendaraan;
use App\Models\Produk;
use App\Models\Gudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Untuk Database Transaction
use Illuminate\Support\Facades\Validator; // Untuk validasi array
use Carbon\Carbon; // Untuk filter tanggal


class PengirimanController extends Controller
{
    /**
     * Menampilkan daftar pengiriman (dengan filter).
     */
    public function index(Request $request)
    {
        // Mulai query
        $query = MasterKirim::with('kendaraan')->orderBy('tglkirim', 'desc');

        // Filter 1: Berdasarkan Nopol
        if ($request->filled('nopol')) {
            $query->where('nopol', $request->nopol);
        }

        // Filter 2: Berdasarkan Gudang (dari produk di detail)
        if ($request->filled('kodegudang')) {
            $query->whereHas('detailKirims.produk', function ($q) use ($request) {
                $q->where('kodegudang', $request->kodegudang);
            });
        }

        // Filter 3: Tanggal Awal
        if ($request->filled('tgl_awal')) {
            $query->where('tglkirim', '>=', Carbon::parse($request->tgl_awal));
        }

        // Filter 4: Tanggal Akhir
        if ($request->filled('tgl_akhir')) {
            $query->where('tglkirim', '<=', Carbon::parse($request->tgl_akhir));
        }

        // Ambil data
        $masterKirims = $query->paginate(10); // Paginate agar tidak berat

        // Data untuk dropdown filter
        $kendaraans = Kendaraan::all();
        $gudangs = Gudang::all();

        return view('pengiriman.index', compact('masterKirims', 'kendaraans', 'gudangs'));
    }

    /**
     * Menampilkan form untuk membuat pengiriman baru.
     */
    public function create()
    {
        // Ambil data untuk dropdown
        $kendaraans = Kendaraan::all();
        // Ambil produk dengan nama gudang-nya
        $produks = Produk::with('gudang')->get(); 
        
        return view('pengiriman.create', compact('kendaraans', 'produks'));
    }

    /**
     * Menyimpan pengiriman baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input (Master dan Detail)
        $validator = Validator::make($request->all(), [
            'kodekirim' => 'required|string|max:20|unique:master_kirims,kodekirim',
            'tglkirim' => 'required|date',
            'nopol' => 'required|string|exists:kendaraans,nopol',
            
            // Validasi Array
            'produk_id' => 'required|array|min:1',
            'produk_id.*' => 'required|string|exists:produks,kodeproduk',
            'qty' => 'required|array|min:1',
            'qty.*' => 'required|numeric|min:1',
        ], [
            'produk_id.min' => 'Anda harus menambahkan minimal 1 produk.',
            'qty.*.min' => 'Kuantitas produk tidak boleh 0.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                            ->withErrors($validator)
                            ->withInput();
        }

        // 2. Gunakan Database Transaction
        try {
            DB::beginTransaction();

            // 3. Simpan MasterKirim
            $master = MasterKirim::create([
                'kodekirim' => $request->kodekirim,
                'tglkirim' => $request->tglkirim,
                'nopol' => $request->nopol,
                'totalqty' => array_sum($request->qty) // Hitung total qty
            ]);

            // 4. Simpan DetailKirim (Looping)
            $details = [];
            for ($i = 0; $i < count($request->produk_id); $i++) {
                $details[] = [
                    'kodekirim' => $master->kodekirim,
                    'kodeproduk' => $request->produk_id[$i],
                    'qty' => $request->qty[$i],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            DetailKirim::insert($details); // Insert banyak data sekaligus

            // 5. Jika sukses, commit
            DB::commit();

        } catch (\Exception $e) {
            // 6. Jika gagal, rollback
            DB::rollBack();
            // Tampilkan error
            return redirect()->back()
                            ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage())
                            ->withInput();
        }

        // 7. Redirect ke index
        return redirect()->route('pengiriman.index')
                         ->with('success', 'Pengiriman baru berhasil dibuat.');
    }

    /**
     * Menampilkan detail pengiriman.
     */
    public function show($kodekirim)
    {
        $master = MasterKirim::with('kendaraan', 'detailKirims.produk')
                            ->findOrFail($kodekirim);
                            
        return view('pengiriman.show', compact('master'));
    }

    /**
     * Hapus pengiriman.
     */
    public function destroy($kodekirim)
    {
        // Cari master kirim berdasarkan primary key kustom
        $master = MasterKirim::findOrFail($kodekirim);
        
        // Hapus data
        // DetailKirim akan terhapus otomatis karena 'onDelete('cascade')' di migrasi
        $master->delete();

        return redirect()->route('pengiriman.index')
                         ->with('success', 'Data pengiriman berhasil dihapus.');
    }
    
    // Kita tidak akan membuat 'edit' dan 'update' untuk transaksi
    // karena kompleksitasnya tinggi (biasanya transaksi tidak di-edit, tapi dibatalkan/dibuat baru)
    public function edit($id)
    {
        return redirect()->route('pengiriman.show', $id);
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('pengiriman.index');
    }
}
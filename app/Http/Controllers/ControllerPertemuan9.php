<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControllerPertemuan9 extends Controller
{
    public function tugas91()
    {
        // Menggunakan Query Builder dengan Double Join
        $data = DB::table('master_kirims')
            // Join 1: Hubungkan master_kirim dengan detail_kirim (untuk data produk & qty)
            ->join('detail_kirims', 'master_kirims.kodekirim', '=', 'detail_kirims.kodekirim')
            // Join 2: Hubungkan master_kirim dengan kendaraans (untuk ambil nama driver)
            ->join('kendaraans', 'master_kirims.nopol', '=', 'kendaraans.nopol')
            ->select(
                'detail_kirims.kodeproduk',
                'master_kirims.kodekirim',
                'master_kirims.tglkirim',
                'master_kirims.nopol',
                'kendaraans.namadriver', // <--- Menampilkan Nama Driver
                'detail_kirims.qty'
            )
            ->get();

        // Mengembalikan respon dalam bentuk JSON
        return response()->json($data);
    }
}
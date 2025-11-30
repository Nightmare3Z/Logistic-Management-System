<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailKirim extends Model
{
    use HasFactory;

    // Primary key sudah 'id' (default), jadi tidak perlu kustomisasi
    
    protected $fillable = [
        'kodekirim',
        'kodeproduk',
        'qty',
    ];

    // Relasi: Satu DetailKirim dimiliki oleh satu MasterKirim
    public function masterKirim()
    {
        return $this->belongsTo(MasterKirim::class, 'kodekirim', 'kodekirim');
    }

    // Relasi: Satu DetailKirim dimiliki oleh satu Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'kodeproduk', 'kodeproduk');
    }
}
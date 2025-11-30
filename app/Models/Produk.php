<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $primaryKey = 'kodeproduk';
    public $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'kodeproduk',
        'nama',
        'satuan',
        'harga',
        'gambar',
        'kodegudang',
    ];

    // Relasi: Satu Produk dimiliki oleh satu Gudang
    public function gudang()
    {
        return $this->belongsTo(Gudang::class, 'kodegudang', 'kodegudang');
    }

    // Relasi: Satu Produk bisa ada di banyak detail kirim
    public function detailKirims()
    {
        return $this->hasMany(DetailKirim::class, 'kodeproduk', 'kodeproduk');
    }
}
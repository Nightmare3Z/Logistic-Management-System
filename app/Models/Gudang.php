<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    use HasFactory;

    // Tentukan primary key
    protected $primaryKey = 'kodegudang';
    // Tentukan tipe data primary key
    public $keyType = 'string';
    // Matikan auto-incrementing
    public $incrementing = false;

    // Kolom yang boleh diisi
    protected $fillable = [
        'kodegudang',
        'namagudang',
        'alamat',
        'kontak',
        'kapasitas',
    ];

    // Relasi: Satu Gudang memiliki banyak Produk
    public function produks()
    {
        return $this->hasMany(Produk::class, 'kodegudang', 'kodegudang');
    }
}
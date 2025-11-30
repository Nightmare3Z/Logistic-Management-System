<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konsumen extends Model
{
    /** @use HasFactory<\Database\Factories\KonsumenFactory> */
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal.
     */
    protected $fillable = [
        'kode_konsumen',
        'nama',
        'alamat',
        'telp',
        'perusahaan',
        'keterangan',
    ];
}

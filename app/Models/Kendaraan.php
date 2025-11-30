<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    protected $primaryKey = 'nopol';
    public $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nopol',
        'namakendaraan',
        'jeniskendaraan',
        'namadriver',
        'kontakdriver',
        'tahun',
        'kapasitas',
        'foto',
    ];

    // Relasi: Satu Kendaraan bisa banyak pengiriman
    public function masterKirims()
    {
        return $this->hasMany(MasterKirim::class, 'nopol', 'nopol');
    }
}
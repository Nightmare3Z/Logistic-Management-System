<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterKirim extends Model
{
    use HasFactory;

    protected $primaryKey = 'kodekirim';
    public $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'kodekirim',
        'tglkirim',
        'nopol',
        'totalqty',
    ];

    // Relasi: Satu MasterKirim dimiliki oleh satu Kendaraan
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'nopol', 'nopol');
    }

    // Relasi: Satu MasterKirim memiliki banyak DetailKirim
    public function detailKirims()
    {
        return $this->hasMany(DetailKirim::class, 'kodekirim', 'kodekirim');
    }
}
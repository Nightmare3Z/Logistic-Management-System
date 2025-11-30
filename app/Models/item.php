<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory;
    /**
     * Atribut yang dapat diisi secara masal.
     * 
     * @var array<int, string>
     */

    protected $fillable = [
        'id',
        'kode',
        'nama',
        'satuan',
        'hargabeli',
        'hargajual',
    ];
}

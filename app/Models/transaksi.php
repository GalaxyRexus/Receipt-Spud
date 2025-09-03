<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
    protected $table = 'tb_transaksi';
    protected $primaryKey = 'id_transaksi';
    protected $fillable = [
        'id_transaksi',
        'id_klien',
        'tanggal',
        'total_harga',
    ];
    public function transaksi(){
        return $this->belongsTo(klien::class, 'id_klien');
    }
}

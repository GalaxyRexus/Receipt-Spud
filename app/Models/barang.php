<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
    protected $table = 'tb_barang';
    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'id_barang',
        'deskripsi',
        'material',
        'harga_satuan',
        'kuantitas',
        'id_transaksi',
        'jumlah_barang',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi');
    }
}

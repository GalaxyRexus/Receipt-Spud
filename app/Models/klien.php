<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class klien extends Model
{
    protected $table = 'tb_klien';
    protected $primaryKey = 'id_klien';
    protected $fillable = ['id_klien, nama_klien, id_barang, alamat'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestBarang extends Model
{
    protected $table = 'request_barang';

    protected $fillable = ['nama_barang', 'type', 'jumlah', 'deskripsi', 'status', 'source', 'id_barang', 'tanggal'];

    protected $casts = ['tanggal' => 'datetime'];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
}

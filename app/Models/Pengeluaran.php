<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $table = 'pengeluaran';

    protected $fillable = ['nama_barang', 'jumlah', 'harga_beli', 'total', 'user_id', 'tanggal'];

    protected $casts = ['tanggal' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

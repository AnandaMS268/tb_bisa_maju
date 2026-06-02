<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = ['nama_barang', 'kategori', 'stok', 'harga_beli', 'harga_jual', 'gambar'];

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_barang');
    }

    public function isLowStock(): bool
    {
        return $this->stok <= (int) env('LOW_STOCK_THRESHOLD', 10);
    }
}

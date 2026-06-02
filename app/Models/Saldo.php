<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Saldo extends Model
{
    protected $table = 'saldo';

    protected $fillable = ['saldo_awal'];

    public static function getInstance(): self
    {
        return self::firstOrCreate([], ['saldo_awal' => 0]);
    }

    public static function getTotalPenjualan(): int
    {
        return (int) Transaksi::sum('total_harga');
    }

    public static function getTotalPengeluaran(): int
    {
        return (int) Pengeluaran::sum('total');
    }

    public static function getCurrentSaldo(): int
    {
        $instance = self::getInstance();
        return $instance->saldo_awal + self::getTotalPenjualan() - self::getTotalPengeluaran();
    }

    public static function getLaba(): int
    {
        $labaKotor = DetailTransaksi::join('barang', 'detail_transaksi.id_barang', '=', 'barang.id')
            ->selectRaw('SUM((barang.harga_jual - barang.harga_beli) * detail_transaksi.jumlah) as laba')
            ->value('laba');

        return (int) $labaKotor - self::getTotalPengeluaran();
    }
}

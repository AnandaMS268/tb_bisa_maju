<x-mail::message>
# ⚠️ Peringatan Stok Menipis

Halo Owner,

Kami ingin memberitahu bahwa salah satu barang di **{{ config('app.name') }}** memiliki stok yang **sangat rendah** dan memerlukan segera di-restock.

<x-mail::panel>
**Nama Barang:** {{ $barang->nama_barang }}

**Kategori:** {{ $barang->kategori ?: 'Tidak dikategorikan' }}

**Stok Tersisa:** {{ $barang->stok }} unit

**Harga Beli:** Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}

**Tanggal Laporan:** {{ now()->format('d/m/Y H:i') }}
</x-mail::panel>

Mohon segera lakukan restock agar ketersediaan barang tetap terjaga dan tidak mengganggu operasional toko.

<x-mail::button :url="config('app.url') . '/dashboard/stok'">
Kelola Stok Sekarang
</x-mail::button>

Terima kasih,<br>
**{{ config('app.name') }}** — Management System
</x-mail::message>

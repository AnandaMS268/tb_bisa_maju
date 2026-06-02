<x-mail::message>
# 📦 Permintaan Barang Baru

Halo Owner,

Ada **permintaan barang baru** yang masuk ke sistem **{{ config('app.name') }}**.

<x-mail::panel>
**Nama Barang:** {{ $request->nama_barang }}

**Tipe/Kategori:** {{ $request->type ?: '-' }}

**Jumlah Diminta:** {{ $request->jumlah }} unit

**Keterangan:** {{ $request->deskripsi ?: 'Tidak ada keterangan tambahan' }}

**Tanggal Masuk:** {{ $request->tanggal->format('d/m/Y H:i') }}

**Status:** {{ $request->status }}
</x-mail::panel>

Silakan tindak lanjuti permintaan ini melalui dashboard.

<x-mail::button :url="config('app.url') . '/dashboard/peringatan'">
Lihat Permintaan
</x-mail::button>

Terima kasih,<br>
**{{ config('app.name') }}** — Management System
</x-mail::message>

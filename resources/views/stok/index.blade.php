@extends('layouts.dashboard')
@section('title', 'Stok Barang')
@section('subtitle', 'Kelola inventaris produk')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-3">
        @if($lowStockCount > 0)
        <a href="{{ route('dashboard.peringatan.index') }}" class="flex items-center gap-2 px-3 py-1.5 bg-red-100 text-red-700 rounded-lg text-sm hover:bg-red-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            {{ $lowStockCount }} barang stok rendah
        </a>
        @endif
    </div>
    <a href="{{ route('dashboard.stok.create') }}" class="flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Barang
    </a>
</div>

<!-- Filter -->
<form method="GET" action="{{ route('dashboard.stok.index') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-5">
    <div class="flex flex-wrap gap-3">
        <div class="flex-1 min-w-48">
            <div class="relative">
                <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang..." class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none">
            </div>
        </div>
        <select name="kategori" class="px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 outline-none bg-white">
            <option value="">Semua Kategori</option>
            @foreach($kategori as $kat)<option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>@endforeach
        </select>
        <button type="submit" class="px-4 py-2.5 bg-slate-700 text-white text-sm rounded-xl hover:bg-slate-800 transition-colors">Cari</button>
        @if(request()->hasAny(['search','kategori']))<a href="{{ route('dashboard.stok.index') }}" class="px-4 py-2.5 border border-gray-200 text-sm rounded-xl hover:bg-gray-50 transition-colors">Reset</a>@endif
    </div>
</form>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Barang</th>
                    <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Stok</th>
                    <th class="text-right px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Harga Beli</th>
                    <th class="text-right px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Harga Jual</th>
                    <th class="text-right px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Margin</th>
                    <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($barang as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0">
                                @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" class="w-full h-full object-cover" alt="">
                                @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>
                                @endif
                            </div>
                            <div>
                                <div class="font-medium text-gray-800">{{ $item->nama_barang }}</div>
                                @if($item->kategori)<div class="text-xs text-gray-400">{{ $item->kategori }}</div>@endif
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold
                            {{ $item->stok == 0 ? 'bg-red-100 text-red-700' : ($item->stok <= (int)env('LOW_STOCK_THRESHOLD',10) ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700') }}">
                            {{ $item->stok }}
                            @if($item->stok == 0) ❌ @elseif($item->stok <= (int)env('LOW_STOCK_THRESHOLD',10)) ⚠️ @endif
                        </span>
                    </td>
                    <td class="px-4 py-4 text-right text-gray-600">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td class="px-4 py-4 text-right font-semibold text-gray-800">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                    <td class="px-4 py-4 text-right">
                        @php $margin = $item->harga_beli > 0 ? round(($item->harga_jual - $item->harga_beli) / $item->harga_beli * 100, 1) : 0 @endphp
                        <span class="text-green-600 font-medium text-xs">+{{ $margin }}%</span>
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('dashboard.stok.edit', $item) }}" class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('dashboard.stok.destroy', $item) }}" onsubmit="return confirm('Hapus barang ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <p>Belum ada barang. <a href="{{ route('dashboard.stok.create') }}" class="text-amber-500 hover:underline">Tambah sekarang</a></p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($barang->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $barang->links() }}</div>
    @endif
</div>
@endsection

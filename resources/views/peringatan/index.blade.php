@extends('layouts.dashboard')
@section('title', 'Peringatan Stok')
@section('subtitle', 'Monitor stok rendah dan permintaan barang')

@section('content')
<!-- Low Stock Section -->
<div class="mb-8">
    <div class="flex items-center gap-3 mb-4">
        <h2 class="text-base font-semibold text-gray-800">Stok Rendah</h2>
        <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">≤ {{ $threshold }} unit</span>
    </div>

    @if($lowStockItems->isNotEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-red-50 border-b border-red-100">
                    <tr>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-red-700 uppercase tracking-wide">Nama Barang</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-red-700 uppercase tracking-wide">Stok</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-red-700 uppercase tracking-wide">Status</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-red-700 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($lowStockItems as $item)
                    <tr class="hover:bg-red-50/30 transition-colors">
                        <td class="px-5 py-4">
                            <div class="font-medium text-gray-800">{{ $item->nama_barang }}</div>
                            @if($item->kategori)<div class="text-xs text-gray-400">{{ $item->kategori }}</div>@endif
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full {{ $item->stok == 0 ? 'bg-red-100 text-red-700' : 'bg-orange-100 text-orange-700' }} font-bold text-sm">
                                {{ $item->stok }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-center">
                            @if(in_array($item->id, $requestedBarangIds))
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span>
                                On Going
                            </span>
                            @elseif($item->stok == 0)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                Habis
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-medium">
                                <span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span>
                                Rendah
                            </span>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center justify-center gap-2">
                                @if(!in_array($item->id, $requestedBarangIds))
                                <form method="POST" action="{{ route('dashboard.peringatan.request-stok', $item) }}">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-1.5 px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        Request
                                    </button>
                                </form>
                                @else
                                <span class="text-xs text-gray-400">Email terkirim</span>
                                @endif
                                <a href="{{ route('dashboard.stok.edit', $item) }}" class="px-3 py-1.5 border border-gray-200 hover:bg-gray-50 text-gray-600 text-xs rounded-lg transition-colors">Update Stok</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="bg-green-50 border border-green-200 rounded-2xl p-6 text-center text-green-700">
        <svg class="w-10 h-10 mx-auto mb-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="font-semibold">Semua stok dalam kondisi aman!</p>
        <p class="text-sm text-green-600 mt-1">Tidak ada barang dengan stok ≤ {{ $threshold }} unit</p>
    </div>
    @endif
</div>

<!-- Request Section -->
<div>
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-3">
            <h2 class="text-base font-semibold text-gray-800">Permintaan Barang</h2>
            @if($requests->where('status','Request')->count() > 0)
            <span class="px-2.5 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-semibold">{{ $requests->where('status','Request')->count() }} baru</span>
            @endif
        </div>
    </div>

    @if($requests->isNotEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Barang</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Jumlah</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Keterangan</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($requests as $req)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="font-medium text-gray-800">{{ $req->nama_barang }}</div>
                            @if($req->type)<div class="text-xs text-gray-400">{{ $req->type }}</div>@endif
                        </td>
                        <td class="px-4 py-4 text-center font-semibold text-gray-700">{{ $req->jumlah }}</td>
                        <td class="px-4 py-4 text-gray-500 text-xs max-w-xs truncate">{{ $req->deskripsi ?: '-' }}</td>
                        <td class="px-4 py-4 text-center">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium
                                {{ $req->status === 'Request' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $req->status === 'Request' ? 'bg-yellow-500' : 'bg-blue-500' }}"></span>
                                {{ $req->status }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-center text-xs text-gray-400">{{ $req->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-4">
                            <div class="flex items-center justify-center gap-2">
                                @if($req->status === 'Request')
                                <form method="POST" action="{{ route('dashboard.peringatan.send', $req) }}">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium rounded-lg transition-colors">
                                        Kirim Email
                                    </button>
                                </form>
                                @endif
                                <form method="POST" action="{{ route('dashboard.peringatan.done', $req) }}" onsubmit="return confirm('Tandai selesai? Item akan dihapus dari list.')">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1.5 bg-green-500 hover:bg-green-600 text-white text-xs font-medium rounded-lg transition-colors">
                                        Selesai
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="bg-slate-50 border border-gray-200 rounded-2xl p-6 text-center text-gray-400">
        <p>Tidak ada permintaan barang aktif.</p>
    </div>
    @endif
</div>
@endsection

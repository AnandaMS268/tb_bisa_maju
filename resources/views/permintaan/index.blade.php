@extends('layouts.dashboard')
@section('title', 'Permintaan Barang')
@section('subtitle', 'Form permintaan & riwayat')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form -->
    <div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">
            <h3 class="font-semibold text-gray-800 mb-5">Buat Permintaan Baru</h3>
            <form method="POST" action="{{ route('dashboard.permintaan.store') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none @error('nama_barang') border-red-400 @enderror"
                               placeholder="Nama barang yang diminta">
                        @error('nama_barang')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tipe/Kategori</label>
                        <input type="text" name="type" value="{{ old('type') }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none"
                               placeholder="Semen, Bata, dll.">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Jumlah <span class="text-red-500">*</span></label>
                        <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" required min="1"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none @error('jumlah') border-red-400 @enderror">
                        @error('jumlah')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
                        <textarea name="deskripsi" rows="3"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none resize-none"
                               placeholder="Keterangan tambahan...">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>
                <button type="submit" class="w-full mt-5 py-3 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl transition-colors">
                    Kirim Permintaan
                </button>
                <p class="text-xs text-gray-400 text-center mt-2">Notifikasi email akan dikirim ke owner</p>
            </form>
        </div>
    </div>

    <!-- History -->
    <div class="lg:col-span-2">
        <h3 class="font-semibold text-gray-800 mb-4">Riwayat Permintaan</h3>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase">Barang</th>
                            <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase">Qty</th>
                            <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase">Sumber</th>
                            <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($requests as $req)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-800">{{ $req->nama_barang }}</div>
                                @if($req->type)<div class="text-xs text-gray-400">{{ $req->type }}</div>@endif
                                @if($req->deskripsi)<div class="text-xs text-gray-500 mt-0.5 italic">{{ Str::limit($req->deskripsi, 50) }}</div>@endif
                            </td>
                            <td class="px-4 py-4 text-center font-semibold">{{ $req->jumlah }}</td>
                            <td class="px-4 py-4 text-center">
                                @if($req->source === 'publik')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700">Pembeli</span>
                                @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Internal</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium
                                    {{ $req->status === 'Request' ? 'bg-yellow-100 text-yellow-700' : ($req->status === 'On Going' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700') }}">
                                    {{ $req->status }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-xs text-gray-400">{{ $req->tanggal->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-gray-400">
                                <p>Belum ada permintaan barang.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($requests->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">{{ $requests->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('content')
<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Barang</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($totalBarang) }}</p>
                <p class="text-xs text-gray-400 mt-1">Jenis produk</p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-500">Stok Rendah</p>
                <p class="text-3xl font-bold {{ $stokRendah > 0 ? 'text-red-600' : 'text-gray-800' }} mt-1">{{ $stokRendah }}</p>
                <p class="text-xs {{ $stokRendah > 0 ? 'text-red-400' : 'text-gray-400' }} mt-1">Perlu restock</p>
            </div>
            <div class="w-12 h-12 {{ $stokRendah > 0 ? 'bg-red-50' : 'bg-gray-50' }} rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 {{ $stokRendah > 0 ? 'text-red-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>
        @if($stokRendah > 0)
        <a href="{{ route('dashboard.peringatan.index') }}" class="mt-3 text-xs text-red-500 hover:text-red-700 flex items-center gap-1">
            Lihat Peringatan →
        </a>
        @endif
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-500">Penjualan Hari Ini</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($transaksiHari, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $transaksiCount }} transaksi</p>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <a href="{{ route('dashboard.transaksi.index') }}" class="mt-3 text-xs text-green-600 hover:text-green-800 flex items-center gap-1">
            Kelola Transaksi →
        </a>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-500">Request Pending</p>
                <p class="text-3xl font-bold {{ $pendingRequest > 0 ? 'text-orange-600' : 'text-gray-800' }} mt-1">{{ $pendingRequest }}</p>
                <p class="text-xs text-gray-400 mt-1">Permintaan barang</p>
            </div>
            <div class="w-12 h-12 {{ $pendingRequest > 0 ? 'bg-orange-50' : 'bg-gray-50' }} rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 {{ $pendingRequest > 0 ? 'text-orange-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Log -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
        <div class="space-y-2">
            <a href="{{ route('dashboard.transaksi.create') }}" class="flex items-center gap-3 p-3 rounded-xl bg-green-50 hover:bg-green-100 text-green-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span class="font-medium text-sm">Buat Transaksi Baru</span>
            </a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('dashboard.stok.create') }}" class="flex items-center gap-3 p-3 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span class="font-medium text-sm">Tambah Barang</span>
            </a>
            <a href="{{ route('dashboard.peringatan.index') }}" class="flex items-center gap-3 p-3 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span class="font-medium text-sm">Cek Peringatan Stok</span>
            </a>
            @endif
            @if(auth()->user()->isManager())
            <a href="{{ route('dashboard.saldo.index') }}" class="flex items-center gap-3 p-3 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                <span class="font-medium text-sm">Lihat Saldo</span>
            </a>
            @endif
            <a href="{{ route('dashboard.permintaan.index') }}" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span class="font-medium text-sm">Permintaan Barang</span>
            </a>
        </div>
    </div>

    <!-- Activity Log -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Aktivitas Terbaru</h3>
        </div>
        @if($recentLog->isNotEmpty())
        <div class="space-y-3">
            @foreach($recentLog as $log)
            <div class="flex items-start gap-3 py-2 border-b border-gray-50 last:border-0">
                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center flex-shrink-0 text-xs font-bold text-slate-500">
                    {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-700">{{ $log->aksi }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $log->user->name ?? 'Sistem' }} • {{ $log->timestamp->diffForHumans() }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-gray-400">
            <svg class="w-10 h-10 mx-auto mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p class="text-sm">Belum ada aktivitas</p>
        </div>
        @endif
    </div>
</div>
@endsection

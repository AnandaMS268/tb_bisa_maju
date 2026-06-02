@extends('layouts.dashboard')
@section('title', 'Laporan & Summary')
@section('subtitle', 'Halaman dilindungi password')

@section('content')
<div class="flex items-center justify-center min-h-64">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-sm w-full text-center">
        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Halaman Dilindungi</h3>
        <p class="text-sm text-gray-500 mb-6">Masukkan password khusus untuk mengakses laporan keuangan.</p>
        <form method="POST" action="{{ route('dashboard.summary.unlock') }}">
            @csrf
            <div class="mb-4">
                <input type="password" name="password" required autofocus
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm text-center focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none @error('password') border-red-400 @enderror"
                       placeholder="Masukkan password">
                @error('password')<p class="mt-2 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full py-3 bg-slate-800 hover:bg-slate-700 text-white font-medium rounded-xl transition-colors">Buka Akses</button>
        </form>
    </div>
</div>
@endsection

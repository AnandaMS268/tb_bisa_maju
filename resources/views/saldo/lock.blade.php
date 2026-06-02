@extends('layouts.dashboard')
@section('title', 'Saldo & Keuangan')
@section('subtitle', 'Halaman dilindungi password')

@section('content')
<div class="flex items-center justify-center min-h-64">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-sm w-full text-center">
        <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Halaman Saldo Dilindungi</h3>
        <p class="text-sm text-gray-500 mb-6">Masukkan password khusus untuk mengakses data keuangan.</p>
        <form method="POST" action="{{ route('dashboard.saldo.unlock') }}">
            @csrf
            <div class="mb-4">
                <input type="password" name="password" required autofocus
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm text-center focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none @error('password') border-red-400 @enderror"
                       placeholder="Masukkan password">
                @error('password')<p class="mt-2 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full py-3 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl transition-colors">Buka Akses</button>
        </form>
    </div>
</div>
@endsection

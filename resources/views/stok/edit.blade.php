@extends('layouts.dashboard')
@section('title', 'Edit Barang')
@section('subtitle', 'Edit: ' . $barang->nama_barang)

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('dashboard.stok.update', $barang) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none @error('nama_barang') border-red-400 @enderror">
                        @error('nama_barang')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori</label>
                        <input type="text" name="kategori" value="{{ old('kategori', $barang->kategori) }}" list="kategoriList"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none">
                        <datalist id="kategoriList">
                            @foreach($kategori as $k)<option value="{{ $k }}">@endforeach
                        </datalist>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}" required min="0"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none @error('stok') border-red-400 @enderror">
                        @error('stok')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga Beli (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="harga_beli" value="{{ old('harga_beli', $barang->harga_beli) }}" required min="0"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none @error('harga_beli') border-red-400 @enderror">
                        @error('harga_beli')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="harga_jual" value="{{ old('harga_jual', $barang->harga_jual) }}" required min="0"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none @error('harga_jual') border-red-400 @enderror">
                        @error('harga_jual')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Biaya Admin (Rp)</label>
                        <input type="number" name="biaya_admin" value="{{ old('biaya_admin', 0) }}" min="0"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none">
                        <p class="text-xs text-gray-400 mt-1">Isi jika ada biaya tambahan saat penambahan stok. Diabaikan jika stok tidak bertambah.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Gambar Barang</label>
                        @if($barang->gambar)
                        <div class="flex items-center gap-4 mb-3">
                            <img src="{{ asset('storage/' . $barang->gambar) }}" class="h-20 w-20 object-cover rounded-xl border border-gray-200" alt="">
                            <span class="text-xs text-gray-500">Gambar saat ini</span>
                        </div>
                        @endif
                        <input type="file" name="gambar" accept="image/*" id="gambarInput" onchange="previewImage(this)"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:bg-amber-50 file:text-amber-700 file:font-medium hover:file:bg-amber-100 cursor-pointer">
                        <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah gambar</p>
                        <div id="imgPreview" class="hidden mt-3">
                            <img id="previewImg" src="" alt="Preview" class="h-32 w-32 object-cover rounded-xl border border-gray-200">
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex gap-3 mt-6 pt-5 border-t border-gray-100">
                <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl transition-colors">Update Barang</button>
                <a href="{{ route('dashboard.stok.index') }}" class="px-6 py-3 border border-gray-200 text-gray-600 hover:bg-gray-50 rounded-xl transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const preview = document.getElementById('imgPreview');
        const img = document.getElementById('previewImg');
        img.src = URL.createObjectURL(input.files[0]);
        preview.classList.remove('hidden');
    }
}
</script>
@endpush

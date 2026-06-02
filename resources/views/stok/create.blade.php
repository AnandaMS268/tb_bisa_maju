@extends('layouts.dashboard')
@section('title', 'Tambah Barang')
@section('subtitle', 'Tambah produk baru ke inventaris')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('dashboard.stok.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none @error('nama_barang') border-red-400 @enderror"
                               placeholder="Contoh: Semen Portland 50kg">
                        @error('nama_barang')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori</label>
                        <input type="text" name="kategori" value="{{ old('kategori') }}" list="kategoriList"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none"
                               placeholder="Semen, Bata, Pasir...">
                        <datalist id="kategoriList">
                            @foreach($kategori as $k)<option value="{{ $k }}">@endforeach
                        </datalist>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok Awal <span class="text-red-500">*</span></label>
                        <input type="number" name="stok" value="{{ old('stok', 0) }}" required min="0"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none @error('stok') border-red-400 @enderror">
                        @error('stok')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga Beli (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="harga_beli" value="{{ old('harga_beli', 0) }}" required min="0"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none @error('harga_beli') border-red-400 @enderror">
                        @error('harga_beli')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="harga_jual" value="{{ old('harga_jual', 0) }}" required min="0"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none @error('harga_jual') border-red-400 @enderror">
                        @error('harga_jual')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        <p class="text-xs text-gray-400 mt-1">Harus lebih besar dari harga beli</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Biaya Admin (Rp)</label>
                        <input type="number" name="biaya_admin" value="{{ old('biaya_admin', 0) }}" min="0"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none">
                        <p class="text-xs text-gray-400 mt-1">Biaya tambahan saat pembelian stok</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Gambar Barang</label>
                        <input type="file" name="gambar" accept="image/*" id="gambarInput" onchange="previewImage(this)"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:bg-amber-50 file:text-amber-700 file:font-medium hover:file:bg-amber-100 cursor-pointer @error('gambar') border border-red-400 rounded-xl @enderror">
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP. Maks. 2MB</p>
                        @error('gambar')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        <div id="imgPreview" class="hidden mt-3">
                            <img id="previewImg" src="" alt="Preview" class="h-32 w-32 object-cover rounded-xl border border-gray-200">
                        </div>
                    </div>
                </div>
                <!-- Margin Preview -->
                <div id="marginPreview" class="hidden bg-green-50 border border-green-200 rounded-xl p-4 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Margin/Profit:</span>
                        <span id="marginValue" class="font-bold text-green-700"></span>
                    </div>
                </div>
            </div>
            <div class="flex gap-3 mt-6 pt-5 border-t border-gray-100">
                <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl transition-colors">Simpan Barang</button>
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
function updateMargin() {
    const beli = parseInt(document.querySelector('[name=harga_beli]').value) || 0;
    const jual = parseInt(document.querySelector('[name=harga_jual]').value) || 0;
    const div = document.getElementById('marginPreview');
    if (beli > 0 && jual > 0) {
        const margin = jual - beli;
        const pct = ((margin / beli) * 100).toFixed(1);
        document.getElementById('marginValue').textContent = `Rp ${margin.toLocaleString('id-ID')} (${pct}%)`;
        div.classList.remove('hidden');
        div.className = jual > beli ? 'bg-green-50 border border-green-200 rounded-xl p-4 text-sm' : 'bg-red-50 border border-red-200 rounded-xl p-4 text-sm';
        document.getElementById('marginValue').className = jual > beli ? 'font-bold text-green-700' : 'font-bold text-red-700';
    } else { div.classList.add('hidden'); }
}
document.querySelector('[name=harga_beli]').addEventListener('input', updateMargin);
document.querySelector('[name=harga_jual]').addEventListener('input', updateMargin);
</script>
@endpush

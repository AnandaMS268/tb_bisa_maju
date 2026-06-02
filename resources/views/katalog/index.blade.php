@extends('layouts.app')
@section('title', 'Katalog Barang — ' . env('STORE_NAME','Toko Bangunan Bisa Maju'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header -->
    <div class="flex items-start justify-between mb-8 gap-4 flex-wrap">
        <div>
            <h1 class="font-serif text-3xl font-bold text-primary">Katalog Barang</h1>
            <p class="text-gray-500 mt-1">{{ $barang->total() }} produk tersedia</p>
        </div>
        <button onclick="openRequestModal()" class="flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-medium rounded-xl hover:bg-primary-light transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Request Barang
        </button>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-5 py-3.5 rounded-xl text-sm flex items-center gap-2">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
    @endif

    <!-- Search & Filter -->
    <form method="GET" action="{{ route('katalog') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="lg:col-span-2">
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Cari Barang</label>
                <div class="relative">
                    <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama barang..." class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Kategori</label>
                <select name="kategori" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $kat)<option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Urutkan</label>
                <select name="sort" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none bg-white">
                    <option value="">A — Z</option>
                    <option value="harga_asc" {{ request('sort') === 'harga_asc' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="harga_desc" {{ request('sort') === 'harga_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                    <option value="terbaru" {{ request('sort') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                </select>
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-4">
            @if(request()->hasAny(['search','kategori','sort']))
            <a href="{{ route('katalog') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800 border border-gray-200 rounded-lg hover:bg-gray-50">Reset</a>
            @endif
            <button type="submit" class="px-5 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-light transition-colors">Cari</button>
        </div>
    </form>

    <!-- Products Grid -->
    @if($barang->isNotEmpty())
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @foreach($barang as $item)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-200 group flex flex-col">
            <div class="aspect-video bg-gradient-to-br from-slate-100 to-slate-200 overflow-hidden">
                @if($item->gambar)
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                @endif
            </div>
            <div class="p-4 flex flex-col flex-1">
                @if($item->kategori)<span class="text-xs text-accent font-medium">{{ $item->kategori }}</span>@endif
                <h3 class="font-semibold text-gray-800 mt-1 text-sm flex-1">{{ $item->nama_barang }}</h3>
                <div class="flex items-end justify-between mt-3">
                    <div>
                        <div class="text-lg font-bold text-primary">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</div>
                        <div class="text-xs text-gray-400">Terjual: {{ (int) ($item->total_terjual ?? 0) }} unit</div>
                    </div>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="https://wa.me/{{ env('WHATSAPP_NUMBER','6281234567890') }}?text={{ urlencode('Halo, saya ingin memesan ' . $item->nama_barang . ' sebanyak 1 dari ' . env('STORE_NAME','Toko Bangunan Bisa Maju')) }}"
                       target="_blank"
                       class="flex items-center justify-center gap-1.5 bg-green-500 hover:bg-green-600 text-white text-xs px-3 py-2 rounded-lg transition-colors">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Pesan
                    </a>
                    <button onclick="copyOrder('{{ $item->nama_barang }}')" class="flex items-center justify-center gap-1.5 border border-gray-200 hover:bg-gray-50 text-gray-600 text-xs px-3 py-2 rounded-lg transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        Salin
                    </button>
                </div>
                <button onclick="openRequestModal('{{ $item->id }}', '{{ addslashes($item->nama_barang) }}')"
                        class="mt-2 w-full flex items-center justify-center gap-1.5 border border-primary/30 hover:bg-primary/5 text-primary text-xs px-3 py-2 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    Request Barang
                </button>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-8">{{ $barang->links() }}</div>
    @else
    <div class="text-center py-20 text-gray-400">
        <svg class="w-16 h-16 mx-auto mb-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        <p class="text-lg font-medium">Produk tidak ditemukan</p>
        <p class="text-sm mt-1">Coba kata kunci yang berbeda</p>
        <a href="{{ route('katalog') }}" class="mt-4 inline-block text-primary hover:underline text-sm">Reset filter</a>
    </div>
    @endif
</div>

<!-- Modal Request Barang -->
<div id="requestModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeRequestModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg font-bold text-gray-800">Request Barang</h2>
            <button onclick="closeRequestModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form method="POST" action="{{ route('request.barang') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="source" value="publik">
            <input type="hidden" name="id_barang" id="modalIdBarang">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Barang <span class="text-red-500">*</span></label>
                <input type="text" name="nama_barang" id="modalNamaBarang" required
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none"
                       placeholder="Nama barang yang diinginkan">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Jumlah <span class="text-red-500">*</span></label>
                <input type="number" name="jumlah" min="1" value="1" required
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Keterangan / No. HP</label>
                <textarea name="deskripsi" rows="3"
                          class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none resize-none"
                          placeholder="Contoh: No. HP 08123456789, warna tertentu, ukuran, dll."></textarea>
            </div>
            <button type="submit" class="w-full py-3 bg-primary hover:bg-primary-light text-white font-medium rounded-xl transition-colors text-sm">
                Kirim Request
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyOrder(name) {
    const text = `Halo, saya ingin memesan ${name} sebanyak 1 dari {{ env('STORE_NAME','Toko Bangunan Bisa Maju') }}.`;
    navigator.clipboard.writeText(text).then(() => alert('Teks pesanan disalin!'));
}

function openRequestModal(idBarang = '', namaBarang = '') {
    document.getElementById('modalIdBarang').value = idBarang;
    document.getElementById('modalNamaBarang').value = namaBarang;
    document.getElementById('modalNamaBarang').readOnly = namaBarang !== '';
    const modal = document.getElementById('requestModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeRequestModal() {
    const modal = document.getElementById('requestModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeRequestModal();
});
</script>
@endpush

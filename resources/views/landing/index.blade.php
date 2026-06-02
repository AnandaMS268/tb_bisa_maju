@extends('layouts.app')
@section('title', env('STORE_NAME','Toko Bangunan Bisa Maju') . ' — Material Bangunan Berkualitas')

@section('content')
<!-- Hero -->
<section class="relative min-h-[90vh] flex items-center overflow-hidden bg-gradient-to-br from-primary via-primary-light to-slate-700">
    <div class="absolute inset-0 opacity-10" style="background-image:url('data:image/svg+xml,<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"60\" height=\"60\"><path d=\"M0 0h30v30H0zM30 30h30v30H30z\" fill=\"%23fff\" opacity=\".5\"/></svg>');"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="text-white">
                <div class="inline-flex items-center gap-2 bg-accent/20 border border-accent/30 rounded-full px-4 py-1.5 text-accent text-sm font-medium mb-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Terpercaya & Berkualitas
                </div>
                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Material Bangunan<br><span class="text-accent">Terbaik</span> untuk<br>Proyek Anda
                </h1>
                <p class="text-white/80 text-lg mb-8 leading-relaxed">
                    {{ env('STORE_NAME','Toko Bangunan Bisa Maju') }} menyediakan berbagai material bangunan berkualitas tinggi dengan harga terjangkau. Dipercaya oleh ratusan pelanggan di seluruh kota.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 bg-accent hover:bg-accent-light text-white px-7 py-3.5 rounded-xl font-semibold transition-colors shadow-lg shadow-accent/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        Lihat Katalog
                    </a>
                    <a href="https://wa.me/{{ env('WHATSAPP_NUMBER','6281234567890') }}" target="_blank" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 text-white px-7 py-3.5 rounded-xl font-semibold transition-colors backdrop-blur-sm">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Hubungi CS
                    </a>
                </div>
                <div class="mt-10 flex items-center gap-8">
                    <div class="text-center"><div class="text-2xl font-bold text-accent">500+</div><div class="text-white/60 text-sm">Produk Tersedia</div></div>
                    <div class="w-px h-10 bg-white/20"></div>
                    <div class="text-center"><div class="text-2xl font-bold text-accent">1000+</div><div class="text-white/60 text-sm">Pelanggan Puas</div></div>
                    <div class="w-px h-10 bg-white/20"></div>
                    <div class="text-center"><div class="text-2xl font-bold text-accent">10+</div><div class="text-white/60 text-sm">Tahun Berpengalaman</div></div>
                </div>
            </div>
            <div class="hidden lg:flex justify-center">
                <div class="relative w-72 h-72">
                    <div class="absolute inset-0 bg-accent/20 rounded-3xl rotate-6"></div>
                    <div class="relative bg-white/10 backdrop-blur border border-white/20 rounded-3xl p-8 flex items-center justify-center">
                        <svg class="w-40 h-40 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Wave -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg"><path d="M0,40 C360,80 1080,0 1440,40 L1440,60 L0,60 Z" fill="#f8fafc"/></svg>
    </div>
</section>

<!-- Stats Bar -->
<section class="bg-slate-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach([['icon'=>'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4','label'=>'Produk Berkualitas','val'=>'100%'],['icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z','label'=>'Layanan Cepat','val'=>'24/7'],['icon'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z','label'=>'Terpercaya','val'=>'Sejak 2015'],['icon'=>'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z','label'=>'Harga Bersaing','val'=>'Terbaik']] as $stat)
            <div class="flex items-center gap-4 bg-white rounded-xl p-4 shadow-sm">
                <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/></svg>
                </div>
                <div>
                    <div class="font-bold text-primary text-lg">{{ $stat['val'] }}</div>
                    <div class="text-gray-500 text-xs">{{ $stat['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-accent font-semibold text-sm uppercase tracking-wide">Produk Pilihan</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-primary mt-2">Barang Terbaru Kami</h2>
            <p class="text-gray-500 mt-3 max-w-xl mx-auto">Material bangunan berkualitas tinggi dengan harga terbaik, siap memenuhi kebutuhan proyek Anda.</p>
        </div>
        @if($featured->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featured as $item)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group">
                <div class="aspect-video bg-gradient-to-br from-slate-100 to-slate-200 overflow-hidden">
                    @if($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_barang }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                    <div class="w-full h-full flex items-center justify-center">
                        <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    @endif
                </div>
                <div class="p-5">
                    @if($item->kategori)<span class="text-xs text-accent font-medium">{{ $item->kategori }}</span>@endif
                    <h3 class="font-semibold text-gray-800 mt-1 text-base">{{ $item->nama_barang }}</h3>
                    <div class="flex items-center justify-between mt-3">
                        <div>
                            <span class="text-xl font-bold text-primary">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</span>
                            <span class="text-xs text-gray-400 block">Terjual: {{ (int) ($item->total_terjual ?? 0) }} unit</span>
                        </div>
                        <a href="https://wa.me/{{ env('WHATSAPP_NUMBER','6281234567890') }}?text={{ urlencode('Halo, saya ingin memesan ' . $item->nama_barang . ' sebanyak 1 dari ' . env('STORE_NAME','Toko Bangunan Bisa Maju')) }}"
                           target="_blank"
                           class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white text-sm px-4 py-2 rounded-lg transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            Pesan
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 border-2 border-primary text-primary hover:bg-primary hover:text-white px-7 py-3 rounded-xl font-semibold transition-colors">
                Lihat Semua Produk
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        @else
        <div class="text-center py-16 text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            <p>Belum ada produk tersedia.</p>
        </div>
        @endif
    </div>
</section>

<!-- About -->
<section id="about" class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-accent font-semibold text-sm uppercase tracking-wide">Tentang Kami</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-primary mt-2 mb-6">{{ env('STORE_NAME','Toko Bangunan Bisa Maju') }}</h2>
                <p class="text-gray-600 leading-relaxed mb-4">Kami adalah toko bahan bangunan yang berpengalaman lebih dari 10 tahun dalam menyediakan material konstruksi berkualitas tinggi. Dengan komitmen penuh terhadap kepuasan pelanggan, kami menawarkan berbagai produk pilihan dari merek-merek terpercaya.</p>
                <p class="text-gray-600 leading-relaxed mb-6">Dari semen, bata, pasir, besi, cat, hingga pipa dan aksesori bangunan — semua tersedia lengkap di satu tempat dengan harga yang bersaing.</p>
                <ul class="space-y-3">
                    @foreach(['Produk lengkap dan berkualitas tinggi','Harga kompetitif dan transparan','Layanan konsultasi gratis','Pengiriman cepat ke lokasi Anda','Tim berpengalaman dan ramah'] as $point)
                    <li class="flex items-center gap-3 text-gray-700">
                        <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        {{ $point }}
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-primary rounded-2xl p-6 text-white col-span-2">
                    <div class="text-3xl font-bold text-accent mb-1">{{ \App\Models\Barang::count() }}+</div>
                    <div class="text-white/70">Produk Tersedia di Katalog</div>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="w-10 h-10 bg-accent/10 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    </div>
                    <div class="font-semibold text-gray-800 text-sm">Lokasi</div>
                    <div class="text-gray-500 text-xs mt-1">{{ env('STORE_ADDRESS','Jl. Contoh No. 123') }}</div>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div class="font-semibold text-gray-800 text-sm">Telepon</div>
                    <div class="text-gray-500 text-xs mt-1">{{ env('STORE_PHONE','08123456789') }}</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Request Barang -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-accent font-semibold text-sm uppercase tracking-wide">Request Barang</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-primary mt-2 mb-4">Tidak Menemukan yang Anda Cari?</h2>
                <p class="text-gray-600 leading-relaxed mb-6">Sampaikan kebutuhan Anda kepada kami. Tim kami akan segera menindaklanjuti permintaan barang Anda secepatnya.</p>
                <ul class="space-y-3">
                    @foreach(['Permintaan diproses dalam 1x24 jam','Notifikasi langsung ke pemilik toko','Gratis konsultasi kebutuhan material'] as $point)
                    <li class="flex items-center gap-3 text-gray-700">
                        <div class="w-5 h-5 bg-accent/10 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-3 h-3 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        {{ $point }}
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                @if(session('success'))
                <div class="mb-5 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
                @endif
                <h3 class="font-semibold text-gray-800 mb-5">Form Request Barang</h3>
                <form method="POST" action="{{ route('request.barang') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="source" value="publik">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none @error('nama_barang') border-red-400 @enderror"
                               placeholder="Nama barang yang diinginkan">
                        @error('nama_barang')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Jumlah <span class="text-red-500">*</span></label>
                        <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" required
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none @error('jumlah') border-red-400 @enderror">
                        @error('jumlah')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Keterangan / No. HP</label>
                        <textarea name="deskripsi" rows="3"
                                  class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none resize-none"
                                  placeholder="Contoh: No. HP 08123456789, spesifikasi, ukuran, dll.">{{ old('deskripsi') }}</textarea>
                    </div>
                    <button type="submit" class="w-full py-3 bg-primary hover:bg-primary-light text-white font-semibold rounded-xl transition-colors">
                        Kirim Request
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-16 bg-gradient-to-r from-primary to-primary-light text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="font-serif text-3xl sm:text-4xl font-bold mb-4">Siap Membangun Impian Anda?</h2>
        <p class="text-white/70 text-lg mb-8">Hubungi kami sekarang dan dapatkan penawaran terbaik untuk kebutuhan material bangunan Anda.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 bg-accent hover:bg-accent-light text-white px-8 py-3.5 rounded-xl font-semibold transition-colors">
                Cek Katalog Lengkap
            </a>
            <a href="https://wa.me/{{ env('WHATSAPP_NUMBER','6281234567890') }}" target="_blank" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/30 text-white px-8 py-3.5 rounded-xl font-semibold transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Chat WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection

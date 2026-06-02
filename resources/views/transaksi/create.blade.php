@extends('layouts.dashboard')
@section('title', 'Buat Transaksi')
@section('subtitle', 'Input penjualan baru')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left: Add Items -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Tambah Barang</h3>
            <div class="flex gap-3 mb-4">
                <div class="flex-1">
                    <select id="barangSelect" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none bg-white">
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $b)
                        <option value="{{ $b->id }}" data-nama="{{ $b->nama_barang }}" data-harga="{{ $b->harga_jual }}" data-stok="{{ $b->stok }}">
                            {{ $b->nama_barang }} — Rp {{ number_format($b->harga_jual, 0, ',', '.') }} (Stok: {{ $b->stok }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="w-28">
                    <input type="number" id="jumlahInput" min="1" value="1" placeholder="Qty"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none">
                </div>
                <button onclick="addItem()" class="px-4 py-3 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-medium transition-colors text-sm whitespace-nowrap">
                    + Tambah
                </button>
            </div>
            <div id="errorMsg" class="hidden text-sm text-red-500 mb-3"></div>

            <!-- Cart Items -->
            <div id="cartItems" class="space-y-2">
                <div id="emptyCart" class="text-center py-8 text-gray-400 text-sm">
                    <svg class="w-10 h-10 mx-auto mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4"/></svg>
                    Belum ada barang dipilih
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Summary & Submit -->
    <div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">
            <h3 class="font-semibold text-gray-800 mb-4">Ringkasan</h3>
            <div id="summaryList" class="space-y-2 mb-4 text-sm text-gray-600 min-h-10">
                <p class="text-gray-400 text-xs">Tambah barang dulu...</p>
            </div>
            <div class="border-t border-gray-100 pt-4 mb-5">
                <div class="flex justify-between items-center">
                    <span class="font-semibold text-gray-700">Total:</span>
                    <span id="totalDisplay" class="text-xl font-bold text-green-600">Rp 0</span>
                </div>
            </div>
            <form id="transaksiForm" method="POST" action="{{ route('dashboard.transaksi.store') }}">
                @csrf
                <div id="formInputs"></div>
                <button type="submit" id="submitBtn" disabled
                        class="w-full py-3 bg-green-500 hover:bg-green-600 disabled:bg-gray-200 disabled:cursor-not-allowed text-white font-semibold rounded-xl transition-colors">
                    Selesaikan Transaksi
                </button>
            </form>
            <a href="{{ route('dashboard.transaksi.index') }}" class="block text-center mt-3 text-sm text-gray-500 hover:text-gray-700">Batal</a>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
let cart = [];

const barangData = {
    @foreach($barang as $b)
    {{ $b->id }}: { nama: '{{ addslashes($b->nama_barang) }}', harga: {{ $b->harga_jual }}, stok: {{ $b->stok }} },
    @endforeach
};

function addItem() {
    const select = document.getElementById('barangSelect');
    const jumlahInput = document.getElementById('jumlahInput');
    const id = parseInt(select.value);
    const jumlah = parseInt(jumlahInput.value);
    const err = document.getElementById('errorMsg');

    if (!id) { showErr('Pilih barang terlebih dahulu.'); return; }
    if (!jumlah || jumlah < 1) { showErr('Jumlah minimal 1.'); return; }

    const b = barangData[id];
    const existing = cart.find(i => i.id === id);
    const totalQty = (existing ? existing.jumlah : 0) + jumlah;

    if (totalQty > b.stok) { showErr(`Stok tidak mencukupi. Tersedia: ${b.stok}`); return; }

    err.classList.add('hidden');

    if (existing) {
        existing.jumlah = totalQty;
        existing.subtotal = totalQty * b.harga;
    } else {
        cart.push({ id, nama: b.nama, harga: b.harga, jumlah, subtotal: jumlah * b.harga });
    }

    jumlahInput.value = 1;
    select.value = '';
    renderCart();
}

function removeItem(id) {
    cart = cart.filter(i => i.id !== id);
    renderCart();
}

function showErr(msg) {
    const err = document.getElementById('errorMsg');
    err.textContent = msg;
    err.classList.remove('hidden');
    setTimeout(() => err.classList.add('hidden'), 3000);
}

function renderCart() {
    const container = document.getElementById('cartItems');
    const emptyCart = document.getElementById('emptyCart');
    const summary = document.getElementById('summaryList');
    const inputs = document.getElementById('formInputs');
    const submitBtn = document.getElementById('submitBtn');
    let total = 0;

    if (cart.length === 0) {
        container.innerHTML = '';
        container.appendChild(emptyCart);
        emptyCart.style.display = '';
        summary.innerHTML = '<p class="text-gray-400 text-xs">Tambah barang dulu...</p>';
        document.getElementById('totalDisplay').textContent = 'Rp 0';
        inputs.innerHTML = '';
        submitBtn.disabled = true;
        return;
    }

    emptyCart.style.display = 'none';
    let cartHTML = '', summaryHTML = '', inputsHTML = '';

    cart.forEach((item, idx) => {
        total += item.subtotal;
        cartHTML += `
            <div class="flex items-center justify-between bg-slate-50 rounded-xl p-3">
                <div class="flex-1">
                    <p class="font-medium text-sm text-gray-800">${item.nama}</p>
                    <p class="text-xs text-gray-500">Rp ${item.harga.toLocaleString('id-ID')} × ${item.jumlah} = <span class="font-semibold text-gray-700">Rp ${item.subtotal.toLocaleString('id-ID')}</span></p>
                </div>
                <button onclick="removeItem(${item.id})" class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors ml-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>`;
        summaryHTML += `<div class="flex justify-between"><span>${item.nama} ×${item.jumlah}</span><span class="font-medium">Rp ${item.subtotal.toLocaleString('id-ID')}</span></div>`;
        inputsHTML += `<input type="hidden" name="items[${idx}][id_barang]" value="${item.id}"><input type="hidden" name="items[${idx}][jumlah]" value="${item.jumlah}">`;
    });

    container.innerHTML = cartHTML;
    summary.innerHTML = summaryHTML;
    inputs.innerHTML = inputsHTML;
    document.getElementById('totalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
    submitBtn.disabled = false;
}
</script>
@endpush

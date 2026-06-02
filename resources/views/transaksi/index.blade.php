@extends('layouts.dashboard')
@section('title', 'Transaksi')
@section('subtitle', 'Kelola transaksi penjualan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <form method="GET" action="{{ route('dashboard.transaksi.index') }}" class="flex items-center gap-2">
        <label class="text-sm text-gray-600 font-medium">Tanggal:</label>
        <input type="date" name="tanggal" value="{{ $date }}" onchange="this.form.submit()"
               class="px-3 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 outline-none">
    </form>
    <div class="flex gap-3">
        <button onclick="akhiriTransaksi()" class="flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Akhiri Transaksi Hari Ini
        </button>
        <a href="{{ route('dashboard.transaksi.create') }}" class="flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Transaksi Baru
        </a>
    </div>
</div>

<!-- Summary Card -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
        <p class="text-sm text-gray-500">Total Transaksi</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ $transaksi->count() }}</p>
    </div>
    <div class="bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl p-4 text-white sm:col-span-2">
        <p class="text-sm text-white/80">Total Pendapatan — {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</p>
        <p class="text-3xl font-bold mt-1">Rp {{ number_format($totalHari, 0, ',', '.') }}</p>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">#</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Waktu</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Kasir</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Item</th>
                    <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($transaksi as $t)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4 text-gray-500 font-mono text-xs">#{{ $t->id }}</td>
                    <td class="px-4 py-4 text-gray-600">{{ $t->tanggal->format('H:i') }}</td>
                    <td class="px-4 py-4 text-gray-700">{{ $t->user->name ?? '-' }}</td>
                    <td class="px-4 py-4">
                        <div class="space-y-0.5">
                            @foreach($t->details as $d)
                            <div class="text-xs text-gray-600">
                                {{ $d->barang->nama_barang ?? '?' }} × {{ $d->jumlah }}
                                <span class="text-gray-400 ml-1">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-5 py-4 text-right font-semibold text-gray-800">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-12 text-center text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <p>Belum ada transaksi pada tanggal ini</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Akhiri Transaksi -->
<div id="akhiriModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Ringkasan Transaksi Hari Ini</h3>
        <p id="modalDate" class="text-sm text-gray-500 mb-4"></p>
        <div class="bg-slate-50 rounded-xl p-4 mb-4">
            <div class="flex justify-between text-sm mb-2">
                <span class="text-gray-500">Total Transaksi</span>
                <span id="modalCount" class="font-semibold text-gray-800"></span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Total Pendapatan</span>
                <span id="modalTotal" class="font-bold text-green-600 text-lg"></span>
            </div>
        </div>
        <p class="text-xs text-gray-400 mb-5">Transaksi telah dicatat. Klik OK untuk menutup.</p>
        <button onclick="closeModal()" class="w-full py-3 bg-slate-800 hover:bg-slate-700 text-white font-medium rounded-xl transition-colors">OK</button>
    </div>
</div>
@endsection
@push('scripts')
<script>
async function akhiriTransaksi() {
    const res = await fetch('{{ route("dashboard.transaksi.akhiri") }}', {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json'}
    });
    const data = await res.json();
    if (data.success) {
        document.getElementById('modalDate').textContent = data.tanggal;
        document.getElementById('modalCount').textContent = data.count + ' transaksi';
        document.getElementById('modalTotal').textContent = 'Rp ' + data.total.toLocaleString('id-ID');
        document.getElementById('akhiriModal').classList.remove('hidden');
    }
}
function closeModal() {
    document.getElementById('akhiriModal').classList.add('hidden');
    location.reload();
}
</script>
@endpush

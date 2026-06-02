@extends('layouts.dashboard')
@section('title', 'Saldo & Keuangan')
@section('subtitle', 'Monitor keuangan real-time')

@section('content')
<!-- Saldo Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="bg-gradient-to-r from-slate-700 to-slate-800 rounded-2xl p-5 text-white sm:col-span-2">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-white/70">Saldo Saat Ini</p>
                <p class="text-3xl font-bold mt-1">Rp {{ number_format($currentSaldo, 0, ',', '.') }}</p>
                <p class="text-xs text-white/50 mt-1">Saldo Awal: Rp {{ number_format($saldo->saldo_awal, 0, ',', '.') }}</p>
            </div>
            <button onclick="document.getElementById('setSaldoModal').classList.remove('hidden')"
                    class="p-2 bg-white/10 hover:bg-white/20 rounded-lg transition-colors text-xs">Edit Awal</button>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <p class="text-sm text-gray-500">Total Penjualan</p>
        <p class="text-2xl font-bold text-green-600 mt-1">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-1">Semua waktu</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <p class="text-sm text-gray-500">Laba Bersih</p>
        <p class="text-2xl font-bold {{ $laba >= 0 ? 'text-blue-600' : 'text-red-500' }} mt-1">
            {{ $laba >= 0 ? '+' : '' }}Rp {{ number_format($laba, 0, ',', '.') }}
        </p>
        <p class="text-xs text-gray-400 mt-1">Penjualan – Pengeluaran</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Pengeluaran Form -->
    <div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
                Catat Pengeluaran
            </h3>
            <form method="POST" action="{{ route('dashboard.saldo.pengeluaran') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Barang/Keperluan <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_barang" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-red-400/30 focus:border-red-400 outline-none"
                               placeholder="Nama barang/keperluan">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Jumlah <span class="text-red-500">*</span></label>
                        <input type="number" name="jumlah" id="pengeluaranJumlah" required min="1" value="1" oninput="calcTotal()"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-red-400/30 focus:border-red-400 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga Satuan (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="harga_beli" id="pengeluaranHarga" required min="0" value="0" oninput="calcTotal()"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-red-400/30 focus:border-red-400 outline-none">
                    </div>
                    <div class="bg-red-50 border border-red-100 rounded-xl p-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Total:</span>
                            <span id="totalPengeluaran" class="font-bold text-red-600">Rp 0</span>
                        </div>
                    </div>
                </div>
                <button type="submit" class="w-full mt-4 py-3 bg-red-500 hover:bg-red-600 text-white font-medium rounded-xl transition-colors">
                    Catat Pengeluaran
                </button>
            </form>
        </div>

        <!-- Monthly Chart -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-5">
            <h3 class="font-semibold text-gray-800 mb-4">Penjualan 6 Bulan</h3>
            <div style="height:180px">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Pengeluaran History -->
    <div class="lg:col-span-2">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800">Riwayat Pengeluaran</h3>
            <div class="text-sm text-gray-500">Total: <span class="font-semibold text-red-600">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span></div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase">Nama</th>
                            <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase">Qty</th>
                            <th class="text-right px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase">Satuan</th>
                            <th class="text-right px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase">Total</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($recentPengeluaran as $p)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-800">{{ $p->nama_barang }}</div>
                                <div class="text-xs text-gray-400">{{ $p->user->name ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4 text-center text-gray-600">{{ $p->jumlah }}</td>
                            <td class="px-4 py-4 text-right text-gray-500">Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-right font-semibold text-red-600">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-xs text-gray-400">{{ $p->tanggal->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-400">Belum ada pengeluaran tercatat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($recentPengeluaran->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">{{ $recentPengeluaran->links() }}</div>
            @endif
        </div>
    </div>
</div>

<!-- Set Saldo Awal Modal -->
<div id="setSaldoModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Set Saldo Awal</h3>
        <form method="POST" action="{{ route('dashboard.saldo.set-awal') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Saldo Awal (Rp)</label>
                <input type="number" name="saldo_awal" value="{{ $saldo->saldo_awal }}" required min="0"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 focus:border-amber-400 outline-none">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-3 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl transition-colors">Simpan</button>
                <button type="button" onclick="document.getElementById('setSaldoModal').classList.add('hidden')" class="flex-1 py-3 border border-gray-200 text-gray-600 hover:bg-gray-50 rounded-xl transition-colors">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
function calcTotal() {
    const j = parseInt(document.getElementById('pengeluaranJumlah').value) || 0;
    const h = parseInt(document.getElementById('pengeluaranHarga').value) || 0;
    document.getElementById('totalPengeluaran').textContent = 'Rp ' + (j * h).toLocaleString('id-ID');
}

const monthlyData = @json($monthlyData);
new Chart(document.getElementById('monthlyChart'), {
    type: 'line',
    data: {
        labels: monthlyData.map(d => d.month),
        datasets: [{
            label: 'Penjualan',
            data: monthlyData.map(d => d.income),
            borderColor: '#10b981',
            backgroundColor: 'rgba(16,185,129,0.1)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#10b981',
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID'), font: { size: 10 } } } }
    }
});
</script>
@endpush

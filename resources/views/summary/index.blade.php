@extends('layouts.dashboard')
@section('title', 'Laporan & Summary')
@section('subtitle', 'Analisis keuangan dan penjualan')

@push('styles')
<style>.chart-container{position:relative;height:280px}</style>
@endpush

@section('content')
<!-- Period Filter -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <form method="GET" action="{{ route('dashboard.summary.index') }}" class="flex items-center gap-3">
        <label class="text-sm text-gray-600 font-medium">Bulan:</label>
        <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()"
               class="px-3 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-400/30 outline-none">
    </form>
    <a href="{{ route('dashboard.summary.export', ['month' => $month]) }}"
       class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Export CSV
    </a>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <p class="text-sm text-gray-500">Total Transaksi</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($data['total_transaksi']) }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $data['month_label'] }}</p>
    </div>
    <div class="bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl p-5 text-white">
        <p class="text-sm text-white/80">Total Penjualan</p>
        <p class="text-2xl font-bold mt-1">Rp {{ number_format($data['total_penjualan'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-gradient-to-r from-red-400 to-rose-500 rounded-2xl p-5 text-white">
        <p class="text-sm text-white/80">Total Pengeluaran</p>
        <p class="text-2xl font-bold mt-1">Rp {{ number_format($data['total_pengeluaran'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-gradient-to-r {{ $data['laba_bersih'] >= 0 ? 'from-blue-500 to-indigo-500' : 'from-orange-500 to-red-500' }} rounded-2xl p-5 text-white">
        <p class="text-sm text-white/80">Laba Bersih</p>
        <p class="text-2xl font-bold mt-1">{{ $data['laba_bersih'] >= 0 ? '+' : '' }}Rp {{ number_format($data['laba_bersih'], 0, ',', '.') }}</p>
    </div>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Penjualan Harian</h3>
        <div class="chart-container">
            <canvas id="dailyChart"></canvas>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">5 Barang Terlaris</h3>
        <div class="chart-container">
            <canvas id="topChart"></canvas>
        </div>
    </div>
</div>

<!-- Top Items Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
    <h3 class="font-semibold text-gray-800 mb-4">Barang Terlaris — {{ $data['month_label'] }}</h3>
    @if($data['top_items']->isNotEmpty())
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Barang</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Qty Terjual</th>
                    <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Revenue</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($data['top_items'] as $item)
                <tr>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $item->barang->nama_barang ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">{{ $item->total_qty }}</td>
                    <td class="px-4 py-3 text-right text-green-600 font-semibold">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-gray-400 text-sm text-center py-6">Belum ada data transaksi bulan ini.</p>
    @endif
</div>

<!-- Daily Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
    <h3 class="font-semibold text-gray-800 mb-4">Detail Harian</h3>
    @if($data['daily']->isNotEmpty())
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jml Transaksi</th>
                    <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($data['daily'] as $day)
                <tr>
                    <td class="px-4 py-3 text-gray-700">{{ \Carbon\Carbon::parse($day->date)->translatedFormat('l, d F Y') }}</td>
                    <td class="px-4 py-3 text-center text-gray-600">{{ $day->count }}</td>
                    <td class="px-4 py-3 text-right font-semibold text-gray-800">Rp {{ number_format($day->total, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-gray-400 text-sm text-center py-6">Tidak ada data untuk periode ini.</p>
    @endif
</div>
@endsection
@push('scripts')
<script>
const dailyData = @json($data['daily']);
const topItems = @json($data['top_items']);

// Daily Chart
new Chart(document.getElementById('dailyChart'), {
    type: 'bar',
    data: {
        labels: dailyData.map(d => d.date ? d.date.slice(8) : ''),
        datasets: [{
            label: 'Penjualan (Rp)',
            data: dailyData.map(d => d.total),
            backgroundColor: 'rgba(245,158,11,0.8)',
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } } }
    }
});

// Top Items
if (topItems && topItems.length > 0) {
    new Chart(document.getElementById('topChart'), {
        type: 'doughnut',
        data: {
            labels: topItems.map(i => i.barang ? i.barang.nama_barang : '?'),
            datasets: [{ data: topItems.map(i => i.total_revenue), backgroundColor: ['#f59e0b','#3b82f6','#10b981','#ef4444','#8b5cf6'], borderWidth: 0, hoverOffset: 6 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 } } } }
        }
    });
}
</script>
@endpush

<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Pengeluaran;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    private function isUnlocked(): bool
    {
        return session('summary_unlocked', false);
    }

    public function index(Request $request)
    {
        if (!$this->isUnlocked()) {
            return view('summary.lock');
        }

        $month = $request->month ?? Carbon::now()->format('Y-m');
        $data = $this->buildData($month);

        return view('summary.index', compact('data', 'month'));
    }

    public function unlock(Request $request)
    {
        $request->validate(['password' => 'required']);

        if ($request->password === env('PROTECTED_PAGE_PASSWORD', 'owner2025')) {
            session(['summary_unlocked' => true]);
            return redirect()->route('dashboard.summary.index');
        }

        return back()->withErrors(['password' => 'Password salah.']);
    }

    public function export(Request $request)
    {
        if (!$this->isUnlocked()) {
            return redirect()->route('dashboard.summary.index');
        }

        $month = $request->month ?? Carbon::now()->format('Y-m');
        [$year, $mon] = explode('-', $month);

        $transaksi = Transaksi::with(['details.barang', 'user'])
            ->whereYear('tanggal', $year)
            ->whereMonth('tanggal', $mon)
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="transaksi-' . $month . '.csv"',
        ];

        $callback = function () use ($transaksi) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['ID Transaksi', 'Tanggal', 'Kasir', 'Nama Barang', 'Jumlah', 'Subtotal', 'Total Transaksi']);

            foreach ($transaksi as $t) {
                foreach ($t->details as $i => $detail) {
                    fputcsv($file, [
                        $i === 0 ? $t->id : '',
                        $i === 0 ? $t->tanggal->format('d/m/Y H:i') : '',
                        $i === 0 ? ($t->user->name ?? '-') : '',
                        $detail->barang->nama_barang ?? '-',
                        $detail->jumlah,
                        $detail->subtotal,
                        $i === 0 ? $t->total_harga : '',
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function getData(Request $request)
    {
        if (!$this->isUnlocked()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $month = $request->month ?? Carbon::now()->format('Y-m');
        return response()->json($this->buildData($month));
    }

    private function buildData(string $month): array
    {
        [$year, $mon] = explode('-', $month);

        $daily = Transaksi::selectRaw('DATE(tanggal) as date, SUM(total_harga) as total, COUNT(*) as count')
            ->whereYear('tanggal', $year)->whereMonth('tanggal', $mon)
            ->groupBy('date')->orderBy('date')->get();

        $weekly = Transaksi::selectRaw('WEEK(tanggal, 1) as week, MIN(DATE(tanggal)) as start_date, SUM(total_harga) as total, COUNT(*) as count')
            ->whereYear('tanggal', $year)->whereMonth('tanggal', $mon)
            ->groupBy('week')->orderBy('week')->get();

        $topItems = DetailTransaksi::selectRaw('id_barang, SUM(jumlah) as total_qty, SUM(subtotal) as total_revenue')
            ->with('barang')
            ->whereHas('transaksi', fn($q) => $q->whereYear('tanggal', $year)->whereMonth('tanggal', $mon))
            ->groupBy('id_barang')->orderByDesc('total_qty')->take(5)->get();

        $totalPenjualan = Transaksi::whereYear('tanggal', $year)->whereMonth('tanggal', $mon)->sum('total_harga');
        $totalPengeluaran = Pengeluaran::whereYear('tanggal', $year)->whereMonth('tanggal', $mon)->sum('total');

        $labaKotor = DetailTransaksi::join('barang', 'detail_transaksi.id_barang', '=', 'barang.id')
            ->join('transaksi', 'detail_transaksi.id_transaksi', '=', 'transaksi.id')
            ->whereYear('transaksi.tanggal', $year)
            ->whereMonth('transaksi.tanggal', $mon)
            ->selectRaw('SUM((barang.harga_jual - barang.harga_beli) * detail_transaksi.jumlah) as laba')
            ->value('laba');

        return [
            'daily'              => $daily,
            'weekly'             => $weekly,
            'top_items'          => $topItems,
            'total_penjualan'    => (int) $totalPenjualan,
            'total_pengeluaran'  => (int) $totalPengeluaran,
            'laba_bersih'        => (int) $labaKotor - (int) $totalPengeluaran,
            'total_transaksi'    => Transaksi::whereYear('tanggal', $year)->whereMonth('tanggal', $mon)->count(),
            'month_label'        => Carbon::createFromDate($year, $mon, 1)->translatedFormat('F Y'),
        ];
    }
}

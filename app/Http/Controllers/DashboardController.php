<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LogActivity;
use App\Models\RequestBarang;
use App\Models\Transaksi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $stokRendah = Barang::where('stok', '<=', (int) env('LOW_STOCK_THRESHOLD', 10))->count();
        $transaksiHari = Transaksi::whereDate('tanggal', Carbon::today())->sum('total_harga');
        $transaksiCount = Transaksi::whereDate('tanggal', Carbon::today())->count();
        $pendingRequest = RequestBarang::whereIn('status', ['Request', 'On Going'])->count();
        $recentLog = LogActivity::with('user')->orderBy('timestamp', 'desc')->take(8)->get();

        return view('dashboard.index', compact(
            'totalBarang', 'stokRendah', 'transaksiHari', 'transaksiCount', 'pendingRequest', 'recentLog'
        ));
    }
}

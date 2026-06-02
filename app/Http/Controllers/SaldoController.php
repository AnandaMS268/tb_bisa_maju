<?php

namespace App\Http\Controllers;

use App\Models\LogActivity;
use App\Models\Pengeluaran;
use App\Models\Saldo;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaldoController extends Controller
{
    private function isUnlocked(): bool
    {
        return session('saldo_unlocked', false);
    }

    public function index()
    {
        if (!$this->isUnlocked()) {
            return view('saldo.lock');
        }

        $saldo = Saldo::getInstance();
        $totalPenjualan = Saldo::getTotalPenjualan();
        $totalPengeluaran = Saldo::getTotalPengeluaran();
        $currentSaldo = Saldo::getCurrentSaldo();
        $laba = Saldo::getLaba();

        $recentPengeluaran = Pengeluaran::with('user')
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        $monthlyData = Transaksi::selectRaw('DATE_FORMAT(tanggal, "%Y-%m") as month, SUM(total_harga) as income')
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->take(6)
            ->get();

        return view('saldo.index', compact(
            'saldo', 'totalPenjualan', 'totalPengeluaran', 'currentSaldo', 'laba', 'recentPengeluaran', 'monthlyData'
        ));
    }

    public function unlock(Request $request)
    {
        $request->validate(['password' => 'required']);

        if ($request->password === env('PROTECTED_PAGE_PASSWORD', 'owner2025')) {
            session(['saldo_unlocked' => true]);
            return redirect()->route('dashboard.saldo.index');
        }

        return back()->withErrors(['password' => 'Password salah.']);
    }

    public function setSaldoAwal(Request $request)
    {
        if (!$this->isUnlocked()) {
            return redirect()->route('dashboard.saldo.index');
        }

        $request->validate(['saldo_awal' => 'required|integer|min:0']);

        $saldo = Saldo::getInstance();
        $saldo->update(['saldo_awal' => $request->saldo_awal]);

        LogActivity::create([
            'user_id'      => Auth::id(),
            'aksi'         => 'Set saldo awal: Rp ' . number_format($request->saldo_awal, 0, ',', '.'),
            'table_target' => 'saldo',
        ]);

        return back()->with('success', 'Saldo awal berhasil diset.');
    }

    public function storePengeluaran(Request $request)
    {
        if (!$this->isUnlocked()) {
            return redirect()->route('dashboard.saldo.index');
        }

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah'      => 'required|integer|min:1',
            'harga_beli'  => 'required|integer|min:0',
        ]);

        $total = $validated['jumlah'] * $validated['harga_beli'];

        $pengeluaran = Pengeluaran::create([
            ...$validated,
            'total'   => $total,
            'user_id' => Auth::id(),
            'tanggal' => now(),
        ]);

        LogActivity::create([
            'user_id'      => Auth::id(),
            'aksi'         => 'Pengeluaran: ' . $pengeluaran->nama_barang . ' Rp ' . number_format($total, 0, ',', '.'),
            'table_target' => 'pengeluaran',
        ]);

        return back()->with('success', 'Pengeluaran berhasil dicatat.');
    }
}

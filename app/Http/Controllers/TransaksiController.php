<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailTransaksi;
use App\Models\LogActivity;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->tanggal ?? Carbon::today()->toDateString();

        $transaksi = Transaksi::with(['details.barang', 'user'])
            ->whereDate('tanggal', $date)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalHari = $transaksi->sum('total_harga');

        return view('transaksi.index', compact('transaksi', 'totalHari', 'date'));
    }

    public function create()
    {
        $barang = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();
        return view('transaksi.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.id_barang'  => 'required|exists:barang,id',
            'items.*.jumlah'     => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $totalHarga = 0;
                $items = [];

                foreach ($request->items as $item) {
                    $barang = Barang::lockForUpdate()->findOrFail($item['id_barang']);

                    if ($barang->stok < (int) $item['jumlah']) {
                        throw new \Exception("Stok {$barang->nama_barang} tidak mencukupi. Tersedia: {$barang->stok}");
                    }

                    $subtotal = $barang->harga_jual * (int) $item['jumlah'];
                    $totalHarga += $subtotal;

                    $items[] = ['barang' => $barang, 'jumlah' => (int) $item['jumlah'], 'subtotal' => $subtotal];
                }

                $transaksi = Transaksi::create([
                    'tanggal'     => now(),
                    'user_id'     => Auth::id(),
                    'total_harga' => $totalHarga,
                ]);

                foreach ($items as $item) {
                    DetailTransaksi::create([
                        'id_transaksi' => $transaksi->id,
                        'id_barang'    => $item['barang']->id,
                        'jumlah'       => $item['jumlah'],
                        'subtotal'     => $item['subtotal'],
                    ]);
                    $item['barang']->decrement('stok', $item['jumlah']);
                }

                LogActivity::create([
                    'user_id'      => Auth::id(),
                    'aksi'         => 'Transaksi #' . $transaksi->id . ' total: Rp ' . number_format($totalHarga, 0, ',', '.'),
                    'table_target' => 'transaksi',
                ]);
            });
        } catch (\Exception $e) {
            return back()->withErrors(['items' => $e->getMessage()])->withInput();
        }

        return redirect()->route('dashboard.transaksi.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function akhiri()
    {
        $today = Carbon::today();
        $transaksi = Transaksi::whereDate('tanggal', $today)->get();
        $totalHari = $transaksi->sum('total_harga');
        $count = $transaksi->count();

        LogActivity::create([
            'user_id'      => Auth::id(),
            'aksi'         => 'Akhiri transaksi ' . $today->format('d/m/Y') . ' — ' . $count . ' transaksi, total: Rp ' . number_format($totalHari, 0, ',', '.'),
            'table_target' => 'transaksi',
        ]);

        return response()->json([
            'success' => true,
            'total'   => $totalHari,
            'count'   => $count,
            'tanggal' => $today->translatedFormat('d F Y'),
        ]);
    }
}

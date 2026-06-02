<?php

namespace App\Http\Controllers;

use App\Mail\StockWarningMail;
use App\Models\Barang;
use App\Models\LogActivity;
use App\Models\RequestBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PeringatanController extends Controller
{
    public function index()
    {
        $threshold = (int) env('LOW_STOCK_THRESHOLD', 10);

        $lowStockItems = Barang::where('stok', '<=', $threshold)->orderBy('stok')->get();

        $requestedBarangIds = RequestBarang::whereIn('status', ['Request', 'On Going'])
            ->whereNotNull('id_barang')
            ->pluck('id_barang')
            ->toArray();

        $requests = RequestBarang::whereIn('status', ['Request', 'On Going'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('peringatan.index', compact('lowStockItems', 'requests', 'requestedBarangIds', 'threshold'));
    }

    public function requestStok(Request $request, Barang $barang)
    {
        $existing = RequestBarang::where('id_barang', $barang->id)
            ->whereIn('status', ['Request', 'On Going'])
            ->first();

        if (!$existing) {
            $req = RequestBarang::create([
                'nama_barang' => $barang->nama_barang,
                'type'        => $barang->kategori,
                'jumlah'      => (int) env('LOW_STOCK_THRESHOLD', 10),
                'deskripsi'   => 'Stok menipis. Tersisa: ' . $barang->stok . ' unit.',
                'status'      => 'On Going',
                'source'      => 'low_stock',
                'id_barang'   => $barang->id,
                'tanggal'     => now(),
            ]);

            try {
                Mail::to(env('NOTIFICATION_EMAIL'))->send(new StockWarningMail($barang));
            } catch (\Exception) {}

            LogActivity::create([
                'user_id'      => Auth::id(),
                'aksi'         => 'Request stok: ' . $barang->nama_barang,
                'table_target' => 'request_barang',
            ]);
        } else {
            try {
                Mail::to(env('NOTIFICATION_EMAIL'))->send(new StockWarningMail($barang));
            } catch (\Exception) {}
            $existing->update(['status' => 'On Going']);
        }

        return back()->with('success', 'Permintaan stok berhasil dikirim via email.');
    }

    public function sendRequest(RequestBarang $peringatan)
    {
        try {
            Mail::to(env('NOTIFICATION_EMAIL'))->send(new \App\Mail\RequestBarangMail($peringatan));
        } catch (\Exception) {}

        $peringatan->update(['status' => 'On Going']);

        LogActivity::create([
            'user_id'      => Auth::id(),
            'aksi'         => 'Kirim request: ' . $peringatan->nama_barang,
            'table_target' => 'request_barang',
        ]);

        return back()->with('success', 'Notifikasi email berhasil dikirim.');
    }

    public function markDone(RequestBarang $peringatan)
    {
        $peringatan->update(['status' => 'Done']);

        LogActivity::create([
            'user_id'      => Auth::id(),
            'aksi'         => 'Selesai request: ' . $peringatan->nama_barang,
            'table_target' => 'request_barang',
        ]);

        return back()->with('success', 'Request ditandai selesai.');
    }
}

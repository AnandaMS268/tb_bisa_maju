<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LogActivity;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $barang = $query->orderBy('nama_barang')->paginate(15)->appends($request->query());
        $kategori = Barang::whereNotNull('kategori')->distinct()->pluck('kategori');
        $lowStockCount = Barang::where('stok', '<=', (int) env('LOW_STOCK_THRESHOLD', 10))->count();

        return view('stok.index', compact('barang', 'kategori', 'lowStockCount'));
    }

    public function create()
    {
        $kategori = Barang::whereNotNull('kategori')->distinct()->pluck('kategori');
        return view('stok.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'nullable|string|max:100',
            'stok'        => 'required|integer|min:0',
            'harga_beli'  => 'required|integer|min:0',
            'harga_jual'  => 'required|integer|min:0',
            'biaya_admin' => 'nullable|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ((int) $validated['harga_jual'] <= (int) $validated['harga_beli']) {
            return back()->withErrors(['harga_jual' => 'Harga jual harus lebih besar dari harga beli.'])->withInput();
        }

        $validated['gambar'] = $request->hasFile('gambar')
            ? $request->file('gambar')->store('barang-images', 'public')
            : null;

        $biayaAdmin = (int) ($validated['biaya_admin'] ?? 0);
        unset($validated['biaya_admin']);

        $barang = Barang::create($validated);

        if ($barang->stok > 0) {
            $total = ($barang->harga_beli * $barang->stok) + $biayaAdmin;
            Pengeluaran::create([
                'nama_barang' => 'Pembelian stok: ' . $barang->nama_barang,
                'jumlah'      => $barang->stok,
                'harga_beli'  => $barang->harga_beli,
                'total'       => $total,
                'user_id'     => Auth::id(),
                'tanggal'     => now(),
            ]);
        }

        LogActivity::create([
            'user_id'      => Auth::id(),
            'aksi'         => 'Tambah barang: ' . $barang->nama_barang,
            'table_target' => 'barang',
        ]);

        return redirect()->route('dashboard.stok.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $stok)
    {
        $kategori = Barang::whereNotNull('kategori')->distinct()->pluck('kategori');
        return view('stok.edit', ['barang' => $stok, 'kategori' => $kategori]);
    }

    public function update(Request $request, Barang $stok)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'nullable|string|max:100',
            'stok'        => 'required|integer|min:0',
            'harga_beli'  => 'required|integer|min:0',
            'harga_jual'  => 'required|integer|min:0',
            'biaya_admin' => 'nullable|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ((int) $validated['harga_jual'] <= (int) $validated['harga_beli']) {
            return back()->withErrors(['harga_jual' => 'Harga jual harus lebih besar dari harga beli.'])->withInput();
        }

        if ($request->hasFile('gambar')) {
            if ($stok->gambar) {
                Storage::disk('public')->delete($stok->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('barang-images', 'public');
        } else {
            unset($validated['gambar']);
        }

        $biayaAdmin = (int) ($validated['biaya_admin'] ?? 0);
        unset($validated['biaya_admin']);

        $stokLama = $stok->stok;
        $stok->update($validated);

        $selisihStok = $stok->stok - $stokLama;
        if ($selisihStok > 0) {
            $total = ($stok->harga_beli * $selisihStok) + $biayaAdmin;
            Pengeluaran::create([
                'nama_barang' => 'Tambah stok: ' . $stok->nama_barang,
                'jumlah'      => $selisihStok,
                'harga_beli'  => $stok->harga_beli,
                'total'       => $total,
                'user_id'     => Auth::id(),
                'tanggal'     => now(),
            ]);
        }

        LogActivity::create([
            'user_id'      => Auth::id(),
            'aksi'         => 'Edit barang: ' . $stok->nama_barang,
            'table_target' => 'barang',
        ]);

        return redirect()->route('dashboard.stok.index')->with('success', 'Barang berhasil diupdate.');
    }

    public function destroy(Barang $stok)
    {
        if ($stok->gambar) {
            Storage::disk('public')->delete($stok->gambar);
        }

        LogActivity::create([
            'user_id'      => Auth::id(),
            'aksi'         => 'Hapus barang: ' . $stok->nama_barang,
            'table_target' => 'barang',
        ]);

        $stok->delete();

        return redirect()->route('dashboard.stok.index')->with('success', 'Barang berhasil dihapus.');
    }
}

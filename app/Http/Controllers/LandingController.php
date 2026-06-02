<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $featured = Barang::where('stok', '>', 0)
            ->withSum('details as total_terjual', 'jumlah')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();
        return view('landing.index', compact('featured'));
    }

    public function katalog(Request $request)
    {
        $query = Barang::where('stok', '>', 0)
            ->withSum('details as total_terjual', 'jumlah');

        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        switch ($request->sort) {
            case 'harga_asc': $query->orderBy('harga_jual', 'asc'); break;
            case 'harga_desc': $query->orderBy('harga_jual', 'desc'); break;
            case 'terbaru': $query->orderBy('created_at', 'desc'); break;
            default: $query->orderBy('nama_barang', 'asc');
        }

        $barang = $query->paginate(12)->appends($request->query());
        $kategori = Barang::whereNotNull('kategori')->distinct()->pluck('kategori');

        return view('katalog.index', compact('barang', 'kategori'));
    }
}

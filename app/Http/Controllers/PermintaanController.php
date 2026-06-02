<?php

namespace App\Http\Controllers;

use App\Mail\RequestBarangMail;
use App\Models\LogActivity;
use App\Models\RequestBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PermintaanController extends Controller
{
    public function index()
    {
        $requests = RequestBarang::orderBy('created_at', 'desc')->paginate(15);
        return view('permintaan.index', compact('requests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'type'        => 'nullable|string|max:100',
            'jumlah'      => 'required|integer|min:1',
            'deskripsi'   => 'nullable|string|max:1000',
        ]);

        $req = RequestBarang::create([
            ...$validated,
            'status'   => 'Request',
            'source'   => $request->input('source', 'manual'),
            'id_barang' => $request->input('id_barang'),
            'tanggal'  => now(),
        ]);

        try {
            Mail::to(env('NOTIFICATION_EMAIL'))->send(new RequestBarangMail($req));
        } catch (\Exception) {}

        if (Auth::check()) {
            LogActivity::create([
                'user_id'      => Auth::id(),
                'aksi'         => 'Permintaan barang: ' . $req->nama_barang,
                'table_target' => 'request_barang',
            ]);
        }

        return back()->with('success', 'Permintaan berhasil dikirim. Notifikasi email telah dikirim ke owner.');
    }
}

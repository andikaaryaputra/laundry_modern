<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Outlet;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = Paket::with('outlet')->get();
        return view('admin.paket.index', compact('pakets'));
    }

    public function create()
    {
        $outlets = Outlet::all();
        return view('admin.paket.create', compact('outlets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_paket' => 'required',
            'jenis' => 'required|in:kiloan,satuan',
            'item_type' => 'required|in:bed_cover,selimut,kaos,seragam,celana,jaket,dress,kemeja,handuk,sprei,lainnya',
            'harga' => 'required|numeric',
            'id_outlet' => 'required|exists:outlets,id',
        ]);

        $paket = Paket::create($request->all());

        // Log activity
        ActivityLog::log('create', $paket, "Created new package: {$paket->nama_paket} - {$paket->jenis}");

        return redirect()->route('paket.index')->with('success', 'Paket berhasil ditambahkan');
    }

    public function edit(Paket $paket)
    {
        $outlets = Outlet::all();
        return view('admin.paket.edit', compact('paket','outlets'));
    }

    public function update(Request $request, Paket $paket)
    {
        $request->validate([
            'nama_paket' => 'required',
            'jenis' => 'required|in:kiloan,satuan',
            'item_type' => 'required|in:bed_cover,selimut,kaos,seragam,celana,jaket,dress,kemeja,handuk,sprei,lainnya',
            'harga' => 'required|numeric',
            'id_outlet' => 'required|exists:outlets,id',
        ]);

        $oldData = $paket->toArray();
        $paket->update($request->all());

        // Log activity
        ActivityLog::log('update', $paket, "Updated package: {$paket->nama_paket} - {$paket->jenis}", $oldData, $paket->toArray());

        return redirect()->route('paket.index')->with('success', 'Paket berhasil diupdate');
    }

    public function destroy(Paket $paket)
    {
        $paketName = $paket->nama_paket;
        $paketJenis = $paket->jenis;
        
        // Log activity before deletion
        ActivityLog::log('delete', $paket, "Deleted package: {$paketName} - {$paketJenis}");
        
        $paket->delete();
        return redirect()->route('paket.index')->with('success', 'Paket berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    public function index()
    {
        $outlets = Outlet::all();
        return view('admin.outlet.index', compact('outlets'));
    }

    public function create()
    {
        return view('admin.outlet.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'alamat' => 'required',
        'tlp' => 'required',
    ]);

    $outlet = Outlet::create($request->only('nama','alamat','tlp'));

    // Log activity
    ActivityLog::log('create', $outlet, "Created new outlet: {$outlet->nama}");

    return redirect()->route('outlet.index')->with('success', 'Outlet berhasil ditambahkan');
}


    public function edit(Outlet $outlet)
    {
        return view('admin.outlet.edit', compact('outlet'));
    }

    public function update(Request $request, Outlet $outlet)
{
    $request->validate([
        'nama' => 'required',
        'alamat' => 'required',
        'tlp' => 'required',
    ]);

    $oldData = $outlet->toArray();
    $outlet->update($request->only('nama','alamat','tlp'));

    // Log activity
    ActivityLog::log('update', $outlet, "Updated outlet: {$outlet->nama}", $oldData, $outlet->toArray());

    return redirect()->route('outlet.index')->with('success', 'Outlet berhasil diupdate');
}

    public function destroy(Outlet $outlet)
    {
        $outletName = $outlet->nama;
        
        // Log activity before deletion
        ActivityLog::log('delete', $outlet, "Deleted outlet: {$outletName}");
        
        $outlet->delete();

        return redirect()->route('outlet.index')->with('success', 'Outlet berhasil dihapus');
    }
}

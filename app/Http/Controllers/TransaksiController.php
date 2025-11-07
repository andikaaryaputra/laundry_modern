<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Member;
use App\Models\Outlet;
use App\Models\Paket;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['member','outlet','user','detailTransaksi.paket'])->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $members = Member::all();
        $outlets = Outlet::all();
        $pakets = Paket::all();
        return view('admin.transaksi.create', compact('members','outlets','pakets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_outlet' => 'required|exists:outlets,id',
            'id_member' => 'required|exists:members,id',
            'status' => 'required|in:baru,proses,selesai,diambil',
            'dibayar' => 'required|in:belum_dibayar,dibayar',
            'batas_waktu' => 'required|date',
            'biaya_tambahan' => 'nullable|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'pajak' => 'nullable|numeric|min:0|max:100',
            'paket_id' => 'required|array|min:1',
            'paket_id.*' => 'required|exists:pakets,id',
            'qty' => 'required|array|min:1',
            'qty.*' => 'required|integer|min:1',
        ]);

        // generate kode invoice
        $kode_invoice = 'INV-'.date('YmdHis');

        $transaksi = Transaksi::create([
            'id_outlet' => $request->id_outlet,
            'id_member' => $request->id_member,
            'id_user' => auth()->id(),
            'kode_invoice' => $kode_invoice,
            'tgl' => now(),
            'batas_waktu' => $request->batas_waktu,
            'status' => $request->status,
            'dibayar' => $request->dibayar,
            'biaya_tambahan' => $request->biaya_tambahan ?? 0,
            'diskon' => $request->diskon ?? 0,
            'pajak' => $request->pajak ?? 0,
        ]);

        // detail transaksi (paket)
        if ($request->has('paket_id')) {
            foreach ($request->paket_id as $i => $paketId) {
                $transaksi->detailTransaksi()->create([
                    'id_paket' => $paketId,
                    'qty' => $request->qty[$i],
                    'keterangan' => $request->keterangan[$i] ?? null,
                ]);
            }
        }

        // Log activity
        ActivityLog::log('create', $transaksi, "Created new transaction: {$transaksi->kode_invoice}");

        return redirect()->route('transaksi.index')->with('success','Transaksi berhasil ditambahkan');
    }

    public function edit(Transaksi $transaksi)
    {
        $members = Member::all();
        $outlets = Outlet::all();
        return view('admin.transaksi.edit', compact('transaksi','members','outlets'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'status' => 'required',
            'dibayar' => 'required',
        ]);

        $oldData = $transaksi->toArray();
        $transaksi->update($request->all());

        // Log activity
        ActivityLog::log('update', $transaksi, "Updated transaction: {$transaksi->kode_invoice}", $oldData, $transaksi->toArray());

        return redirect()->route('transaksi.index')->with('success','Transaksi berhasil diperbarui');
    }

    public function destroy(Transaksi $transaksi)
    {
        $invoiceCode = $transaksi->kode_invoice;
        
        // Log activity before deletion
        ActivityLog::log('delete', $transaksi, "Deleted transaction: {$invoiceCode}");
        
        $transaksi->delete();
        return redirect()->route('transaksi.index')->with('success','Transaksi berhasil dihapus');
    }

    public function receipt(Transaksi $transaksi)
    {
        $transaksi->load(['member', 'outlet', 'user', 'detailTransaksi.paket']);
        return view('admin.transaksi.receipt', compact('transaksi'));
    }
}

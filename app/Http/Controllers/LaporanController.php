<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $outlets = Outlet::all();
        $query = Transaksi::with(['user','outlet','member']);

        // Filter tanggal
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('tgl', [$request->tanggal_mulai, $request->tanggal_selesai]);
        }

        // Filter outlet
        if ($request->filled('outlet_id')) {
            $query->where('id_outlet', $request->outlet_id);
        }

        $transaksi = $query->get();

        return view('admin.laporan.index', compact('transaksi','outlets'));
    }

    public function exportPdf(Request $request)
    {
        $query = Transaksi::with(['user','outlet','member']);

        // Filter tanggal
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('tgl', [$request->tanggal_mulai, $request->tanggal_selesai]);
        }

        // Filter outlet
        if ($request->filled('outlet_id')) {
            $query->where('id_outlet', $request->outlet_id);
        }

        $transaksi = $query->get();
        
        // Hitung statistik
        $totalTransaksi = $transaksi->count();
        $totalPendapatan = $transaksi->sum('total_bayar');
        $totalDiskon = $transaksi->sum('diskon');
        $totalPajak = $transaksi->sum('pajak');
        
        $data = [
            'transaksi' => $transaksi,
            'totalTransaksi' => $totalTransaksi,
            'totalPendapatan' => $totalPendapatan,
            'totalDiskon' => $totalDiskon,
            'totalPajak' => $totalPajak,
            'tanggalMulai' => $request->tanggal_mulai,
            'tanggalSelesai' => $request->tanggal_selesai,
            'outlet' => $request->outlet_id ? Outlet::find($request->outlet_id) : null,
        ];

        $pdf = Pdf::loadView('admin.laporan.pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        
        $filename = 'laporan_transaksi_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }
}

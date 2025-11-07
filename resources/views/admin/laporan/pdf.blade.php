<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - CleanFresh Laundry</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #0ea5e9;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #0ea5e9;
            font-size: 24px;
            margin: 0 0 10px 0;
        }
        
        .header p {
            margin: 5px 0;
            color: #666;
        }
        
        .info-section {
            margin-bottom: 20px;
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .info-label {
            font-weight: bold;
            color: #374151;
        }
        
        .info-value {
            color: #6b7280;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 18px;
            font-weight: bold;
            color: #0ea5e9;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }
        
        th, td {
            border: 1px solid #e5e7eb;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background: #f8fafc;
            font-weight: bold;
            color: #374151;
            font-size: 11px;
        }
        
        td {
            font-size: 10px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .status-badge {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-baru {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .status-proses {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-selesai {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-diambil {
            background: #e5e7eb;
            color: #374151;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }
        
        .total-row {
            background: #f8fafc;
            font-weight: bold;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🧺 CleanFresh Laundry</h1>
        <p>Laporan Transaksi</p>
        <p>Dicetak pada: {{ now()->format('d F Y, H:i') }}</p>
    </div>

    <div class="info-section">
        <div class="info-row">
            <span class="info-label">Periode:</span>
            <span class="info-value">
                @if($tanggalMulai && $tanggalSelesai)
                    {{ \Carbon\Carbon::parse($tanggalMulai)->format('d F Y') }} - {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d F Y') }}
                @else
                    Semua Data
                @endif
            </span>
        </div>
        @if($outlet)
        <div class="info-row">
            <span class="info-label">Outlet:</span>
            <span class="info-value">{{ $outlet->nama }} - {{ $outlet->alamat }}</span>
        </div>
        @endif
        <div class="info-row">
            <span class="info-label">Total Data:</span>
            <span class="info-value">{{ $totalTransaksi }} transaksi</span>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $totalTransaksi }}</div>
            <div class="stat-label">Total Transaksi</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            <div class="stat-label">Total Pendapatan</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</div>
            <div class="stat-label">Total Diskon</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">Rp {{ number_format($totalPajak, 0, ',', '.') }}</div>
            <div class="stat-label">Total Pajak</div>
        </div>
    </div>

    @if($transaksi->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Invoice</th>
                    <th>Tanggal</th>
                    <th>Member</th>
                    <th>Outlet</th>
                    <th>Kasir</th>
                    <th>Status</th>
                    <th class="text-right">Subtotal</th>
                    <th class="text-right">Diskon</th>
                    <th class="text-right">Pajak</th>
                    <th class="text-right">Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi as $index => $t)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $t->kode_invoice }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->tgl)->format('d/m/Y') }}</td>
                        <td>{{ $t->member->nama ?? '-' }}</td>
                        <td>{{ $t->outlet->nama ?? '-' }}</td>
                        <td>{{ $t->user->name ?? '-' }}</td>
                        <td>
                            <span class="status-badge status-{{ strtolower($t->status) }}">
                                {{ $t->status }}
                            </span>
                        </td>
                        <td class="text-right">Rp {{ number_format($t->subtotal, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($t->diskon, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($t->pajak, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="7"><strong>TOTAL</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($transaksi->sum('subtotal'), 0, ',', '.') }}</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($transaksi->sum('diskon'), 0, ',', '.') }}</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($transaksi->sum('pajak'), 0, ',', '.') }}</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($transaksi->sum('total_bayar'), 0, ',', '.') }}</strong></td>
                </tr>
            </tfoot>
        </table>
    @else
        <div style="text-align: center; padding: 40px; color: #6b7280;">
            <p>Tidak ada data transaksi untuk periode yang dipilih.</p>
        </div>
    @endif

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh sistem CleanFresh Laundry</p>
        <p>© {{ date('Y') }} CleanFresh Laundry. All rights reserved.</p>
    </div>
</body>
</html>

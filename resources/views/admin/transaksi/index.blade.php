<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi - CleanFresh Laundry</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: #1f2937;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .header {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }
        
        .page-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .page-title h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2937;
        }
        
        .btn-primary {
            background: #0ea5e9;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary:hover {
            background: #0284c7;
            transform: translateY(-2px);
        }
        
        .back-btn {
            background: transparent;
            color: #6b7280;
            padding: 0.5rem 0;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            border-bottom: 2px solid transparent;
        }
        
        .back-btn:hover {
            color: #0ea5e9;
            border-bottom-color: #0ea5e9;
        }
        
        .table-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
            overflow-x: auto;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        .table th {
            background: #f8fafc;
            color: #374151;
            font-weight: 600;
            padding: 1rem;
            text-align: left;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .table td {
            padding: 1rem;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background: #f8fafc;
        }
        
        .invoice-code {
            font-weight: 600;
            color: #0ea5e9;
            font-family: 'Courier New', monospace;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
        }
        
        .status-baru {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .status-proses {
            background: #fef3c7;
            color: #d97706;
        }
        
        .status-selesai {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-diambil {
            background: #e5e7eb;
            color: #374151;
        }
        
        .payment-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .payment-lunas {
            background: #d1fae5;
            color: #065f46;
        }
        
        .payment-belum {
            background: #fef2f2;
            color: #dc2626;
        }
        
        .btn-group {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        
        .btn-edit {
            background: #f59e0b;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-edit:hover {
            background: #d97706;
            transform: translateY(-1px);
        }
        
        .btn-receipt {
            background: #10b981;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .btn-receipt:hover {
            background: #059669;
            transform: translateY(-1px);
        }
        
        .btn-delete {
            background: #ef4444;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-delete:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }
        
        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .page-title {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .table-container {
                padding: 1rem;
            }
            
            .table {
                font-size: 0.875rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            <span>←</span>
            <span>Kembali ke Dashboard</span>
        </a>
        
        <div class="header">
            <div class="page-title">
                <h1>Kelola Transaksi</h1>
                <a href="{{ route('transaksi.create') }}" class="btn-primary">
                    <span>💳</span>
                    <span>Tambah Transaksi</span>
                </a>
            </div>
        </div>

        <div class="table-container">
            @if($transaksis->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode Invoice</th>
                            <th>Member</th>
                            <th>Outlet</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Dibayar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksis as $t)
                            <tr>
                                <td>
                                    <div class="invoice-code">{{ $t->kode_invoice }}</div>
                                </td>
                                <td>
                                    <div style="font-weight: 500;">{{ $t->member->nama ?? '-' }}</div>
                                </td>
                                <td>
                                    <div style="font-weight: 500;">{{ $t->outlet->nama ?? '-' }}</div>
                                </td>
                                <td>
                                    <div style="font-weight: 500;">{{ \Carbon\Carbon::parse($t->tgl)->format('d/m/Y') }}</div>
                                    <div style="font-size: 0.75rem; color: #6b7280;">{{ \Carbon\Carbon::parse($t->tgl)->format('H:i') }}</div>
                                </td>
                                <td>
                                    @php
                                        $subtotal = 0;
                                        foreach($t->detailTransaksi as $detail) {
                                            $subtotal += ($detail->paket->harga ?? 0) * ($detail->qty ?? 0);
                                        }
                                        $biayaTambahan = $t->biaya_tambahan ?? 0;
                                        $diskon = $t->diskon ?? 0;
                                        $pajakPercent = $t->pajak ?? 0;
                                        $beforeTax = $subtotal + $biayaTambahan - $diskon;
                                        $pajak = ($beforeTax * $pajakPercent) / 100;
                                        $total = $beforeTax + $pajak;
                                    @endphp
                                    <div style="font-weight: 600; color: #1f2937;">Rp {{ number_format($total, 0, ',', '.') }}</div>
                                    <div style="font-size: 0.75rem; color: #6b7280;">{{ $t->detailTransaksi->count() }} paket</div>
                                </td>
                                <td>
                                    @php
                                        $statusClass = match($t->status) {
                                            'baru' => 'status-baru',
                                            'proses' => 'status-proses',
                                            'selesai' => 'status-selesai',
                                            'diambil' => 'status-diambil',
                                            default => 'status-baru'
                                        };
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ ucfirst($t->status) }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $paymentClass = $t->dibayar == 'dibayar' ? 'payment-lunas' : 'payment-belum';
                                    @endphp
                                    <span class="payment-status {{ $paymentClass }}">
                                        {{ ucfirst($t->dibayar) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        @php
                                            $receiptRoute = null;
                                            if (request()->routeIs('admin.*')) {
                                                $receiptRoute = route('admin.transaksi.receipt', $t->id);
                                            } elseif (request()->routeIs('kasir.*')) {
                                                $receiptRoute = route('kasir.transaksi.receipt', $t->id);
                                            } elseif (request()->routeIs('owner.*')) {
                                                $receiptRoute = route('owner.transaksi.receipt', $t->id);
                                            } else {
                                                // fallback to admin namespace if none matches
                                                $receiptRoute = route('admin.transaksi.receipt', $t->id);
                                            }
                                        @endphp
                                        <a href="{{ $receiptRoute }}" class="btn-receipt" target="_blank">
                                            <span>🧾</span>
                                            <span>Struk</span>
                                        </a>
                                        <a href="{{ route('transaksi.edit', $t->id) }}" class="btn-edit">
                                            <span>✏️</span>
                                            <span>Edit</span>
                                        </a>
                                        <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" style="display:inline;">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" onclick="return confirm('Yakin hapus transaksi ini?')">
                                                <span>🗑️</span>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">💰</div>
                    <h3>Belum ada transaksi</h3>
                    <p>Mulai dengan menambahkan transaksi pertama Anda</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>

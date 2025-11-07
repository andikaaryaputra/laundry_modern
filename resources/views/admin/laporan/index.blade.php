<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - CleanFresh Laundry</title>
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
            margin-bottom: 2rem;
        }
        
        .page-title h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2937;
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
        
        .filter-section {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            align-items: end;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }
        
        .form-group input,
        .form-group select {
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.875rem;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }
        
        .btn-filter {
            background: #0ea5e9;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-filter:hover {
            background: #0284c7;
            transform: translateY(-2px);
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
            font-size: 0.875rem;
        }
        
        .table td {
            padding: 1rem;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
            font-size: 0.875rem;
        }
        
        .table tbody tr:hover {
            background: #f8fafc;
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
        
        .total-amount {
            font-weight: 600;
            color: #1f2937;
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
        
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .summary-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
            text-align: center;
        }
        
        .summary-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0ea5e9;
            margin-bottom: 0.5rem;
        }
        
        .summary-card p {
            color: #6b7280;
            font-size: 0.875rem;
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
            
            .filter-form {
                grid-template-columns: 1fr;
            }
            
            .table-container {
                padding: 1rem;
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
                <h1>📊 Laporan Transaksi</h1>
            </div>
            
            <div class="filter-section">
                <form method="GET" action="{{ route('admin.laporan') }}" class="filter-form">
                    <div class="form-group">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}">
                    </div>
                    
                    <div class="form-group">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}">
                    </div>
                    
                    <div class="form-group">
                        <label>Outlet</label>
                        <select name="outlet_id">
                            <option value="">-- Semua Outlet --</option>
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}" {{ request('outlet_id') == $outlet->id ? 'selected' : '' }}>
                                    {{ $outlet->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn-filter">
                            <span>🔍</span>
                            <span>Filter Data</span>
                        </button>
                    </div>
                    
                    @if($transaksi->count() > 0)
                    <div class="form-group">
                        <a href="{{ route('admin.laporan.export-pdf', request()->query()) }}" class="btn-filter" style="background: #10b981; text-decoration: none;">
                            <span>📄</span>
                            <span>Export PDF</span>
                        </a>
                    </div>
                    @endif
                </form>
            </div>
        </div>

        @if($transaksi->count() > 0)
            <div class="summary-cards">
                <div class="summary-card">
                    <h3>{{ $transaksi->count() }}</h3>
                    <p>Total Transaksi</p>
                </div>
                <div class="summary-card">
                    <h3>Rp {{ number_format($transaksi->sum(function($t) { return $t->detailTransaksi->sum('subtotal') + $t->biaya_tambahan - $t->diskon; }), 0, ',', '.') }}</h3>
                    <p>Total Pendapatan</p>
                </div>
                <div class="summary-card">
                    <h3>{{ $transaksi->where('status', 'selesai')->count() }}</h3>
                    <p>Transaksi Selesai</p>
                </div>
            </div>
        @endif

        <div class="table-container">
            @if($transaksi->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Outlet</th>
                            <th>Kasir</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi as $t)
                            <tr>
                                <td>
                                    <div style="font-weight: 500;">{{ \Carbon\Carbon::parse($t->tgl)->format('d/m/Y') }}</div>
                                    <div style="font-size: 0.75rem; color: #6b7280;">{{ \Carbon\Carbon::parse($t->tgl)->format('H:i') }}</div>
                                </td>
                                <td>
                                    <div style="font-weight: 500;">{{ $t->outlet->nama ?? '-' }}</div>
                                </td>
                                <td>
                                    <div style="font-weight: 500;">{{ $t->user->name ?? '-' }}</div>
                                </td>
                                <td>
                                    <div style="font-weight: 500;">{{ $t->member->nama ?? '-' }}</div>
                                </td>
                                <td>
                                    <div class="total-amount">
                                        Rp {{ number_format($t->detailTransaksi->sum('subtotal') + $t->biaya_tambahan - $t->diskon, 0, ',', '.') }}
                                    </div>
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
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📊</div>
                    <h3>Tidak ada data transaksi</h3>
                    <p>Belum ada transaksi untuk periode yang dipilih</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>

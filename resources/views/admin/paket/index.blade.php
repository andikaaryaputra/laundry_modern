<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paket - CleanFresh Laundry</title>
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
        
        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }
        
        .package-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .package-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0ea5e9, #0284c7);
        }
        
        .package-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .package-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .package-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: white;
            margin-right: 1rem;
        }
        
        .package-name {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
        }
        
        .package-info {
            margin-bottom: 1.5rem;
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 0.75rem;
        }
        
        .info-label {
            font-weight: 500;
            color: #6b7280;
            min-width: 80px;
            font-size: 0.875rem;
        }
        
        .info-value {
            color: #1f2937;
            font-weight: 500;
        }
        
        .price-tag {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 1.1rem;
            display: inline-block;
            margin-bottom: 1rem;
        }
        
        .package-actions {
            display: flex;
            gap: 0.5rem;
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
            flex: 1;
            text-align: center;
        }
        
        .btn-edit:hover {
            background: #d97706;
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
            flex: 1;
        }
        
        .btn-delete:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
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
            
            .packages-grid {
                grid-template-columns: 1fr;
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
                <h1>Kelola Paket Layanan</h1>
                <a href="{{ route('paket.create') }}" class="btn-primary">
                    <span>🧺</span>
                    <span>Tambah Paket</span>
                </a>
            </div>
        </div>

        @if($pakets->count() > 0)
            <div class="packages-grid">
                @foreach($pakets as $paket)
                    <div class="package-card">
                        <div class="package-header">
                            <div class="package-icon">👕</div>
                            <div class="package-name">{{ $paket->nama_paket }}</div>
                        </div>
                        
                        <div class="price-tag">
                            Rp {{ number_format($paket->harga, 0, ',', '.') }}
                        </div>
                        
                        <div class="package-info">
                            <div class="info-item">
                                <div class="info-label">🏷️ Jenis:</div>
                                <div class="info-value">{{ ucfirst($paket->jenis) }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">👕 Item:</div>
                                <div class="info-value">{{ ucfirst(str_replace('_', ' ', $paket->item_type ?? 'Tidak ditentukan')) }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">🏪 Outlet:</div>
                                <div class="info-value">{{ $paket->outlet->nama ?? '-' }}</div>
                            </div>
                        </div>
                        
                        <div class="package-actions">
                            <a href="{{ route('paket.edit', $paket->id) }}" class="btn-edit">
                                <span>✏️</span>
                                <span>Edit</span>
                            </a>
                            <form action="{{ route('paket.destroy', $paket->id) }}" method="POST" style="display:inline;">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('Yakin hapus paket ini?')">
                                    <span>🗑️</span>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">📦</div>
                <h3>Belum ada paket layanan</h3>
                <p>Mulai dengan menambahkan paket layanan pertama Anda</p>
            </div>
        @endif
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - CleanFresh Laundry</title>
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
        
        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .welcome h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }
        
        .welcome p {
            color: #6b7280;
            font-size: 1.1rem;
        }
        
        .user-info {
            text-align: right;
        }
        
        .user-name {
            font-weight: 600;
            color: #0ea5e9;
            font-size: 1.1rem;
        }
        
        .user-role {
            background: #0ea5e9;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-block;
            margin-top: 0.5rem;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .dashboard-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0ea5e9, #0284c7);
        }
        
        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
        }
        
        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }
        
        .card-description {
            color: #6b7280;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }
        
        .card-link {
            display: inline-flex;
            align-items: center;
            background: #0ea5e9;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .card-link:hover {
            background: #0284c7;
            transform: translateY(-2px);
        }
        
        .logout-section {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
            text-align: center;
        }
        
        .logout-btn {
            background: #ef4444;
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        
        .logout-btn:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .welcome {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="welcome">
                <div>
                    <h1>Selamat Datang di Dashboard Admin</h1>
                    <p>Kelola sistem laundry dengan mudah dan efisien</p>
                </div>
                <div class="user-info">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Administrator</div>
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-icon">👨‍💼</div>
                <div class="card-title">Kelola User</div>
                <div class="card-description">Manajemen pengguna sistem, tambah, edit, dan hapus akun pengguna</div>
                <a href="{{ route('admin.user.index') }}" class="card-link">
                    <span>Kelola User</span>
                    <span style="margin-left: 0.5rem;">→</span>
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">🏢</div>
                <div class="card-title">Kelola Outlet</div>
                <div class="card-description">Manajemen outlet laundry, informasi lokasi dan kontak outlet</div>
                <a href="{{ route('admin.outlet.index') }}" class="card-link">
                    <span>Kelola Outlet</span>
                    <span style="margin-left: 0.5rem;">→</span>
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">🧺</div>
                <div class="card-title">Kelola Paket</div>
                <div class="card-description">Manajemen paket layanan laundry, harga dan jenis layanan</div>
                <a href="{{ route('admin.paket.index') }}" class="card-link">
                    <span>Kelola Paket</span>
                    <span style="margin-left: 0.5rem;">→</span>
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">👥</div>
                <div class="card-title">Kelola Member</div>
                <div class="card-description">Manajemen data pelanggan, registrasi dan informasi member</div>
                <a href="{{ route('admin.member.index') }}" class="card-link">
                    <span>Kelola Member</span>
                    <span style="margin-left: 0.5rem;">→</span>
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">💳</div>
                <div class="card-title">Kelola Transaksi</div>
                <div class="card-description">Manajemen transaksi laundry, riwayat dan status transaksi</div>
                <a href="{{ route('admin.transaksi.index') }}" class="card-link">
                    <span>Kelola Transaksi</span>
                    <span style="margin-left: 0.5rem;">→</span>
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📈</div>
                <div class="card-title">Laporan Transaksi</div>
                <div class="card-description">Analisis dan laporan keuangan, statistik transaksi</div>
                <a href="{{ route('admin.laporan') }}" class="card-link">
                    <span>Lihat Laporan</span>
                    <span style="margin-left: 0.5rem;">→</span>
                </a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📋</div>
                <div class="card-title">Log Aktivitas</div>
                <div class="card-description">Pantau aktivitas admin, riwayat perubahan data dan akses sistem</div>
                <a href="{{ route('admin.logs') }}" class="card-link">
                    <span>Lihat Log</span>
                    <span style="margin-left: 0.5rem;">→</span>
                </a>
            </div>
        </div>

        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <span>🚪</span>
                    <span style="margin-left: 0.5rem;">Logout</span>
                </button>
            </form>
        </div>
    </div>
</body>
</html>

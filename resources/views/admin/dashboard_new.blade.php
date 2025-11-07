<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - CleanFresh Laundry</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    <style>
        :root {
            --bg-primary: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            --bg-secondary: white;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --border-color: #e5e7eb;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            --card-hover-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            --accent-color: #0ea5e9;
            --accent-hover: #0284c7;
        }

        [data-theme="dark"] {
            --bg-primary: linear-gradient(135deg, #1f2937 0%, #111827 100%);
            --bg-secondary: #374151;
            --text-primary: #f9fafb;
            --text-secondary: #d1d5db;
            --border-color: #4b5563;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            --card-hover-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            --accent-color: #3b82f6;
            --accent-hover: #2563eb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            min-height: 100vh;
            color: var(--text-primary);
            transition: all 0.3s ease;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .header {
            background: var(--bg-secondary);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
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
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        .welcome p {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }
        
        .user-info {
            text-align: right;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-name {
            font-weight: 600;
            color: var(--accent-color);
            font-size: 1.1rem;
        }
        
        .user-role {
            background: var(--accent-color);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-block;
            margin-top: 0.5rem;
        }
        
        .theme-toggle {
            background: var(--bg-secondary);
            border: 2px solid var(--border-color);
            border-radius: 50px;
            padding: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }
        
        .theme-toggle:hover {
            border-color: var(--accent-color);
            color: var(--accent-color);
        }
        
        .theme-icon {
            font-size: 1rem;
            transition: transform 0.3s ease;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .dashboard-card {
            background: var(--bg-secondary);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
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
            background: linear-gradient(90deg, var(--accent-color), var(--accent-hover));
        }
        
        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--card-hover-shadow);
        }
        
        .card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--accent-color), var(--accent-hover));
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
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        .card-description {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }
        
        .card-link {
            display: inline-flex;
            align-items: center;
            background: var(--accent-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .card-link:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
        }
        
        .logout-section {
            background: var(--bg-secondary);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            text-align: center;
            transition: all 0.3s ease;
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
        
        .notification-badge {
            position: relative;
        }
        
        .notification-badge::after {
            content: '3';
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .stats-widget {
            background: var(--bg-secondary);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }
        
        .stat-item {
            text-align: center;
            padding: 1rem;
            background: var(--bg-primary);
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent-color);
            margin-bottom: 0.25rem;
        }
        
        .stat-label {
            font-size: 0.875rem;
            color: var(--text-secondary);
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
            
            .user-info {
                flex-direction: column;
                text-align: center;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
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
                    <div>
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">Administrator</div>
                    </div>
                    <button class="theme-toggle" onclick="toggleTheme()">
                        <span class="theme-icon">🌙</span>
                        <span>Dark Mode</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="stats-widget">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">12</div>
                    <div class="stat-label">Transaksi Hari Ini</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">Rp 2.5M</div>
                    <div class="stat-label">Pendapatan Bulan Ini</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">45</div>
                    <div class="stat-label">Member Aktif</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Kepuasan Pelanggan</div>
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

    <script>
        // Dark Mode Toggle
        function toggleTheme() {
            const body = document.body;
            const themeIcon = document.querySelector('.theme-icon');
            const themeText = document.querySelector('.theme-toggle span:last-child');
            
            if (body.getAttribute('data-theme') === 'dark') {
                body.removeAttribute('data-theme');
                themeIcon.textContent = '🌙';
                themeText.textContent = 'Dark Mode';
                localStorage.setItem('theme', 'light');
            } else {
                body.setAttribute('data-theme', 'dark');
                themeIcon.textContent = '☀️';
                themeText.textContent = 'Light Mode';
                localStorage.setItem('theme', 'dark');
            }
        }

        // Load saved theme
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.body.setAttribute('data-theme', 'dark');
                document.querySelector('.theme-icon').textContent = '☀️';
                document.querySelector('.theme-toggle span:last-child').textContent = 'Light Mode';
            }
        });

        // Add smooth animations
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.dashboard-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.style.animation = 'fadeInUp 0.6s ease forwards';
            });
        });

        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>

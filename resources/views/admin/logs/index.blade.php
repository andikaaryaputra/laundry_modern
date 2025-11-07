<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas Admin - CleanFresh Laundry</title>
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
        
        .search-filters {
            display: flex;
            gap: 1rem;
            align-items: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }
        
        .search-box {
            flex: 1;
        }
        
        .search-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fafafa;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #0ea5e9;
            background: white;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }
        
        .filter-group {
            min-width: 200px;
        }
        
        .filter-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fafafa;
            cursor: pointer;
        }
        
        .filter-select:focus {
            outline: none;
            border-color: #0ea5e9;
            background: white;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }
        
        .logs-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }
        
        .log-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #f3f4f6;
            transition: all 0.3s ease;
        }
        
        .log-item:hover {
            background: #f8fafc;
        }
        
        .log-item:last-child {
            border-bottom: none;
        }
        
        .log-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            margin-right: 1rem;
            flex-shrink: 0;
        }
        
        .log-icon.create {
            background: #d1fae5;
            color: #065f46;
        }
        
        .log-icon.update {
            background: #fef3c7;
            color: #92400e;
        }
        
        .log-icon.delete {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .log-icon.login {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .log-icon.logout {
            background: #e5e7eb;
            color: #374151;
        }
        
        .log-content {
            flex: 1;
        }
        
        .log-description {
            font-weight: 500;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }
        
        .log-meta {
            font-size: 0.875rem;
            color: #6b7280;
        }
        
        .log-time {
            font-size: 0.875rem;
            color: #6b7280;
            text-align: right;
            min-width: 120px;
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #0ea5e9;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 500;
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
            
            .search-filters {
                flex-direction: column;
            }
            
            .log-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .log-time {
                text-align: left;
                min-width: auto;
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
                <h1>📋 Log Aktivitas Admin</h1>
            </div>
            
            <div class="search-filters">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="🔍 Cari aktivitas..." class="search-input">
                </div>
                <div class="filter-group">
                    <select id="actionFilter" class="filter-select">
                        <option value="">Semua Aktivitas</option>
                        <option value="create">Create</option>
                        <option value="update">Update</option>
                        <option value="delete">Delete</option>
                        <option value="login">Login</option>
                        <option value="logout">Logout</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['total'] }}</div>
                <div class="stat-label">Total Aktivitas</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['today'] }}</div>
                <div class="stat-label">Hari Ini</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['users'] }}</div>
                <div class="stat-label">User Aktif</div>
            </div>
        </div>

        <div class="logs-container">
            @if($logs->count() > 0)
                @foreach($logs as $log)
                    <div class="log-item" data-action="{{ $log->action }}" data-description="{{ strtolower($log->description) }}">
                        <div class="log-icon {{ $log->action }}">
                            @switch($log->action)
                                @case('create')
                                    ➕
                                    @break
                                @case('update')
                                    ✏️
                                    @break
                                @case('delete')
                                    🗑️
                                    @break
                                @case('login')
                                    🔑
                                    @break
                                @case('logout')
                                    🚪
                                    @break
                                @default
                                    📝
                            @endswitch
                        </div>
                        <div class="log-content">
                            <div class="log-description">{{ $log->description }}</div>
                            <div class="log-meta">
                                Oleh: {{ $log->user->name }} 
                                @if($log->ip_address)
                                    • IP: {{ $log->ip_address }}
                                @endif
                            </div>
                        </div>
                        <div class="log-time">
                            {{ $log->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📝</div>
                    <h3>Belum ada log aktivitas</h3>
                    <p>Aktivitas admin akan tercatat di sini</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const actionFilter = document.getElementById('actionFilter');
            const logItems = document.querySelectorAll('.log-item');

            function filterLogs() {
                const searchTerm = searchInput.value.toLowerCase();
                const selectedAction = actionFilter.value;

                logItems.forEach(item => {
                    const description = item.dataset.description;
                    const action = item.dataset.action;
                    
                    const matchesSearch = description.includes(searchTerm);
                    const matchesAction = selectedAction === '' || action === selectedAction;
                    
                    if (matchesSearch && matchesAction) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            }

            searchInput.addEventListener('input', filterLogs);
            actionFilter.addEventListener('change', filterLogs);
        });
    </script>
</body>
</html>

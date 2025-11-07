<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - CleanFresh Laundry</title>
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
        
        .users-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }
        
        .user-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .user-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0ea5e9, #0284c7);
        }
        
        .user-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .user-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-right: 1rem;
            font-weight: 600;
        }
        
        .user-info {
            flex: 1;
        }
        
        .user-name {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }
        
        .user-username {
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .user-details {
            margin-bottom: 1.5rem;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
        }
        
        .detail-label {
            font-weight: 500;
            color: #6b7280;
            min-width: 80px;
            font-size: 0.875rem;
        }
        
        .detail-value {
            color: #1f2937;
            font-weight: 500;
        }
        
        .role-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
        }
        
        .role-admin {
            background: #dbeafe;
            color: #0ea5e9;
        }
        
        .role-kasir {
            background: #fef3c7;
            color: #d97706;
        }
        
        .role-owner {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .user-actions {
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
        
        .user-card.hidden {
            display: none;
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
            
            .users-grid {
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
                <h1>Kelola User</h1>
                <a href="{{ route('user.create') }}" class="btn-primary">
                    <span>👨‍💼</span>
                    <span>Tambah User</span>
                </a>
            </div>
            
            <div class="search-filters">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="🔍 Cari user..." class="search-input">
                </div>
                <div class="filter-group">
                    <select id="roleFilter" class="filter-select">
                        <option value="">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="kasir">Kasir</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
            </div>
        </div>

        @if($users->count() > 0)
            <div class="users-grid">
            @foreach($users as $user)
                    <div class="user-card">
                        <div class="user-header">
                            <div class="user-avatar">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="user-info">
                                <div class="user-name">{{ $user->name }}</div>
                                <div class="user-username">@{{ $user->username }}</div>
                            </div>
                        </div>
                        
                        <div class="user-details">
                            <div class="detail-item">
                                <div class="detail-label">👤 Role:</div>
                                <div class="detail-value">
                                    @php
                                        $roleClass = match($user->role) {
                                            'admin' => 'role-admin',
                                            'kasir' => 'role-kasir',
                                            'owner' => 'role-owner',
                                            default => 'role-admin'
                                        };
                                    @endphp
                                    <span class="role-badge {{ $roleClass }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">🏪 Outlet:</div>
                                <div class="detail-value">{{ $user->outlet->nama_outlet ?? '-' }}</div>
                            </div>
                        </div>
                        
                        <div class="user-actions">
                            <a href="{{ route('user.edit', $user->id) }}" class="btn-edit">
                                <span>✏️</span>
                                <span>Edit</span>
                            </a>
                    <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline;">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('Yakin hapus user ini?')">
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
                <div class="empty-state-icon">👥</div>
                <h3>Belum ada user</h3>
                <p>Mulai dengan menambahkan user pertama Anda</p>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const roleFilter = document.getElementById('roleFilter');
            const userCards = document.querySelectorAll('.user-card');

            function filterUsers() {
                const searchTerm = searchInput.value.toLowerCase();
                const selectedRole = roleFilter.value;

                userCards.forEach(card => {
                    const userName = card.querySelector('.user-name').textContent.toLowerCase();
                    const userRole = card.querySelector('.role-badge').textContent.toLowerCase();
                    
                    const matchesSearch = userName.includes(searchTerm);
                    const matchesRole = selectedRole === '' || userRole.includes(selectedRole);
                    
                    if (matchesSearch && matchesRole) {
                        card.classList.remove('hidden');
                    } else {
                        card.classList.add('hidden');
                    }
                });
            }

            searchInput.addEventListener('input', filterUsers);
            roleFilter.addEventListener('change', filterUsers);
        });
    </script>
</body>
</html>

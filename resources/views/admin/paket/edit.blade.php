<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket - CleanFresh Laundry</title>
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
            max-width: 800px;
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
        
        .form-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .form-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }
        
        .form-header p {
            color: #6b7280;
            font-size: 1.1rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fafafa;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #0ea5e9;
            background: white;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }
        
        .form-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fafafa;
            cursor: pointer;
        }
        
        .form-select:focus {
            outline: none;
            border-color: #0ea5e9;
            background: white;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }
        
        .btn-primary {
            background: #0ea5e9;
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary:hover {
            background: #0284c7;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-2px);
        }
        
        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .success-message {
            background: #d1fae5;
            color: #065f46;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid #a7f3d0;
        }
        
        .price-input {
            position: relative;
        }
        
        .price-input::before {
            content: 'Rp';
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            font-weight: 600;
            z-index: 1;
        }
        
        .price-input .form-input {
            padding-left: 2.5rem;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('paket.index') }}" class="back-btn">
            <span>←</span>
            <span>Kembali ke Daftar Paket</span>
        </a>
        
        <div class="form-container">
            <div class="form-header">
                <h1>✏️ Edit Paket Layanan</h1>
                <p>Ubah informasi paket {{ $paket->nama_paket }}</p>
            </div>

            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('paket.update', $paket->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="nama_paket" class="form-label">Nama Paket</label>
                    <input type="text" id="nama_paket" name="nama_paket" class="form-input" value="{{ old('nama_paket', $paket->nama_paket) }}" required>
                    @error('nama_paket')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jenis" class="form-label">Jenis Layanan</label>
                        <select id="jenis" name="jenis" class="form-select" required>
                            <option value="">Pilih Jenis</option>
                            <option value="kiloan" {{ old('jenis', $paket->jenis) == 'kiloan' ? 'selected' : '' }}>Kiloan</option>
                            <option value="satuan" {{ old('jenis', $paket->jenis) == 'satuan' ? 'selected' : '' }}>Satuan</option>
                        </select>
                        @error('jenis')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="item_type" class="form-label">Jenis Item</label>
                        <select id="item_type" name="item_type" class="form-select" required>
                            <option value="">Pilih Jenis Item</option>
                            <option value="bed_cover" {{ old('item_type', $paket->item_type ?? '') == 'bed_cover' ? 'selected' : '' }}>Bed Cover</option>
                            <option value="selimut" {{ old('item_type', $paket->item_type ?? '') == 'selimut' ? 'selected' : '' }}>Selimut</option>
                            <option value="kaos" {{ old('item_type', $paket->item_type ?? '') == 'kaos' ? 'selected' : '' }}>Kaos</option>
                            <option value="seragam" {{ old('item_type', $paket->item_type ?? '') == 'seragam' ? 'selected' : '' }}>Seragam</option>
                            <option value="celana" {{ old('item_type', $paket->item_type ?? '') == 'celana' ? 'selected' : '' }}>Celana</option>
                            <option value="jaket" {{ old('item_type', $paket->item_type ?? '') == 'jaket' ? 'selected' : '' }}>Jaket</option>
                            <option value="dress" {{ old('item_type', $paket->item_type ?? '') == 'dress' ? 'selected' : '' }}>Dress</option>
                            <option value="kemeja" {{ old('item_type', $paket->item_type ?? '') == 'kemeja' ? 'selected' : '' }}>Kemeja</option>
                            <option value="handuk" {{ old('item_type', $paket->item_type ?? '') == 'handuk' ? 'selected' : '' }}>Handuk</option>
                            <option value="sprei" {{ old('item_type', $paket->item_type ?? '') == 'sprei' ? 'selected' : '' }}>Sprei</option>
                            <option value="lainnya" {{ old('item_type', $paket->item_type ?? '') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('item_type')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group price-input">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" id="harga" name="harga" class="form-input" value="{{ old('harga', $paket->harga) }}" required>
                    @error('harga')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="id_outlet" class="form-label">Outlet</label>
                    <select id="id_outlet" name="id_outlet" class="form-select" required>
                        <option value="">Pilih Outlet</option>
                        @foreach($outlets as $outlet)
                            <option value="{{ $outlet->id }}" {{ old('id_outlet', $paket->id_outlet) == $outlet->id ? 'selected' : '' }}>
                                {{ $outlet->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_outlet')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <span>💾</span>
                        <span>Update Paket</span>
                    </button>
                    <a href="{{ route('paket.index') }}" class="btn-secondary">
                        <span>❌</span>
                        <span>Batal</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - CleanFresh Laundry</title>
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
        
        .info-box {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .info-box p {
            color: #0369a1;
            font-size: 0.875rem;
            margin: 0;
        }
        
        .package-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1.5rem 0;
        }
        
        .package-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .package-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
        }
        
        .btn-add-package {
            background: #10b981;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-add-package:hover {
            background: #059669;
            transform: translateY(-1px);
        }
        
        .package-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: grid;
            grid-template-columns: 2fr 1fr 2fr auto;
            gap: 1rem;
            align-items: end;
        }
        
        .package-item select,
        .package-item input {
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.875rem;
            width: 100%;
        }

        /* Prevent grid children from overflowing the container */
        .package-item > div {
            min-width: 0;
        }
        
        .btn-remove-package {
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-remove-package:hover {
            background: #dc2626;
        }
        
        .cost-summary {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1.5rem 0;
        }
        
        .cost-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }
        
        .cost-total {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1f2937;
            border-top: 2px solid #0ea5e9;
            padding-top: 0.5rem;
            margin-top: 0.5rem;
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
            
            .package-item {
                grid-template-columns: 1fr;
                gap: 0.5rem;
            }
            
            .package-item > div {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('transaksi.index') }}" class="back-btn">
            <span>←</span>
            <span>Kembali ke Daftar Transaksi</span>
        </a>
        
        <div class="form-container">
            <div class="form-header">
                <h1>💳 Tambah Transaksi Baru</h1>
                <p>Buat transaksi laundry baru</p>
            </div>

            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <div class="info-box">
                <p>💡 Kode invoice akan dibuat otomatis setelah transaksi disimpan</p>
            </div>

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="id_member" class="form-label">Member</label>
                        <select id="id_member" name="id_member" class="form-select" required>
                            <option value="">Pilih Member</option>
                            @foreach($members as $m)
                                <option value="{{ $m->id }}" {{ old('id_member') == $m->id ? 'selected' : '' }}>
                                    {{ $m->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_member')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="id_outlet" class="form-label">Outlet</label>
                        <select id="id_outlet" name="id_outlet" class="form-select" required>
                            <option value="">Pilih Outlet</option>
                            @foreach($outlets as $o)
                                <option value="{{ $o->id }}" {{ old('id_outlet') == $o->id ? 'selected' : '' }}>
                                    {{ $o->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_outlet')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="batas_waktu" class="form-label">Batas Waktu Pengambilan</label>
                        <input type="date" id="batas_waktu" name="batas_waktu" class="form-input" value="{{ old('batas_waktu', date('Y-m-d', strtotime('+3 days'))) }}" required>
                        @error('batas_waktu')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="status" class="form-label">Status Transaksi</label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="">Pilih Status</option>
                            <option value="baru" {{ old('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                            <option value="proses" {{ old('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                            <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="diambil" {{ old('status') == 'diambil' ? 'selected' : '' }}>Diambil</option>
                        </select>
                        @error('status')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="dibayar" class="form-label">Status Pembayaran</label>
                        <select id="dibayar" name="dibayar" class="form-select" required>
                            <option value="">Pilih Status</option>
                            <option value="belum_dibayar" {{ old('dibayar') == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                            <option value="dibayar" {{ old('dibayar') == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                        </select>
                        @error('dibayar')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="biaya_tambahan" class="form-label">Biaya Tambahan (Rp)</label>
                        <input type="number" id="biaya_tambahan" name="biaya_tambahan" class="form-input" value="{{ old('biaya_tambahan', 0) }}" min="0">
                        @error('biaya_tambahan')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="diskon" class="form-label">Diskon (Rp)</label>
                        <input type="number" id="diskon" name="diskon" class="form-input" value="{{ old('diskon', 0) }}" min="0">
                        @error('diskon')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="pajak" class="form-label">Pajak (%)</label>
                        <input type="number" id="pajak" name="pajak" class="form-input" value="{{ old('pajak', 11) }}" min="0" max="100">
                        @error('pajak')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Section Paket Laundry -->
                <div class="package-section">
                    <div class="package-header">
                        <h3 class="package-title">📦 Paket Laundry</h3>
                        <button type="button" class="btn-add-package" onclick="addPackage()">
                            <span>➕</span>
                            <span>Tambah Paket</span>
                        </button>
                    </div>
                    
                    <div id="packages-container">
                        <!-- Paket akan ditambahkan secara dinamis -->
                    </div>
                </div>

                <!-- Summary Biaya -->
                <div class="cost-summary">
                    <h3 style="margin-bottom: 1rem; color: #1f2937;">💰 Ringkasan Biaya</h3>
                    <div class="cost-item">
                        <span>Subtotal Paket:</span>
                        <span id="subtotal">Rp 0</span>
                    </div>
                    <div class="cost-item">
                        <span>Biaya Tambahan:</span>
                        <span id="biaya-tambahan-display">Rp 0</span>
                    </div>
                    <div class="cost-item">
                        <span>Diskon:</span>
                        <span id="diskon-display">- Rp 0</span>
                    </div>
                    <div class="cost-item">
                        <span>Pajak (<span id="pajak-percent">11</span>%):</span>
                        <span id="pajak-display">Rp 0</span>
                    </div>
                    <div class="cost-total">
                        <span>Total:</span>
                        <span id="total-cost">Rp 0</span>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <span>💾</span>
                        <span>Simpan Transaksi</span>
                    </button>
                    <a href="{{ route('transaksi.index') }}" class="btn-secondary">
                        <span>❌</span>
                        <span>Batal</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        let packageCount = 0;
        const packages = @json($pakets);

        function addPackage() {
            packageCount++;
            const container = document.getElementById('packages-container');
            
            const packageDiv = document.createElement('div');
            packageDiv.className = 'package-item';
            packageDiv.id = `package-${packageCount}`;
            
            packageDiv.innerHTML = `
                <div>
                    <label style="display: block; margin-bottom: 0.25rem; font-weight: 500; color: #374151;">Paket</label>
                    <select name="paket_id[]" onchange="updatePackagePrice(${packageCount})" required>
                        <option value="">Pilih Paket</option>
                        ${packages.map(pkg => `
                            <option value="${pkg.id}" data-price="${pkg.harga}" data-name="${pkg.nama_paket}">
                                ${pkg.nama_paket} - ${pkg.jenis} (${pkg.item_type ? pkg.item_type.replace('_', ' ') : 'N/A'}) - Rp ${parseInt(pkg.harga).toLocaleString('id-ID')}
                            </option>
                        `).join('')}
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.25rem; font-weight: 500; color: #374151;">Qty</label>
                    <input type="number" name="qty[]" value="1" min="1" onchange="updatePackagePrice(${packageCount})" required>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.25rem; font-weight: 500; color: #374151;">Keterangan</label>
                    <input type="text" name="keterangan[]" placeholder="Opsional">
                </div>
                <div>
                    <button type="button" class="btn-remove-package" onclick="removePackage(${packageCount})">
                        🗑️
                    </button>
                </div>
            `;
            
            container.appendChild(packageDiv);
            updateTotal();
        }

        function removePackage(packageId) {
            const packageDiv = document.getElementById(`package-${packageId}`);
            if (packageDiv) {
                packageDiv.remove();
                updateTotal();
            }
        }

        function updatePackagePrice(packageId) {
            const packageDiv = document.getElementById(`package-${packageId}`);
            const select = packageDiv.querySelector('select[name="paket_id[]"]');
            const qtyInput = packageDiv.querySelector('input[name="qty[]"]');
            
            if (select.value) {
                const price = parseFloat(select.dataset.price);
                const qty = parseInt(qtyInput.value) || 1;
                const total = price * qty;
                
                // Update display if needed
                console.log(`Package ${packageId}: ${select.dataset.name} x ${qty} = Rp ${total.toLocaleString('id-ID')}`);
            }
            
            updateTotal();
        }

        function updateTotal() {
            let subtotal = 0;
            
            // Calculate subtotal from packages
            const packageItems = document.querySelectorAll('.package-item');
            packageItems.forEach(item => {
                const select = item.querySelector('select[name="paket_id[]"]');
                const qtyInput = item.querySelector('input[name="qty[]"]');
                
                if (select.value && qtyInput.value) {
                    const price = parseFloat(select.dataset.price);
                    const qty = parseInt(qtyInput.value) || 1;
                    subtotal += price * qty;
                }
            });
            
            // Get additional costs
            const biayaTambahan = parseFloat(document.getElementById('biaya_tambahan').value) || 0;
            const diskon = parseFloat(document.getElementById('diskon').value) || 0;
            const pajakPercent = parseFloat(document.getElementById('pajak').value) || 0;
            
            // Calculate tax
            const beforeTax = subtotal + biayaTambahan - diskon;
            const pajak = (beforeTax * pajakPercent) / 100;
            const total = beforeTax + pajak;
            
            // Update display
            document.getElementById('subtotal').textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
            document.getElementById('biaya-tambahan-display').textContent = `Rp ${biayaTambahan.toLocaleString('id-ID')}`;
            document.getElementById('diskon-display').textContent = `- Rp ${diskon.toLocaleString('id-ID')}`;
            document.getElementById('pajak-percent').textContent = pajakPercent;
            document.getElementById('pajak-display').textContent = `Rp ${pajak.toLocaleString('id-ID')}`;
            document.getElementById('total-cost').textContent = `Rp ${total.toLocaleString('id-ID')}`;
        }

        // Add event listeners for cost inputs
        document.getElementById('biaya_tambahan').addEventListener('input', updateTotal);
        document.getElementById('diskon').addEventListener('input', updateTotal);
        document.getElementById('pajak').addEventListener('input', updateTotal);

        // Initialize with one package
        document.addEventListener('DOMContentLoaded', function() {
            addPackage();
        });
    </script>
</body>
</html>

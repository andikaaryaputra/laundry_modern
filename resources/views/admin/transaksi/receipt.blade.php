<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi - {{ $transaksi->kode_invoice }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            background: white;
            color: black;
            line-height: 1.2;
        }
        
        .receipt-container {
            max-width: 300px;
            margin: 0 auto;
            padding: 10px;
            background: white;
        }
        
        .receipt-header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        
        .receipt-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .receipt-subtitle {
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .receipt-info {
            font-size: 10px;
            margin-bottom: 10px;
        }
        
        .receipt-section {
            margin-bottom: 10px;
        }
        
        .receipt-label {
            font-weight: bold;
            font-size: 11px;
        }
        
        .receipt-value {
            font-size: 11px;
        }
        
        .receipt-line {
            border-bottom: 1px dashed #000;
            margin: 5px 0;
        }
        
        .receipt-items {
            margin: 10px 0;
        }
        
        .receipt-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            font-size: 10px;
        }
        
        .receipt-item-name {
            flex: 1;
        }
        
        .receipt-item-qty {
            margin: 0 5px;
        }
        
        .receipt-item-price {
            text-align: right;
            min-width: 60px;
        }
        
        .receipt-total {
            border-top: 1px dashed #000;
            padding-top: 5px;
            margin-top: 10px;
        }
        
        .receipt-total-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
            font-size: 11px;
        }
        
        .receipt-total-final {
            font-weight: bold;
            font-size: 12px;
            border-top: 1px solid #000;
            padding-top: 3px;
            margin-top: 5px;
        }
        
        .receipt-footer {
            text-align: center;
            margin-top: 15px;
            font-size: 10px;
        }
        
        .receipt-status {
            margin: 10px 0;
            padding: 5px;
            text-align: center;
            border: 1px solid #000;
            font-size: 11px;
        }
        
        .status-baru { background: #fff3cd; }
        .status-proses { background: #d1ecf1; }
        .status-selesai { background: #d4edda; }
        .status-diambil { background: #f8d7da; }
        
        .payment-lunas { background: #d4edda; }
        .payment-belum { background: #f8d7da; }
        
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            
            .receipt-container {
                max-width: none;
                width: 100%;
                padding: 5px;
            }
            
            .no-print {
                display: none !important;
            }
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            z-index: 1000;
        }
        
        .print-button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">🖨️ Print Struk</button>
    
    <div class="receipt-container">
        <!-- Header -->
        <div class="receipt-header">
            <div class="receipt-title">CLEANFRESH LAUNDRY</div>
            <div class="receipt-subtitle">Layanan Cuci Kiloan & Satuan</div>
            <div class="receipt-info">
                {{ $transaksi->outlet->nama ?? 'Outlet' }}<br>
                {{ $transaksi->outlet->alamat ?? 'Alamat Outlet' }}<br>
                Telp: {{ $transaksi->outlet->tlp ?? '000-000-000' }}
            </div>
        </div>
        
        <!-- Invoice Info -->
        <div class="receipt-section">
            <div class="receipt-label">INVOICE: {{ $transaksi->kode_invoice }}</div>
            <div class="receipt-value">Tanggal: {{ \Carbon\Carbon::parse($transaksi->tgl)->format('d/m/Y H:i') }}</div>
            <div class="receipt-value">Batas Waktu: {{ \Carbon\Carbon::parse($transaksi->batas_waktu)->format('d/m/Y H:i') }}</div>
        </div>
        
        <div class="receipt-line"></div>
        
        <!-- Customer Info -->
        <div class="receipt-section">
            <div class="receipt-label">PELANGGAN:</div>
            <div class="receipt-value">{{ $transaksi->member->nama ?? 'Guest' }}</div>
            <div class="receipt-value">{{ $transaksi->member->alamat ?? '' }}</div>
            <div class="receipt-value">Telp: {{ $transaksi->member->tlp ?? '' }}</div>
        </div>
        
        <div class="receipt-line"></div>
        
        <!-- Items -->
        <div class="receipt-section">
            <div class="receipt-label">DETAIL PESANAN:</div>
            <div class="receipt-items">
                @foreach($transaksi->detailTransaksi as $detail)
                <div class="receipt-item">
                    <div class="receipt-item-name">{{ $detail->paket->nama_paket }}</div>
                    <div class="receipt-item-qty">{{ $detail->qty }}x</div>
                    <div class="receipt-item-price">Rp {{ number_format($detail->paket->harga * $detail->qty, 0, ',', '.') }}</div>
                </div>
                @if($detail->keterangan)
                <div class="receipt-item" style="font-size: 9px; color: #666; margin-left: 10px;">
                    Note: {{ $detail->keterangan }}
                </div>
                @endif
                @endforeach
            </div>
        </div>
        
        <div class="receipt-line"></div>
        
        <!-- Total Calculation -->
        <div class="receipt-total">
            @php
                $subtotal = 0;
                foreach($transaksi->detailTransaksi as $detail) {
                    $subtotal += ($detail->paket->harga ?? 0) * ($detail->qty ?? 0);
                }
                $biayaTambahan = $transaksi->biaya_tambahan ?? 0;
                $diskon = $transaksi->diskon ?? 0;
                $pajakPercent = $transaksi->pajak ?? 0;
                $beforeTax = $subtotal + $biayaTambahan - $diskon;
                $pajak = ($beforeTax * $pajakPercent) / 100;
                $total = $beforeTax + $pajak;
            @endphp
            
            <div class="receipt-total-line">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            
            @if($biayaTambahan > 0)
            <div class="receipt-total-line">
                <span>Biaya Tambahan:</span>
                <span>Rp {{ number_format($biayaTambahan, 0, ',', '.') }}</span>
            </div>
            @endif
            
            @if($diskon > 0)
            <div class="receipt-total-line">
                <span>Diskon:</span>
                <span>- Rp {{ number_format($diskon, 0, ',', '.') }}</span>
            </div>
            @endif
            
            @if($pajak > 0)
            <div class="receipt-total-line">
                <span>Pajak ({{ $pajakPercent }}%):</span>
                <span>Rp {{ number_format($pajak, 0, ',', '.') }}</span>
            </div>
            @endif
            
            <div class="receipt-total-final">
                <div style="display: flex; justify-content: space-between;">
                    <span>TOTAL:</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Status -->
        <div class="receipt-status">
            <div>Status: <span class="status-{{ $transaksi->status }}">{{ ucfirst($transaksi->status) }}</span></div>
            <div>Pembayaran: <span class="payment-{{ $transaksi->dibayar == 'dibayar' ? 'lunas' : 'belum' }}">{{ ucfirst($transaksi->dibayar) }}</span></div>
        </div>
        
        <!-- Footer -->
        <div class="receipt-footer">
            <div class="receipt-line"></div>
            <div>Terima kasih atas kepercayaan Anda</div>
            <div>Struk ini sebagai bukti transaksi</div>
            <div>Simpan dengan baik untuk pengambilan</div>
            <div style="margin-top: 10px; font-size: 9px;">
                Dicetak: {{ now()->format('d/m/Y H:i:s') }}<br>
                Oleh: {{ $transaksi->user->name ?? 'System' }}
            </div>
        </div>
    </div>
    
    <script>
        // Auto print when page loads (optional)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>

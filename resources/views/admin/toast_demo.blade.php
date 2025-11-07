<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toast Notifications - CleanFresh Laundry</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            margin: 0;
            padding: 2rem;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .demo-section {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }

        .demo-section h2 {
            color: #1f2937;
            margin-bottom: 1rem;
        }

        .btn {
            background: #0ea5e9;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0.5rem;
            display: inline-block;
        }

        .btn:hover {
            background: #0284c7;
            transform: translateY(-2px);
        }

        .btn-success {
            background: #10b981;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-warning {
            background: #f59e0b;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-error {
            background: #ef4444;
        }

        .btn-error:hover {
            background: #dc2626;
        }

        /* Toast Container */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast {
            background: white;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 1rem;
            min-width: 300px;
            max-width: 400px;
            transform: translateX(100%);
            opacity: 0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .toast.show {
            transform: translateX(0);
            opacity: 1;
        }

        .toast::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #0ea5e9;
        }

        .toast.success::before {
            background: #10b981;
        }

        .toast.warning::before {
            background: #f59e0b;
        }

        .toast.error::before {
            background: #ef4444;
        }

        .toast-icon {
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .toast-content {
            flex: 1;
        }

        .toast-title {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }

        .toast-message {
            color: #6b7280;
            font-size: 0.875rem;
            line-height: 1.4;
        }

        .toast-close {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 0.25rem;
            border-radius: 4px;
            transition: all 0.2s ease;
            font-size: 1.25rem;
        }

        .toast-close:hover {
            background: #f3f4f6;
            color: #374151;
        }

        .progress-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: #0ea5e9;
            transition: width linear;
        }

        .toast.success .progress-bar {
            background: #10b981;
        }

        .toast.warning .progress-bar {
            background: #f59e0b;
        }

        .toast.error .progress-bar {
            background: #ef4444;
        }

        @media (max-width: 768px) {
            .toast-container {
                top: 10px;
                right: 10px;
                left: 10px;
            }

            .toast {
                min-width: auto;
                max-width: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="demo-section">
            <h2>🎉 Toast Notifications Demo</h2>
            <p>Klik tombol di bawah untuk melihat berbagai jenis notifikasi toast:</p>
            
            <button class="btn" onclick="showToast('info', 'Informasi', 'Ini adalah notifikasi informasi untuk admin.')">
                📢 Info Toast
            </button>
            
            <button class="btn btn-success" onclick="showToast('success', 'Berhasil!', 'Data berhasil disimpan ke database.')">
                ✅ Success Toast
            </button>
            
            <button class="btn btn-warning" onclick="showToast('warning', 'Peringatan', 'Perhatian! Ada beberapa data yang perlu diperiksa.')">
                ⚠️ Warning Toast
            </button>
            
            <button class="btn btn-error" onclick="showToast('error', 'Error!', 'Terjadi kesalahan saat memproses data.')">
                ❌ Error Toast
            </button>
        </div>

        <div class="demo-section">
            <h2>🚀 Fitur Website Menarik</h2>
            <p>Berikut adalah beberapa fitur menarik yang telah ditambahkan:</p>
            
            <ul style="line-height: 2; color: #6b7280;">
                <li>✨ <strong>Dark Mode Toggle</strong> - Beralih antara mode terang dan gelap</li>
                <li>📊 <strong>Dashboard Analytics</strong> - Statistik real-time di dashboard</li>
                <li>🔍 <strong>Search & Filter</strong> - Pencarian dan filter di semua halaman index</li>
                <li>📄 <strong>PDF Export</strong> - Export laporan ke format PDF</li>
                <li>📋 <strong>Activity Log</strong> - Log aktivitas admin untuk audit</li>
                <li>🎨 <strong>Modern UI/UX</strong> - Desain yang elegan dan responsif</li>
                <li>📱 <strong>Mobile Responsive</strong> - Tampilan optimal di semua device</li>
                <li>🎯 <strong>Toast Notifications</strong> - Notifikasi real-time yang menarik</li>
                <li>⚡ <strong>Smooth Animations</strong> - Animasi halus untuk pengalaman yang lebih baik</li>
                <li>🎨 <strong>Consistent Design</strong> - Desain yang konsisten di seluruh aplikasi</li>
            </ul>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <script>
        class ToastManager {
            constructor() {
                this.container = document.getElementById('toastContainer');
                this.toasts = new Map();
            }

            show(type, title, message, duration = 5000) {
                const toastId = Date.now().toString();
                const toast = this.createToast(toastId, type, title, message);
                
                this.container.appendChild(toast);
                this.toasts.set(toastId, toast);

                // Trigger animation
                setTimeout(() => {
                    toast.classList.add('show');
                }, 100);

                // Auto remove
                setTimeout(() => {
                    this.remove(toastId);
                }, duration);

                // Progress bar animation
                const progressBar = toast.querySelector('.progress-bar');
                progressBar.style.width = '100%';
                progressBar.style.transitionDuration = `${duration}ms`;

                return toastId;
            }

            createToast(id, type, title, message) {
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                toast.dataset.id = id;

                const icons = {
                    info: '📢',
                    success: '✅',
                    warning: '⚠️',
                    error: '❌'
                };

                toast.innerHTML = `
                    <div class="toast-icon">${icons[type] || icons.info}</div>
                    <div class="toast-content">
                        <div class="toast-title">${title}</div>
                        <div class="toast-message">${message}</div>
                    </div>
                    <button class="toast-close" onclick="toastManager.remove('${id}')">×</button>
                    <div class="progress-bar"></div>
                `;

                return toast;
            }

            remove(id) {
                const toast = this.toasts.get(id);
                if (toast) {
                    toast.classList.remove('show');
                    setTimeout(() => {
                        if (toast.parentNode) {
                            toast.parentNode.removeChild(toast);
                        }
                        this.toasts.delete(id);
                    }, 300);
                }
            }

            clear() {
                this.toasts.forEach((toast, id) => {
                    this.remove(id);
                });
            }
        }

        // Initialize toast manager
        const toastManager = new ToastManager();

        // Global function for easy access
        function showToast(type, title, message, duration) {
            return toastManager.show(type, title, message, duration);
        }

        // Auto-show welcome toast
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                showToast('success', 'Selamat Datang!', 'Website CleanFresh Laundry telah diperbarui dengan fitur-fitur menarik!', 6000);
            }, 1000);
        });

        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case '1':
                        e.preventDefault();
                        showToast('info', 'Keyboard Shortcut', 'Ctrl+1 untuk info toast');
                        break;
                    case '2':
                        e.preventDefault();
                        showToast('success', 'Keyboard Shortcut', 'Ctrl+2 untuk success toast');
                        break;
                    case '3':
                        e.preventDefault();
                        showToast('warning', 'Keyboard Shortcut', 'Ctrl+3 untuk warning toast');
                        break;
                    case '4':
                        e.preventDefault();
                        showToast('error', 'Keyboard Shortcut', 'Ctrl+4 untuk error toast');
                        break;
                }
            }
        });
    </script>
</body>
</html>

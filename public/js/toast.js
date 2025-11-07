/**
 * Toast Notification System for CleanFresh Laundry
 * Modern, elegant toast notifications with animations
 */

class ToastManager {
    constructor() {
        this.container = null;
        this.toasts = new Map();
        this.init();
    }

    init() {
        // Create toast container if it doesn't exist
        if (!document.getElementById('toast-container')) {
            this.container = document.createElement('div');
            this.container.id = 'toast-container';
            this.container.className = 'toast-container';
            document.body.appendChild(this.container);
        } else {
            this.container = document.getElementById('toast-container');
        }

        // Add CSS if not already added
        this.addStyles();
    }

    addStyles() {
        if (document.getElementById('toast-styles')) return;

        const style = document.createElement('style');
        style.id = 'toast-styles';
        style.textContent = `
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
                font-family: 'Inter', sans-serif;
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
                font-size: 0.875rem;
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
                line-height: 1;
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
                width: 100%;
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
        `;
        document.head.appendChild(style);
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
        if (progressBar) {
            progressBar.style.width = '0%';
            setTimeout(() => {
                progressBar.style.width = '100%';
                progressBar.style.transitionDuration = `${duration}ms`;
            }, 100);
        }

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
            <button class="toast-close" onclick="window.toastManager.remove('${id}')">×</button>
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

// Initialize toast manager globally
window.toastManager = new ToastManager();

// Global helper functions
window.showToast = function(type, title, message, duration) {
    return window.toastManager.show(type, title, message, duration);
};

window.showSuccess = function(title, message, duration) {
    return window.toastManager.show('success', title, message, duration);
};

window.showError = function(title, message, duration) {
    return window.toastManager.show('error', title, message, duration);
};

window.showWarning = function(title, message, duration) {
    return window.toastManager.show('warning', title, message, duration);
};

window.showInfo = function(title, message, duration) {
    return window.toastManager.show('info', title, message, duration);
};

// Auto-show success toast for form submissions
document.addEventListener('DOMContentLoaded', function() {
    // Check for success messages in URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success')) {
        showSuccess('Berhasil!', urlParams.get('message') || 'Operasi berhasil dilakukan.');
    }
    if (urlParams.get('error')) {
        showError('Error!', urlParams.get('message') || 'Terjadi kesalahan.');
    }
});

// Form submission success handling
document.addEventListener('submit', function(e) {
    const form = e.target;
    if (form.classList.contains('toast-form')) {
        e.preventDefault();
        
        // Simulate form submission
        const formData = new FormData(form);
        const action = form.action;
        
        fetch(action, {
            method: form.method,
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess('Berhasil!', data.message || 'Data berhasil disimpan.');
                if (data.redirect) {
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1500);
                }
            } else {
                showError('Error!', data.message || 'Terjadi kesalahan saat menyimpan data.');
            }
        })
        .catch(error => {
            showError('Error!', 'Terjadi kesalahan jaringan.');
        });
    }
});

console.log('🍞 Toast Notification System loaded successfully!');

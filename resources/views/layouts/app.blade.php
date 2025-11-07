<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CleanFresh Laundry')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link href="{{ asset('css/typography.css') }}" rel="stylesheet">
    <link href="{{ asset('css/components.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dark-mode.css') }}" rel="stylesheet">
    
    <!-- Additional Styles -->
    @yield('styles')
    
    <style>
        /* Global Layout Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: var(--bg-primary, linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%));
            min-height: 100vh;
            color: var(--text-primary, #1f2937);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        .app-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .main-content {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }
        
        .page-header {
            background: var(--bg-secondary, white);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow, 0 4px 6px rgba(0, 0, 0, 0.05));
            border: 1px solid var(--border-color, #e5e7eb);
            transition: all 0.3s ease;
        }
        
        .page-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .page-title h1 {
            font-family: 'Poppins', 'Inter', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary, #1f2937);
            letter-spacing: -0.025em;
        }
        
        .page-subtitle {
            color: var(--text-secondary, #6b7280);
            font-size: 1rem;
            font-weight: 400;
        }
        
        .back-btn {
            background: transparent;
            color: var(--text-secondary, #6b7280);
            padding: 0.5rem 0;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            border-bottom: 2px solid transparent;
            font-size: 0.875rem;
        }
        
        .back-btn:hover {
            color: var(--accent-color, #0ea5e9);
            border-bottom-color: var(--accent-color, #0ea5e9);
        }
        
        .content-wrapper {
            background: var(--bg-secondary, white);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow, 0 4px 6px rgba(0, 0, 0, 0.05));
            border: 1px solid var(--border-color, #e5e7eb);
            transition: all 0.3s ease;
        }
        
        .footer {
            margin-top: auto;
            padding: 2rem;
            text-align: center;
            color: var(--text-secondary, #6b7280);
            font-size: 0.875rem;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }
            
            .page-header,
            .content-wrapper {
                padding: 1.5rem;
            }
            
            .page-title {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .page-title h1 {
                font-size: 1.75rem;
            }
        }
        
        @media (max-width: 480px) {
            .main-content {
                padding: 0.5rem;
            }
            
            .page-header,
            .content-wrapper {
                padding: 1rem;
            }
            
            .page-title h1 {
                font-size: 1.5rem;
            }
        }
        
        /* Loading States */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(4px);
        }
        
        .loading-spinner {
            width: 3rem;
            height: 3rem;
            border: 4px solid var(--border-color, #e5e7eb);
            border-top: 4px solid var(--accent-color, #0ea5e9);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Smooth Transitions */
        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }
        
        /* Focus Styles */
        *:focus {
            outline: 2px solid var(--accent-color, #0ea5e9);
            outline-offset: 2px;
        }
        
        /* Selection Styles */
        ::selection {
            background: var(--accent-color, #0ea5e9);
            color: white;
        }
        
        /* Scrollbar Styles */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--bg-tertiary, #f8fafc);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--border-color, #e5e7eb);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--text-tertiary, #9ca3af);
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Theme Toggle -->
        <div style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
            <button class="theme-toggle" onclick="toggleTheme()">
                <span class="theme-icon">🌙</span>
                <span class="theme-text">Dark Mode</span>
            </button>
        </div>
        
        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
        
        <!-- Footer -->
        <footer class="footer">
            <p>&copy; {{ date('Y') }} CleanFresh Laundry. All rights reserved.</p>
        </footer>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay" style="display: none;">
        <div class="loading-spinner"></div>
    </div>
    
    <!-- Toast Container -->
    <div id="toast-container" class="toast-container"></div>
    
    <!-- JavaScript -->
    <script src="{{ asset('js/dark-mode.js') }}"></script>
    <script src="{{ asset('js/toast.js') }}"></script>
    
    <!-- Additional Scripts -->
    @yield('scripts')
    
    <script>
        // Global loading function
        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }
        
        function hideLoading() {
            document.getElementById('loadingOverlay').style.display = 'none';
        }
        
        // Auto-hide loading after page load
        document.addEventListener('DOMContentLoaded', function() {
            hideLoading();
        });
        
        // Show loading on form submissions
        document.addEventListener('submit', function(e) {
            if (e.target.classList.contains('loading-form')) {
                showLoading();
            }
        });
        
        // Show loading on link clicks
        document.addEventListener('click', function(e) {
            if (e.target.closest('a') && !e.target.closest('a').href.startsWith('#')) {
                showLoading();
            }
        });
        
        // Prevent loading on back button
        window.addEventListener('pageshow', function(e) {
            hideLoading();
        });
    </script>
</body>
</html>

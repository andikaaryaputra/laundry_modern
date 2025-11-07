/**
 * Dark Mode Manager for CleanFresh Laundry
 * Handles theme switching and persistence
 */

class DarkModeManager {
    constructor() {
        this.theme = localStorage.getItem('theme') || 'light';
        this.init();
    }

    init() {
        // Apply saved theme
        this.applyTheme(this.theme);
        
        // Add theme toggle functionality
        this.addThemeToggle();
        
        // Listen for system theme changes
        this.listenForSystemTheme();
        
        // Add keyboard shortcut
        this.addKeyboardShortcut();
    }

    applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        this.theme = theme;
        localStorage.setItem('theme', theme);
        
        // Update theme toggle button if it exists
        this.updateThemeToggle();
        
        // Dispatch theme change event
        window.dispatchEvent(new CustomEvent('themeChanged', { 
            detail: { theme } 
        }));
    }

    toggleTheme() {
        const newTheme = this.theme === 'light' ? 'dark' : 'light';
        this.applyTheme(newTheme);
        
        // Show toast notification
        if (window.showToast) {
            window.showToast('info', 'Theme Changed', 
                `Switched to ${newTheme} mode`, 2000);
        }
    }

    addThemeToggle() {
        // Create theme toggle button if it doesn't exist
        if (!document.querySelector('.theme-toggle')) {
            const toggle = document.createElement('button');
            toggle.className = 'theme-toggle';
            toggle.innerHTML = `
                <span class="theme-icon">🌙</span>
                <span class="theme-text">Dark Mode</span>
            `;
            toggle.onclick = () => this.toggleTheme();
            
            // Try to add to header or create a floating button
            const header = document.querySelector('.header .welcome, .page-title');
            if (header) {
                header.appendChild(toggle);
            } else {
                // Create floating toggle
                toggle.style.position = 'fixed';
                toggle.style.top = '20px';
                toggle.style.right = '20px';
                toggle.style.zIndex = '1000';
                document.body.appendChild(toggle);
            }
        }
    }

    updateThemeToggle() {
        const toggle = document.querySelector('.theme-toggle');
        if (toggle) {
            const icon = toggle.querySelector('.theme-icon');
            const text = toggle.querySelector('.theme-text');
            
            if (this.theme === 'dark') {
                icon.textContent = '☀️';
                text.textContent = 'Light Mode';
            } else {
                icon.textContent = '🌙';
                text.textContent = 'Dark Mode';
            }
        }
    }

    listenForSystemTheme() {
        if (window.matchMedia) {
            const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
            mediaQuery.addListener((e) => {
                // Only auto-switch if user hasn't manually set a preference
                if (!localStorage.getItem('theme')) {
                    this.applyTheme(e.matches ? 'dark' : 'light');
                }
            });
        }
    }

    addKeyboardShortcut() {
        document.addEventListener('keydown', (e) => {
            // Ctrl/Cmd + Shift + D to toggle theme
            if ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key === 'D') {
                e.preventDefault();
                this.toggleTheme();
            }
        });
    }

    // Public methods
    setTheme(theme) {
        if (['light', 'dark'].includes(theme)) {
            this.applyTheme(theme);
        }
    }

    getTheme() {
        return this.theme;
    }

    isDark() {
        return this.theme === 'dark';
    }

    isLight() {
        return this.theme === 'light';
    }
}

// Initialize dark mode manager
window.darkModeManager = new DarkModeManager();

// Global helper functions
window.toggleTheme = function() {
    window.darkModeManager.toggleTheme();
};

window.setTheme = function(theme) {
    window.darkModeManager.setTheme(theme);
};

window.getTheme = function() {
    return window.darkModeManager.getTheme();
};

// Auto-apply theme on page load
document.addEventListener('DOMContentLoaded', function() {
    // Ensure theme is applied immediately
    const theme = window.darkModeManager.getTheme();
    document.documentElement.setAttribute('data-theme', theme);
    
    // Add smooth transition class
    document.body.classList.add('theme-transition');
    
    // Remove transition class after a delay to prevent flash
    setTimeout(() => {
        document.body.classList.remove('theme-transition');
    }, 100);
});

// Add CSS for smooth transitions
const style = document.createElement('style');
style.textContent = `
    .theme-transition * {
        transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease !important;
    }
    
    .theme-toggle {
        background: var(--bg-secondary);
        border: 2px solid var(--border-color);
        border-radius: 50px;
        padding: 0.5rem 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-secondary);
        font-family: inherit;
    }
    
    .theme-toggle:hover {
        border-color: var(--accent-color);
        color: var(--accent-color);
        transform: translateY(-2px);
    }
    
    .theme-icon {
        font-size: 1rem;
        transition: transform 0.3s ease;
    }
    
    .theme-toggle:hover .theme-icon {
        transform: rotate(180deg);
    }
`;
document.head.appendChild(style);

console.log('🌙 Dark Mode Manager loaded successfully!');
console.log('💡 Press Ctrl+Shift+D to toggle theme');

// UdharDesk Global Client Scripts

document.addEventListener('DOMContentLoaded', () => {
    // Initialize Theme
    initTheme();

    // Initialize Mobile Navigation
    initMobileNav();

    // Initialize Lucide Icons (called once at start)
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Initialize GSAP Animations and transitions
    if (typeof gsap !== 'undefined') {
        initTransitions();
        initCountUps();
    } else {
        // Fallback: hide the transition overlay immediately if GSAP is not available
        const overlay = document.getElementById('page-overlay');
        if (overlay) {
            overlay.style.opacity = '0';
            overlay.style.pointerEvents = 'none';
            overlay.style.display = 'none';
        }
    }

    // Close modal when clicking outside on the overlay backdrop
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal(this.id);
            }
        });
    });
});

/**
 * Dark/Light Theme Manager
 */
function initTheme() {
    const themeToggleBtns = document.querySelectorAll('.theme-toggle');
    if (themeToggleBtns.length === 0) return;

    // Get theme from localStorage or default to system preference
    const savedTheme = localStorage.getItem('theme');
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const currentTheme = savedTheme || (systemPrefersDark ? 'dark' : 'light');

    // Apply theme
    setTheme(currentTheme);

    themeToggleBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const newTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            setTheme(newTheme);
        });
    });
}

function setTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('theme', theme);

    // Update Toggle Icons
    const themeToggleBtns = document.querySelectorAll('.theme-toggle');
    themeToggleBtns.forEach(btn => {
        if (theme === 'dark') {
            btn.innerHTML = '<i data-lucide="sun"></i>';
        } else {
            btn.innerHTML = '<i data-lucide="moon"></i>';
        }
    });

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

/**
 * Mobile Navigation Drawer Toggle
 */
function initMobileNav() {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const sidebar = document.querySelector('.sidebar');
    
    if (mobileMenuBtn && sidebar) {
        mobileMenuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            sidebar.classList.toggle('open');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== mobileMenuBtn) {
                sidebar.classList.remove('open');
            }
        });
    }
}

/**
 * Modal Handling Helper functions
 */
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('open');
        
        // Elastic pop-in animation using GSAP
        const container = modal.querySelector('.modal-container');
        if (container && typeof gsap !== 'undefined') {
            gsap.fromTo(container, 
                { scale: 0.8, opacity: 0, y: 30 },
                { scale: 1, opacity: 1, y: 0, duration: 0.45, ease: "back.out(1.5)" }
            );
        }
        
        // Auto focus first input
        const firstInput = modal.querySelector('input, select, textarea');
        if (firstInput) setTimeout(() => firstInput.focus(), 150);
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        const container = modal.querySelector('.modal-container');
        if (container && typeof gsap !== 'undefined') {
            // Smooth zoom-out fade animation
            gsap.to(container, {
                scale: 0.8,
                opacity: 0,
                y: 30,
                duration: 0.25,
                ease: "power2.in",
                onComplete: () => {
                    modal.classList.remove('open');
                }
            });
        } else {
            modal.classList.remove('open');
        }
    }
}

/**
 * Dynamic Toast Notifications
 */
function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icon = type === 'success' ? 'check-circle' : 'alert-circle';
    toast.innerHTML = `
        <i data-lucide="${icon}" style="color: ${type === 'success' ? 'var(--color-got)' : 'var(--color-gave)'}"></i>
        <span>${escapeHtml(message)}</span>
    `;

    container.appendChild(toast);
    
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Trigger transition
    setTimeout(() => toast.classList.add('show'), 10);

    // Remove toast after delay
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

/**
 * Safe HTML Escaper
 */
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.toString().replace(/[&<>"']/g, m => map[m]);
}

/**
 * Universal AJAX fetch handler
 */
async function sendAPIRequest(url, data) {
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();
        return result;
    } catch (error) {
        console.error('API Request Failure:', error);
        return { success: false, message: 'Server connection error. Please try again.' };
    }
}

/**
 * GSAP Transition Manager: Entrance & exit animations
 */
function initTransitions() {
    const overlay = document.getElementById('page-overlay');
    if (!overlay) return;

    // Entrance: Fade out overlay screen and slide up content components
    gsap.to(overlay, {
        opacity: 0,
        duration: 0.4,
        ease: "power2.out",
        onComplete: () => {
            overlay.style.pointerEvents = 'none';
            overlay.style.display = 'none';
        }
    });

    // Content stagger animation
    gsap.from('.sidebar, .mobile-header', {
        x: -30,
        opacity: 0,
        duration: 0.5,
        ease: "power2.out"
    });

    gsap.from('.main-content > *:not(.modal-overlay)', {
        y: 20,
        opacity: 0,
        duration: 0.5,
        stagger: 0.08,
        ease: "power2.out"
    });

    // Animate timeline rows on ledger.php if present
    if (document.querySelector('.ledger-timeline')) {
        gsap.from('.ledger-item', {
            y: 30,
            opacity: 0,
            duration: 0.6,
            stagger: 0.05,
            ease: "power2.out",
            delay: 0.2
        });
    }
}

/**
 * GSAP Count-Up stats manager
 */
function initCountUps() {
    const selectors = ['#stat-receivable', '#stat-payable', '#stat-net'];
    selectors.forEach(selector => {
        const el = document.querySelector(selector);
        if (!el) return;
        const text = el.innerText.trim();
        
        let isNegative = text.includes('-');
        const numericValue = parseFloat(text.replace(/[^0-9.]/g, ''));
        if (isNaN(numericValue) || numericValue === 0) return;
        
        const prefix = text.includes('+') ? '+' : '';
        
        const counterObj = { val: 0 };
        gsap.to(counterObj, {
            val: numericValue,
            duration: 1.2,
            ease: "power3.out",
            onUpdate: () => {
                let valStr = counterObj.val.toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
                el.innerText = (isNegative ? '-' : prefix) + '₹' + valStr;
            }
        });
    });
}

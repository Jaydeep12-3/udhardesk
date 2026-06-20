<?php
// Reusable navigation header component
require_once __DIR__ . '/auth.php';
require_login();

// Helper to check active navigation tab
function is_active_page($page_name) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page === $page_name) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Manage your credit, debit, customer accounts, and generate reports online with the UdharDesk merchant dashboard.">
    <title>UdharDesk - Digital Ledger System</title>
    
    <!-- CSS Stylesheets -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Chart.js CDN for Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- GSAP for animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>
<body>

<!-- Page Transition Overlay -->
<div class="page-transition-overlay" id="page-overlay"></div>

<!-- Background Glowing Blobs -->
<div class="blob-container">
    <div class="blob blob-purple"></div>
    <div class="blob blob-blue"></div>
    <div class="blob blob-green"></div>
</div>

<!-- Mobile Header Top Bar -->
<div class="mobile-header">
    <div style="display: flex; align-items: center; gap: 0.75rem;">
        <!-- Embedded Fintech SVG Logo (App Icon) -->
        <svg class="logo-icon" width="24" height="24" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="logoGradMobile" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#6366f1" />
                    <stop offset="100%" stop-color="#10b981" />
                </linearGradient>
            </defs>
            <rect x="2" y="2" width="28" height="28" rx="8" fill="url(#logoGradMobile)" />
            <path d="M9 9V17C9 20.3137 11.6863 23 15 23H17C20.3137 23 23 20.3137 23 17V15C23 11.6863 20.3137 9 17 9H9ZM17 19H13V13H17C18.6569 13 20 14.3431 20 16C20 17.6569 18.6569 19 17 19Z" fill="white" />
        </svg>
        <span class="logo-text" style="font-size: 18px;">UdharDesk</span>
    </div>
    <div style="display: flex; align-items: center; gap: 0.5rem;">
        <button id="theme-toggle-btn-mobile" class="theme-toggle">
            <i data-lucide="moon"></i>
        </button>
    </div>
</div>

<div class="app-container">
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="logo-container">
            <!-- Embedded Fintech SVG Logo -->
            <svg class="logo-icon" width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink: 0;">
                <defs>
                    <linearGradient id="logoGradSidebar" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#6366f1" />
                        <stop offset="100%" stop-color="#10b981" />
                    </linearGradient>
                </defs>
                <rect x="2" y="2" width="28" height="28" rx="8" fill="url(#logoGradSidebar)" />
                <path d="M9 9V17C9 20.3137 11.6863 23 15 23H17C20.3137 23 23 20.3137 23 17V15C23 11.6863 20.3137 9 17 9H9ZM17 19H13V13H17C18.6569 13 20 14.3431 20 16C20 17.6569 18.6569 19 17 19Z" fill="white" />
            </svg>
            <span class="logo-text">UdharDesk</span>
        </div>
        
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-link <?php echo is_active_page('dashboard.php'); ?>">
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>
            <a href="customers.php" class="nav-link <?php echo is_active_page('customers.php'); ?> <?php echo is_active_page('ledger.php'); ?>">
                <i data-lucide="users"></i>
                <span>Customers</span>
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0 0.5rem; margin-bottom: 0.5rem;">
                <span style="font-size: 12px; color: var(--text-muted); font-weight: 500;">Appearance</span>
                <button id="theme-toggle-btn-sidebar" class="theme-toggle" style="padding: 6px;">
                    <i data-lucide="moon"></i>
                </button>
            </div>
            
            <div class="user-profile">
                <div class="avatar">
                    <?php echo strtoupper(substr($_SESSION['username'], 0, 2)); ?>
                </div>
                <div class="user-info">
                    <div class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                    <div class="business-name"><?php echo htmlspecialchars($_SESSION['business_name']); ?></div>
                </div>
            </div>
            
            <a href="logout.php" class="nav-link" style="color: var(--color-got); background: var(--color-got-light); border: 1px solid var(--color-got-border); margin-top: 0.5rem;">
                <i data-lucide="log-out"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>
    
    <!-- Mobile Bottom Navigation Bar -->
    <nav class="mobile-bottom-nav">
        <a href="dashboard.php" class="bottom-nav-link <?php echo is_active_page('dashboard.php'); ?>">
            <i data-lucide="layout-dashboard"></i>
            <span>Dashboard</span>
        </a>
        <a href="customers.php" class="bottom-nav-link <?php echo is_active_page('customers.php'); ?> <?php echo is_active_page('ledger.php'); ?>">
            <i data-lucide="users"></i>
            <span>Customers</span>
        </a>
        <a href="logout.php" class="bottom-nav-link" style="color: var(--color-got);">
            <i data-lucide="log-out"></i>
            <span>Logout</span>
        </a>
    </nav>
    
    <!-- Main Content Body -->
    <main class="main-content">

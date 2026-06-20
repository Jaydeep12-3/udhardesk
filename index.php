<?php
// Root router & Marketing Landing Page
require_once 'includes/auth.php';
require_once 'config/db.php';

// If already logged in, redirect straight to dashboard
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

// Fetch recent reviews from the database
$reviews = [];
try {
    $stmt = $pdo->query("SELECT * FROM reviews ORDER BY created_at DESC LIMIT 6");
    $reviews = $stmt->fetchAll();
} catch (PDOException $e) {
    // Fail gracefully if table not created yet
    $reviews = [];
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="UdharDesk is a premium digital ledger and accounting system for merchants. Record credits, send instant reminders, and manage your business cash flow easily.">
    <title>UdharDesk - The Modern Digital Ledger for Smart Businesses</title>
    <!-- Dynamic cache buster for stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- GSAP for smooth page animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>
<body class="landing-container">

    <!-- Hidden Quick Demo Login Form -->
    <form id="hidden-demo-form" method="POST" action="login.php" style="display: none;">
        <input type="hidden" name="username_or_email" value="demo">
        <input type="hidden" name="password" value="demo123">
    </form>

    <!-- Page Transition Overlay -->
    <div class="page-transition-overlay" id="page-overlay" style="opacity: 1;"></div>

    <!-- Glowing Background Blobs -->
    <div class="blob-container">
        <div class="blob blob-purple" style="opacity: 0.15; filter: blur(120px);"></div>
        <div class="blob blob-blue" style="opacity: 0.18; filter: blur(120px); animation-delay: -6s;"></div>
        <div class="blob blob-green" style="opacity: 0.08; filter: blur(120px); animation-delay: -12s;"></div>
    </div>

    <!-- Header Navigation -->
    <header class="landing-header">
        <a href="index.php" class="landing-logo">
            <!-- Embedded Premium Logo -->
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="landingLogoGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#6366f1" />
                        <stop offset="100%" stop-color="#10b981" />
                    </linearGradient>
                </defs>
                <rect x="2" y="2" width="28" height="28" rx="8" fill="url(#landingLogoGrad)" />
                <path d="M9 9V17C9 20.3137 11.6863 23 15 23H17C20.3137 23 23 20.3137 23 17V15C23 11.6863 20.3137 9 17 9H9ZM17 19H13V13H17C18.6569 13 20 14.3431 20 16C20 17.6569 18.6569 19 17 19Z" fill="white" />
            </svg>
            <span>UdharDesk</span>
        </a>
        <div style="display: flex; align-items: center; gap: 1rem;">
            <a href="login.php" class="landing-btn landing-btn-secondary transition-link" style="height: 40px; font-size: 14px;">Sign In</a>
            <a href="register.php" class="landing-btn landing-btn-primary transition-link" style="height: 40px; font-size: 14px; background: linear-gradient(135deg, #6366f1, #3b82f6);">Get Started</a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="landing-hero">
        <div class="hero-content">
            <div class="hero-badge">
                <i data-lucide="sparkles" style="width: 14px; height: 14px;"></i>
                <span>Modern merchant ledger system</span>
            </div>
            
            <h1 class="hero-title">
                The Modern <span>Digital Ledger</span> for Smart Businesses.
            </h1>
            
            <p class="hero-desc">
                Say goodbye to dusty notebook ledgers. Seamlessly record customer credits, send automated reminders, collect payments faster, and track your business balance in real-time.
            </p>
            
            <div class="landing-btn-group">
                <a href="register.php" class="landing-btn landing-btn-primary transition-link">
                    Create Free Account <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
                </a>
                <button type="button" class="landing-btn landing-btn-secondary" id="explore-demo-btn">
                    Explore Live Demo <i data-lucide="play" style="width: 18px; height: 18px;"></i>
                </button>
            </div>
            
            <p style="font-size: 13px; color: #64748b; margin-top: 0.5rem; display: flex; align-items: center; gap: 8px; justify-content: center; justify-content: flex-start;">
                <i data-lucide="shield-check" style="width: 16px; height: 16px; color: #10b981;"></i>
                Trusted by 10,000+ small businesses & retail shops.
            </p>
        </div>

        <div class="landing-mockup-wrapper">
            <!-- Glassmorphic Dashboard Mockup -->
            <div class="landing-dashboard-mockup">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; border-bottom: 1px solid rgba(255, 255, 255, 0.05); padding-bottom: 0.75rem;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: #10b981;"></span>
                        <span style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em;">Live Preview Dashboard</span>
                    </div>
                    <span style="font-size: 12px; color: #10b981; font-weight: 600; background: rgba(16, 185, 129, 0.1); padding: 2px 8px; border-radius: 12px;">Active</span>
                </div>

                <!-- Balance Stats Grid Mockup -->
                <div class="mock-stat-grid">
                    <div class="mock-stat-card">
                        <span style="font-size: 11px; color: #64748b; display: block; margin-bottom: 4px;">To Receive (Credit)</span>
                        <span style="font-size: 18px; font-weight: 800; color: #10b981; font-family: var(--font-heading);">₹14,850.00</span>
                    </div>
                    <div class="mock-stat-card">
                        <span style="font-size: 11px; color: #64748b; display: block; margin-bottom: 4px;">To Pay (Payable)</span>
                        <span style="font-size: 18px; font-weight: 800; color: #f43f5e; font-family: var(--font-heading);">₹8,500.00</span>
                    </div>
                </div>

                <!-- Ledger List Mockup -->
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <span style="font-size: 12px; font-weight: 700; color: #94a3b8; margin-bottom: 0.25rem;">Recent Ledgers</span>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.65rem; background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.04); border-radius: 8px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 30px; height: 30px; border-radius: 50%; background: rgba(99, 102, 241, 0.15); color: #818cf8; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700;">RS</div>
                            <div>
                                <span style="font-size: 13px; font-weight: 600; color: #e2e8f0; display: block;">Rohan Sharma</span>
                                <span style="font-size: 10px; color: #64748b;">Updated 10m ago</span>
                            </div>
                        </div>
                        <span style="font-size: 14px; font-weight: 700; color: #10b981;">₹8,500.00 Gave</span>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.65rem; background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.04); border-radius: 8px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 30px; height: 30px; border-radius: 50%; background: rgba(16, 185, 129, 0.15); color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700;">AV</div>
                            <div>
                                <span style="font-size: 13px; font-weight: 600; color: #e2e8f0; display: block;">Amit Verma</span>
                                <span style="font-size: 10px; color: #64748b;">Updated 2h ago</span>
                            </div>
                        </div>
                        <span style="font-size: 14px; font-weight: 700; color: #10b981;">₹6,350.00 Gave</span>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.65rem; background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.04); border-radius: 8px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 30px; height: 30px; border-radius: 50%; background: rgba(244, 63, 94, 0.15); color: #f43f5e; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700;">PP</div>
                            <div>
                                <span style="font-size: 13px; font-weight: 600; color: #e2e8f0; display: block;">Priya Patel</span>
                                <span style="font-size: 10px; color: #64748b;">Updated 1d ago</span>
                            </div>
                        </div>
                        <span style="font-size: 14px; font-weight: 700; color: #f43f5e;">₹2,500.00 Got</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Banner Section -->
    <section class="landing-stats-banner">
        <div class="stats-banner-container glass-card">
            <div class="banner-stat">
                <span class="stat-number" id="landing-stat-users">12,500+</span>
                <span class="stat-label">Active Merchants</span>
            </div>
            <div class="banner-stat">
                <span class="stat-number" id="landing-stat-volume">94.8%</span>
                <span class="stat-label">Faster Collections</span>
            </div>
            <div class="banner-stat">
                <span class="stat-number" id="landing-stat-reminders">45,000+</span>
                <span class="stat-label">Reminders Sent</span>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="landing-features-section">
        <h2 class="features-title">Everything you need to manage credits</h2>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon-wrapper">
                    <i data-lucide="scale" style="width: 24px; height: 24px;"></i>
                </div>
                <h3>Real-time balance tracking</h3>
                <p>Instantly know who owes you money and who you owe. Clean dashboard totals automatically adjust as soon as transactions are logged.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon-wrapper">
                    <i data-lucide="bell" style="width: 24px; height: 24px;"></i>
                </div>
                <h3>1-Click WhatsApp Reminders</h3>
                <p>Send pre-filled payment request links and balance statements directly via WhatsApp or Email in one simple click.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon-wrapper">
                    <i data-lucide="file-text" style="width: 24px; height: 24px;"></i>
                </div>
                <h3>Automated Reports</h3>
                <p>Generate, print, or download complete customer transaction histories as PDF reports or clean CSV files for accounting.</p>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="landing-reviews-section">
        <div class="reviews-container animate-fade-in">
            <h2 class="reviews-section-title">What Our Users Say</h2>
            <p class="reviews-section-subtitle">Real feedback from retail merchants and business owners using UdharDesk.</p>
            
            <div class="reviews-layout">
                <!-- Reviews Grid -->
                <div class="reviews-grid">
                    <?php if (empty($reviews)): ?>
                        <div class="no-reviews-card glass-card">
                            <i data-lucide="message-square" style="width: 32px; height: 32px; color: var(--accent-primary); opacity: 0.6; margin-bottom: 0.5rem; display: block; margin-left: auto; margin-right: auto;"></i>
                            <p style="text-align: center; color: var(--text-secondary); font-size: 14px;">No reviews yet. Be the first to write a review!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($reviews as $rev): ?>
                            <div class="review-card glass-card">
                                <div class="review-header">
                                    <div class="reviewer-avatar">
                                        <?php 
                                            $initials = '';
                                            $words = explode(' ', $rev['name']);
                                            foreach ($words as $w) {
                                                $initials .= strtoupper(substr($w, 0, 1));
                                            }
                                            echo htmlspecialchars(substr($initials, 0, 2));
                                        ?>
                                    </div>
                                    <div class="reviewer-info">
                                        <h4 class="reviewer-name"><?php echo htmlspecialchars($rev['name']); ?></h4>
                                        <span class="review-date"><?php echo date('d M Y', strtotime($rev['created_at'])); ?></span>
                                    </div>
                                </div>
                                <div class="review-rating" style="margin-top: 0.5rem; margin-bottom: 0.5rem; display: flex; gap: 2px;">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="<?php echo $i <= $rev['rating'] ? '#f59e0b' : 'none'; ?>" stroke="<?php echo $i <= $rev['rating'] ? '#f59e0b' : '#64748b'; ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <?php endfor; ?>
                                </div>
                                <p class="review-comment"><?php echo htmlspecialchars($rev['comment']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Add Review Form -->
                <div class="review-form-card glass-card">
                    <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 0.25rem;">Submit Your Review</h3>
                    <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 1.25rem;">Your feedback helps us make UdharDesk better for everyone.</p>
                    
                    <form id="landing-review-form" onsubmit="submitLandingReview(event)">
                        <div class="form-group" style="margin-bottom: 1rem;">
                            <label class="form-label" for="rev-name" style="font-size: 12px; margin-bottom: 4px; display: block; color: var(--text-secondary);">Your Name <span style="color: #f43f5e;">*</span></label>
                            <input type="text" id="rev-name" class="form-input" required placeholder="e.g. Rajesh Kumar" style="height: 40px; font-size: 14px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 1rem;">
                            <label class="form-label" style="font-size: 12px; margin-bottom: 4px; display: block; color: var(--text-secondary);">Rating <span style="color: #f43f5e;">*</span></label>
                            <div class="star-rating-selector" id="star-selector" style="display: flex; gap: 6px; cursor: pointer;">
                                <svg width="22" height="22" class="star-btn filled" data-val="1" viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                <svg width="22" height="22" class="star-btn filled" data-val="2" viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                <svg width="22" height="22" class="star-btn filled" data-val="3" viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                <svg width="22" height="22" class="star-btn filled" data-val="4" viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                <svg width="22" height="22" class="star-btn filled" data-val="5" viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            </div>
                            <input type="hidden" id="rev-rating" value="5">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 1.25rem;">
                            <label class="form-label" for="rev-comment" style="font-size: 12px; margin-bottom: 4px; display: block; color: var(--text-secondary);">Review Message <span style="color: #f43f5e;">*</span></label>
                            <textarea id="rev-comment" class="form-input" required placeholder="Tell us how UdharDesk helps your business..." style="height: 90px; font-size: 14px; resize: none; padding: 10px;"></textarea>
                        </div>
                        
                        <button type="submit" id="submit-rev-btn" class="landing-btn landing-btn-primary" style="width: 100%; height: 44px; font-size: 14px; background: linear-gradient(135deg, #6366f1, #3b82f6); border: none; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; font-weight: 600; color: white;">
                            Submit Review
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Developer Spotlight Section -->
    <section class="landing-developer-section">
        <div class="developer-card glass-card">
            <div class="developer-avatar-wrapper">
                <div class="developer-avatar">JV</div>
            </div>
            <div class="developer-info">
                <div class="developer-header-row">
                    <span class="developer-label" style="margin-bottom: 0;">Lead Developer</span>
                    <div class="developer-status-badge">
                        <span class="status-dot"></span> Active Dev
                    </div>
                </div>
                <h3 class="developer-name">Jaydeep Vaghela</h3>
                <p class="developer-bio">Crafting premium, high-performance web applications with modern design systems, fluid animations, and clean architectures.</p>
                <div class="developer-socials">
                    <a href="https://jaydeep12-3.github.io/protfoliyo/" target="_blank" title="Portfolio">
                        <i data-lucide="globe"></i> Portfolio
                    </a>
                    <a href="https://github.com/Jaydeep12-3?tab=overview&from=2026-05-01&to=2026-05-31" target="_blank" title="GitHub">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"/></svg> GitHub
                    </a>
                    <a href="https://www.linkedin.com/in/jaydeep-vaghela-67a8893b0/?skipRedirect=true" target="_blank" title="LinkedIn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg> LinkedIn
                    </a>
                    <a href="https://www.instagram.com/iam_jaydeep_vaghela?igsh=MjdjejRjNDg5dW44" target="_blank" title="Instagram">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg> Instagram
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Landing Footer -->
    <footer class="landing-footer-bar">
        <div class="footer-content">
            <div style="display: flex; align-items: center; gap: 8px;">
                <svg width="24" height="24" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="footerLogoGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#6366f1" />
                            <stop offset="100%" stop-color="#10b981" />
                        </linearGradient>
                    </defs>
                    <rect x="2" y="2" width="28" height="28" rx="8" fill="url(#footerLogoGrad)" />
                    <path d="M9 9V17C9 20.3137 11.6863 23 15 23H17C20.3137 23 23 20.3137 23 17V15C23 11.6863 20.3137 9 17 9H9ZM17 19H13V13H17C18.6569 13 20 14.3431 20 16C20 17.6569 18.6569 19 17 19Z" fill="white" />
                </svg>
                <span style="font-size: 15px; font-weight: 700; color: #ffffff;">UdharDesk</span>
            </div>
            <p style="font-size: 13px; color: #64748b;">&copy; 2026 UdharDesk. Premium Merchant Accounting System.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // Quick demo login trigger
            const demoBtn = document.getElementById('explore-demo-btn');
            if (demoBtn) {
                demoBtn.addEventListener('click', () => {
                    const form = document.getElementById('hidden-demo-form');
                    if (form) form.submit();
                });
            }

            // Page Entrance Fade Out
            const overlay = document.getElementById('page-overlay');
            if (typeof gsap !== 'undefined') {
                gsap.to(overlay, {
                    opacity: 0,
                    duration: 0.45,
                    ease: "power2.out",
                    onComplete: () => {
                        overlay.style.pointerEvents = 'none';
                        overlay.style.display = 'none';
                    }
                });

                // Fade-in stagger header, hero content, and mockup
                gsap.from('.landing-header', {
                    y: -20,
                    opacity: 0,
                    duration: 0.6,
                    ease: "power2.out"
                });

                gsap.from('.hero-content > *', {
                    x: -30,
                    opacity: 0,
                    duration: 0.6,
                    stagger: 0.1,
                    ease: "power2.out",
                    delay: 0.1
                });

                gsap.from('.landing-dashboard-mockup', {
                    scale: 0.9,
                    opacity: 0,
                    duration: 0.7,
                    ease: "power3.out",
                    delay: 0.25
                });

                // Smooth count-up animations for stats banner with fallback support
                const usersEl = document.getElementById('landing-stat-users');
                const volumeEl = document.getElementById('landing-stat-volume');
                const remindersEl = document.getElementById('landing-stat-reminders');
                
                if (usersEl && volumeEl && remindersEl) {
                    const statUsers = { val: 0 };
                    gsap.to(statUsers, {
                        val: 12500,
                        duration: 1.8,
                        ease: "power3.out",
                        delay: 0.3,
                        onUpdate: () => {
                            usersEl.innerText = Math.floor(statUsers.val).toLocaleString() + '+';
                        }
                    });

                    const statVolume = { val: 0 };
                    gsap.to(statVolume, {
                        val: 94.8,
                        duration: 2.0,
                        ease: "power3.out",
                        delay: 0.4,
                        onUpdate: () => {
                            volumeEl.innerText = statVolume.val.toFixed(1) + '%';
                        }
                    });

                    const statReminders = { val: 0 };
                    gsap.to(statReminders, {
                        val: 45000,
                        duration: 2.2,
                        ease: "power3.out",
                        delay: 0.5,
                        onUpdate: () => {
                            remindersEl.innerText = Math.floor(statReminders.val).toLocaleString() + '+';
                        }
                    });
                }

                // Intercept navigation links for exit transition screen wipe
                document.querySelectorAll('.transition-link').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const href = this.getAttribute('href');
                        overlay.style.display = 'block';
                        overlay.style.pointerEvents = 'auto';

                        gsap.to(overlay, {
                            opacity: 1,
                            duration: 0.35,
                            ease: "power2.inOut",
                            onComplete: () => {
                                window.location.href = href;
                            }
                        });
                    });
                });

                // Star Rating Selector Logic
                const starSelector = document.getElementById('star-selector');
                if (starSelector) {
                    const stars = starSelector.querySelectorAll('.star-btn');
                    stars.forEach((star, idx) => {
                        star.addEventListener('click', () => {
                            const ratingVal = idx + 1;
                            document.getElementById('rev-rating').value = ratingVal;
                            
                            stars.forEach((s, sIdx) => {
                                if (sIdx < ratingVal) {
                                    s.setAttribute('fill', '#f59e0b');
                                    s.setAttribute('stroke', '#f59e0b');
                                } else {
                                    s.setAttribute('fill', 'none');
                                    s.setAttribute('stroke', '#64748b');
                                }
                            });
                        });
                    });
                }
            } else {
                // Fallback if GSAP is blocked/offline
                if (overlay) {
                    overlay.style.opacity = '0';
                    overlay.style.pointerEvents = 'none';
                    overlay.style.display = 'none';
                }
            }
        });

        // Global functions for Review Submission
        async function submitLandingReview(e) {
            e.preventDefault();
            const btn = document.getElementById('submit-rev-btn');
            const name = document.getElementById('rev-name').value.trim();
            const rating = parseInt(document.getElementById('rev-rating').value);
            const comment = document.getElementById('rev-comment').value.trim();
            
            if (!name || !rating || !comment) {
                showLandingToast('Please fill all required fields.', 'error');
                return;
            }
            
            btn.disabled = true;
            const originalText = btn.innerHTML;
            btn.innerText = 'Submitting...';
            
            try {
                const response = await fetch('api/add_review.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name, rating, comment })
                });
                
                const result = await response.json();
                if (result.success) {
                    showLandingToast(result.message, 'success');
                    document.getElementById('landing-review-form').reset();
                    
                    // Reset stars
                    const stars = document.getElementById('star-selector').querySelectorAll('.star-btn');
                    stars.forEach(s => {
                        s.setAttribute('fill', '#f59e0b');
                        s.setAttribute('stroke', '#f59e0b');
                    });
                    document.getElementById('rev-rating').value = '5';
                    
                    // Reload page after a short delay so the user can see their review
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showLandingToast(result.message || 'Failed to submit review.', 'error');
                }
            } catch (error) {
                console.error(error);
                showLandingToast('Server connection error. Please try again.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }

        // Custom toast helper for landing page
        function showLandingToast(message, type = 'success') {
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                container.className = 'toast-container';
                document.body.appendChild(container);
            }
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            const iconColor = type === 'success' ? '#10b981' : '#ef4444';
            const svgIcon = type === 'success' 
                ? `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="${iconColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>`
                : `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="${iconColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12" y2="16"></line></svg>`;
            
            toast.innerHTML = `
                ${svgIcon}
                <span style="font-size: 14px; font-weight: 500;">${escapeHtml(message)}</span>
            `;
            container.appendChild(toast);
            setTimeout(() => toast.classList.add('show'), 10);
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 4000);
        }

        function escapeHtml(text) {
            const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
            return text.toString().replace(/[&<>"']/g, m => map[m]);
        }
    </script>
</body>
</html>

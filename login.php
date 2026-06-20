<?php
// User Login Page
require_once 'config/db.php';
require_once 'includes/auth.php';

// Provision demo user if not exists
ensure_demo_user($pdo);

// If already logged in, bypass to dashboard
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_or_email = trim($_POST['username_or_email'] ?? '');
    $password = $_POST['password'] ?? '';

    $result = login_user($pdo, $username_or_email, $password);
    if ($result['success']) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error_msg = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sign in to your UdharDesk merchant account to manage digital ledgers, view payments, and send credit alerts.">
    <title>Login - UdharDesk</title>
    <!-- Dynamic cache buster for stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- GSAP for animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>
<body style="margin: 0; padding: 0; background: #030408; overflow: hidden; font-family: var(--font-body);">

    <!-- Page Transition Overlay -->
    <div class="page-transition-overlay" id="page-overlay" style="opacity: 1;"></div>

    <div class="auth-scratch-container">
        <!-- Background Glowing Blobs -->
        <div class="blob-container">
            <div class="blob blob-purple" style="opacity: 0.15; filter: blur(120px);"></div>
            <div class="blob blob-blue" style="opacity: 0.18; filter: blur(120px); animation-delay: -6s;"></div>
            <div class="blob blob-green" style="opacity: 0.08; filter: blur(120px); animation-delay: -12s;"></div>
        </div>

        <!-- Center Login Card -->
        <div class="auth-scratch-card" id="form-container" style="opacity: 0; transform: translateY(30px);">
            
            <div style="display: flex; justify-content: center; margin-bottom: 1.25rem;">
                <!-- Modern Fintech SVG Logo -->
                <svg class="logo-icon" width="48" height="48" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter: drop-shadow(0 8px 16px rgba(99, 102, 241, 0.4));">
                    <defs>
                        <linearGradient id="logoGradPremium" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#6366f1" />
                            <stop offset="100%" stop-color="#3b82f6" />
                        </linearGradient>
                    </defs>
                    <rect x="2" y="2" width="28" height="28" rx="8" fill="url(#logoGradPremium)" />
                    <path d="M9 9V17C9 20.3137 11.6863 23 15 23H17C20.3137 23 23 20.3137 23 17V15C23 11.6863 20.3137 9 17 9H9ZM17 19H13V13H17C18.6569 13 20 14.3431 20 16C20 17.6569 18.6569 19 17 19Z" fill="white" />
                </svg>
            </div>
            
            <h2 class="auth-title" style="text-align: center; margin-bottom: 0.5rem; font-size: 26px; font-weight: 800; color: #ffffff; letter-spacing: -0.02em;">Welcome Back</h2>
            <p class="auth-subtitle" style="text-align: center; margin-bottom: 1.75rem; font-size: 14px; color: #94a3b8; line-height: 1.4;">Manage your customers & payments easily</p>
            
            <?php if (!empty($error_msg)): ?>
                <div style="background: rgba(244, 63, 94, 0.1); color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.2); padding: 10px; border-radius: 8px; font-size: 14px; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="alert-circle" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
                    <span><?php echo htmlspecialchars($error_msg); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" style="display: flex; flex-direction: column; gap: 1.25rem;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="username_or_email" style="color: #cbd5e1; font-size: 13px; font-weight: 600; margin-bottom: 0.5rem;">Email / Username</label>
                    <div style="position: relative;">
                        <i data-lucide="mail" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; width: 16px; height: 16px;"></i>
                        <input class="form-input" style="padding-left: 2.5rem; height: 42px; border-radius: 8px;" type="text" name="username_or_email" id="username_or_email" required placeholder="Enter your email or username" value="<?php echo isset($_POST['username_or_email']) ? htmlspecialchars($_POST['username_or_email']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 0.5rem;">
                    <label class="form-label" for="password" style="color: #cbd5e1; font-size: 13px; font-weight: 600; margin-bottom: 0.5rem;">Password</label>
                    <div style="position: relative;">
                        <i data-lucide="lock" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; width: 16px; height: 16px;"></i>
                        <input class="form-input" style="padding-left: 2.5rem; height: 42px; border-radius: 8px;" type="password" name="password" id="password" required placeholder="Enter password">
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <button type="submit" class="btn btn-premium-primary" style="width: 100%; height: 44px; border-radius: 8px; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <i data-lucide="log-in" style="width: 16px; height: 16px;"></i> Sign In
                    </button>
                    
                    <button type="button" class="btn btn-premium-secondary" id="demo-login-btn" style="width: 100%; height: 44px; border-radius: 8px; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <i data-lucide="play" style="width: 16px; height: 16px;"></i> Try Demo Account
                    </button>
                </div>
            </form>

            <p class="auth-footer-text" style="margin-top: 1.75rem; text-align: center; font-size: 13px; color: #94a3b8;">
                New here? <a href="register.php" class="transition-link" style="color: #818cf8; font-weight: 600; text-decoration: none; transition: color 0.2s;">Create Account</a>
            </p>
        </div>

        <!-- Small Trust Text below Card -->
        <p class="auth-trust-text">Trusted by small businesses & shop owners</p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
            
            // Auto focus username field
            const userField = document.getElementById('username_or_email');
            if (userField) userField.focus();

            // Demo account quick login
            const demoBtn = document.getElementById('demo-login-btn');
            if (demoBtn) {
                demoBtn.addEventListener('click', () => {
                    const userInput = document.getElementById('username_or_email');
                    const passInput = document.getElementById('password');
                    if (userInput && passInput) {
                        userInput.value = 'demo';
                        passInput.value = 'demo123';
                        const form = userInput.closest('form');
                        if (form) form.submit();
                    }
                });
            }

            // Entrance Animations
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

                gsap.to('#form-container', {
                    opacity: 1,
                    y: 0,
                    duration: 0.7,
                    ease: "power3.out",
                    delay: 0.1
                });

                // Intercept redirect links for exit transition screen wipe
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
            } else {
                // Fallback if GSAP is blocked/offline
                if (overlay) {
                    overlay.style.opacity = '0';
                    overlay.style.pointerEvents = 'none';
                    overlay.style.display = 'none';
                }
                const formContainer = document.getElementById('form-container');
                if (formContainer) {
                    formContainer.style.opacity = '1';
                    formContainer.style.transform = 'translateY(0)';
                }
            }
        });
    </script>
</body>
</html>

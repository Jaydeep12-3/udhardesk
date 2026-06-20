<?php
// User Registration Page
require_once 'config/db.php';
require_once 'includes/auth.php';

// If already logged in, bypass to dashboard
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error_msg = '';
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $business_name = trim($_POST['business_name'] ?? '');

    $result = register_user($pdo, $username, $email, $password, $business_name);
    if ($result['success']) {
        $success_msg = $result['message'];
        // Redirect to login after 2 seconds
        header("Refresh:2; url=login.php");
    } else {
        $error_msg = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create a free merchant account on UdharDesk and start tracking credits, debits, and managing digital notebooks today.">
    <title>Register - UdharDesk</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- GSAP for animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>
<body style="margin: 0; padding: 0; background: var(--bg-primary); overflow: hidden;">

    <!-- Page Transition Overlay -->
    <div class="page-transition-overlay" id="page-overlay" style="opacity: 1;"></div>

    <div class="auth-centered-container">
        <!-- Background Glowing Blobs -->
        <div class="blob-container">
            <div class="blob blob-purple"></div>
            <div class="blob blob-blue"></div>
            <div class="blob blob-green"></div>
        </div>

        <div class="glass-card auth-card" id="form-container" style="opacity: 0; transform: translateY(20px); z-index: 10;">
            
            <div style="display: flex; justify-content: center; margin-top: 0.5rem; margin-bottom: 0.75rem;">
                <!-- Embedded Fintech SVG Logo -->
                <svg class="logo-icon" width="48" height="48" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter: drop-shadow(0 8px 16px rgba(99, 102, 241, 0.35));">
                    <defs>
                        <linearGradient id="logoGradOnboardingRegister" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#6366f1" />
                            <stop offset="100%" stop-color="#10b981" />
                        </linearGradient>
                    </defs>
                    <rect x="2" y="2" width="28" height="28" rx="8" fill="url(#logoGradOnboardingRegister)" />
                    <path d="M9 9V17C9 20.3137 11.6863 23 15 23H17C20.3137 23 23 20.3137 23 17V15C23 11.6863 20.3137 9 17 9H9ZM17 19H13V13H17C18.6569 13 20 14.3431 20 16C20 17.6569 18.6569 19 17 19Z" fill="white" />
                </svg>
            </div>
            
            <h2 class="auth-title" style="text-align: center; margin-bottom: 1.5rem; font-size: 24px; font-weight: 800; letter-spacing: -0.02em;">Create Account</h2>
            
            <?php if (!empty($error_msg)): ?>
                <div style="background: var(--color-got-light); color: var(--color-got); border: 1px solid var(--color-got-border); padding: 10px; border-radius: 8px; font-size: 14px; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="alert-circle" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
                    <span><?php echo htmlspecialchars($error_msg); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_msg)): ?>
                <div style="background: var(--color-gave-light); color: var(--color-gave); border: 1px solid var(--color-gave-border); padding: 10px; border-radius: 8px; font-size: 14px; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="check-circle" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
                    <span><?php echo htmlspecialchars($success_msg); ?> (Redirecting...)</span>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php" onsubmit="return validateForm()">
                <div class="form-group">
                    <label class="form-label" for="username">Username <span style="color: var(--color-got);">*</span></label>
                    <div style="position: relative;">
                        <i data-lucide="user" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); width: 18px;"></i>
                        <input class="form-input" style="padding-left: 2.75rem;" type="text" name="username" id="username" required placeholder="Choose a username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address <span style="color: var(--color-got);">*</span></label>
                    <div style="position: relative;">
                        <i data-lucide="mail" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); width: 18px;"></i>
                        <input class="form-input" style="padding-left: 2.75rem;" type="email" name="email" id="email" required placeholder="Enter email address" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="business_name">Business Name</label>
                    <div style="position: relative;">
                        <i data-lucide="briefcase" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); width: 18px;"></i>
                        <input class="form-input" style="padding-left: 2.75rem;" type="text" name="business_name" id="business_name" placeholder="e.g. Kirana Store (Optional)" value="<?php echo isset($_POST['business_name']) ? htmlspecialchars($_POST['business_name']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="password">Password <span style="color: var(--color-got);">*</span></label>
                    <div style="position: relative;">
                        <i data-lucide="lock" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); width: 18px;"></i>
                        <input class="form-input" style="padding-left: 2.75rem;" type="password" name="password" id="password" required placeholder="At least 6 characters">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i data-lucide="user-plus"></i> Register
                </button>
            </form>

            <p class="auth-footer-text" style="margin-top: 1.5rem; text-align: center; font-size: 14px;">
                Already have an account? <a href="login.php" class="transition-link">Login here</a>
            </p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
            
            // Auto focus username field
            const userField = document.getElementById('username');
            if (userField) userField.focus();

            // Sync with system theme preference
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (systemPrefersDark) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }

            // Entrance Animations
            const overlay = document.getElementById('page-overlay');
            if (typeof gsap !== 'undefined') {
                gsap.to(overlay, {
                    opacity: 0,
                    duration: 0.4,
                    ease: "power2.out",
                    onComplete: () => {
                        overlay.style.pointerEvents = 'none';
                        overlay.style.display = 'none';
                    }
                });

                gsap.to('#form-container', {
                    opacity: 1,
                    y: 0,
                    duration: 0.6,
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

        function validateForm() {
            const password = document.getElementById('password').value;
            if (password.length < 6) {
                alert('Password must be at least 6 characters long.');
                return false;
            }
            return true;
        }
    </script>
</body>
</html>

<?php
// Session configuration and authentication helpers

if (session_status() === PHP_SESSION_NONE) {
    // Set secure session cookie parameters if HTTPS is available
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Enforce authentication, redirect to login page if unauthorized
 */
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Handle user registration
 */
function register_user($pdo, $username, $email, $password, $business_name) {
    // Basic server-side validations
    if (empty($username) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Please fill in all required fields.'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Invalid email address format.'];
    }

    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters.'];
    }

    try {
        // Check if username already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Username is already taken.'];
        }

        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email address is already registered.'];
        }

        // Hash password securely with default bcrypt algorithm
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user record
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, business_name) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $hashed_password, $business_name]);

        return ['success' => true, 'message' => 'Registration successful! You can now log in.'];

    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

/**
 * Handle user login
 */
function login_user($pdo, $username_or_email, $password) {
    if (empty($username_or_email) || empty($password)) {
        return ['success' => false, 'message' => 'Please fill in all fields.'];
    }

    try {
        // Search by username or email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username_or_email, $username_or_email]);
        $user = $stmt->fetch();

        // Verify password against stored hash
        if ($user && password_verify($password, $user['password'])) {
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);

            // Store user details in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['business_name'] = $user['business_name'] ?: $user['username'];

            return ['success' => true];
        } else {
            return ['success' => false, 'message' => 'Invalid username/email or password.'];
        }

    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

/**
 * Automatically provision a demo merchant account with simulated customer ledger accounts
 */
function ensure_demo_user($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'demo'");
        $stmt->execute();
        if (!$stmt->fetch()) {
            $hashed = password_hash('demo123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, business_name) VALUES ('demo', 'demo@udhardesk.com', ?, 'Demo Electronics')");
            $stmt->execute([$hashed]);
            
            $demo_user_id = $pdo->lastInsertId();
            
            // Simulating a real business ledger: Rohan (Outstanding credit), Suresh (Payment in advance), Amit (Fittings), Kunal (Settled)
            $customers = [
                ['Rohan Sharma', '9876543210', 'rohan@gmail.com'],
                ['Amit Verma', '8765432109', 'amit@gmail.com'],
                ['Kunal Sen', '7654321098', 'kunal@gmail.com'],
                ['Suresh Kumar', '6543210987', 'suresh@gmail.com']
            ];
            
            $stmt_cust = $pdo->prepare("INSERT INTO customers (user_id, name, phone, email) VALUES (?, ?, ?, ?)");
            $stmt_tx = $pdo->prepare("INSERT INTO transactions (customer_id, user_id, type, amount, description, transaction_date) VALUES (?, ?, ?, ?, ?, ?)");
            
            $today = date('Y-m-d');
            $yesterday = date('Y-m-d', strtotime('-1 day'));
            $prev_month_1 = date('Y-m-d', strtotime('-1 month'));
            $prev_month_2 = date('Y-m-d', strtotime('-2 month'));
            
            foreach ($customers as $c) {
                $stmt_cust->execute([$demo_user_id, $c[0], $c[1], $c[2]]);
                $cust_id = $pdo->lastInsertId();
                
                if ($c[0] === 'Rohan Sharma') {
                    $stmt_tx->execute([$cust_id, $demo_user_id, 'gave', 12000.00, 'Bulk purchase of LEDs & bulbs', $prev_month_1]);
                    $stmt_tx->execute([$cust_id, $demo_user_id, 'got', 3500.00, 'Part payment via UPI', $yesterday]);
                } else if ($c[0] === 'Amit Verma') {
                    $stmt_tx->execute([$cust_id, $demo_user_id, 'gave', 6350.00, 'Electric wire rolls & switches', $today]);
                } else if ($c[0] === 'Kunal Sen') {
                    $stmt_tx->execute([$cust_id, $demo_user_id, 'gave', 5000.00, 'AC capacitor replacement advance', $prev_month_2]);
                    $stmt_tx->execute([$cust_id, $demo_user_id, 'got', 5000.00, 'Cash settlement in full', $prev_month_1]);
                } else if ($c[0] === 'Suresh Kumar') {
                    $stmt_tx->execute([$cust_id, $demo_user_id, 'got', 2500.00, 'Advance booking deposit', $yesterday]);
                }
            }
        }
    } catch (PDOException $e) {
        // Silently ignore creation issues if database is temporarily locked
    }
}
?>

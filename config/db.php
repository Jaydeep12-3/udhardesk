<?php
// Database connection configuration using PDO

$host = '127.0.0.1';
$db   = 'udhardesk';
$user = 'root';
$pass = 'root'; // Default XAMPP password is empty
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Elegant user-facing error message instead of raw stack traces containing credentials
    die("
    <div style='font-family: system-ui, sans-serif; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; background: #0b0f19; color: #f8fafc; text-align: center; padding: 20px;'>
        <div style='background: #1e1b4b; border: 1px solid #3730a3; border-radius: 12px; padding: 30px; max-width: 500px; box-shadow: 0 10px 25px rgba(0,0,0,0.5);'>
            <svg style='color: #ef4444; width: 64px; height: 64px; margin-bottom: 20px;' fill='none' stroke='currentColor' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'></path></svg>
            <h2 style='margin: 0 0 10px 0; font-size: 24px; font-weight: 700;'>Database Connection Failed</h2>
            <p style='color: #94a3b8; font-size: 15px; line-height: 1.6; margin-bottom: 20px;'>
                Could not connect to the database. Please ensure MySQL is running in your control panel (XAMPP/WAMP) and the database <strong>udhardesk</strong> has been created.
            </p>
            <div style='background: rgba(0,0,0,0.2); padding: 10px; border-radius: 6px; border-left: 4px solid #ef4444; text-align: left; font-family: monospace; font-size: 12px; color: #fca5a5;'>
                Error: " . htmlspecialchars($e->getMessage()) . "
            </div>
            <button onclick='window.location.reload()' style='margin-top: 25px; padding: 10px 20px; background: #6366f1; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: background 0.2s;' onmouseover='this.style.background=\"#4f46e5\"' onmouseout='this.style.background=\"#6366f1\"'>
                Try Again
            </button>
        </div>
    </div>");
}
?>

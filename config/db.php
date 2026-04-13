<?php
// ============================================================
// FUTURE_FS_02 | Mini CRM — Database Configuration
// Gadisa Gutema | Future Interns
// ============================================================
// UPDATE these values to match your hosting environment:
define('DB_HOST', 'localhost');
define('DB_NAME', 'future_crm');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password
define('DB_CHARSET', 'utf8mb4');

// App settings
define('APP_NAME', 'CRM System');
define('ADMIN_NAME', 'Gadisa Gutema');
define('SESSION_NAME', 'future_crm_session');

// Create PDO connection
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:40px;color:#c0392b;">
                <h2>Database Connection Failed</h2>
                <p>' . htmlspecialchars($e->getMessage()) . '</p>
                <p>Please check your <code>config/db.php</code> settings.</p>
            </div>');
        }
    }
    return $pdo;
}

// Start session securely
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// Auth helper
function isLoggedIn(): bool {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Flash messages
function setFlash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): array {
    $flash = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flash;
}

// Status badge helper
function statusBadge(string $status): string {
    $map = [
        'new'       => ['#e8f4fd', '#1a6fa8', '● New'],
        'contacted' => ['#fff8e1', '#b8860b', '◉ Contacted'],
        'qualified' => ['#e8f5e9', '#2e7d32', '◎ Qualified'],
        'converted' => ['#f3e5f5', '#6a1b9a', '★ Converted'],
        'lost'      => ['#fce4ec', '#c62828', '✕ Lost'],
    ];
    [$bg, $color, $label] = $map[$status] ?? ['#eee', '#555', $status];
    return "<span style='background:$bg;color:$color;padding:3px 10px;border-radius:12px;font-size:12px;font-weight:600;white-space:nowrap;'>$label</span>";
}

function priorityBadge(string $p): string {
    $map = [
        'high'   => ['#fff3e0', '#e65100', '▲ High'],
        'medium' => ['#e3f2fd', '#1565c0', '— Medium'],
        'low'    => ['#f1f8e9', '#558b2f', '▼ Low'],
    ];
    [$bg, $color, $label] = $map[$p] ?? ['#eee', '#555', $p];
    return "<span style='background:$bg;color:$color;padding:3px 10px;border-radius:12px;font-size:12px;font-weight:600;'>$label</span>";
}

function sourceBadge(string $s): string {
    $labels = [
        'website'      => '🌐 Website',
        'referral'     => '🤝 Referral',
        'social_media' => '📱 Social',
        'email'        => '✉ Email',
        'cold_call'    => '📞 Cold Call',
        'other'        => '• Other',
    ];
    return $labels[$s] ?? $s;
}

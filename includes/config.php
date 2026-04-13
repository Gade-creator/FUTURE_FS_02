<?php
// ============================================================
// config.php — Database connection & session config
// FUTURE_FS_02: Mini CRM — Gadisa Gutema
// ============================================================

session_start();

// --- DATABASE SETTINGS (update these for your server) ---
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // your MySQL username
define('DB_PASS', '');           // your MySQL password
define('DB_NAME', 'crm_db');

// --- Connect ---
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:40px;color:#c0392b;">
        <h2>Database Connection Failed</h2>
        <p>' . $conn->connect_error . '</p>
        <p>Please import <strong>database.sql</strong> and update config.php with your credentials.</p>
    </div>');
}
$conn->set_charset('utf8mb4');

// --- Auth helper ---
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// --- Status badge helper ---
function statusBadge($status) {
    $map = [
        'new'       => ['label' => 'New',       'class' => 'badge-new'],
        'contacted' => ['label' => 'Contacted',  'class' => 'badge-contacted'],
        'converted' => ['label' => 'Converted',  'class' => 'badge-converted'],
        'lost'      => ['label' => 'Lost',       'class' => 'badge-lost'],
    ];
    $s = $map[$status] ?? ['label' => ucfirst($status), 'class' => 'badge-new'];
    return '<span class="badge ' . $s['class'] . '">' . $s['label'] . '</span>';
}

// --- Source label helper ---
function sourceLabel($src) {
    $map = [
        'website'        => '🌐 Website',
        'referral'       => '🤝 Referral',
        'social_media'   => '📱 Social Media',
        'email_campaign' => '📧 Email Campaign',
        'cold_call'      => '📞 Cold Call',
        'other'          => '📌 Other',
    ];
    return $map[$src] ?? ucfirst($src);
}
?>

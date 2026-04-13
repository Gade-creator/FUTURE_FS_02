<?php
// pages/update_status.php
require_once '../includes/config.php';
requireLogin();

$id       = intval($_POST['id']       ?? 0);
$status   = $_POST['status']          ?? '';
$redirect = $_POST['redirect']        ?? 'leads.php';

$allowed = ['new','contacted','converted','lost'];
if ($id && in_array($status, $allowed)) {
    $stmt = $conn->prepare("UPDATE leads SET status=? WHERE id=?");
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
    $stmt->close();
}

header('Location: ' . $redirect);
exit;

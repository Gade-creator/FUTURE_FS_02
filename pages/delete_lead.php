<?php
// pages/delete_lead.php
require_once '../includes/config.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $conn->prepare("DELETE FROM leads WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}
header('Location: leads.php?deleted=1');
exit;

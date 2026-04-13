<?php
// includes/layout.php — shared sidebar layout
// Call: include 'includes/layout.php'; at top of each page
// Set $pageTitle and $activePage before including.
$pageTitle  = $pageTitle  ?? 'CRM';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title><?= htmlspecialchars($pageTitle) ?> — CRM | Gadisa Gutema</title>
<link rel="stylesheet" href="<?= $rootPath ?? '' ?>css/style.css"/>
</head>
<body>
<div class="app-layout">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="logo-mark">CRM</div>
      <div class="logo-sub">Lead Manager</div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-label">Main</div>
      <a href="<?= $rootPath ?? '' ?>index.php"
         class="nav-item <?= $activePage === 'dashboard' ? 'active' : '' ?>">
        <span class="icon">📊</span> Dashboard
      </a>
      <a href="<?= $rootPath ?? '' ?>pages/leads.php"
         class="nav-item <?= $activePage === 'leads' ? 'active' : '' ?>">
        <span class="icon">👥</span> All Leads
      </a>
      <a href="<?= $rootPath ?? '' ?>pages/add_lead.php"
         class="nav-item <?= $activePage === 'add' ? 'active' : '' ?>">
        <span class="icon">➕</span> Add Lead
      </a>

      <div class="nav-label">Filter by Status</div>
      <a href="<?= $rootPath ?? '' ?>pages/leads.php?status=new"
         class="nav-item <?= ($activePage === 'new') ? 'active' : '' ?>">
        <span class="icon">🔵</span> New
      </a>
      <a href="<?= $rootPath ?? '' ?>pages/leads.php?status=contacted"
         class="nav-item <?= ($activePage === 'contacted') ? 'active' : '' ?>">
        <span class="icon">🟡</span> Contacted
      </a>
      <a href="<?= $rootPath ?? '' ?>pages/leads.php?status=converted"
         class="nav-item <?= ($activePage === 'converted') ? 'active' : '' ?>">
        <span class="icon">🟢</span> Converted
      </a>
      <a href="<?= $rootPath ?? '' ?>pages/leads.php?status=lost"
         class="nav-item <?= ($activePage === 'lost') ? 'active' : '' ?>">
        <span class="icon">🔴</span> Lost
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="avatar">GG</div>
        <div>
          <div class="user-name">Gadisa Gutema</div>
          <div class="user-role">Admin</div>
        </div>
      </div>
      <a href="<?= $rootPath ?? '' ?>logout.php" class="btn-logout">
        <span>🚪</span> Logout
      </a>
    </div>
  </aside>

  <!-- MAIN -->
  <div class="main">

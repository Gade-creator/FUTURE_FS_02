<?php
// includes/header.php — shared across all pages
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title><?= htmlspecialchars($pageTitle ?? 'CRM') ?> | Future CRM</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
:root{
  --bg:#0d0f14;
  --surface:#13161e;
  --surface2:#1a1e29;
  --border:#252a38;
  --accent:#00d4aa;
  --accent2:#00b894;
  --gold:#f0b429;
  --red:#ff4757;
  --blue:#4a90e2;
  --purple:#a855f7;
  --text:#e8eaf0;
  --muted:#6b7280;
  --sidebar:240px;
}
body{background:var(--bg);color:var(--text);font-family:'DM Sans',sans-serif;display:flex;min-height:100vh;}

/* SIDEBAR */
.sidebar{width:var(--sidebar);background:var(--surface);border-right:1px solid var(--border);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:50;}
.sidebar-brand{padding:28px 24px 20px;border-bottom:1px solid var(--border);}
.sidebar-brand-title{font-family:'Syne',sans-serif;font-size:18px;font-weight:800;color:var(--text);letter-spacing:-0.02em;}
.sidebar-brand-sub{font-size:11px;color:var(--accent);letter-spacing:0.12em;text-transform:uppercase;margin-top:2px;font-family:'DM Mono',monospace;}
.sidebar-nav{flex:1;padding:16px 0;overflow-y:auto;}
.nav-label{font-size:10px;letter-spacing:0.18em;text-transform:uppercase;color:var(--muted);padding:12px 24px 6px;font-family:'DM Mono',monospace;}
.nav-item{display:flex;align-items:center;gap:12px;padding:11px 24px;color:var(--muted);text-decoration:none;font-size:14px;font-weight:500;transition:all 0.15s;border-left:3px solid transparent;}
.nav-item:hover{color:var(--text);background:var(--surface2);border-left-color:var(--border);}
.nav-item.active{color:var(--accent);background:rgba(0,212,170,0.07);border-left-color:var(--accent);}
.nav-icon{font-size:16px;width:20px;text-align:center;}
.sidebar-footer{padding:16px 24px;border-top:1px solid var(--border);}
.sidebar-user{font-size:13px;color:var(--muted);}
.sidebar-user strong{display:block;color:var(--text);font-size:14px;}
.logout-btn{display:inline-block;margin-top:10px;font-size:12px;color:var(--red);text-decoration:none;font-weight:500;letter-spacing:0.04em;}
.logout-btn:hover{text-decoration:underline;}

/* MAIN */
.main{margin-left:var(--sidebar);flex:1;display:flex;flex-direction:column;min-height:100vh;}
.topbar{background:var(--surface);border-bottom:1px solid var(--border);padding:16px 32px;display:flex;align-items:center;justify-content:space-between;}
.topbar-title{font-family:'Syne',sans-serif;font-size:20px;font-weight:700;color:var(--text);}
.topbar-right{display:flex;align-items:center;gap:14px;}
.content{padding:28px 32px;flex:1;}

/* FLASH */
.flash{padding:13px 18px;border-radius:6px;font-size:14px;font-weight:500;margin-bottom:20px;border-left:4px solid;}
.flash.success{background:rgba(0,212,170,0.1);border-color:var(--accent);color:var(--accent);}
.flash.error{background:rgba(255,71,87,0.1);border-color:var(--red);color:var(--red);}
.flash.info{background:rgba(74,144,226,0.1);border-color:var(--blue);color:var(--blue);}

/* CARDS */
.card{background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:24px;}
.card-title{font-family:'Syne',sans-serif;font-size:15px;font-weight:700;color:var(--text);margin-bottom:16px;display:flex;align-items:center;gap:8px;}

/* STAT CARDS */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:28px;}
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:20px;position:relative;overflow:hidden;}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;}
.stat-card.c-teal::before{background:var(--accent);}
.stat-card.c-gold::before{background:var(--gold);}
.stat-card.c-red::before{background:var(--red);}
.stat-card.c-blue::before{background:var(--blue);}
.stat-card.c-purple::before{background:var(--purple);}
.stat-label{font-size:11px;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:8px;font-family:'DM Mono',monospace;}
.stat-value{font-family:'Syne',sans-serif;font-size:32px;font-weight:800;color:var(--text);}

/* TABLE */
.table-wrap{overflow-x:auto;border-radius:10px;border:1px solid var(--border);}
table{width:100%;border-collapse:collapse;font-size:14px;}
thead{background:var(--surface2);}
th{padding:12px 16px;text-align:left;font-size:11px;letter-spacing:0.1em;text-transform:uppercase;color:var(--muted);font-family:'DM Mono',monospace;font-weight:500;border-bottom:1px solid var(--border);}
td{padding:13px 16px;border-bottom:1px solid var(--border);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:rgba(255,255,255,0.02);}
.td-name{font-weight:600;color:var(--text);}
.td-email{color:var(--muted);font-size:13px;font-family:'DM Mono',monospace;}
.td-actions{display:flex;gap:8px;align-items:center;}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:6px;font-size:13px;font-weight:500;cursor:pointer;text-decoration:none;border:none;font-family:'DM Sans',sans-serif;transition:all 0.15s;letter-spacing:0.02em;}
.btn-primary{background:var(--accent);color:#0d0f14;}
.btn-primary:hover{background:var(--accent2);}
.btn-outline{background:transparent;border:1px solid var(--border);color:var(--text);}
.btn-outline:hover{border-color:var(--accent);color:var(--accent);}
.btn-danger{background:rgba(255,71,87,0.1);border:1px solid rgba(255,71,87,0.3);color:var(--red);}
.btn-danger:hover{background:rgba(255,71,87,0.2);}
.btn-sm{padding:5px 12px;font-size:12px;}
.btn-gold{background:var(--gold);color:#0d0f14;}
.btn-gold:hover{opacity:0.9;}

/* FORMS */
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.form-group{display:flex;flex-direction:column;gap:6px;}
.form-group.full{grid-column:1/-1;}
label{font-size:12px;letter-spacing:0.1em;text-transform:uppercase;color:var(--muted);font-family:'DM Mono',monospace;}
input,select,textarea{background:var(--surface2);border:1px solid var(--border);border-radius:6px;padding:10px 14px;color:var(--text);font-family:'DM Sans',sans-serif;font-size:14px;outline:none;transition:border-color 0.15s;width:100%;}
input:focus,select:focus,textarea:focus{border-color:var(--accent);}
textarea{resize:vertical;min-height:90px;}
select option{background:var(--surface2);}

/* EMPTY STATE */
.empty{text-align:center;padding:60px 20px;color:var(--muted);}
.empty-icon{font-size:48px;margin-bottom:14px;}
.empty-title{font-family:'Syne',sans-serif;font-size:18px;color:var(--text);margin-bottom:8px;}

/* MODAL OVERLAY */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:200;align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
.modal{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:28px;width:90%;max-width:560px;max-height:90vh;overflow-y:auto;}
.modal-title{font-family:'Syne',sans-serif;font-size:17px;font-weight:700;margin-bottom:20px;color:var(--text);}
.modal-close{float:right;background:none;border:none;color:var(--muted);font-size:20px;cursor:pointer;margin-top:-4px;}

/* MISC */
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;}
.page-header h1{font-family:'Syne',sans-serif;font-size:22px;font-weight:800;}
.search-bar{background:var(--surface2);border:1px solid var(--border);border-radius:6px;padding:9px 14px;color:var(--text);font-family:'DM Sans',sans-serif;font-size:14px;outline:none;width:260px;}
.search-bar:focus{border-color:var(--accent);}
.filter-bar{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;align-items:center;}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="sidebar-brand-title">Future CRM</div>
    <div class="sidebar-brand-sub">Lead Management</div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-label">Main</div>
    <a class="nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">
      <span class="nav-icon">▦</span> Dashboard
    </a>
    <a class="nav-item <?= $currentPage === 'leads' ? 'active' : '' ?>" href="leads.php">
      <span class="nav-icon">◎</span> All Leads
    </a>
    <a class="nav-item <?= $currentPage === 'add_lead' ? 'active' : '' ?>" href="add_lead.php">
      <span class="nav-icon">＋</span> Add Lead
    </a>
    <a class="nav-item <?= $currentPage === 'followups' ? 'active' : '' ?>" href="followups.php">
      <span class="nav-icon">◷</span> Follow-ups
    </a>
    <div class="nav-label">Filter by Status</div>
    <a class="nav-item" href="leads.php?status=new">
      <span class="nav-icon" style="color:#1a6fa8;">●</span> New
    </a>
    <a class="nav-item" href="leads.php?status=contacted">
      <span class="nav-icon" style="color:#b8860b;">◉</span> Contacted
    </a>
    <a class="nav-item" href="leads.php?status=qualified">
      <span class="nav-icon" style="color:#2e7d32;">◎</span> Qualified
    </a>
    <a class="nav-item" href="leads.php?status=converted">
      <span class="nav-icon" style="color:#6a1b9a;">★</span> Converted
    </a>
    <a class="nav-item" href="leads.php?status=lost">
      <span class="nav-icon" style="color:#c62828;">✕</span> Lost
    </a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user">
      <strong><?= ADMIN_NAME ?></strong>
      Admin
    </div>
    <a class="logout-btn" href="logout.php">→ Logout</a>
  </div>
</aside>

<main class="main">
<?php $flash = getFlash(); if ($flash): ?>
<div style="padding:0 32px;padding-top:16px;">
  <div class="flash <?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
</div>
<?php endif; ?>

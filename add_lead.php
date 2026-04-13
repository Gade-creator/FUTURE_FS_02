<?php
// ============================================
// FUTURE_FS_02 | Mini CRM System
// File: add_lead.php — Add New Lead
// ============================================
require_once 'config.php';
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name          = trim($_POST['name'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $phone         = trim($_POST['phone'] ?? '');
    $source        = $_POST['source'] ?? 'Website';
    $status        = $_POST['status'] ?? 'New';
    $subject       = trim($_POST['subject'] ?? '');
    $message       = trim($_POST['message'] ?? '');
    $notes         = trim($_POST['notes'] ?? '');
    $follow_up     = trim($_POST['follow_up_date'] ?? '');

    if (!$name || !$email) {
        $error = 'Name and Email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO leads (name, email, phone, source, status, subject, message, notes, follow_up_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $follow_up_val = $follow_up ?: null;
        $stmt->bind_param('sssssssss', $name, $email, $phone, $source, $status, $subject, $message, $notes, $follow_up_val);
        if ($stmt->execute()) {
            $conn->close();
            header('Location: dashboard.php?msg=Lead added successfully!');
            exit();
        } else {
            $error = 'Failed to add lead. Please try again.';
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Add Lead | CRM System</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
:root{
  --bg:#050d1a;--sidebar:#07111f;--panel:#0b1829;--card:#0f2035;
  --border:rgba(99,179,237,0.12);--accent:#63b3ed;--gold:#f6ad55;
  --text:#e2e8f0;--muted:#718096;--success:#68d391;--danger:#fc8181;
}
body{background:var(--bg);font-family:'DM Sans',sans-serif;color:var(--text);display:flex;min-height:100vh;}
.sidebar{width:240px;min-height:100vh;background:var(--sidebar);border-right:1px solid var(--border);display:flex;flex-direction:column;position:fixed;top:0;left:0;bottom:0;z-index:50;}
.sidebar-logo{padding:28px 24px 20px;border-bottom:1px solid var(--border);}
.logo-mark{display:flex;align-items:center;gap:10px;font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:800;color:var(--text);}
.logo-icon{width:36px;height:36px;background:linear-gradient(135deg,var(--accent),var(--gold));border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;}
.logo-sub{font-size:11px;color:var(--muted);margin-top:3px;letter-spacing:0.08em;}
.sidebar-nav{flex:1;padding:20px 12px;}
.nav-section{font-size:10px;letter-spacing:0.15em;text-transform:uppercase;color:var(--muted);padding:8px 12px;margin-top:8px;}
.nav-item{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:8px;color:var(--muted);text-decoration:none;font-size:14px;font-weight:500;transition:all 0.18s;margin-bottom:2px;}
.nav-item:hover,.nav-item.active{background:rgba(99,179,237,0.08);color:var(--accent);}
.nav-item.active{border-left:2px solid var(--accent);}
.nav-item .icon{font-size:16px;width:20px;text-align:center;}
.sidebar-footer{padding:16px;border-top:1px solid var(--border);}
.admin-badge{display:flex;align-items:center;gap:10px;background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:8px;padding:10px 12px;}
.admin-avatar{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--gold));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:700;font-size:13px;color:#050d1a;}
.admin-name{font-size:13px;font-weight:500;color:var(--text);}
.admin-role{font-size:11px;color:var(--muted);}
.logout-btn{display:block;text-align:center;margin-top:10px;color:var(--danger);font-size:12px;text-decoration:none;padding:6px;border-radius:6px;transition:background 0.2s;}
.logout-btn:hover{background:rgba(252,129,129,0.08);}
.main{margin-left:240px;flex:1;}
.topbar{background:var(--sidebar);border-bottom:1px solid var(--border);padding:16px 32px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40;}
.page-title{font-family:'Syne',sans-serif;font-size:1.3rem;font-weight:700;color:var(--text);}
.page-sub{font-size:13px;color:var(--muted);margin-top:2px;}
.btn{padding:9px 20px;border-radius:8px;font-size:13px;font-weight:600;font-family:'Syne',sans-serif;cursor:pointer;border:none;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:all 0.18s;}
.btn-outline{background:transparent;border:1px solid var(--border);color:var(--muted);}
.btn-outline:hover{border-color:var(--accent);color:var(--accent);}
.content{padding:28px 32px;max-width:800px;}
.form-card{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:32px;}
.form-section-title{font-family:'Syne',sans-serif;font-size:1rem;font-weight:700;color:var(--accent);margin-bottom:20px;padding-bottom:10px;border-bottom:1px solid var(--border);}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
.form-group{margin-bottom:0;}
.form-group.full{grid-column:1/-1;}
.form-label{display:block;font-size:12px;letter-spacing:0.1em;text-transform:uppercase;color:var(--muted);margin-bottom:8px;font-weight:500;}
.form-label span{color:var(--danger);}
.form-input,.form-select,.form-textarea{
  width:100%;background:rgba(255,255,255,0.04);border:1px solid var(--border);
  border-radius:8px;padding:11px 14px;color:var(--text);
  font-family:'DM Sans',sans-serif;font-size:14px;outline:none;
  transition:border-color 0.2s,background 0.2s;
}
.form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--accent);background:rgba(99,179,237,0.04);}
.form-input::placeholder,.form-textarea::placeholder{color:var(--muted);opacity:0.6;}
.form-select option{background:#0b1829;}
.form-textarea{resize:vertical;min-height:100px;}
.form-divider{height:1px;background:var(--border);margin:24px 0;}
.btn-submit{background:var(--accent);color:#050d1a;padding:13px 32px;border-radius:8px;font-family:'Syne',sans-serif;font-weight:700;font-size:15px;border:none;cursor:pointer;transition:all 0.18s;}
.btn-submit:hover{background:var(--accent2);transform:translateY(-1px);}
.error-msg{background:rgba(252,129,129,0.1);border:1px solid rgba(252,129,129,0.3);color:var(--danger);padding:12px 16px;border-radius:8px;font-size:14px;margin-bottom:20px;}
</style>
</head>
<body>
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-mark">
      <div class="logo-icon">📊</div>
      <div><div>CRM System</div><div class="logo-sub">FUTURE_FS_02</div></div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Main</div>
    <a href="dashboard.php" class="nav-item"><span class="icon">🏠</span> Dashboard</a>
    <a href="add_lead.php" class="nav-item active"><span class="icon">➕</span> Add Lead</a>
    <div class="nav-section">Filter by Status</div>
    <a href="dashboard.php?status=New" class="nav-item"><span class="icon">🔵</span> New Leads</a>
    <a href="dashboard.php?status=Contacted" class="nav-item"><span class="icon">🟡</span> Contacted</a>
    <a href="dashboard.php?status=Converted" class="nav-item"><span class="icon">🟢</span> Converted</a>
    <a href="dashboard.php?status=Lost" class="nav-item"><span class="icon">🔴</span> Lost</a>
  </nav>
  <div class="sidebar-footer">
    <div class="admin-badge">
      <div class="admin-avatar">GG</div>
      <div><div class="admin-name">Gadisa Gutema</div><div class="admin-role">Administrator</div></div>
    </div>
    <a href="logout.php" class="logout-btn">⏻ Sign Out</a>
  </div>
</aside>
<div class="main">
  <div class="topbar">
    <div>
      <div class="page-title">Add New Lead</div>
      <div class="page-sub">Fill in the lead details below</div>
    </div>
    <a href="dashboard.php" class="btn btn-outline">← Back to Dashboard</a>
  </div>
  <div class="content">
    <?php if ($error): ?>
      <div class="error-msg">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <div class="form-card">
      <form method="POST">
        <div class="form-section-title">Contact Information</div>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Full Name <span>*</span></label>
            <input class="form-input" type="text" name="name" placeholder="e.g. Abebe Kebede" required/>
          </div>
          <div class="form-group">
            <label class="form-label">Email Address <span>*</span></label>
            <input class="form-input" type="email" name="email" placeholder="abebe@email.com" required/>
          </div>
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input class="form-input" type="text" name="phone" placeholder="+251 9XX XXX XXX"/>
          </div>
          <div class="form-group">
            <label class="form-label">Lead Source</label>
            <select class="form-select" name="source">
              <option value="Website">Website</option>
              <option value="LinkedIn">LinkedIn</option>
              <option value="Referral">Referral</option>
              <option value="Email">Email</option>
              <option value="Social Media">Social Media</option>
              <option value="Other">Other</option>
            </select>
          </div>
        </div>

        <div class="form-divider"></div>
        <div class="form-section-title">Lead Details</div>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <option value="New">New</option>
              <option value="Contacted">Contacted</option>
              <option value="Converted">Converted</option>
              <option value="Lost">Lost</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Follow-up Date</label>
            <input class="form-input" type="date" name="follow_up_date"/>
          </div>
          <div class="form-group full">
            <label class="form-label">Subject / Inquiry</label>
            <input class="form-input" type="text" name="subject" placeholder="e.g. Web Development Project"/>
          </div>
          <div class="form-group full">
            <label class="form-label">Message / Inquiry Details</label>
            <textarea class="form-textarea" name="message" placeholder="What did the client inquire about?"></textarea>
          </div>
          <div class="form-group full">
            <label class="form-label">Internal Notes</label>
            <textarea class="form-textarea" name="notes" placeholder="Private notes for follow-up actions..." style="min-height:80px;"></textarea>
          </div>
        </div>
        <div style="margin-top:24px;">
          <button class="btn-submit" type="submit">➕ Add Lead</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>

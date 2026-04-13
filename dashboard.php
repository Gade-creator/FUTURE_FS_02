<?php
// ============================================
// FUTURE_FS_02 | Mini CRM System
// File: dashboard.php — Main Dashboard
// ============================================
require_once 'config.php';
requireLogin();

$conn = getConnection();

// Stats
$total     = $conn->query("SELECT COUNT(*) as c FROM leads")->fetch_assoc()['c'];
$new_leads = $conn->query("SELECT COUNT(*) as c FROM leads WHERE status='New'")->fetch_assoc()['c'];
$contacted = $conn->query("SELECT COUNT(*) as c FROM leads WHERE status='Contacted'")->fetch_assoc()['c'];
$converted = $conn->query("SELECT COUNT(*) as c FROM leads WHERE status='Converted'")->fetch_assoc()['c'];
$lost      = $conn->query("SELECT COUNT(*) as c FROM leads WHERE status='Lost'")->fetch_assoc()['c'];

// Filter & Search
$status_filter = $_GET['status'] ?? '';
$search        = trim($_GET['search'] ?? '');
$source_filter = $_GET['source'] ?? '';

$where = [];
if ($status_filter) $where[] = "status = '" . $conn->real_escape_string($status_filter) . "'";
if ($source_filter) $where[] = "source = '" . $conn->real_escape_string($source_filter) . "'";
if ($search)        $where[] = "(name LIKE '%" . $conn->real_escape_string($search) . "%' OR email LIKE '%" . $conn->real_escape_string($search) . "%' OR subject LIKE '%" . $conn->real_escape_string($search) . "%')";

$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$leads = $conn->query("SELECT * FROM leads $where_sql ORDER BY created_at DESC");

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Dashboard | CRM System</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
:root{
  --bg:#050d1a;
  --sidebar:#07111f;
  --panel:#0b1829;
  --card:#0f2035;
  --border:rgba(99,179,237,0.12);
  --accent:#63b3ed;
  --accent2:#90cdf4;
  --gold:#f6ad55;
  --text:#e2e8f0;
  --muted:#718096;
  --success:#68d391;
  --danger:#fc8181;
  --warning:#f6e05e;
  --new-c:#63b3ed;
  --contacted-c:#f6ad55;
  --converted-c:#68d391;
  --lost-c:#fc8181;
}
body{background:var(--bg);font-family:'DM Sans',sans-serif;color:var(--text);display:flex;min-height:100vh;}

/* SIDEBAR */
.sidebar{
  width:240px;min-height:100vh;background:var(--sidebar);
  border-right:1px solid var(--border);
  display:flex;flex-direction:column;
  position:fixed;top:0;left:0;bottom:0;z-index:50;
}
.sidebar-logo{
  padding:28px 24px 20px;
  border-bottom:1px solid var(--border);
}
.logo-mark{
  display:flex;align-items:center;gap:10px;
  font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:800;color:var(--text);
}
.logo-icon{
  width:36px;height:36px;
  background:linear-gradient(135deg,var(--accent),var(--gold));
  border-radius:8px;display:flex;align-items:center;justify-content:center;
  font-size:18px;
}
.logo-sub{font-size:11px;color:var(--muted);margin-top:3px;letter-spacing:0.08em;}

.sidebar-nav{flex:1;padding:20px 12px;}
.nav-section{font-size:10px;letter-spacing:0.15em;text-transform:uppercase;color:var(--muted);padding:8px 12px;margin-top:8px;}
.nav-item{
  display:flex;align-items:center;gap:10px;
  padding:10px 12px;border-radius:8px;
  color:var(--muted);text-decoration:none;font-size:14px;font-weight:500;
  transition:all 0.18s;margin-bottom:2px;
}
.nav-item:hover,.nav-item.active{background:rgba(99,179,237,0.08);color:var(--accent);}
.nav-item.active{border-left:2px solid var(--accent);}
.nav-item .icon{font-size:16px;width:20px;text-align:center;}

.sidebar-footer{
  padding:16px;border-top:1px solid var(--border);
}
.admin-badge{
  display:flex;align-items:center;gap:10px;
  background:rgba(255,255,255,0.03);
  border:1px solid var(--border);
  border-radius:8px;padding:10px 12px;
}
.admin-avatar{
  width:32px;height:32px;border-radius:50%;
  background:linear-gradient(135deg,var(--accent),var(--gold));
  display:flex;align-items:center;justify-content:center;
  font-family:'Syne',sans-serif;font-weight:700;font-size:13px;color:#050d1a;
}
.admin-name{font-size:13px;font-weight:500;color:var(--text);}
.admin-role{font-size:11px;color:var(--muted);}
.logout-btn{
  display:block;text-align:center;margin-top:10px;
  color:var(--danger);font-size:12px;text-decoration:none;
  padding:6px;border-radius:6px;transition:background 0.2s;
}
.logout-btn:hover{background:rgba(252,129,129,0.08);}

/* MAIN */
.main{margin-left:240px;flex:1;min-height:100vh;}

/* TOPBAR */
.topbar{
  background:var(--sidebar);
  border-bottom:1px solid var(--border);
  padding:16px 32px;
  display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:40;
}
.page-title{font-family:'Syne',sans-serif;font-size:1.3rem;font-weight:700;color:var(--text);}
.page-sub{font-size:13px;color:var(--muted);margin-top:2px;}
.topbar-actions{display:flex;gap:12px;align-items:center;}

.btn{
  padding:9px 20px;border-radius:8px;font-size:13px;font-weight:600;
  font-family:'Syne',sans-serif;cursor:pointer;border:none;
  text-decoration:none;display:inline-flex;align-items:center;gap:6px;
  transition:all 0.18s;letter-spacing:0.03em;
}
.btn-primary{background:var(--accent);color:#050d1a;}
.btn-primary:hover{background:var(--accent2);}
.btn-outline{background:transparent;border:1px solid var(--border);color:var(--muted);}
.btn-outline:hover{border-color:var(--accent);color:var(--accent);}
.btn-sm{padding:6px 14px;font-size:12px;}
.btn-danger{background:rgba(252,129,129,0.1);color:var(--danger);border:1px solid rgba(252,129,129,0.2);}
.btn-danger:hover{background:rgba(252,129,129,0.2);}

/* CONTENT */
.content{padding:28px 32px;}

/* STAT CARDS */
.stats-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-bottom:28px;}
.stat-card{
  background:var(--card);border:1px solid var(--border);border-radius:12px;
  padding:20px;transition:border-color 0.2s,transform 0.18s;cursor:default;
}
.stat-card:hover{transform:translateY(-2px);}
.stat-card.clickable{cursor:pointer;text-decoration:none;display:block;}
.stat-card.clickable:hover{border-color:var(--accent);}
.stat-label{font-size:11px;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:10px;}
.stat-num{font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;color:var(--text);line-height:1;}
.stat-badge{
  display:inline-block;margin-top:8px;font-size:11px;padding:3px 10px;border-radius:20px;font-weight:500;
}
.badge-all{background:rgba(99,179,237,0.1);color:var(--accent);}
.badge-new{background:rgba(99,179,237,0.1);color:var(--new-c);}
.badge-contacted{background:rgba(246,173,85,0.1);color:var(--contacted-c);}
.badge-converted{background:rgba(104,211,145,0.1);color:var(--converted-c);}
.badge-lost{background:rgba(252,129,129,0.1);color:var(--lost-c);}

/* FILTER BAR */
.filter-bar{
  background:var(--card);border:1px solid var(--border);border-radius:12px;
  padding:16px 20px;display:flex;gap:14px;align-items:center;
  margin-bottom:20px;flex-wrap:wrap;
}
.search-input{
  flex:1;min-width:200px;
  background:rgba(255,255,255,0.04);border:1px solid var(--border);
  border-radius:8px;padding:9px 14px;color:var(--text);
  font-family:'DM Sans',sans-serif;font-size:14px;outline:none;
  transition:border-color 0.2s;
}
.search-input:focus{border-color:var(--accent);}
.search-input::placeholder{color:var(--muted);opacity:0.7;}
.filter-select{
  background:rgba(255,255,255,0.04);border:1px solid var(--border);
  border-radius:8px;padding:9px 14px;color:var(--text);
  font-family:'DM Sans',sans-serif;font-size:14px;outline:none;
  transition:border-color 0.2s;cursor:pointer;
}
.filter-select:focus{border-color:var(--accent);}
.filter-select option{background:#0b1829;color:var(--text);}

/* LEADS TABLE */
.table-card{
  background:var(--card);border:1px solid var(--border);border-radius:12px;overflow:hidden;
}
.table-header{
  padding:16px 20px;border-bottom:1px solid var(--border);
  display:flex;justify-content:space-between;align-items:center;
}
.table-title{font-family:'Syne',sans-serif;font-size:1rem;font-weight:700;color:var(--text);}
.table-count{font-size:13px;color:var(--muted);}
table{width:100%;border-collapse:collapse;}
thead th{
  padding:12px 16px;text-align:left;
  font-size:11px;letter-spacing:0.1em;text-transform:uppercase;
  color:var(--muted);font-weight:500;
  border-bottom:1px solid var(--border);
  background:rgba(255,255,255,0.02);
}
tbody tr{border-bottom:1px solid rgba(99,179,237,0.06);transition:background 0.15s;}
tbody tr:hover{background:rgba(99,179,237,0.04);}
tbody tr:last-child{border-bottom:none;}
tbody td{padding:14px 16px;font-size:14px;color:var(--text);vertical-align:middle;}
.lead-name{font-weight:500;color:var(--text);}
.lead-email{font-size:12px;color:var(--muted);margin-top:2px;}

/* STATUS BADGES */
.status-badge{
  display:inline-block;padding:4px 12px;border-radius:20px;
  font-size:11px;font-weight:600;letter-spacing:0.05em;
}
.status-New{background:rgba(99,179,237,0.12);color:var(--new-c);border:1px solid rgba(99,179,237,0.25);}
.status-Contacted{background:rgba(246,173,85,0.12);color:var(--contacted-c);border:1px solid rgba(246,173,85,0.25);}
.status-Converted{background:rgba(104,211,145,0.12);color:var(--converted-c);border:1px solid rgba(104,211,145,0.25);}
.status-Lost{background:rgba(252,129,129,0.12);color:var(--lost-c);border:1px solid rgba(252,129,129,0.25);}

.source-tag{
  display:inline-block;padding:3px 10px;border-radius:6px;
  font-size:11px;background:rgba(255,255,255,0.05);color:var(--muted);
  border:1px solid var(--border);
}
.action-btns{display:flex;gap:8px;}
.action-btn{
  padding:5px 12px;border-radius:6px;font-size:12px;cursor:pointer;
  border:none;font-family:'DM Sans',sans-serif;font-weight:500;
  text-decoration:none;display:inline-block;transition:all 0.15s;
}
.btn-edit{background:rgba(99,179,237,0.1);color:var(--accent);}
.btn-edit:hover{background:rgba(99,179,237,0.2);}
.btn-view{background:rgba(246,173,85,0.1);color:var(--gold);}
.btn-view:hover{background:rgba(246,173,85,0.2);}
.btn-del{background:rgba(252,129,129,0.1);color:var(--danger);}
.btn-del:hover{background:rgba(252,129,129,0.2);}

.empty-state{
  text-align:center;padding:60px 20px;
}
.empty-icon{font-size:48px;margin-bottom:14px;opacity:0.5;}
.empty-title{font-family:'Syne',sans-serif;font-size:1.1rem;color:var(--text);margin-bottom:6px;}
.empty-sub{font-size:14px;color:var(--muted);}

/* ALERT */
.alert{
  padding:12px 18px;border-radius:8px;margin-bottom:20px;font-size:14px;display:flex;align-items:center;gap:10px;
}
.alert-success{background:rgba(104,211,145,0.1);border:1px solid rgba(104,211,145,0.3);color:var(--success);}

@media(max-width:900px){
  .sidebar{transform:translateX(-100%);}
  .main{margin-left:0;}
  .stats-grid{grid-template-columns:repeat(2,1fr);}
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-mark">
      <div class="logo-icon">📊</div>
      <div>
        <div>CRM System</div>
        <div class="logo-sub">FUTURE_FS_02</div>
      </div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Main</div>
    <a href="dashboard.php" class="nav-item active"><span class="icon">🏠</span> Dashboard</a>
    <a href="add_lead.php" class="nav-item"><span class="icon">➕</span> Add Lead</a>
    <div class="nav-section">Filter by Status</div>
    <a href="dashboard.php?status=New" class="nav-item"><span class="icon">🔵</span> New Leads</a>
    <a href="dashboard.php?status=Contacted" class="nav-item"><span class="icon">🟡</span> Contacted</a>
    <a href="dashboard.php?status=Converted" class="nav-item"><span class="icon">🟢</span> Converted</a>
    <a href="dashboard.php?status=Lost" class="nav-item"><span class="icon">🔴</span> Lost</a>
  </nav>
  <div class="sidebar-footer">
    <div class="admin-badge">
      <div class="admin-avatar">GG</div>
      <div>
        <div class="admin-name">Gadisa Gutema</div>
        <div class="admin-role">Administrator</div>
      </div>
    </div>
    <a href="logout.php" class="logout-btn">⏻ Sign Out</a>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <div class="topbar">
    <div>
      <div class="page-title">Lead Dashboard</div>
      <div class="page-sub">Manage all your client leads</div>
    </div>
    <div class="topbar-actions">
      <a href="add_lead.php" class="btn btn-primary">+ Add New Lead</a>
    </div>
  </div>

  <div class="content">
    <?php if (isset($_GET['msg'])): ?>
      <div class="alert alert-success">✓ <?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <!-- STAT CARDS -->
    <div class="stats-grid">
      <a href="dashboard.php" class="stat-card clickable">
        <div class="stat-label">Total Leads</div>
        <div class="stat-num"><?= $total ?></div>
        <span class="stat-badge badge-all">All</span>
      </a>
      <a href="dashboard.php?status=New" class="stat-card clickable">
        <div class="stat-label">New</div>
        <div class="stat-num"><?= $new_leads ?></div>
        <span class="stat-badge badge-new">Pending</span>
      </a>
      <a href="dashboard.php?status=Contacted" class="stat-card clickable">
        <div class="stat-label">Contacted</div>
        <div class="stat-num"><?= $contacted ?></div>
        <span class="stat-badge badge-contacted">In Progress</span>
      </a>
      <a href="dashboard.php?status=Converted" class="stat-card clickable">
        <div class="stat-label">Converted</div>
        <div class="stat-num"><?= $converted ?></div>
        <span class="stat-badge badge-converted">Clients</span>
      </a>
      <a href="dashboard.php?status=Lost" class="stat-card clickable">
        <div class="stat-label">Lost</div>
        <div class="stat-num"><?= $lost ?></div>
        <span class="stat-badge badge-lost">Closed</span>
      </a>
    </div>

    <!-- FILTER BAR -->
    <form method="GET" class="filter-bar">
      <input class="search-input" type="text" name="search" placeholder="🔍  Search by name, email or subject..." value="<?= htmlspecialchars($search) ?>"/>
      <select class="filter-select" name="status">
        <option value="">All Statuses</option>
        <option value="New" <?= $status_filter==='New'?'selected':'' ?>>New</option>
        <option value="Contacted" <?= $status_filter==='Contacted'?'selected':'' ?>>Contacted</option>
        <option value="Converted" <?= $status_filter==='Converted'?'selected':'' ?>>Converted</option>
        <option value="Lost" <?= $status_filter==='Lost'?'selected':'' ?>>Lost</option>
      </select>
      <select class="filter-select" name="source">
        <option value="">All Sources</option>
        <option value="Website" <?= $source_filter==='Website'?'selected':'' ?>>Website</option>
        <option value="LinkedIn" <?= $source_filter==='LinkedIn'?'selected':'' ?>>LinkedIn</option>
        <option value="Referral" <?= $source_filter==='Referral'?'selected':'' ?>>Referral</option>
        <option value="Email" <?= $source_filter==='Email'?'selected':'' ?>>Email</option>
        <option value="Social Media" <?= $source_filter==='Social Media'?'selected':'' ?>>Social Media</option>
        <option value="Other" <?= $source_filter==='Other'?'selected':'' ?>>Other</option>
      </select>
      <button class="btn btn-primary btn-sm" type="submit">Filter</button>
      <a href="dashboard.php" class="btn btn-outline btn-sm">Clear</a>
    </form>

    <!-- LEADS TABLE -->
    <div class="table-card">
      <div class="table-header">
        <div class="table-title">All Leads</div>
        <div class="table-count"><?= $leads->num_rows ?> record(s) found</div>
      </div>
      <?php if ($leads->num_rows > 0): ?>
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Lead</th>
            <th>Phone</th>
            <th>Source</th>
            <th>Subject</th>
            <th>Status</th>
            <th>Follow-up</th>
            <th>Added</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; while ($lead = $leads->fetch_assoc()): ?>
          <tr>
            <td style="color:var(--muted);font-size:13px;"><?= $i++ ?></td>
            <td>
              <div class="lead-name"><?= htmlspecialchars($lead['name']) ?></div>
              <div class="lead-email"><?= htmlspecialchars($lead['email']) ?></div>
            </td>
            <td style="font-size:13px;color:var(--muted);"><?= htmlspecialchars($lead['phone'] ?: '—') ?></td>
            <td><span class="source-tag"><?= htmlspecialchars($lead['source']) ?></span></td>
            <td style="font-size:13px;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($lead['subject'] ?: '—') ?></td>
            <td><span class="status-badge status-<?= $lead['status'] ?>"><?= $lead['status'] ?></span></td>
            <td style="font-size:13px;color:var(--muted);"><?= $lead['follow_up_date'] ? date('d M Y', strtotime($lead['follow_up_date'])) : '—' ?></td>
            <td style="font-size:12px;color:var(--muted);"><?= date('d M Y', strtotime($lead['created_at'])) ?></td>
            <td>
              <div class="action-btns">
                <a href="view_lead.php?id=<?= $lead['id'] ?>" class="action-btn btn-view">View</a>
                <a href="edit_lead.php?id=<?= $lead['id'] ?>" class="action-btn btn-edit">Edit</a>
                <a href="delete_lead.php?id=<?= $lead['id'] ?>" class="action-btn btn-del" onclick="return confirm('Delete this lead?')">Del</a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state">
          <div class="empty-icon">📭</div>
          <div class="empty-title">No leads found</div>
          <div class="empty-sub">Try adjusting your filters or <a href="add_lead.php" style="color:var(--accent);">add a new lead</a></div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>

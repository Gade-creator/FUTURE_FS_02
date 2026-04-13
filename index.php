<?php
require_once 'includes/config.php';
requireLogin();

$total     = $conn->query("SELECT COUNT(*) as c FROM leads")->fetch_assoc()['c'];
$new       = $conn->query("SELECT COUNT(*) as c FROM leads WHERE status='new'")->fetch_assoc()['c'];
$contacted = $conn->query("SELECT COUNT(*) as c FROM leads WHERE status='contacted'")->fetch_assoc()['c'];
$converted = $conn->query("SELECT COUNT(*) as c FROM leads WHERE status='converted'")->fetch_assoc()['c'];
$lost      = $conn->query("SELECT COUNT(*) as c FROM leads WHERE status='lost'")->fetch_assoc()['c'];
$recent    = $conn->query("SELECT * FROM leads ORDER BY created_at DESC LIMIT 6");
$followups = $conn->query("SELECT * FROM leads WHERE follow_up_date IS NOT NULL AND follow_up_date >= CURDATE() AND follow_up_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) ORDER BY follow_up_date ASC LIMIT 5");

$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
include 'includes/layout.php';
?>
    <div class="topbar">
      <div>
        <div class="page-title">Dashboard</div>
        <div class="page-subtitle">Welcome back, Gadisa 👋</div>
      </div>
      <a href="pages/add_lead.php" class="btn btn-primary">➕ Add Lead</a>
    </div>

    <div class="content">

      <div class="stats-row">
        <div class="stat-card">
          <div class="stat-label">Total Leads</div>
          <div class="stat-value gold"><?= $total ?></div>
        </div>
        <div class="stat-card">
          <div class="stat-label">New</div>
          <div class="stat-value blue"><?= $new ?></div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Contacted</div>
          <div class="stat-value" style="color:var(--gold)"><?= $contacted ?></div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Converted</div>
          <div class="stat-value green"><?= $converted ?></div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Lost</div>
          <div class="stat-value red"><?= $lost ?></div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 300px;gap:24px;align-items:start;">

        <div class="table-card">
          <div class="table-header">
            <h3>Recent Leads</h3>
            <a href="pages/leads.php" class="btn btn-outline btn-sm">View All →</a>
          </div>
          <table>
            <thead>
              <tr>
                <th>Name / Email</th>
                <th>Source</th>
                <th>Status</th>
                <th>Date</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
            <?php if ($recent->num_rows === 0): ?>
              <tr><td colspan="5">
                <div class="empty-state">
                  <div class="icon">📭</div>
                  <h3>No leads yet</h3>
                  <p>Click "Add Lead" to get started.</p>
                </div>
              </td></tr>
            <?php else: while ($lead = $recent->fetch_assoc()): ?>
              <tr>
                <td>
                  <div class="lead-name"><?= htmlspecialchars($lead['name']) ?></div>
                  <div class="lead-email"><?= htmlspecialchars($lead['email']) ?></div>
                </td>
                <td style="font-size:13px;"><?= sourceLabel($lead['source']) ?></td>
                <td><?= statusBadge($lead['status']) ?></td>
                <td style="color:var(--muted);font-size:12px;"><?= date('M d, Y', strtotime($lead['created_at'])) ?></td>
                <td>
                  <a href="pages/view_lead.php?id=<?= $lead['id'] ?>" class="btn btn-outline btn-sm">View</a>
                </td>
              </tr>
            <?php endwhile; endif; ?>
            </tbody>
          </table>
        </div>

        <div class="table-card">
          <div class="table-header"><h3>📅 Follow-ups (7 days)</h3></div>
          <div style="padding:12px 14px;">
            <?php if ($followups->num_rows === 0): ?>
              <p style="color:var(--muted);font-size:13px;padding:8px 0;">No upcoming follow-ups.</p>
            <?php else: while ($f = $followups->fetch_assoc()): ?>
              <div style="padding:10px 12px;border-radius:6px;margin-bottom:8px;
                          background:var(--bg3);border:1px solid var(--border);
                          display:flex;justify-content:space-between;align-items:center;">
                <div>
                  <div style="font-weight:600;font-size:14px;color:var(--white);"><?= htmlspecialchars($f['name']) ?></div>
                  <div style="font-size:12px;color:var(--gold);"><?= date('M d', strtotime($f['follow_up_date'])) ?></div>
                </div>
                <?= statusBadge($f['status']) ?>
              </div>
            <?php endwhile; endif; ?>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
</body>
</html>

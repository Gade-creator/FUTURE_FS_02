<?php
require_once '../includes/config.php';
requireLogin();
$rootPath = '../';

$status = $_GET['status'] ?? '';
$search = $_GET['q']      ?? '';

$where = [];
$params = [];
$types  = '';

if ($status && in_array($status, ['new','contacted','converted','lost'])) {
    $where[]  = "status = ?";
    $params[] = $status;
    $types   .= 's';
}
if ($search) {
    $like     = "%$search%";
    $where[]  = "(name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types   .= 'sss';
}

$sql = "SELECT * FROM leads";
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$leads = $stmt->get_result();

$activePage = $status ?: 'leads';
$pageTitle  = 'All Leads';
include '../includes/layout.php';
?>
    <div class="topbar">
      <div>
        <div class="page-title">
          <?= $status ? ucfirst($status) . ' Leads' : 'All Leads' ?>
        </div>
        <div class="page-subtitle"><?= $leads->num_rows ?> lead(s) found</div>
      </div>
      <a href="add_lead.php" class="btn btn-primary">➕ Add Lead</a>
    </div>

    <div class="content">

      <!-- Filter + Search bar -->
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
        <div class="filter-bar" style="margin-bottom:0;">
          <a href="leads.php"                       class="filter-btn <?= !$status ? 'active' : '' ?>">All</a>
          <a href="leads.php?status=new"            class="filter-btn <?= $status==='new'       ? 'active' : '' ?>">🔵 New</a>
          <a href="leads.php?status=contacted"      class="filter-btn <?= $status==='contacted' ? 'active' : '' ?>">🟡 Contacted</a>
          <a href="leads.php?status=converted"      class="filter-btn <?= $status==='converted' ? 'active' : '' ?>">🟢 Converted</a>
          <a href="leads.php?status=lost"           class="filter-btn <?= $status==='lost'      ? 'active' : '' ?>">🔴 Lost</a>
        </div>
        <form method="GET" style="display:flex;gap:8px;align-items:center;">
          <?php if ($status): ?><input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>"/><?php endif; ?>
          <input class="table-search" type="text" name="q"
                 placeholder="Search name, email, phone…"
                 value="<?= htmlspecialchars($search) ?>"/>
          <button type="submit" class="btn btn-outline btn-sm">Search</button>
          <?php if ($search): ?>
            <a href="leads.php<?= $status ? '?status='.$status : '' ?>" class="btn btn-outline btn-sm">✕</a>
          <?php endif; ?>
        </form>
      </div>

      <div class="table-card">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Name / Email</th>
              <th>Phone</th>
              <th>Source</th>
              <th>Status</th>
              <th>Follow-up</th>
              <th>Added</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($leads->num_rows === 0): ?>
            <tr><td colspan="8">
              <div class="empty-state">
                <div class="icon">🔍</div>
                <h3>No leads found</h3>
                <p><?= $search ? 'Try a different search term.' : 'Add your first lead to get started.' ?></p>
              </div>
            </td></tr>
          <?php else: $i = 1; while ($lead = $leads->fetch_assoc()): ?>
            <tr>
              <td style="color:var(--muted);font-size:13px;"><?= $i++ ?></td>
              <td>
                <div class="lead-name"><?= htmlspecialchars($lead['name']) ?></div>
                <div class="lead-email"><?= htmlspecialchars($lead['email']) ?></div>
              </td>
              <td style="font-size:13px;color:var(--muted);"><?= htmlspecialchars($lead['phone'] ?: '—') ?></td>
              <td style="font-size:13px;"><?= sourceLabel($lead['source']) ?></td>
              <td><?= statusBadge($lead['status']) ?></td>
              <td style="font-size:13px;color:<?= $lead['follow_up_date'] ? 'var(--gold)' : 'var(--muted)' ?>;">
                <?= $lead['follow_up_date'] ? date('M d, Y', strtotime($lead['follow_up_date'])) : '—' ?>
              </td>
              <td style="font-size:12px;color:var(--muted);"><?= date('M d, Y', strtotime($lead['created_at'])) ?></td>
              <td>
                <div class="actions">
                  <a href="view_lead.php?id=<?= $lead['id'] ?>"   class="btn btn-outline btn-sm">👁</a>
                  <a href="edit_lead.php?id=<?= $lead['id'] ?>"   class="btn btn-outline btn-sm">✏</a>
                  <a href="delete_lead.php?id=<?= $lead['id'] ?>"
                     class="btn btn-danger btn-sm"
                     onclick="return confirm('Delete this lead permanently?')">🗑</a>
                </div>
              </td>
            </tr>
          <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body>
</html>

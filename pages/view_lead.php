<?php
require_once '../includes/config.php';
requireLogin();
$rootPath = '../';

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: leads.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$lead = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$lead) { header('Location: leads.php'); exit; }

$pageTitle  = 'View Lead';
$activePage = 'leads';
include '../includes/layout.php';
?>
    <div class="topbar">
      <div>
        <div class="page-title"><?= htmlspecialchars($lead['name']) ?></div>
        <div class="page-subtitle">Lead Details</div>
      </div>
      <div class="actions">
        <a href="edit_lead.php?id=<?= $lead['id'] ?>" class="btn btn-primary">✏ Edit Lead</a>
        <a href="leads.php" class="btn btn-outline">← Back</a>
      </div>
    </div>

    <div class="content">

      <div style="display:grid;grid-template-columns:1fr 300px;gap:24px;align-items:start;">

        <div>
          <!-- Status + Source row -->
          <div style="display:flex;gap:12px;align-items:center;margin-bottom:24px;flex-wrap:wrap;">
            <?= statusBadge($lead['status']) ?>
            <span style="font-size:14px;color:var(--muted);">
              <?= sourceLabel($lead['source']) ?>
            </span>
            <span style="font-size:13px;color:var(--muted);">
              Added <?= date('M d, Y', strtotime($lead['created_at'])) ?>
            </span>
          </div>

          <!-- Detail grid -->
          <div class="detail-grid" style="margin-bottom:24px;">
            <div class="detail-item">
              <div class="detail-label">Full Name</div>
              <div class="detail-value"><?= htmlspecialchars($lead['name']) ?></div>
            </div>
            <div class="detail-item">
              <div class="detail-label">Email</div>
              <div class="detail-value">
                <a href="mailto:<?= htmlspecialchars($lead['email']) ?>"
                   style="color:var(--gold);text-decoration:none;">
                  <?= htmlspecialchars($lead['email']) ?>
                </a>
              </div>
            </div>
            <div class="detail-item">
              <div class="detail-label">Phone</div>
              <div class="detail-value"><?= htmlspecialchars($lead['phone'] ?: 'Not provided') ?></div>
            </div>
            <div class="detail-item">
              <div class="detail-label">Follow-up Date</div>
              <div class="detail-value" style="color:<?= $lead['follow_up_date'] ? 'var(--gold)' : 'var(--muted)' ?>;">
                <?= $lead['follow_up_date'] ? date('M d, Y', strtotime($lead['follow_up_date'])) : 'Not scheduled' ?>
              </div>
            </div>
            <div class="detail-item">
              <div class="detail-label">Last Updated</div>
              <div class="detail-value"><?= date('M d, Y H:i', strtotime($lead['updated_at'])) ?></div>
            </div>
          </div>

          <!-- Notes -->
          <div class="table-card" style="padding:20px;">
            <div style="font-size:12px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:12px;">
              Notes &amp; Follow-up Details
            </div>
            <div class="notes-box">
              <?= $lead['notes'] ? htmlspecialchars($lead['notes']) : '<span style="color:var(--muted)">No notes added yet.</span>' ?>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="table-card" style="padding:20px;">
          <div style="font-size:12px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:var(--muted);margin-bottom:16px;">
            Quick Status Update
          </div>
          <form method="POST" action="update_status.php">
            <input type="hidden" name="id" value="<?= $lead['id'] ?>"/>
            <input type="hidden" name="redirect" value="view_lead.php?id=<?= $lead['id'] ?>"/>
            <select class="form-select" name="status" style="margin-bottom:12px;">
              <?php
              foreach (['new'=>'🔵 New','contacted'=>'🟡 Contacted','converted'=>'🟢 Converted','lost'=>'🔴 Lost'] as $val => $label):
                $sel = $lead['status'] === $val ? 'selected' : '';
              ?>
              <option value="<?= $val ?>" <?= $sel ?>><?= $label ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary" style="width:100%;">Update Status</button>
          </form>
          <hr style="border:none;border-top:1px solid var(--border);margin:16px 0;"/>
          <a href="edit_lead.php?id=<?= $lead['id'] ?>" class="btn btn-outline" style="width:100%;justify-content:center;margin-bottom:8px;">
            ✏ Edit Full Details
          </a>
          <a href="delete_lead.php?id=<?= $lead['id'] ?>"
             class="btn btn-danger" style="width:100%;justify-content:center;"
             onclick="return confirm('Are you sure you want to delete this lead?')">
            🗑 Delete Lead
          </a>
        </div>

      </div>
    </div>
  </div>
</div>
</body>
</html>

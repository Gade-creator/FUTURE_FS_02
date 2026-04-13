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

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name']          ?? '');
    $email     = trim($_POST['email']         ?? '');
    $phone     = trim($_POST['phone']         ?? '');
    $source    = $_POST['source']             ?? 'website';
    $status    = $_POST['status']             ?? 'new';
    $notes     = trim($_POST['notes']         ?? '');
    $follow_up = $_POST['follow_up_date']     ?? '';

    if (!$name || !$email) {
        $error = 'Name and Email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $fu   = $follow_up ?: null;
        $stmt = $conn->prepare(
            "UPDATE leads SET name=?, email=?, phone=?, source=?, status=?, notes=?, follow_up_date=? WHERE id=?"
        );
        $stmt->bind_param('sssssssi', $name, $email, $phone, $source, $status, $notes, $fu, $id);
        if ($stmt->execute()) {
            // Refresh lead data
            $lead = array_merge($lead, compact('name','email','phone','source','status','notes','follow_up_date'));
            $lead['follow_up_date'] = $fu;
            $success = 'Lead updated successfully!';
        } else {
            $error = 'Database error: ' . $conn->error;
        }
        $stmt->close();
    }
}

$pageTitle  = 'Edit Lead';
$activePage = 'leads';
include '../includes/layout.php';
?>
    <div class="topbar">
      <div>
        <div class="page-title">Edit Lead</div>
        <div class="page-subtitle"><?= htmlspecialchars($lead['name']) ?></div>
      </div>
      <div class="actions">
        <a href="view_lead.php?id=<?= $id ?>" class="btn btn-outline">← Back to Lead</a>
        <a href="leads.php" class="btn btn-outline">All Leads</a>
      </div>
    </div>

    <div class="content">
      <?php if ($success): ?>
        <div class="alert alert-success">✓ <?= $success ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <div class="form-card">
        <form method="POST">
          <div class="form-grid">

            <div class="form-group">
              <label class="form-label">Full Name *</label>
              <input class="form-input" type="text" name="name"
                     value="<?= htmlspecialchars($lead['name']) ?>" required/>
            </div>

            <div class="form-group">
              <label class="form-label">Email Address *</label>
              <input class="form-input" type="email" name="email"
                     value="<?= htmlspecialchars($lead['email']) ?>" required/>
            </div>

            <div class="form-group">
              <label class="form-label">Phone Number</label>
              <input class="form-input" type="text" name="phone"
                     value="<?= htmlspecialchars($lead['phone'] ?? '') ?>"/>
            </div>

            <div class="form-group">
              <label class="form-label">Lead Source</label>
              <select class="form-select" name="source">
                <?php
                $sources = ['website'=>'🌐 Website','referral'=>'🤝 Referral',
                            'social_media'=>'📱 Social Media','email_campaign'=>'📧 Email Campaign',
                            'cold_call'=>'📞 Cold Call','other'=>'📌 Other'];
                foreach ($sources as $val => $label):
                  $sel = $lead['source'] === $val ? 'selected' : '';
                ?>
                <option value="<?= $val ?>" <?= $sel ?>><?= $label ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Status</label>
              <select class="form-select" name="status">
                <?php
                foreach (['new'=>'🔵 New','contacted'=>'🟡 Contacted','converted'=>'🟢 Converted','lost'=>'🔴 Lost'] as $val => $label):
                  $sel = $lead['status'] === $val ? 'selected' : '';
                ?>
                <option value="<?= $val ?>" <?= $sel ?>><?= $label ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Follow-up Date</label>
              <input class="form-input" type="date" name="follow_up_date"
                     value="<?= htmlspecialchars($lead['follow_up_date'] ?? '') ?>"/>
            </div>

            <div class="form-group full">
              <label class="form-label">Notes / Follow-up Details</label>
              <textarea class="form-textarea" name="notes"><?= htmlspecialchars($lead['notes'] ?? '') ?></textarea>
            </div>

          </div>

          <div class="form-actions" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary">💾 Save Changes</button>
            <a href="view_lead.php?id=<?= $id ?>" class="btn btn-outline">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>

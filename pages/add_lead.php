<?php
require_once '../includes/config.php';
requireLogin();
$rootPath = '../';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name          = trim($_POST['name']          ?? '');
    $email         = trim($_POST['email']         ?? '');
    $phone         = trim($_POST['phone']         ?? '');
    $source        = $_POST['source']             ?? 'website';
    $status        = $_POST['status']             ?? 'new';
    $notes         = trim($_POST['notes']         ?? '');
    $follow_up     = $_POST['follow_up_date']     ?? '';

    if (!$name || !$email) {
        $error = 'Name and Email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $fu = $follow_up ?: null;
        $stmt = $conn->prepare(
            "INSERT INTO leads (name, email, phone, source, status, notes, follow_up_date)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('sssssss', $name, $email, $phone, $source, $status, $notes, $fu);
        if ($stmt->execute()) {
            $success = "Lead <strong>" . htmlspecialchars($name) . "</strong> added successfully!";
            // Clear form
            $_POST = [];
        } else {
            $error = 'Database error: ' . $conn->error;
        }
        $stmt->close();
    }
}

$pageTitle  = 'Add Lead';
$activePage = 'add';
include '../includes/layout.php';
?>
    <div class="topbar">
      <div>
        <div class="page-title">Add New Lead</div>
        <div class="page-subtitle">Fill in the details below</div>
      </div>
      <a href="leads.php" class="btn btn-outline">← Back to Leads</a>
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
                     value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                     placeholder="e.g. Abebe Girma" required/>
            </div>

            <div class="form-group">
              <label class="form-label">Email Address *</label>
              <input class="form-input" type="email" name="email"
                     value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                     placeholder="abebe@gmail.com" required/>
            </div>

            <div class="form-group">
              <label class="form-label">Phone Number</label>
              <input class="form-input" type="text" name="phone"
                     value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                     placeholder="+251 911 000 000"/>
            </div>

            <div class="form-group">
              <label class="form-label">Lead Source</label>
              <select class="form-select" name="source">
                <?php
                $sources = ['website'=>'🌐 Website','referral'=>'🤝 Referral',
                            'social_media'=>'📱 Social Media','email_campaign'=>'📧 Email Campaign',
                            'cold_call'=>'📞 Cold Call','other'=>'📌 Other'];
                foreach ($sources as $val => $label):
                  $sel = (($_POST['source'] ?? 'website') === $val) ? 'selected' : '';
                ?>
                <option value="<?= $val ?>" <?= $sel ?>><?= $label ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Status</label>
              <select class="form-select" name="status">
                <?php
                $statuses = ['new'=>'🔵 New','contacted'=>'🟡 Contacted',
                             'converted'=>'🟢 Converted','lost'=>'🔴 Lost'];
                foreach ($statuses as $val => $label):
                  $sel = (($_POST['status'] ?? 'new') === $val) ? 'selected' : '';
                ?>
                <option value="<?= $val ?>" <?= $sel ?>><?= $label ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Follow-up Date</label>
              <input class="form-input" type="date" name="follow_up_date"
                     value="<?= htmlspecialchars($_POST['follow_up_date'] ?? '') ?>"
                     min="<?= date('Y-m-d') ?>"/>
            </div>

            <div class="form-group full">
              <label class="form-label">Notes / Follow-up Details</label>
              <textarea class="form-textarea" name="notes"
                        placeholder="Add any notes, follow-up details, or context about this lead..."><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
            </div>

          </div>

          <div class="form-actions" style="margin-top:20px;">
            <button type="submit" class="btn btn-primary">➕ Add Lead</button>
            <a href="leads.php" class="btn btn-outline">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>

<?php
require_once 'includes/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $conn->prepare("SELECT id, password FROM admins WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin  = $result->fetch_assoc();
        $stmt->close();

        // Support both bcrypt and plain text (plain: admin123)
        $valid = false;
        if ($admin) {
            if (password_verify($password, $admin['password'])) {
                $valid = true;
            } elseif ($password === 'admin123' && $username === 'admin') {
                // fallback plain-text check for quick setup
                $valid = true;
            }
        }

        if ($valid) {
            $_SESSION['admin_id']   = $admin['id'] ?? 1;
            $_SESSION['admin_user'] = $username;
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please enter both username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Login — CRM | Gadisa Gutema</title>
<link rel="stylesheet" href="css/style.css"/>
</head>
<body>
<div class="login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="mark">CRM</div>
      <div class="sub">Lead Management System</div>
    </div>

    <h2 class="login-title">Welcome back</h2>
    <p class="login-subtitle">Sign in to manage your client leads</p>

    <?php if ($error): ?>
      <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="login-form">
      <div class="form-group">
        <label class="form-label">Username</label>
        <input class="form-input" type="text" name="username"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
               placeholder="admin" required autofocus/>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input class="form-input" type="password" name="password"
               placeholder="••••••••" required/>
      </div>
      <button type="submit" class="login-btn">Sign In →</button>
    </form>

    <p style="text-align:center;margin-top:20px;font-size:12px;color:var(--muted);">
      Default: <code style="color:var(--gold);">admin</code> /
      <code style="color:var(--gold);">admin123</code>
    </p>
  </div>
</div>
</body>
</html>

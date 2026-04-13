<?php
/**
 * Vee Innovate — Admin Login
 * File: admin/login.php
 */

session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php'); exit;
}

define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','veeinnovate');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = trim($_POST['password'] ?? '');

    if ($email && $pass) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email=? AND role='admin' AND is_active=1 LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $conn->close();

        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['admin_id']   = $user['id'];
            $_SESSION['admin_name'] = $user['name'];
            $_SESSION['role']       = $user['role'];
            header('Location: index.php'); exit;
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Admin Login — Vee Innovate</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet"/>
<style>
:root{--primary:#7C3AED;--gradient:linear-gradient(135deg,#7C3AED,#06B6D4);--dark:#0A0A0F;--card:#16162A;--border:#2A2A45;--text:#E2E8F0;--muted:#94A3B8;}
body{background:var(--dark);color:var(--text);font-family:'Segoe UI',system-ui,sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;}
.login-card{background:var(--card);border:1px solid var(--border);border-radius:24px;padding:48px 40px;width:100%;max-width:420px;}
.brand{font-size:1.5rem;font-weight:800;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;text-align:center;margin-bottom:8px;}
.form-control{background:#111118!important;border:1px solid var(--border)!important;color:var(--text)!important;border-radius:12px!important;padding:12px 16px!important;}
.form-control:focus{border-color:var(--primary)!important;box-shadow:0 0 0 3px rgba(124,58,237,.2)!important;}
.btn-login{background:var(--gradient);border:none;color:#fff;width:100%;padding:13px;border-radius:12px;font-weight:700;font-size:1rem;transition:.3s;}
.btn-login:hover{opacity:.85;transform:translateY(-2px);}
.error-box{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:#FCA5A5;border-radius:10px;padding:12px 16px;font-size:.9rem;margin-bottom:20px;}
label{color:var(--muted);font-size:.85rem;margin-bottom:6px;display:block;}
</style>
</head>
<body>
<div class="login-card">
  <div class="brand">⚡ Vee Innovate</div>
  <p style="text-align:center;color:#64748B;font-size:.9rem;margin-bottom:32px">Admin Dashboard Login</p>

  <?php if($error): ?>
  <div class="error-box">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-4">
      <label>Email Address</label>
      <input type="email" name="email" class="form-control" placeholder="admin@veeinnovate.com" required autocomplete="email">
    </div>
    <div class="mb-4">
      <label>Password</label>
      <input type="password" name="password" class="form-control" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn-login">🔐 Login to Dashboard</button>
  </form>
  <p style="text-align:center;margin-top:20px;font-size:.82rem;color:#475569">
    <a href="../index.php" style="color:#7C3AED;text-decoration:none">← Back to Website</a>
  </p>
</div>
</body>
</html>
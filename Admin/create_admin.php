<?php
/* ═══════════════════════════════════════
   File: admin/create_admin.php
   Run ONLY ONCE to create admin account
   Then DELETE this file immediately!
   ═══════════════════════════════════════ */

// 🔴 IMPORTANT: No session check here!
// No include/require of other files

// ── DATABASE CONFIG ──────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'veeinnovate');

// ── ADMIN DETAILS (EDIT THIS) ──────────
$adminName  = 'Vee Admin';
$adminEmail = 'admin@veeinnovate.com';
$adminPass  = 'Vaibhav@123'; // Change this!

// ── START EXECUTION ──────────

// Show error (for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connect DB
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("<h3 style='color:red'>❌ Database Connection Failed: " . $conn->connect_error . "</h3>");
}

// Hash password securely
$hash = password_hash($adminPass, PASSWORD_BCRYPT, ['cost' => 12]);

// Delete existing admin (safe way)
$deleteStmt = $conn->prepare("DELETE FROM users WHERE email = ?");
$deleteStmt->bind_param("s", $adminEmail);
$deleteStmt->execute();
$deleteStmt->close();

// Insert new admin
$stmt = $conn->prepare("
    INSERT INTO users (name, email, password, role, plan, is_active)
    VALUES (?, ?, ?, 'admin', 'scale', 1)
");

$stmt->bind_param("sss", $adminName, $adminEmail, $hash);

if ($stmt->execute()) {
    echo "
    <div style='font-family:sans-serif;text-align:center;margin-top:50px'>
        <h2 style='color:green'>✅ Admin Created Successfully!</h2>
        <p><strong>Email:</strong> $adminEmail</p>
        <p><strong>Password:</strong> $adminPass</p>
        <p style='color:red'><strong>⚠️ Delete this file immediately after use!</strong></p>
        <a href='login.php' style='display:inline-block;padding:10px 20px;background:#007bff;color:#fff;text-decoration:none;border-radius:5px;margin-top:10px'>
            Go to Login
        </a>
    </div>
    ";
} else {
    echo "<h3 style='color:red'>❌ Error: " . $stmt->error . "</h3>";
}

// Close connections
$stmt->close();
$conn->close();
?>
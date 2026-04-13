<?php
/**
 * Vee Innovate — Debug & Connection Tester
 * File: test/debug.php
 * Visit: https://yourdomain.com/test/debug.php
 * DELETE THIS FILE after fixing issues!
 */

$DB_HOST = 'localhost';
$DB_USER = 'root';       // ← change to your cPanel DB username
$DB_PASS = '';           // ← change to your cPanel DB password
$DB_NAME = 'veeinnovate';

echo "<style>body{font-family:monospace;background:#0a0a0f;color:#e2e8f0;padding:30px;} 
.ok{color:#6EE7B7;} .fail{color:#FCA5A5;} .warn{color:#FCD34D;}
h2{color:#9F67FF;margin:20px 0 10px;} pre{background:#16162a;padding:14px;border-radius:10px;overflow-x:auto;}
table{border-collapse:collapse;width:100%;margin-top:10px;}
th,td{padding:8px 14px;border:1px solid #2A2A45;text-align:left;font-size:.9rem;}
th{background:#16162a;color:#9F67FF;}</style>";

echo "<h1>⚡ Vee Innovate — Debug Panel</h1>";

// ── 1. DB CONNECTION ──────────────────────────────────────────
echo "<h2>1. Database Connection</h2>";
$conn = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    echo "<span class='fail'>❌ FAILED: {$conn->connect_error}</span><br>";
    echo "<span class='warn'>⚠️  Check DB_HOST, DB_USER, DB_PASS, DB_NAME above</span>";
    exit;
} else {
    echo "<span class='ok'>✅ Connected to '$DB_NAME' successfully</span><br>";
    echo "Server: " . $conn->server_info . "<br>";
}

// ── 2. TABLES CHECK ───────────────────────────────────────────
echo "<h2>2. Tables Check</h2>";
$required = ['leads','messages','users','subscriptions','products'];
$res = $conn->query("SHOW TABLES");
$existing = [];
while ($row = $res->fetch_row()) $existing[] = $row[0];

foreach ($required as $tbl) {
    if (in_array($tbl, $existing)) {
        $count = $conn->query("SELECT COUNT(*) FROM `$tbl`")->fetch_row()[0];
        echo "<span class='ok'>✅ Table '$tbl' exists</span> — <span class='warn'>$count rows</span><br>";
    } else {
        echo "<span class='fail'>❌ Table '$tbl' MISSING — run schema.sql again!</span><br>";
    }
}

// ── 3. COLUMNS CHECK ──────────────────────────────────────────
echo "<h2>3. Column Structure</h2>";
$checks = [
    'leads'   => ['id','name','email','brand','service','message','status','ip_address','notes','created_at'],
    'messages'=> ['id','user_id','subject','body','is_read','created_at'],
    'users'   => ['id','name','email','password','role','plan','is_active','created_at'],
];
foreach ($checks as $tbl => $cols) {
    $res = $conn->query("DESCRIBE `$tbl`");
    $existing_cols = [];
    while ($r = $res->fetch_assoc()) $existing_cols[] = $r['Field'];
    $missing = array_diff($cols, $existing_cols);
    if ($missing) {
        echo "<span class='fail'>❌ '$tbl' missing columns: " . implode(', ', $missing) . "</span><br>";
    } else {
        echo "<span class='ok'>✅ '$tbl' columns OK</span><br>";
    }
}

// ── 4. LEADS DATA ─────────────────────────────────────────────
echo "<h2>4. Leads Table Data</h2>";
$rows = $conn->query("SELECT id,name,email,service,status,created_at FROM leads ORDER BY created_at DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);
if (empty($rows)) {
    echo "<span class='warn'>⚠️  No leads yet — submit the contact form to test</span><br>";
} else {
    echo "<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Service</th><th>Status</th><th>Date</th></tr>";
    foreach ($rows as $r) {
        echo "<tr><td>{$r['id']}</td><td>{$r['name']}</td><td>{$r['email']}</td><td>{$r['service']}</td><td>{$r['status']}</td><td>{$r['created_at']}</td></tr>";
    }
    echo "</table>";
}

// ── 5. MESSAGES DATA ──────────────────────────────────────────
echo "<h2>5. Messages Table Data</h2>";
$rows = $conn->query("SELECT id,subject,is_read,created_at FROM messages ORDER BY created_at DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);
if (empty($rows)) {
    echo "<span class='warn'>⚠️  No messages yet</span><br>";
} else {
    echo "<table><tr><th>ID</th><th>Subject</th><th>Read</th><th>Date</th></tr>";
    foreach ($rows as $r) {
        echo "<tr><td>{$r['id']}</td><td>{$r['subject']}</td><td>".($r['is_read']?'Yes':'No')."</td><td>{$r['created_at']}</td></tr>";
    }
    echo "</table>";
}

// ── 6. USERS DATA ─────────────────────────────────────────────
echo "<h2>6. Users / Admin Accounts</h2>";
$rows = $conn->query("SELECT id,name,email,role,plan,is_active FROM users")->fetch_all(MYSQLI_ASSOC);
if (empty($rows)) {
    echo "<span class='fail'>❌ No users! Run create_admin.php first</span><br>";
} else {
    echo "<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Plan</th><th>Active</th></tr>";
    foreach ($rows as $r) {
        echo "<tr><td>{$r['id']}</td><td>{$r['name']}</td><td>{$r['email']}</td><td>{$r['role']}</td><td>{$r['plan']}</td><td>".($r['is_active']?'✅':'❌')."</td></tr>";
    }
    echo "</table>";
}

// ── 7. PHP CONFIG ─────────────────────────────────────────────
echo "<h2>7. PHP Configuration</h2>";
echo "PHP Version: " . PHP_VERSION . "<br>";
echo "Session status: " . (session_status()===PHP_SESSION_NONE?'<span class="ok">OK</span>':'<span class="warn">Already started</span>') . "<br>";
echo "MySQLi extension: " . (extension_loaded('mysqli')?'<span class="ok">✅ Loaded</span>':'<span class="fail">❌ Missing</span>') . "<br>";
echo "JSON extension: "   . (extension_loaded('json')  ?'<span class="ok">✅ Loaded</span>':'<span class="fail">❌ Missing</span>') . "<br>";
echo "mail() available: " . (function_exists('mail')   ?'<span class="ok">✅ Yes</span>':'<span class="warn">⚠️ No (email won\'t work)</span>') . "<br>";

// ── 8. FILE PATHS ─────────────────────────────────────────────
echo "<h2>8. File Path Check</h2>";
$files = [
    '../api/config.php'         => 'API Config',
    '../api/leads.php'          => 'Leads API',
    '../api/messages.php'       => 'Messages API',
    '../api/products.php'       => 'Products API',
    '../api/users.php'          => 'Users API',
    '../api/subscriptions.php'  => 'Subscriptions API',
    '../api/dashboard.php'      => 'Dashboard API',
    '../contact.php'            => 'Contact Form Handler',
    '../admin/login.php'        => 'Admin Login',
];
foreach ($files as $path => $label) {
    echo file_exists($path)
        ? "<span class='ok'>✅ $label found</span><br>"
        : "<span class='fail'>❌ $label NOT FOUND at: $path</span><br>";
}

echo "<br><br><span class='warn'>⚠️  DELETE this file from your server after debugging!</span>";
$conn->close();
?>
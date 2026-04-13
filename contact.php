<?php
/**
 * Vee Innovate — contact.php
 * Place this file in the ROOT of your website (same folder as index.html)
 * It saves to: leads table + messages table
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// ═══════════════════════════════════════════════════
//  ⚠️  CHANGE THESE TO MATCH YOUR HOSTING PANEL
//  On cPanel/Hostinger the format is usually:
//  DB_USER = 'youraccount_username'  (NOT just root)
//  DB_PASS = 'the password you set'
//  DB_NAME = 'youraccount_veeinnovate' or just 'veeinnovate'
// ═══════════════════════════════════════════════════
$DB_HOST = 'localhost';
$DB_USER = 'root';           // ← CHANGE THIS
$DB_PASS = '';               // ← CHANGE THIS
$DB_NAME = 'veeinnovate';    // ← CHANGE THIS if needed

// ─── SANITIZE ────────────────────────────────────────────────
function clean($v) {
    return htmlspecialchars(strip_tags(trim($v ?? '')));
}

// ─── READ INPUT (supports JSON body OR regular form POST) ────
$raw  = file_get_contents('php://input');
$json = json_decode($raw, true);
$data = (!empty($json)) ? $json : $_POST;

$name    = clean($data['name']    ?? '');
$email   = clean($data['email']   ?? '');
$brand   = clean($data['brand']   ?? '');
$service = clean($data['service'] ?? '');
$message = clean($data['message'] ?? '');
$ip      = $_SERVER['REMOTE_ADDR'] ?? '';

// ─── VALIDATE ────────────────────────────────────────────────
if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Your name is required.']); exit;
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'A valid email address is required.']); exit;
}
if (empty($service)) {
    echo json_encode(['success' => false, 'message' => 'Please select a service.']); exit;
}

// ─── CONNECT ─────────────────────────────────────────────────
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed.',
        'debug'   => $conn->connect_error   // remove this line on live/production
    ]);
    exit;
}

// ─── 1. INSERT INTO leads ────────────────────────────────────
// Check which columns exist (handles both old and new schema)
$cols_result = $conn->query("SHOW COLUMNS FROM leads");
$existing_cols = [];
while ($col = $cols_result->fetch_assoc()) {
    $existing_cols[] = $col['Field'];
}

if (in_array('message', $existing_cols)) {
    // New schema (with message column)
    $stmt = $conn->prepare(
        "INSERT INTO leads (name, email, brand, service, message, status, ip_address, created_at)
         VALUES (?, ?, ?, ?, ?, 'new', ?, NOW())"
    );
    $stmt->bind_param('ssssss', $name, $email, $brand, $service, $message, $ip);
} else {
    // Old schema (without message column — uses notes instead)
    $stmt = $conn->prepare(
        "INSERT INTO leads (name, email, brand, service, notes, status, ip_address, created_at)
         VALUES (?, ?, ?, ?, ?, 'new', ?, NOW())"
    );
    $stmt->bind_param('ssssss', $name, $email, $brand, $service, $message, $ip);
}

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to save your enquiry. Please try again.',
        'debug'   => $stmt->error   // remove on production
    ]);
    $stmt->close();
    $conn->close();
    exit;
}
$lead_id = $stmt->insert_id;
$stmt->close();

// ─── 2. INSERT INTO messages (admin inbox) ───────────────────
$subject  = "New Enquiry from $name — $service";
$msg_body = "Name: $name\nEmail: $email\nBrand: $brand\nService: $service\n\nMessage:\n$message\n\nIP: $ip\nTime: " . date('d M Y, h:i A');

// Check if messages table has from_name / from_email columns
$msg_cols_result = $conn->query("SHOW COLUMNS FROM messages");
$msg_cols = [];
while ($col = $msg_cols_result->fetch_assoc()) $msg_cols[] = $col['Field'];

if (in_array('from_name', $msg_cols)) {
    $stmt2 = $conn->prepare(
        "INSERT INTO messages (user_id, from_name, from_email, subject, body, is_read, created_at)
         VALUES (NULL, ?, ?, ?, ?, 0, NOW())"
    );
    $stmt2->bind_param('ssss', $name, $email, $subject, $msg_body);
} else {
    // Fallback if from_name column doesn't exist yet
    $stmt2 = $conn->prepare(
        "INSERT INTO messages (user_id, subject, body, is_read, created_at)
         VALUES (NULL, ?, ?, 0, NOW())"
    );
    $stmt2->bind_param('ss', $subject, $msg_body);
}
$stmt2->execute();
$stmt2->close();
$conn->close();

// ─── 3. EMAIL NOTIFICATION ───────────────────────────────────
$notify_email = 'info@veeinnovate.com';   // ← your email address
$headers  = "From: noreply@veeinnovate.com\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
@mail($notify_email, $subject, $msg_body, $headers);

// ─── 4. RETURN SUCCESS ───────────────────────────────────────
echo json_encode([
    'success' => true,
    'message' => "Thanks $name! We'll get back to you within 24 hours.",
    'lead_id' => $lead_id
]);
<?php
/**
 * Vee Innovate — API Config (FIXED)
 * File: api/config.php
 *
 * ⚠️  ON CPANEL/SHARED HOSTING:
 *   DB_USER is usually:  youraccount_dbusername  (NOT just 'root')
 *   DB_PASS is the password you set when creating the DB user
 *   DB_NAME is usually:  youraccount_veeinnovate
 *   DB_HOST is usually:  localhost (sometimes 127.0.0.1)
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');           // ← CHANGE: cPanel DB username
define('DB_PASS', '');               // ← CHANGE: cPanel DB password
define('DB_NAME', 'veeinnovate');    // ← CHANGE: your full DB name

// ─── HEADERS ─────────────────────────────────────────────────
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

// ─── SESSION ─────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) session_start();

// ─── AUTH ────────────────────────────────────────────────────
function requireAdmin() {
    if (empty($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
        // TEMP: comment out the 3 lines below to bypass auth during testing
        http_response_code(401);
        echo json_encode(['success'=>false,'message'=>'Unauthorized — please login']);
        exit;
    }
}

// ─── DB CONNECTION ────────────────────────────────────────────
function db() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $conn->set_charset('utf8mb4');
        if ($conn->connect_error) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'DB connection failed: ' . $conn->connect_error,
                'hint'    => 'Check DB_HOST, DB_USER, DB_PASS, DB_NAME in api/config.php'
            ]);
            exit;
        }
    }
    return $conn;
}

// ─── RESPONSE HELPERS ────────────────────────────────────────
function ok($data = []) {
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

function fail($msg, $code = 400) {
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $msg]);
    exit;
}

function jsonBody() {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

function clean($v) {
    return htmlspecialchars(strip_tags(trim($v ?? '')));
}
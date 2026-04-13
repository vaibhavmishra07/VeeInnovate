<?php
/**
 * Vee Innovate — Dashboard Stats API
 * File: api/dashboard.php
 * GET /api/dashboard.php → returns all stats in one call
 */

require_once __DIR__ . '/config.php';
requireAdmin();

$db    = db();
$today = date('Y-m-d');
$month = date('Y-m');

// ─── LEADS STATS ─────────────────────────────────────────────
$leadStats = [];
foreach (['new','contacted','converted','lost'] as $s) {
    $leadStats[$s] = (int)$db->query("SELECT COUNT(*) FROM leads WHERE status='$s'")->fetch_row()[0];
}
$leadStats['total'] = array_sum($leadStats);
$leadStats['today'] = (int)$db->query("SELECT COUNT(*) FROM leads WHERE DATE(created_at)='$today'")->fetch_row()[0];

// ─── MESSAGES ────────────────────────────────────────────────
$msgTotal  = (int)$db->query("SELECT COUNT(*) FROM messages")->fetch_row()[0];
$msgUnread = (int)$db->query("SELECT COUNT(*) FROM messages WHERE is_read=0")->fetch_row()[0];

// ─── SUBSCRIPTIONS ───────────────────────────────────────────
$subActive = (int)$db->query("SELECT COUNT(*) FROM subscriptions WHERE status='active'")->fetch_row()[0];
$mrr       = (float)$db->query("SELECT IFNULL(SUM(amount),0) FROM subscriptions WHERE status='active'")->fetch_row()[0];

// ─── USERS ───────────────────────────────────────────────────
$userTotal  = (int)$db->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$userActive = (int)$db->query("SELECT COUNT(*) FROM users WHERE is_active=1")->fetch_row()[0];

// ─── RECENT LEADS ────────────────────────────────────────────
$recentLeads = $db->query("SELECT id,name,email,service,status,created_at FROM leads ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// ─── RECENT MESSAGES ─────────────────────────────────────────
$recentMsgs = $db->query("SELECT id,subject,is_read,created_at FROM messages ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// ─── LEADS BY SERVICE (chart data) ───────────────────────────
$svcRows = $db->query("SELECT service, COUNT(*) as count FROM leads GROUP BY service ORDER BY count DESC")->fetch_all(MYSQLI_ASSOC);

// ─── LEADS BY MONTH (last 6 months) ──────────────────────────
$monthlyLeads = $db->query("
    SELECT DATE_FORMAT(created_at,'%b %Y') as month, COUNT(*) as count
    FROM leads
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(created_at,'%Y-%m')
    ORDER BY MIN(created_at) ASC
")->fetch_all(MYSQLI_ASSOC);

// ─── ACTIVITY FEED (combined recent events) ──────────────────
$activity = [];

$leads_act = $db->query("SELECT name, status, created_at FROM leads ORDER BY created_at DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);
foreach ($leads_act as $l) {
    $activity[] = ['type'=>'lead','text'=>'New lead: '.$l['name'],'time'=>$l['created_at'],'status'=>$l['status']];
}
$msgs_act = $db->query("SELECT subject, created_at FROM messages ORDER BY created_at DESC LIMIT 2")->fetch_all(MYSQLI_ASSOC);
foreach ($msgs_act as $m) {
    $activity[] = ['type'=>'message','text'=>'Message: '.$m['subject'],'time'=>$m['created_at']];
}
usort($activity, fn($a,$b) => strtotime($b['time']) - strtotime($a['time']));
$activity = array_slice($activity, 0, 6);

// ─── RETURN ALL ──────────────────────────────────────────────
ok([
    'leads'         => $leadStats,
    'messages'      => ['total' => $msgTotal, 'unread' => $msgUnread],
    'subscriptions' => ['active' => $subActive, 'mrr' => $mrr, 'arr' => $mrr * 12],
    'users'         => ['total' => $userTotal, 'active' => $userActive],
    'recent_leads'  => $recentLeads,
    'recent_msgs'   => $recentMsgs,
    'by_service'    => $svcRows,
    'monthly_leads' => $monthlyLeads,
    'activity'      => $activity,
]);
?>
<?php
require_once __DIR__ . '/config.php';
requireAdmin();
$m=$_SERVER['REQUEST_METHOD']; $db=db();

if ($m === 'GET') {
    $rows=$db->query("
        SELECT s.*, u.name as user_name, u.email as user_email
        FROM subscriptions s
        LEFT JOIN users u ON u.id=s.user_id
        ORDER BY s.created_at DESC
    ")->fetch_all(MYSQLI_ASSOC);

    $mrr=(float)$db->query("SELECT SUM(amount) FROM subscriptions WHERE status='active'")->fetch_row()[0];
    $active=(int)$db->query("SELECT COUNT(*) FROM subscriptions WHERE status='active'")->fetch_row()[0];
    ok(['subscriptions'=>$rows,'mrr'=>$mrr,'active'=>$active,'arr'=>$mrr*12]);
}

if ($m === 'PUT') {
    $d=$body=jsonBody(); $id=intval2($d['id']??0); if (!$id) fail('ID required.');
    $status=in_array($d['status']??'',['active','expired','cancelled','pending'])?$d['status']:null;
    if (!$status) fail('Invalid status.');
    $s=$db->prepare("UPDATE subscriptions SET status=? WHERE id=?");
    $s->bind_param('si',$status,$id); $s->execute(); $s->close();
    ok(['message'=>'Subscription updated']);
}

if ($m === 'DELETE') {
    $d=jsonBody(); $id=intval2($d['id']??$_GET['id']??0); if (!$id) fail('ID required.');
    $s=$db->prepare("UPDATE subscriptions SET status='cancelled' WHERE id=?");
    $s->bind_param('i',$id); $s->execute(); $s->close();
    ok(['message'=>'Subscription cancelled']);
}
?>
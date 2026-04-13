<?php
/* ═══════════════════════════════════════════════════
   File: api/leads.php  — FIXED VERSION
   ═══════════════════════════════════════════════════ */

require_once __DIR__ . '/config.php';
requireAdmin();

$method = $_SERVER['REQUEST_METHOD'];
$db     = db();

if ($method === 'GET') {

    if (!empty($_GET['id'])) {
        $id = (int)$_GET['id'];
        $s  = $db->prepare("SELECT * FROM leads WHERE id=?");
        $s->bind_param('i',$id); $s->execute();
        $row = $s->get_result()->fetch_assoc(); $s->close();
        $row ? ok($row) : fail('Lead not found',404);
    }

    $status = $_GET['status'] ?? 'all';
    $search = trim($_GET['search'] ?? '');
    $page   = max(1,(int)($_GET['page'] ?? 1));
    $limit  = (int)($_GET['limit'] ?? 50);
    $offset = ($page-1)*$limit;

    $where = '1=1'; $params=[]; $types='';

    $allowed_statuses = ['new','contacted','converted','lost'];
    if (in_array($status, $allowed_statuses)) {
        $where .= ' AND status=?'; $params[]=$status; $types.='s';
    }
    if ($search !== '') {
        $like = "%$search%";
        $where .= ' AND (name LIKE ? OR email LIKE ? OR brand LIKE ? OR service LIKE ?)';
        $params[]=$like; $params[]=$like; $params[]=$like; $params[]=$like; $types.='ssss';
    }

    // Count
    $cq = $db->prepare("SELECT COUNT(*) FROM leads WHERE $where");
    if ($types) $cq->bind_param($types,...$params);
    $cq->execute(); $cq->bind_result($total); $cq->fetch(); $cq->close();

    // Rows
    $rp = array_merge($params,[$limit,$offset]); $rt=$types.'ii';
    $sq = $db->prepare("SELECT * FROM leads WHERE $where ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $sq->bind_param($rt,...$rp); $sq->execute();
    $rows = $sq->get_result()->fetch_all(MYSQLI_ASSOC); $sq->close();

    // Stats
    $stats=[];
    foreach(['new','contacted','converted','lost'] as $st){
        $r=$db->query("SELECT COUNT(*) FROM leads WHERE status='$st'");
        $stats[$st]=(int)$r->fetch_row()[0];
    }
    $stats['total']=(int)$db->query("SELECT COUNT(*) FROM leads")->fetch_row()[0];
    $today=date('Y-m-d');
    $stats['today']=(int)$db->query("SELECT COUNT(*) FROM leads WHERE DATE(created_at)='$today'")->fetch_row()[0];

    ok(['leads'=>$rows,'total'=>$total,'stats'=>$stats,'page'=>$page,'pages'=>ceil($total/$limit)]);
}

if ($method === 'POST') {
    $d = json_decode(file_get_contents('php://input'),true) ?: $_POST;
    $name    = htmlspecialchars(strip_tags(trim($d['name']    ?? '')));
    $email   = htmlspecialchars(strip_tags(trim($d['email']   ?? '')));
    $brand   = htmlspecialchars(strip_tags(trim($d['brand']   ?? '')));
    $service = htmlspecialchars(strip_tags(trim($d['service'] ?? '')));
    $notes   = htmlspecialchars(strip_tags(trim($d['notes']   ?? '')));
    $message = htmlspecialchars(strip_tags(trim($d['message'] ?? '')));
    $status  = in_array($d['status']??'',['new','contacted','converted','lost'])?$d['status']:'new';
    $ip      = $_SERVER['REMOTE_ADDR']??'';

    if (!$name||!$email) fail('Name and email required.');
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) fail('Invalid email.');

    $s=$db->prepare("INSERT INTO leads (name,email,brand,service,message,notes,status,ip_address,created_at) VALUES (?,?,?,?,?,?,?,?,NOW())");
    $s->bind_param('ssssssss',$name,$email,$brand,$service,$message,$notes,$status,$ip);
    $s->execute(); $id=$s->insert_id; $s->close();
    ok(['id'=>$id,'message'=>'Lead created']);
}

if ($method === 'PUT') {
    $d = json_decode(file_get_contents('php://input'),true);
    $id=(int)($d['id']??0); if(!$id) fail('ID required.');
    $sets=[]; $params=[]; $types='';
    $cols=['name','email','brand','service','notes','message'];
    foreach($cols as $col){
        if(isset($d[$col])){$sets[]="$col=?";$params[]=htmlspecialchars(strip_tags(trim($d[$col])));$types.='s';}
    }
    if(isset($d['status'])&&in_array($d['status'],['new','contacted','converted','lost'])){
        $sets[]='status=?';$params[]=$d['status'];$types.='s';
    }
    if(empty($sets)) fail('Nothing to update.');
    $sets[]='updated_at=NOW()'; $params[]=$id; $types.='i';
    $s=$db->prepare("UPDATE leads SET ".implode(',',$sets)." WHERE id=?");
    $s->bind_param($types,...$params); $s->execute(); $s->close();
    ok(['message'=>'Lead updated']);
}

if ($method === 'DELETE') {
    $d=json_decode(file_get_contents('php://input'),true);
    $id=(int)($d['id']??$_GET['id']??0); if(!$id) fail('ID required.');
    $s=$db->prepare("DELETE FROM leads WHERE id=?");
    $s->bind_param('i',$id); $s->execute(); $aff=$s->affected_rows; $s->close();
    $aff ? ok(['message'=>'Lead deleted']) : fail('Not found',404);
}
?>


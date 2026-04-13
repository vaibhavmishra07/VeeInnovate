<?php
require_once __DIR__ . '/config.php';
requireAdmin();
$method=$_SERVER['REQUEST_METHOD']; $db=db();

if ($method==='GET') {
    if (!empty($_GET['id'])) {
        $id=(int)$_GET['id'];
        $db->query("UPDATE messages SET is_read=1 WHERE id=$id");
        $s=$db->prepare("SELECT * FROM messages WHERE id=?");
        $s->bind_param('i',$id); $s->execute();
        $r=$s->get_result()->fetch_assoc(); $s->close();
        $r ? ok($r) : fail('Not found',404);
    }
    $rows=$db->query("SELECT * FROM messages ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
    $unread=(int)$db->query("SELECT COUNT(*) FROM messages WHERE is_read=0")->fetch_row()[0];
    ok(['messages'=>$rows,'unread'=>$unread]);
}

if ($method==='POST') {
    $d=json_decode(file_get_contents('php://input'),true)?:$_POST;
    $subject=htmlspecialchars(strip_tags(trim($d['subject']??'')));
    $body=htmlspecialchars(strip_tags(trim($d['body']??'')));
    $from_name=htmlspecialchars(strip_tags(trim($d['from_name']??'Admin')));
    $from_email=htmlspecialchars(strip_tags(trim($d['from_email']??'')));
    if(!$subject||!$body) fail('Subject and body required.');
    $uid=isset($d['user_id'])?(int)$d['user_id']:null;
    $s=$db->prepare("INSERT INTO messages (user_id,from_name,from_email,subject,body,is_read,created_at) VALUES (?,?,?,?,?,0,NOW())");
    $s->bind_param('issss',$uid,$from_name,$from_email,$subject,$body);
    $s->execute(); $id=$s->insert_id; $s->close();
    ok(['id'=>$id,'message'=>'Message saved']);
}

if ($method==='PUT') {
    $d=json_decode(file_get_contents('php://input'),true);
    $id=(int)($d['id']??0); if(!$id) fail('ID required.');
    $read=(int)($d['is_read']??1);
    $db->query("UPDATE messages SET is_read=$read WHERE id=$id");
    ok(['message'=>'Updated']);
}

if ($method==='DELETE') {
    $d=json_decode(file_get_contents('php://input'),true);
    $id=(int)($d['id']??$_GET['id']??0); if(!$id) fail('ID required.');
    $s=$db->prepare("DELETE FROM messages WHERE id=?");
    $s->bind_param('i',$id); $s->execute(); $aff=$s->affected_rows; $s->close();
    $aff ? ok(['message'=>'Deleted']) : fail('Not found',404);
}
?>
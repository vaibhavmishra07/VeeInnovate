<?php

require_once __DIR__ . '/config.php';
requireAdmin();
$m = $_SERVER['REQUEST_METHOD']; $db = db();

if ($m === 'GET') {
    if (!empty($_GET['id'])) {
        $id=$_GET['id'];
        $s=$db->prepare("SELECT id,name,email,role,plan,is_active,created_at FROM users WHERE id=?");
        $s->bind_param('i',$id); $s->execute();
        $r=$s->get_result()->fetch_assoc(); $s->close();
        $r ? ok($r) : fail('Not found',404);
    }
    $rows=$db->query("SELECT id,name,email,role,plan,is_active,created_at FROM users ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
    ok($rows);
}

if ($m === 'POST') {
    $d    = jsonBody() ?: $_POST;
    $name = clean($d['name']  ?? ''); if (!$name) fail('Name required.');
    $email= clean($d['email'] ?? '');
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) fail('Invalid email.');
    $pass = $d['password'] ?? ''; if (strlen($pass)<6) fail('Password min 6 chars.');
    $role = in_array($d['role']??'',['admin','client']) ? $d['role'] : 'client';
    $plan = in_array($d['plan']??'',['starter','growth','scale']) ? $d['plan'] : 'starter';
    $hash = password_hash($pass, PASSWORD_BCRYPT, ['cost'=>12]);

    // Check duplicate
    $chk=$db->prepare("SELECT id FROM users WHERE email=?"); $chk->bind_param('s',$email); $chk->execute();
    if ($chk->get_result()->num_rows) fail('Email already exists.');
    $chk->close();

    $s=$db->prepare("INSERT INTO users (name,email,password,role,plan,is_active,created_at) VALUES (?,?,?,?,?,1,NOW())");
    $s->bind_param('sssss',$name,$email,$hash,$role,$plan);
    $s->execute(); $id=$s->insert_id; $s->close();
    ok(['id'=>$id,'message'=>'User created']);
}

if ($m === 'PUT') {
    $d=$body=jsonBody(); $id=intval2($d['id']??0); if (!$id) fail('ID required.');
    $sets=[]; $params=[]; $types='';
    foreach (['name','email','role','plan'] as $col) {
        if (isset($d[$col])) { $sets[]="$col=?"; $params[]=clean($d[$col]); $types.='s'; }
    }
    if (isset($d['is_active'])) { $sets[]='is_active=?'; $params[]=(int)$d['is_active']; $types.='i'; }
    if (!empty($d['password'])) {
        if (strlen($d['password'])<6) fail('Password min 6 chars.');
        $sets[]='password=?'; $params[]=password_hash($d['password'],PASSWORD_BCRYPT); $types.='s';
    }
    if (empty($sets)) fail('Nothing to update.');
    $params[]=$id; $types.='i';
    $s=$db->prepare("UPDATE users SET ".implode(',',$sets)." WHERE id=?");
    $s->bind_param($types,...$params); $s->execute(); $s->close();
    ok(['message'=>'User updated']);
}

if ($m === 'DELETE') {
    $d=jsonBody(); $id=intval2($d['id']??$_GET['id']??0); if (!$id) fail('ID required.');
    // Prevent deleting self
    session_start();
    if ($id === (int)$_SESSION['admin_id']) fail('Cannot delete your own account.');
    $s=$db->prepare("DELETE FROM users WHERE id=? AND role != 'admin'");
    $s->bind_param('i',$id); $s->execute(); $aff=$s->affected_rows; $s->close();
    $aff ? ok(['message'=>'User deleted']) : fail('Not found or admin-protected',403);
}
?>
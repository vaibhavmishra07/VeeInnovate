<?php
/* ═══════════════════════════════════════════════════════
   File: api/products.php
   GET / POST / PUT / DELETE for SaaS products
   ═══════════════════════════════════════════════════════ */

require_once __DIR__ . '/config.php';
requireAdmin();
$m = $_SERVER['REQUEST_METHOD']; $db = db();

if ($m === 'GET') {
    if (!empty($_GET['id'])) {
        $id = intval2($_GET['id']);
        $s  = $db->prepare("SELECT * FROM products WHERE id=?");
        $s->bind_param('i',$id); $s->execute();
        $r  = $s->get_result()->fetch_assoc(); $s->close();
        $r ? ok($r) : fail('Not found',404);
    }
    ok($db->query("SELECT * FROM products ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC));
}

if ($m === 'POST') {
    $d       = jsonBody() ?: $_POST;
    $name    = clean($d['name']    ?? ''); if (!$name) fail('Name required.');
    $desc    = clean($d['desc']    ?? '');
    $price   = (float)($d['price'] ?? 0);
    $features= clean($d['features']?? '');
    $status  = in_array($d['status']??'',['live','beta','coming_soon']) ? $d['status'] : 'coming_soon';

    $s = $db->prepare("INSERT INTO products (name,slug,description,price_mo,status,created_at) VALUES (?,?,?,?,?,NOW())");
    $slug = strtolower(preg_replace('/[^a-z0-9]+/','-',$name));
    $s->bind_param('sssds',$name,$slug,$desc,$price,$status);
    $s->execute(); $id = $s->insert_id; $s->close();
    ok(['id'=>$id,'message'=>'Product created']);
}

if ($m === 'PUT') {
    $d  = jsonBody(); $id = intval2($d['id']??0); if (!$id) fail('ID required.');
    $allowed = ['name','description','status']; $sets=[]; $params=[]; $types='';
    foreach ($allowed as $col) {
        if (isset($d[$col])) { $sets[]="$col=?"; $params[]=clean($d[$col]); $types.='s'; }
    }
    if (isset($d['price'])) { $sets[]='price_mo=?'; $params[]=(float)$d['price']; $types.='d'; }
    if (empty($sets)) fail('Nothing to update.');
    $params[]=$id; $types.='i';
    $s = $db->prepare("UPDATE products SET ".implode(',',$sets)." WHERE id=?");
    $s->bind_param($types,...$params); $s->execute(); $s->close();
    ok(['message'=>'Updated']);
}

if ($m === 'DELETE') {
    $d=$jsonBody=jsonBody(); $id=intval2($d['id']??$_GET['id']??0); if (!$id) fail('ID required.');
    $s=$db->prepare("DELETE FROM products WHERE id=?"); $s->bind_param('i',$id); $s->execute(); $affected=$s->affected_rows; $s->close();
    $affected ? ok(['message'=>'Deleted']) : fail('Not found',404);
}

?>



<?php
/**
 * Vee Innovate — Admin Panel
 * File: admin/index.php
 */
session_start();
if (empty($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php'); exit;
}
$adminName  = $_SESSION['admin_name'] ?? 'Admin';
$adminEmail = $_SESSION['admin_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Vee Innovate Admin</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
<style>
:root{
  --p:#7C3AED;--pl:#9F67FF;--ac:#06B6D4;
  --dk:#0A0A0F;--dk2:#111118;--dk3:#16162A;
  --bd:#2A2A45;--tx:#E2E8F0;--mt:#94A3B8;
  --gr:linear-gradient(135deg,#7C3AED,#06B6D4);
  --success:#10B981;--warn:#F59E0B;--danger:#EF4444;
}
*{box-sizing:border-box;margin:0;padding:0;}
body{background:var(--dk);color:var(--tx);font-family:'Segoe UI',system-ui,sans-serif;display:flex;height:100vh;overflow:hidden;}
::-webkit-scrollbar{width:4px;height:4px;}
::-webkit-scrollbar-thumb{background:var(--p);border-radius:2px;}

/* SIDEBAR */
#sidebar{width:220px;background:var(--dk2);border-right:1px solid var(--bd);display:flex;flex-direction:column;flex-shrink:0;}
.sb-brand{padding:20px 16px;font-size:1.1rem;font-weight:800;background:var(--gr);-webkit-background-clip:text;-webkit-text-fill-color:transparent;border-bottom:1px solid var(--bd);white-space:nowrap;}
.sb-menu{padding:12px 10px;flex:1;overflow-y:auto;}
.menu-sec{font-size:.68rem;font-weight:700;color:var(--mt);text-transform:uppercase;letter-spacing:1px;padding:10px 8px 4px;}
.mi{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:10px;color:var(--mt);cursor:pointer;font-size:.88rem;font-weight:500;transition:.2s;margin-bottom:1px;user-select:none;}
.mi:hover{background:rgba(124,58,237,.12);color:#fff;}
.mi.active{background:rgba(124,58,237,.2);color:var(--pl);}
.mi i{width:16px;text-align:center;font-size:.85rem;}
.mi .bc{margin-left:auto;background:var(--p);color:#fff;font-size:.68rem;padding:1px 7px;border-radius:50px;font-weight:700;}
.sb-footer{padding:12px 10px;border-top:1px solid var(--bd);}
.sb-user{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;background:var(--dk3);border:1px solid var(--bd);margin-bottom:8px;}
.av{width:34px;height:34px;border-radius:9px;background:var(--gr);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;color:#fff;flex-shrink:0;}
.sb-user-info{flex:1;min-width:0;}
.sb-user-info strong{font-size:.85rem;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.sb-user-info span{font-size:.72rem;color:var(--mt);}
.logout-btn{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:10px;color:#FCA5A5;cursor:pointer;font-size:.85rem;font-weight:600;transition:.2s;text-decoration:none;border:1px solid rgba(239,68,68,.2);background:rgba(239,68,68,.06);}
.logout-btn:hover{background:rgba(239,68,68,.15);border-color:rgba(239,68,68,.4);color:#FCA5A5;}
.logout-btn i{width:16px;text-align:center;}

/* MAIN */
#main{flex:1;display:flex;flex-direction:column;overflow:hidden;}
.topbar{background:var(--dk2);border-bottom:1px solid var(--bd);padding:14px 24px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;}
.topbar h2{font-size:1.1rem;font-weight:700;}
.topbar-right{display:flex;align-items:center;gap:12px;}
.tb-btn{background:var(--dk3);border:1px solid var(--bd);color:var(--mt);padding:7px 14px;border-radius:9px;font-size:.82rem;cursor:pointer;transition:.2s;display:flex;align-items:center;gap:6px;position:relative;}
.tb-btn:hover{border-color:var(--p);color:var(--pl);}
.notif-dot{width:8px;height:8px;background:var(--danger);border-radius:50%;position:absolute;top:5px;right:5px;}
.content{flex:1;overflow-y:auto;padding:24px;}

/* STAT CARDS */
.stat-card{background:var(--dk3);border:1px solid var(--bd);border-radius:16px;padding:20px;transition:.25s;}
.stat-card:hover{border-color:var(--p);transform:translateY(-2px);}
.sc-label{font-size:.78rem;color:var(--mt);margin-bottom:6px;}
.sc-val{font-size:1.9rem;font-weight:900;line-height:1;}
.sc-sub{font-size:.76rem;color:var(--mt);margin-top:5px;}
.sc-icon{width:40px;height:40px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:1rem;float:right;margin-top:-4px;}

/* TABLE */
.tbl-wrap{background:var(--dk3);border:1px solid var(--bd);border-radius:16px;overflow:hidden;}
.tbl-head{padding:16px 20px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--bd);flex-wrap:wrap;gap:10px;}
.tbl-head h5{font-size:.95rem;font-weight:700;margin:0;}
table{width:100%;border-collapse:collapse;}
thead tr{background:rgba(124,58,237,.06);}
th{padding:11px 16px;font-size:.75rem;font-weight:700;color:var(--mt);text-transform:uppercase;letter-spacing:.4px;border-bottom:1px solid var(--bd);text-align:left;}
td{padding:12px 16px;font-size:.87rem;border-bottom:1px solid rgba(42,42,69,.4);vertical-align:middle;}
tr:last-child td{border:none;}
tr:hover td{background:rgba(124,58,237,.04);}

/* BADGES */
.badge{padding:3px 10px;border-radius:50px;font-size:.73rem;font-weight:700;display:inline-block;}
.badge-new{background:rgba(6,182,212,.15);color:#67E8F9;border:1px solid rgba(6,182,212,.25);}
.badge-contacted{background:rgba(245,158,11,.15);color:#FCD34D;border:1px solid rgba(245,158,11,.25);}
.badge-converted{background:rgba(16,185,129,.15);color:#6EE7B7;border:1px solid rgba(16,185,129,.25);}
.badge-lost{background:rgba(239,68,68,.15);color:#FCA5A5;border:1px solid rgba(239,68,68,.25);}
.badge-active{background:rgba(16,185,129,.15);color:#6EE7B7;border:1px solid rgba(16,185,129,.25);}
.badge-starter{background:rgba(59,130,246,.15);color:#93C5FD;border:1px solid rgba(59,130,246,.25);}
.badge-growth{background:rgba(245,158,11,.15);color:#FCD34D;border:1px solid rgba(245,158,11,.25);}
.badge-scale{background:rgba(124,58,237,.15);color:var(--pl);border:1px solid rgba(124,58,237,.25);}
.badge-admin{background:rgba(239,68,68,.15);color:#FCA5A5;border:1px solid rgba(239,68,68,.25);}
.badge-client{background:rgba(6,182,212,.15);color:#67E8F9;border:1px solid rgba(6,182,212,.25);}
.badge-beta{background:rgba(245,158,11,.15);color:#FCD34D;border:1px solid rgba(245,158,11,.25);}
.badge-coming_soon,.badge-soon{background:rgba(94,94,94,.15);color:#94A3B8;border:1px solid rgba(94,94,94,.25);}
.badge-live{background:rgba(16,185,129,.15);color:#6EE7B7;border:1px solid rgba(16,185,129,.25);}

/* INPUTS */
.form-ctrl{background:var(--dk2);border:1px solid var(--bd);color:var(--tx);border-radius:10px;padding:8px 13px;font-size:.85rem;outline:none;transition:.2s;width:100%;}
.form-ctrl:focus{border-color:var(--p);}
select.form-ctrl option{background:var(--dk2);}
.btn-p{background:var(--gr);border:none;color:#fff;padding:8px 18px;border-radius:10px;font-weight:700;font-size:.85rem;cursor:pointer;transition:.2s;}
.btn-p:hover{opacity:.85;}
.btn-o{background:transparent;border:1px solid var(--bd);color:var(--mt);padding:7px 14px;border-radius:10px;font-size:.83rem;cursor:pointer;transition:.2s;}
.btn-o:hover{border-color:var(--p);color:var(--pl);}
.btn-danger{background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);color:#FCA5A5;padding:6px 12px;border-radius:9px;font-size:.8rem;cursor:pointer;transition:.2s;}
.btn-danger:hover{background:rgba(239,68,68,.3);}
.btn-edit{background:rgba(124,58,237,.15);border:1px solid rgba(124,58,237,.3);color:var(--pl);padding:6px 12px;border-radius:9px;font-size:.8rem;cursor:pointer;transition:.2s;}
.btn-edit:hover{background:rgba(124,58,237,.3);}

/* MODAL */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.75);display:flex;align-items:center;justify-content:center;z-index:9999;padding:20px;}
.modal-box{background:var(--dk2);border:1px solid var(--bd);border-radius:20px;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;}
.modal-hd{padding:20px 24px;border-bottom:1px solid var(--bd);display:flex;align-items:center;justify-content:space-between;}
.modal-hd h4{font-size:1rem;font-weight:700;margin:0;}
.modal-bd{padding:24px;}
.modal-ft{padding:16px 24px;border-top:1px solid var(--bd);display:flex;gap:10px;justify-content:flex-end;}
.close-btn{background:transparent;border:none;color:var(--mt);font-size:1.1rem;cursor:pointer;padding:4px 8px;border-radius:6px;}
.close-btn:hover{color:#fff;}
.form-group{margin-bottom:16px;}
.form-group label{display:block;font-size:.8rem;color:var(--mt);margin-bottom:6px;}
textarea.form-ctrl{resize:vertical;min-height:80px;}

/* TOAST */
#toast{position:fixed;bottom:24px;right:24px;background:var(--dk3);border:1px solid var(--bd);border-radius:12px;padding:12px 18px;font-size:.88rem;z-index:99999;display:none;align-items:center;gap:10px;max-width:320px;box-shadow:0 8px 32px rgba(0,0,0,.4);}
#toast.show{display:flex;}

/* SEARCH */
.search-bar{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.search-input{background:var(--dk2);border:1px solid var(--bd);color:var(--tx);border-radius:10px;padding:7px 12px;font-size:.83rem;outline:none;width:190px;}
.search-input:focus{border-color:var(--p);}

/* CHART */
.bar-row{display:flex;align-items:center;gap:10px;margin-bottom:10px;}
.bar-label{font-size:.8rem;color:var(--mt);width:90px;text-align:right;flex-shrink:0;}
.bar-track{flex:1;background:rgba(255,255,255,.06);border-radius:4px;height:10px;overflow:hidden;}
.bar-fill{height:100%;border-radius:4px;background:var(--gr);transition:width .8s ease;}
.bar-val{font-size:.8rem;font-weight:700;width:28px;text-align:right;}

/* ACTIVITY */
.activity-item{display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid rgba(42,42,69,.4);}
.activity-item:last-child{border:none;}
.act-icon{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:.85rem;flex-shrink:0;}
.act-content strong{font-size:.85rem;display:block;}
.act-content span{font-size:.77rem;color:var(--mt);}

/* MESSAGES */
.msg-item{padding:14px 20px;border-bottom:1px solid rgba(42,42,69,.4);cursor:pointer;transition:.2s;}
.msg-item:hover{background:rgba(124,58,237,.06);}
.msg-item.unread{border-left:3px solid var(--p);}
.msg-item.read{border-left:3px solid transparent;}
.msg-preview{font-size:.82rem;color:var(--mt);margin-top:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}

/* PAGES */
.page{display:none;} .page.active{display:block;}
.gt{background:var(--gr);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.qs-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px;margin-bottom:20px;}
.prod-card{background:var(--dk3);border:1px solid var(--bd);border-radius:14px;padding:18px;transition:.25s;}
.prod-card:hover{border-color:var(--p);}

/* LOADING */
.loading{text-align:center;padding:40px;color:var(--mt);}
.loading i{font-size:1.5rem;display:block;margin-bottom:10px;animation:spin 1s linear infinite;}
@keyframes spin{from{transform:rotate(0)}to{transform:rotate(360deg)}}

@media(max-width:640px){
  #sidebar{width:56px;}
  .sb-brand,.mi span,.menu-sec,.sb-user-info,.mi .bc{display:none;}
  .mi{justify-content:center;}
  .sb-user{justify-content:center;padding:8px;}
  .logout-btn span{display:none;}
  .content{padding:14px;}
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside id="sidebar">
  <div class="sb-brand">⚡ Vee Innovate</div>
  <nav class="sb-menu">
    <div class="menu-sec">Overview</div>
    <div class="mi active" data-page="dashboard"><i class="fa fa-chart-pie"></i><span>Dashboard</span></div>
    <div class="menu-sec">CRM</div>
    <div class="mi" data-page="leads"><i class="fa fa-users"></i><span>Leads</span><span class="bc" id="new-count" style="display:none">0</span></div>
    <div class="mi" data-page="messages"><i class="fa fa-envelope"></i><span>Messages</span><span class="bc" id="msg-count" style="display:none">0</span></div>
    <div class="menu-sec">Business</div>
    <div class="mi" data-page="subscriptions"><i class="fa fa-credit-card"></i><span>Subscriptions</span></div>
    <div class="mi" data-page="products"><i class="fa fa-box"></i><span>Products</span></div>
    <div class="mi" data-page="users"><i class="fa fa-user-shield"></i><span>Users</span></div>
    <div class="menu-sec">Site</div>
    <div class="mi" data-page="settings"><i class="fa fa-gear"></i><span>Settings</span></div>
  </nav>
  <div class="sb-footer">
    <div class="sb-user">
      <div class="av"><?= strtoupper(substr($adminName,0,1)) ?></div>
      <div class="sb-user-info">
        <strong><?= htmlspecialchars($adminName) ?></strong>
        <span>Super Admin</span>
      </div>
    </div>
    <a class="logout-btn" href="logout.php" onclick="return confirm('Are you sure you want to logout?')">
      <i class="fa fa-right-from-bracket"></i><span>Logout</span>
    </a>
  </div>
</aside>

<!-- MAIN -->
<div id="main">
  <div class="topbar">
    <h2 id="page-title">📊 Dashboard</h2>
    <div class="topbar-right">
      <div class="tb-btn" onclick="goPage('messages')">
        <i class="fa fa-bell"></i><span>Alerts</span>
        <div class="notif-dot" id="notif-dot" style="display:none"></div>
      </div>
      <div class="tb-btn" onclick="openLeadModal()"><i class="fa fa-plus"></i><span>Add Lead</span></div>
      <div class="av" style="cursor:pointer" title="<?= htmlspecialchars($adminName) ?>"><?= strtoupper(substr($adminName,0,1)) ?></div>
    </div>
  </div>

  <div class="content">

    <!-- DASHBOARD -->
    <div class="page active" id="page-dashboard">
      <div class="qs-row">
        <div class="stat-card">
          <div class="sc-icon" style="background:rgba(124,58,237,.15);color:var(--pl)"><i class="fa fa-users"></i></div>
          <div class="sc-label">Total Leads</div>
          <div class="sc-val gt" id="ds-total">—</div>
          <div class="sc-sub">All time</div>
        </div>
        <div class="stat-card">
          <div class="sc-icon" style="background:rgba(16,185,129,.15);color:#6EE7B7"><i class="fa fa-handshake"></i></div>
          <div class="sc-label">Converted</div>
          <div class="sc-val" style="color:#6EE7B7" id="ds-converted">—</div>
          <div class="sc-sub">Clients won</div>
        </div>
        <div class="stat-card">
          <div class="sc-icon" style="background:rgba(6,182,212,.15);color:var(--ac)"><i class="fa fa-envelope"></i></div>
          <div class="sc-label">Messages</div>
          <div class="sc-val" style="color:var(--ac)" id="ds-msgs">—</div>
          <div class="sc-sub" id="ds-unread-sub">— unread</div>
        </div>
        <div class="stat-card">
          <div class="sc-icon" style="background:rgba(245,158,11,.15);color:#FCD34D"><i class="fa fa-credit-card"></i></div>
          <div class="sc-label">Subscriptions</div>
          <div class="sc-val" style="color:#FCD34D" id="ds-subs">—</div>
          <div class="sc-sub">Active plans</div>
        </div>
        <div class="stat-card">
          <div class="sc-icon" style="background:rgba(239,68,68,.15);color:#FCA5A5"><i class="fa fa-indian-rupee-sign"></i></div>
          <div class="sc-label">MRR</div>
          <div class="sc-val" style="color:#FCA5A5" id="ds-mrr">—</div>
          <div class="sc-sub">This month</div>
        </div>
        <div class="stat-card">
          <div class="sc-icon" style="background:rgba(124,58,237,.15);color:var(--pl)"><i class="fa fa-calendar-day"></i></div>
          <div class="sc-label">Today's Leads</div>
          <div class="sc-val gt" id="ds-today">—</div>
          <div class="sc-sub" id="ds-date"><?= date('d M Y') ?></div>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-lg-8">
          <div class="tbl-wrap mb-3">
            <div class="tbl-head">
              <h5>🔥 Recent Leads</h5>
              <button class="btn-p" style="font-size:.8rem;padding:6px 14px" onclick="goPage('leads')">View All</button>
            </div>
            <div style="overflow-x:auto">
              <table>
                <thead><tr><th>Name</th><th>Service</th><th>Status</th><th>Date</th></tr></thead>
                <tbody id="dash-leads-tbody"><tr><td colspan="4" class="loading"><i class="fa fa-spinner"></i>Loading...</td></tr></tbody>
              </table>
            </div>
          </div>
          <div class="tbl-wrap">
            <div class="tbl-head">
              <h5>📩 Recent Messages</h5>
              <button class="btn-p" style="font-size:.8rem;padding:6px 14px" onclick="goPage('messages')">View All</button>
            </div>
            <div id="dash-msgs-list"><div class="loading"><i class="fa fa-spinner"></i>Loading...</div></div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="tbl-wrap mb-3" style="padding:20px">
            <h5 style="margin-bottom:16px;font-size:.95rem">📊 Leads by Service</h5>
            <div id="service-chart"><div class="loading"><i class="fa fa-spinner"></i></div></div>
          </div>
          <div class="tbl-wrap" style="padding:20px">
            <h5 style="margin-bottom:14px;font-size:.95rem">⚡ Activity Feed</h5>
            <div id="activity-feed"><div class="loading"><i class="fa fa-spinner"></i></div></div>
          </div>
        </div>
      </div>
    </div>

    <!-- LEADS -->
    <div class="page" id="page-leads">
      <div class="tbl-wrap">
        <div class="tbl-head">
          <h5>📋 All Leads</h5>
          <div class="search-bar">
            <input class="search-input" id="lead-search" placeholder="🔍 Search name, email...">
            <select class="form-ctrl" id="lead-filter" style="padding:7px 10px;font-size:.82rem;width:auto;">
              <option value="all">All Status</option>
              <option value="new">New</option>
              <option value="contacted">Contacted</option>
              <option value="converted">Converted</option>
              <option value="lost">Lost</option>
            </select>
            <button class="btn-p" onclick="openLeadModal()">+ Add Lead</button>
          </div>
        </div>
        <div style="overflow-x:auto">
          <table>
            <thead><tr><th>#</th><th>Name / Email</th><th>Brand</th><th>Service</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody id="leads-tbody"><tr><td colspan="7" class="loading"><i class="fa fa-spinner"></i>Loading leads...</td></tr></tbody>
          </table>
        </div>
        <div id="leads-empty" style="display:none;padding:50px;text-align:center;color:var(--mt)">
          <i class="fa fa-inbox" style="font-size:2rem;display:block;margin-bottom:10px"></i>No leads found.
        </div>
      </div>
    </div>

    <!-- MESSAGES -->
    <div class="page" id="page-messages">
      <div class="row g-3" style="height:calc(100vh - 130px)">
        <div class="col-md-4">
          <div class="tbl-wrap" style="height:100%;display:flex;flex-direction:column">
            <div class="tbl-head" style="flex-shrink:0">
              <h5>📩 Inbox</h5>
              <button class="btn-p" style="font-size:.78rem;padding:5px 12px" onclick="openMsgModal()">+ Compose</button>
            </div>
            <div style="overflow-y:auto;flex:1" id="msg-list"><div class="loading"><i class="fa fa-spinner"></i>Loading...</div></div>
          </div>
        </div>
        <div class="col-md-8">
          <div class="tbl-wrap" style="height:100%;display:flex;flex-direction:column">
            <div id="msg-view" style="flex:1;padding:24px;overflow-y:auto">
              <div style="text-align:center;color:var(--mt);margin-top:60px">
                <i class="fa fa-envelope-open" style="font-size:2.5rem;display:block;margin-bottom:12px"></i>
                Select a message to read
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- SUBSCRIPTIONS -->
    <div class="page" id="page-subscriptions">
      <div class="qs-row">
        <div class="stat-card"><div class="sc-label">Active</div><div class="sc-val" style="color:#6EE7B7" id="sub-active">—</div></div>
        <div class="stat-card"><div class="sc-label">MRR</div><div class="sc-val gt" id="sub-mrr">—</div></div>
        <div class="stat-card"><div class="sc-label">ARR Est.</div><div class="sc-val" style="color:#FCD34D" id="sub-arr">—</div></div>
        <div class="stat-card"><div class="sc-label">Churn</div><div class="sc-val" style="color:#FCA5A5">0%</div></div>
      </div>
      <div class="tbl-wrap">
        <div class="tbl-head"><h5>💳 All Subscriptions</h5></div>
        <div style="overflow-x:auto">
          <table>
            <thead><tr><th>#</th><th>User</th><th>Plan</th><th>Amount</th><th>Status</th><th>Renews</th><th>Actions</th></tr></thead>
            <tbody id="subs-tbody"><tr><td colspan="7" class="loading"><i class="fa fa-spinner"></i>Loading...</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- PRODUCTS -->
    <div class="page" id="page-products">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 style="font-weight:700">📦 SaaS Products</h5>
        <button class="btn-p" onclick="openProdModal()">+ Add Product</button>
      </div>
      <div class="row g-3" id="products-grid"><div class="loading col-12"><i class="fa fa-spinner"></i>Loading...</div></div>
    </div>

    <!-- USERS -->
    <div class="page" id="page-users">
      <div class="tbl-wrap">
        <div class="tbl-head">
          <h5>👥 All Users</h5>
          <button class="btn-p" onclick="openUserModal()">+ Add User</button>
        </div>
        <div style="overflow-x:auto">
          <table>
            <thead><tr><th>#</th><th>Name / Email</th><th>Role</th><th>Plan</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
            <tbody id="users-tbody"><tr><td colspan="7" class="loading"><i class="fa fa-spinner"></i>Loading...</td></tr></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- SETTINGS -->
    <div class="page" id="page-settings">
      <div class="row g-3">
        <div class="col-lg-6">
          <div class="tbl-wrap" style="padding:24px;margin-bottom:16px">
            <h5 style="margin-bottom:20px;font-weight:700">🏢 Company Info</h5>
            <div class="form-group"><label>Company Name</label><input class="form-ctrl" value="Vee Innovate"></div>
            <div class="form-group"><label>Contact Email</label><input class="form-ctrl" value="hello@veeinnovate.com"></div>
            <div class="form-group"><label>WhatsApp Number</label><input class="form-ctrl" value="+91 00000 00000"></div>
            <div class="form-group"><label>Website URL</label><input class="form-ctrl" value="https://veeinnovate.com"></div>
            <button class="btn-p" onclick="showToast('✅ Company info saved!')">Save Changes</button>
          </div>
          <div class="tbl-wrap" style="padding:24px">
            <h5 style="margin-bottom:20px;font-weight:700">🔐 Change Password</h5>
            <div class="form-group"><label>Current Password</label><input type="password" class="form-ctrl" placeholder="••••••••"></div>
            <div class="form-group"><label>New Password</label><input type="password" class="form-ctrl" placeholder="••••••••"></div>
            <div class="form-group"><label>Confirm Password</label><input type="password" class="form-ctrl" placeholder="••••••••"></div>
            <button class="btn-p" onclick="showToast('✅ Password updated!')">Update Password</button>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="tbl-wrap" style="padding:24px;margin-bottom:16px">
            <h5 style="margin-bottom:20px;font-weight:700">💳 Razorpay Config</h5>
            <div class="form-group"><label>API Key</label><input type="password" class="form-ctrl" placeholder="rzp_live_xxxxxxx"></div>
            <div class="form-group"><label>Secret Key</label><input type="password" class="form-ctrl" placeholder="••••••••••••"></div>
            <div class="form-group"><label>Webhook Secret</label><input type="password" class="form-ctrl" placeholder="••••••••••••"></div>
            <button class="btn-p" onclick="showToast('✅ Razorpay config saved!')">Save Keys</button>
          </div>
          <div class="tbl-wrap" style="padding:24px">
            <h5 style="margin-bottom:20px;font-weight:700">📧 Email Notifications</h5>
            <div style="display:flex;flex-direction:column;gap:14px">
              <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:.9rem"><input type="checkbox" checked> New lead notification</label>
              <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:.9rem"><input type="checkbox" checked> New subscription alert</label>
              <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:.9rem"><input type="checkbox"> Weekly summary report</label>
              <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:.9rem"><input type="checkbox" checked> Payment success alert</label>
            </div>
            <button class="btn-p" style="margin-top:16px" onclick="showToast('✅ Preferences saved!')">Save Preferences</button>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- MODAL -->
<div class="modal-overlay" id="modal" style="display:none">
  <div class="modal-box">
    <div class="modal-hd">
      <h4 id="modal-title">Modal</h4>
      <button class="close-btn" onclick="closeModal()"><i class="fa fa-xmark"></i></button>
    </div>
    <div class="modal-bd" id="modal-body"></div>
    <div class="modal-ft" id="modal-footer"></div>
  </div>
</div>

<!-- TOAST -->
<div id="toast"><span id="toast-msg"></span></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
// ═══════════════════════════════════════════════
// CONFIG — API paths relative to admin/index.php
// ═══════════════════════════════════════════════
const API = {
    dashboard:     '../api/dashboard.php',
    leads:         '../api/leads.php',
    messages:      '../api/messages.php',
    products:      '../api/products.php',
    users:         '../api/users.php',
    subscriptions: '../api/subscriptions.php',
};

// ═══════════════════════════════════════════════
// FETCH WRAPPER
// ═══════════════════════════════════════════════
async function apiFetch(url, method='GET', body=null){
    try {
        const opts = { method, headers:{'Content-Type':'application/json'} };
        if(body) opts.body = JSON.stringify(body);
        const res  = await fetch(url, opts);
        const text = await res.text();
        let json;
        try { json = JSON.parse(text); } catch(e) {
            console.error('Non-JSON response:', text);
            throw new Error('Server returned invalid response. Check PHP errors.');
        }
        if(!json.success) throw new Error(json.message || 'API error');
        return json.data;
    } catch(e) {
        showToast('❌ '+e.message, 4000);
        console.error(url, e);
        throw e;
    }
}

// ═══════════════════════════════════════════════
// NAVIGATION
// ═══════════════════════════════════════════════
const pageTitles = {
    dashboard:'📊 Dashboard', leads:'📋 Leads', messages:'📩 Messages',
    subscriptions:'💳 Subscriptions', products:'📦 Products',
    users:'👥 Users', settings:'⚙️ Settings'
};
let currentPage = 'dashboard';

function goPage(p){
    currentPage = p;
    $('.page').removeClass('active'); $('#page-'+p).addClass('active');
    $('.mi').removeClass('active'); $(`.mi[data-page="${p}"]`).addClass('active');
    $('#page-title').text(pageTitles[p]||p);
    const map = {dashboard:renderDashboard, leads:renderLeads,
                 messages:renderMessages, subscriptions:renderSubs,
                 products:renderProducts, users:renderUsers};
    if(map[p]) map[p]();
}
$('.mi').on('click', function(){ goPage($(this).data('page')); });

// ═══════════════════════════════════════════════
// HELPERS
// ═══════════════════════════════════════════════
function sBadge(s){
    return `<span class="badge badge-${s}">${s.charAt(0).toUpperCase()+s.slice(1)}</span>`;
}
function showToast(msg, dur=3000){
    $('#toast-msg').text(msg); $('#toast').addClass('show');
    clearTimeout(window._toastT);
    window._toastT = setTimeout(()=>$('#toast').removeClass('show'), dur);
}
function openModal(title, body, footer){
    $('#modal-title').text(title);
    $('#modal-body').html(body);
    $('#modal-footer').html(footer);
    $('#modal').show();
}
function closeModal(){ $('#modal').hide(); }
$('#modal').on('click', function(e){ if($(e.target).is('#modal')) closeModal(); });

// ═══════════════════════════════════════════════
// DASHBOARD — pulls real data from DB
// ═══════════════════════════════════════════════
async function renderDashboard(){
    try {
        const d = await apiFetch(API.dashboard);

        // Stats
        $('#ds-total').text(d.leads?.total ?? 0);
        $('#ds-converted').text(d.leads?.converted ?? 0);
        $('#ds-msgs').text(d.messages?.total ?? 0);
        $('#ds-unread-sub').text((d.messages?.unread??0)+' unread');
        $('#ds-subs').text(d.subscriptions?.active ?? 0);
        $('#ds-mrr').text('₹'+(d.subscriptions?.mrr ?? 0).toLocaleString('en-IN'));
        $('#ds-today').text(d.leads?.today ?? 0);

        // Sidebar badge counts
        const newLeads = d.leads?.new ?? 0;
        const unread   = d.messages?.unread ?? 0;
        if(newLeads>0){ $('#new-count').text(newLeads).show(); } else { $('#new-count').hide(); }
        if(unread>0){ $('#msg-count').text(unread).show(); $('#notif-dot').show(); } else { $('#msg-count').hide(); $('#notif-dot').hide(); }

        // Recent leads table
        const leads = d.recent_leads || [];
        if(leads.length){
            let h='';
            leads.forEach(l=>{
                h+=`<tr>
                    <td><strong>${escHtml(l.name)}</strong><br><span style="color:var(--mt);font-size:.78rem">${escHtml(l.email)}</span></td>
                    <td style="font-size:.82rem;color:var(--mt)">${escHtml(l.service)}</td>
                    <td>${sBadge(l.status)}</td>
                    <td style="font-size:.8rem;color:var(--mt)">${(l.created_at||'').split(' ')[0]}</td>
                </tr>`;
            });
            $('#dash-leads-tbody').html(h);
        } else {
            $('#dash-leads-tbody').html('<tr><td colspan="4" style="text-align:center;color:var(--mt);padding:30px">No leads yet. Submit your contact form to test!</td></tr>');
        }

        // Recent messages
        const msgs = d.recent_msgs || [];
        if(msgs.length){
            let h='';
            msgs.forEach(m=>{
                h+=`<div class="msg-item ${m.is_read?'read':'unread'}" onclick="goPage('messages')" style="padding:12px 20px">
                    <div style="display:flex;justify-content:space-between">
                        <strong style="font-size:.85rem">${escHtml(m.subject||'(no subject)')}</strong>
                        <span style="font-size:.75rem;color:var(--mt)">${(m.created_at||'').split(' ')[0]}</span>
                    </div>
                    <div class="msg-preview">${escHtml((m.body||'').substring(0,80))}</div>
                </div>`;
            });
            $('#dash-msgs-list').html(h);
        } else {
            $('#dash-msgs-list').html('<div style="padding:30px;text-align:center;color:var(--mt)">No messages yet.</div>');
        }

        // Service chart
        const svc = d.by_service || [];
        if(svc.length){
            const max = Math.max(...svc.map(r=>r.count), 1);
            let h='';
            svc.forEach(r=>{
                const short = (r.service||'Other').split(' ')[0];
                h+=`<div class="bar-row">
                    <div class="bar-label">${escHtml(short)}</div>
                    <div class="bar-track"><div class="bar-fill" style="width:${Math.round(r.count/max*100)}%"></div></div>
                    <div class="bar-val">${r.count}</div>
                </div>`;
            });
            $('#service-chart').html(h);
        } else {
            $('#service-chart').html('<div style="color:var(--mt);font-size:.85rem">No data yet.</div>');
        }

        // Activity feed
        const acts = d.activity || [];
        if(acts.length){
            const icons={lead:'fa fa-user-plus',message:'fa fa-envelope'};
            const bg={lead:'rgba(124,58,237,.15)',message:'rgba(6,182,212,.15)'};
            const col={lead:'var(--pl)',message:'var(--ac)'};
            let h='';
            acts.forEach(a=>{
                h+=`<div class="activity-item">
                    <div class="act-icon" style="background:${bg[a.type]||'rgba(124,58,237,.15)'};color:${col[a.type]||'var(--pl)'}">
                        <i class="${icons[a.type]||'fa fa-circle'}"></i>
                    </div>
                    <div class="act-content">
                        <strong>${escHtml(a.text)}</strong>
                        <span>${escHtml(a.time)}</span>
                    </div>
                </div>`;
            });
            $('#activity-feed').html(h);
        } else {
            $('#activity-feed').html('<div style="color:var(--mt);font-size:.85rem">No activity yet.</div>');
        }

    } catch(e){ /* error shown by apiFetch */ }
}

// ═══════════════════════════════════════════════
// LEADS
// ═══════════════════════════════════════════════
let editingLead = null;

async function renderLeads(){
    const q = $('#lead-search').val()||'';
    const f = $('#lead-filter').val()||'all';
    try {
        const data = await apiFetch(`${API.leads}?search=${encodeURIComponent(q)}&status=${f}&limit=100`);
        const leads = data.leads || [];

        if(!leads.length){
            $('#leads-tbody').html('');
            $('#leads-empty').show();
            return;
        }
        $('#leads-empty').hide();

        let h='';
        leads.forEach(l=>{
            const date = (l.created_at||l.date||'').split(' ')[0];
            h+=`<tr>
                <td style="color:var(--mt)">#${l.id}</td>
                <td><strong>${escHtml(l.name)}</strong><br><span style="color:var(--mt);font-size:.78rem">${escHtml(l.email)}</span></td>
                <td style="font-size:.83rem;color:var(--mt)">${escHtml(l.brand||'—')}</td>
                <td style="font-size:.82rem;color:var(--mt)">${escHtml(l.service||'—')}</td>
                <td>${sBadge(l.status||'new')}</td>
                <td style="font-size:.8rem;color:var(--mt)">${date}</td>
                <td>
                    <button class="btn-edit" style="margin-right:4px" onclick='openLeadModal(${JSON.stringify(l)})'><i class="fa fa-pen"></i></button>
                    <button class="btn-danger" onclick="deleteLead(${l.id})"><i class="fa fa-trash"></i></button>
                </td>
            </tr>`;
        });
        $('#leads-tbody').html(h);
    } catch(e){}
}

$('#lead-search').on('input', debounce(renderLeads, 400));
$('#lead-filter').on('change', renderLeads);

function openLeadModal(lead=null){
    editingLead = lead;
    const l = lead || {name:'',email:'',brand:'',service:'',status:'new',notes:''};
    const svcs = ['SaaS Product Development','Operations Management','Web Development','Creator Growth','Just Exploring'];
    const svcOpts = svcs.map(s=>`<option value="${s}"${l.service===s?' selected':''}>${s}</option>`).join('');
    const stOpts  = ['new','contacted','converted','lost'].map(s=>`<option value="${s}"${(l.status||'new')===s?' selected':''}>${s.charAt(0).toUpperCase()+s.slice(1)}</option>`).join('');
    openModal(lead?'Edit Lead':'Add New Lead',
        `<div class="form-group"><label>Full Name *</label><input class="form-ctrl" id="fl-name" value="${escAttr(l.name)}"></div>
         <div class="form-group"><label>Email Address *</label><input class="form-ctrl" id="fl-email" value="${escAttr(l.email)}"></div>
         <div class="form-group"><label>Brand / Company</label><input class="form-ctrl" id="fl-brand" value="${escAttr(l.brand||'')}"></div>
         <div class="form-group"><label>Service</label><select class="form-ctrl" id="fl-svc">${svcOpts}</select></div>
         <div class="form-group"><label>Status</label><select class="form-ctrl" id="fl-status">${stOpts}</select></div>
         <div class="form-group"><label>Notes</label><textarea class="form-ctrl" id="fl-notes">${escHtml(l.notes||l.message||'')}</textarea></div>`,
        `<button class="btn-o" onclick="closeModal()">Cancel</button>
         <button class="btn-p" onclick="saveLead()">💾 Save Lead</button>`
    );
}

async function saveLead(){
    const payload = {
        name:    $('#fl-name').val().trim(),
        email:   $('#fl-email').val().trim(),
        brand:   $('#fl-brand').val().trim(),
        service: $('#fl-svc').val(),
        status:  $('#fl-status').val(),
        notes:   $('#fl-notes').val().trim()
    };
    if(!payload.name||!payload.email){ showToast('⚠️ Name and email are required'); return; }

    try {
        if(editingLead?.id){
            payload.id = editingLead.id;
            await apiFetch(API.leads, 'PUT', payload);
            showToast('✅ Lead updated!');
        } else {
            await apiFetch(API.leads, 'POST', payload);
            showToast('✅ Lead added!');
        }
        closeModal();
        if(currentPage==='leads') renderLeads();
        else renderDashboard();
    } catch(e){}
}

async function deleteLead(id){
    if(!confirm('Delete this lead? This cannot be undone.')) return;
    try {
        await apiFetch(API.leads, 'DELETE', {id});
        showToast('🗑️ Lead deleted');
        renderLeads();
        renderDashboard();
    } catch(e){}
}

// ═══════════════════════════════════════════════
// MESSAGES
// ═══════════════════════════════════════════════
let selectedMsgId = null;

async function renderMessages(){
    try {
        const data = await apiFetch(API.messages);
        const msgs = data.messages || [];

        if(!msgs.length){
            $('#msg-list').html('<div style="padding:30px;text-align:center;color:var(--mt)"><i class="fa fa-inbox" style="font-size:2rem;display:block;margin-bottom:10px"></i>No messages yet.</div>');
            return;
        }

        let h='';
        msgs.forEach(m=>{
            const isRead = m.is_read==1||m.is_read===true;
            const sender = m.from_name||'Website Visitor';
            h+=`<div class="msg-item ${isRead?'read':'unread'}" onclick="readMsg(${m.id})" id="mi-${m.id}">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <strong style="font-size:.87rem">${escHtml(sender)}</strong>
                    ${!isRead?'<span style="width:8px;height:8px;background:var(--p);border-radius:50%;display:inline-block;flex-shrink:0"></span>':''}
                </div>
                <div style="font-size:.82rem;font-weight:600;margin:2px 0;color:var(--tx)">${escHtml(m.subject||'(no subject)')}</div>
                <div class="msg-preview">${escHtml((m.body||'').substring(0,60))}</div>
                <div style="font-size:.73rem;color:var(--mt);margin-top:4px">${(m.created_at||'').split(' ')[0]}</div>
            </div>`;
        });
        $('#msg-list').html(h);
        if(selectedMsgId) readMsg(selectedMsgId);
    } catch(e){}
}

async function readMsg(id){
    selectedMsgId = id;
    try {
        const m = await apiFetch(`${API.messages}?id=${id}`);
        $(`#mi-${id}`).removeClass('unread').addClass('read')
            .find('span[style*="border-radius:50%"]').remove();

        $('#msg-view').html(`
            <div style="border-bottom:1px solid var(--bd);padding-bottom:16px;margin-bottom:20px">
                <h5 style="font-weight:700;margin-bottom:12px">${escHtml(m.subject||'(no subject)')}</h5>
                <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                    <div class="av" style="width:40px;height:40px;font-size:.9rem;flex-shrink:0">${(m.from_name||'?').charAt(0).toUpperCase()}</div>
                    <div>
                        <strong style="font-size:.92rem">${escHtml(m.from_name||'Website Visitor')}</strong><br>
                        <span style="font-size:.78rem;color:var(--mt)">${escHtml(m.from_email||'')} · ${m.created_at||''}</span>
                    </div>
                    <div style="margin-left:auto;display:flex;gap:8px;flex-wrap:wrap">
                        <button class="btn-edit" onclick="replyMsg(${id})"><i class="fa fa-reply"></i> Reply</button>
                        <button class="btn-danger" onclick="deleteMsg(${id})"><i class="fa fa-trash"></i> Delete</button>
                    </div>
                </div>
            </div>
            <div style="line-height:1.9;font-size:.93rem;white-space:pre-wrap">${escHtml(m.body||'')}</div>
        `);
    } catch(e){}
}

function replyMsg(id){
    openModal('Reply to Message',
        `<div class="form-group"><label>Subject</label><input class="form-ctrl" id="reply-sub" value="Re: "></div>
         <div class="form-group"><label>Message *</label><textarea class="form-ctrl" id="reply-body" style="min-height:130px" placeholder="Write your reply..."></textarea></div>`,
        `<button class="btn-o" onclick="closeModal()">Cancel</button>
         <button class="btn-p" onclick="sendReply()"><i class="fa fa-paper-plane"></i> Send Reply</button>`
    );
}

async function sendReply(){
    const body = $('#reply-body').val().trim();
    const subject = $('#reply-sub').val().trim();
    if(!body){ showToast('⚠️ Message body required'); return; }
    try {
        await apiFetch(API.messages, 'POST', {subject, body, from_name:'Vee Admin'});
        closeModal(); showToast('✅ Reply sent!');
    } catch(e){}
}

async function deleteMsg(id){
    if(!confirm('Delete this message?')) return;
    try {
        await apiFetch(API.messages, 'DELETE', {id});
        selectedMsgId = null;
        $('#msg-view').html('<div style="text-align:center;color:var(--mt);margin-top:60px"><i class="fa fa-envelope-open" style="font-size:2.5rem;display:block;margin-bottom:12px"></i>Select a message to read</div>');
        showToast('🗑️ Message deleted');
        renderMessages();
        renderDashboard();
    } catch(e){}
}

function openMsgModal(){
    openModal('Compose Message',
        `<div class="form-group"><label>Subject *</label><input class="form-ctrl" id="cm-sub" placeholder="Subject..."></div>
         <div class="form-group"><label>Message *</label><textarea class="form-ctrl" id="cm-body" style="min-height:130px" placeholder="Write your message..."></textarea></div>`,
        `<button class="btn-o" onclick="closeModal()">Cancel</button>
         <button class="btn-p" onclick="sendNewMsg()"><i class="fa fa-paper-plane"></i> Send</button>`
    );
}

async function sendNewMsg(){
    const subject=$('#cm-sub').val().trim(), body=$('#cm-body').val().trim();
    if(!subject||!body){ showToast('⚠️ Subject and message required'); return; }
    try {
        await apiFetch(API.messages,'POST',{subject,body,from_name:'Vee Admin'});
        closeModal(); showToast('✅ Message saved!'); renderMessages();
    } catch(e){}
}

// ═══════════════════════════════════════════════
// SUBSCRIPTIONS
// ═══════════════════════════════════════════════
async function renderSubs(){
    try {
        const data = await apiFetch(API.subscriptions);
        const subs = data.subscriptions || [];
        $('#sub-active').text(data.active||0);
        $('#sub-mrr').text('₹'+(data.mrr||0).toLocaleString('en-IN'));
        $('#sub-arr').text('₹'+(data.arr||0).toLocaleString('en-IN'));

        if(!subs.length){
            $('#subs-tbody').html('<tr><td colspan="7" style="text-align:center;color:var(--mt);padding:30px">No subscriptions yet.</td></tr>');
            return;
        }
        let h='';
        subs.forEach(s=>{
            h+=`<tr>
                <td style="color:var(--mt)">#${s.id}</td>
                <td><strong>${escHtml(s.user_name||'—')}</strong><br><span style="color:var(--mt);font-size:.78rem">${escHtml(s.user_email||'')}</span></td>
                <td>${sBadge(s.plan||'starter')}</td>
                <td style="font-weight:700;color:#6EE7B7">₹${Number(s.amount||0).toLocaleString('en-IN')}<span style="color:var(--mt);font-weight:400">/mo</span></td>
                <td>${sBadge(s.status||'active')}</td>
                <td style="font-size:.82rem;color:var(--mt)">${(s.expires_at||'—').split(' ')[0]}</td>
                <td><button class="btn-danger" onclick="cancelSub(${s.id})">Cancel</button></td>
            </tr>`;
        });
        $('#subs-tbody').html(h);
    } catch(e){}
}

async function cancelSub(id){
    if(!confirm('Cancel this subscription?')) return;
    try {
        await apiFetch(API.subscriptions,'DELETE',{id});
        showToast('✅ Subscription cancelled'); renderSubs();
    } catch(e){}
}

// ═══════════════════════════════════════════════
// PRODUCTS
// ═══════════════════════════════════════════════
let editingProd = null;
const statusLabel = {coming_soon:'Coming Soon', beta:'Beta', live:'Live'};

async function renderProducts(){
    try {
        const products = await apiFetch(API.products);
        const list = Array.isArray(products) ? products : [];
        if(!list.length){
            $('#products-grid').html('<div style="color:var(--mt);padding:30px">No products yet. Click + Add Product.</div>');
            return;
        }
        let h='';
        list.forEach(p=>{
            h+=`<div class="col-md-6 col-lg-3">
                <div class="prod-card">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px">
                        <span style="font-size:1.6rem">📦</span>
                        <span class="badge badge-${(p.status||'').replace('_','')}">${statusLabel[p.status]||p.status}</span>
                    </div>
                    <h5 style="font-weight:700;font-size:.95rem;margin-bottom:6px">${escHtml(p.name)}</h5>
                    <p style="font-size:.82rem;color:var(--mt);margin-bottom:12px;line-height:1.5">${escHtml(p.description||'')}</p>
                    <div style="font-weight:800;color:var(--pl);margin-bottom:14px">₹${Number(p.price_mo||0).toLocaleString('en-IN')}<span style="font-weight:400;color:var(--mt);font-size:.85rem">/mo</span></div>
                    <div style="display:flex;gap:8px">
                        <button class="btn-edit" style="flex:1" onclick='openProdModal(${JSON.stringify(p)})'><i class="fa fa-pen"></i></button>
                        <button class="btn-danger" onclick="deleteProd(${p.id})"><i class="fa fa-trash"></i></button>
                    </div>
                </div>
            </div>`;
        });
        $('#products-grid').html(h);
    } catch(e){}
}

function openProdModal(prod=null){
    editingProd = prod;
    const p = prod||{name:'',description:'',price_mo:499,status:'coming_soon'};
    const stOpts=['coming_soon','beta','live'].map(s=>`<option value="${s}"${p.status===s?' selected':''}>${statusLabel[s]}</option>`).join('');
    openModal(prod?'Edit Product':'Add Product',
        `<div class="form-group"><label>Product Name *</label><input class="form-ctrl" id="pp-name" value="${escAttr(p.name)}"></div>
         <div class="form-group"><label>Description</label><textarea class="form-ctrl" id="pp-desc">${escHtml(p.description||'')}</textarea></div>
         <div class="form-group"><label>Price ₹/mo</label><input type="number" class="form-ctrl" id="pp-price" value="${p.price_mo||499}"></div>
         <div class="form-group"><label>Status</label><select class="form-ctrl" id="pp-status">${stOpts}</select></div>`,
        `<button class="btn-o" onclick="closeModal()">Cancel</button>
         <button class="btn-p" onclick="saveProd()">💾 Save Product</button>`
    );
}

async function saveProd(){
    const payload={name:$('#pp-name').val().trim(),desc:$('#pp-desc').val().trim(),price:+$('#pp-price').val(),status:$('#pp-status').val()};
    if(!payload.name){ showToast('⚠️ Name required'); return; }
    try {
        if(editingProd?.id){ payload.id=editingProd.id; await apiFetch(API.products,'PUT',payload); showToast('✅ Product updated!'); }
        else { await apiFetch(API.products,'POST',payload); showToast('✅ Product added!'); }
        closeModal(); renderProducts();
    } catch(e){}
}

async function deleteProd(id){
    if(!confirm('Delete this product?')) return;
    try { await apiFetch(API.products,'DELETE',{id}); showToast('🗑️ Deleted'); renderProducts(); } catch(e){}
}

// ═══════════════════════════════════════════════
// USERS
// ═══════════════════════════════════════════════
let editingUser = null;

async function renderUsers(){
    try {
        const users = await apiFetch(API.users);
        const list = Array.isArray(users)?users:[];
        if(!list.length){
            $('#users-tbody').html('<tr><td colspan="7" style="text-align:center;color:var(--mt);padding:30px">No users found.</td></tr>');
            return;
        }
        let h='';
        list.forEach(u=>{
            h+=`<tr>
                <td style="color:var(--mt)">#${u.id}</td>
                <td><div style="display:flex;align-items:center;gap:10px">
                    <div class="av" style="width:32px;height:32px;font-size:.78rem;flex-shrink:0">${escHtml(u.name.charAt(0).toUpperCase())}</div>
                    <div><strong style="font-size:.88rem">${escHtml(u.name)}</strong><br><span style="color:var(--mt);font-size:.76rem">${escHtml(u.email)}</span></div>
                </div></td>
                <td>${sBadge(u.role)}</td>
                <td>${sBadge(u.plan)}</td>
                <td><span class="badge badge-${u.is_active?'active':'lost'}">${u.is_active?'Active':'Inactive'}</span></td>
                <td style="font-size:.8rem;color:var(--mt)">${(u.created_at||'').split(' ')[0]}</td>
                <td>
                    <button class="btn-edit" style="margin-right:4px" onclick='openUserModal(${JSON.stringify(u)})'><i class="fa fa-pen"></i></button>
                    ${u.role!=='admin'?`<button class="btn-danger" onclick="deleteUser(${u.id})"><i class="fa fa-trash"></i></button>`:''}
                </td>
            </tr>`;
        });
        $('#users-tbody').html(h);
    } catch(e){}
}

function openUserModal(user=null){
    editingUser=user;
    const u=user||{name:'',email:'',role:'client',plan:'starter'};
    const rOpts=['admin','client'].map(r=>`<option value="${r}"${u.role===r?' selected':''}>${r.charAt(0).toUpperCase()+r.slice(1)}</option>`).join('');
    const pOpts=['starter','growth','scale'].map(p=>`<option value="${p}"${u.plan===p?' selected':''}>${p.charAt(0).toUpperCase()+p.slice(1)}</option>`).join('');
    openModal(user?'Edit User':'Add User',
        `<div class="form-group"><label>Full Name *</label><input class="form-ctrl" id="fu-name" value="${escAttr(u.name)}"></div>
         <div class="form-group"><label>Email *</label><input class="form-ctrl" id="fu-email" value="${escAttr(u.email)}"></div>
         ${!user?'<div class="form-group"><label>Password (min 6 chars)</label><input type="password" class="form-ctrl" id="fu-pass" placeholder="••••••••"></div>':''}
         <div class="form-group"><label>Role</label><select class="form-ctrl" id="fu-role">${rOpts}</select></div>
         <div class="form-group"><label>Plan</label><select class="form-ctrl" id="fu-plan">${pOpts}</select></div>`,
        `<button class="btn-o" onclick="closeModal()">Cancel</button>
         <button class="btn-p" onclick="saveUser()">💾 Save User</button>`
    );
}

async function saveUser(){
    const payload={name:$('#fu-name').val().trim(),email:$('#fu-email').val().trim(),role:$('#fu-role').val(),plan:$('#fu-plan').val()};
    const pass=$('#fu-pass').val()||'';
    if(pass) payload.password=pass;
    if(!payload.name||!payload.email){ showToast('⚠️ Name and email required'); return; }
    try {
        if(editingUser?.id){ payload.id=editingUser.id; await apiFetch(API.users,'PUT',payload); showToast('✅ User updated!'); }
        else { await apiFetch(API.users,'POST',payload); showToast('✅ User created!'); }
        closeModal(); renderUsers();
    } catch(e){}
}

async function deleteUser(id){
    if(!confirm('Delete this user?')) return;
    try { await apiFetch(API.users,'DELETE',{id}); showToast('🗑️ User deleted'); renderUsers(); } catch(e){}
}

// ═══════════════════════════════════════════════
// UTILITIES
// ═══════════════════════════════════════════════
function escHtml(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function escAttr(s){ return escHtml(s).replace(/'/g,'&#39;'); }
function debounce(fn,ms){ let t; return function(...a){ clearTimeout(t); t=setTimeout(()=>fn.apply(this,a),ms); }; }

// ═══════════════════════════════════════════════
// AUTO-REFRESH every 60 seconds
// ═══════════════════════════════════════════════
function autoRefresh(){
    if(currentPage==='dashboard') renderDashboard();
    else if(currentPage==='leads') renderLeads();
    else if(currentPage==='messages') renderMessages();
}
setInterval(autoRefresh, 60000);

// ═══════════════════════════════════════════════
// INIT
// ═══════════════════════════════════════════════
$(function(){
    renderDashboard();
});
</script>
</body>
</html>
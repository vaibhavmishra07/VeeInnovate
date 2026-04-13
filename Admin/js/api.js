/**
 * Vee Innovate Admin — Live API Integration
 * File: admin/js/api.js
 *
 * Drop this file in, then replace the <script> block in
 * admin/index.php with: <script src="js/api.js"></script>
 * (keep jQuery + Bootstrap CDN scripts above it)
 *
 * All functions map 1:1 with the mock DB version — only the
 * data layer changes. UI code (renderLeads, openModal etc.) is identical.
 */

const API = {
    leads:         '../api/leads.php',
    messages:      '../api/messages.php',
    products:      '../api/products.php',
    users:         '../api/users.php',
    subscriptions: '../api/subscriptions.php',
    dashboard:     '../api/dashboard.php',
};

// ─── GENERIC FETCH WRAPPER ────────────────────────────────────
async function apiFetch(url, method = 'GET', body = null) {
    const opts = { method, headers: { 'Content-Type': 'application/json' } };
    if (body) opts.body = JSON.stringify(body);
    try {
        const res  = await fetch(url, opts);
        const json = await res.json();
        if (!json.success) throw new Error(json.message || 'API error');
        return json.data;
    } catch (e) {
        showToast('❌ ' + e.message);
        throw e;
    }
}

// ─────────────────────────────────────────
// NAVIGATION
// ─────────────────────────────────────────
const pageTitles = {
    dashboard:'📊 Dashboard', leads:'📋 Leads', messages:'📩 Messages',
    subscriptions:'💳 Subscriptions', products:'📦 Products',
    users:'👥 Users', settings:'⚙️ Settings'
};

function goPage(p) {
    $('.page').removeClass('active'); $('#page-'+p).addClass('active');
    $('.mi').removeClass('active'); $(`.mi[data-page="${p}"]`).addClass('active');
    $('#page-title').text(pageTitles[p] || p);
    const map = { dashboard:renderDashboard, leads:renderLeads,
                  messages:renderMessages, subscriptions:renderSubs,
                  products:renderProducts, users:renderUsers };
    if (map[p]) map[p]();
}
$('.mi').on('click', function(){ goPage($(this).data('page')); });

// ─────────────────────────────────────────
// HELPERS
// ─────────────────────────────────────────
function statusBadge(s) {
    return `<span class="badge badge-${s}">${s.charAt(0).toUpperCase()+s.slice(1)}</span>`;
}
function showToast(msg, dur=2800) {
    $('#toast-msg').text(msg); $('#toast').addClass('show');
    setTimeout(()=>$('#toast').removeClass('show'), dur);
}
function openModal(title, body, footer) {
    $('#modal-title').text(title); $('#modal-body').html(body); $('#modal-footer').html(footer);
    $('#modal').show();
}
function closeModal() { $('#modal').hide(); }
$('#modal').on('click', function(e){ if($(e.target).is('#modal')) closeModal(); });

// ─────────────────────────────────────────
// DASHBOARD
// ─────────────────────────────────────────
async function renderDashboard() {
    const d = await apiFetch(API.dashboard);

    $('#ds-total').text(d.leads.total);
    $('#ds-converted').text(d.leads.converted);
    $('#ds-msgs').text(d.messages.total);
    $('#ds-unread-sub').text(d.messages.unread + ' unread');
    $('#ds-today').text(d.leads.today);
    $('#new-count').text(d.leads.new);
    $('#msg-count').text(d.messages.unread);
    if (!d.messages.unread) $('#msg-count').hide();

    // Recent leads
    let html = '';
    d.recent_leads.forEach(l => {
        html += `<tr><td><strong>${l.name}</strong><br><span style="color:var(--mt);font-size:.78rem">${l.email}</span></td>
        <td style="font-size:.82rem;color:var(--mt)">${l.service}</td>
        <td>${statusBadge(l.status)}</td>
        <td style="font-size:.8rem;color:var(--mt)">${l.created_at.split(' ')[0]}</td></tr>`;
    });
    $('#dash-leads-tbody').html(html);

    // Recent messages
    let mhtml = '';
    d.recent_msgs.forEach(m => {
        mhtml += `<div class="msg-item ${m.is_read?'read':'unread'}" onclick="goPage('messages')" style="padding:12px 16px">
            <div style="font-size:.85rem;font-weight:600">${m.subject}</div>
            <div style="font-size:.75rem;color:var(--mt)">${m.created_at.split(' ')[0]}</div></div>`;
    });
    $('#dash-msgs-list').html(mhtml);

    // Service chart
    const max = Math.max(...d.by_service.map(r=>r.count), 1);
    let chtml = '';
    d.by_service.forEach(r => {
        const short = r.service.split(' ')[0];
        chtml += `<div class="bar-row">
            <div class="bar-label">${short}</div>
            <div class="bar-track"><div class="bar-fill" style="width:${(r.count/max*100).toFixed(0)}%"></div></div>
            <div class="bar-val">${r.count}</div></div>`;
    });
    $('#service-chart').html(chtml);

    // Activity
    const icons = { lead:'fa fa-user-plus', message:'fa fa-envelope' };
    const bg    = { lead:'rgba(124,58,237,.15)', message:'rgba(6,182,212,.15)' };
    const color = { lead:'var(--pl)', message:'var(--ac)' };
    let ahtml = '';
    d.activity.forEach(a => {
        ahtml += `<div class="activity-item">
            <div class="act-icon" style="background:${bg[a.type]};color:${color[a.type]}"><i class="${icons[a.type]}"></i></div>
            <div class="act-content"><strong>${a.text}</strong><span>${a.time}</span></div></div>`;
    });
    $('#activity-feed').html(ahtml);
}

// ─────────────────────────────────────────
// LEADS
// ─────────────────────────────────────────
let currentLeadEdit = null;

async function renderLeads() {
    const q = $('#lead-search').val();
    const f = $('#lead-filter').val();
    const data = await apiFetch(`${API.leads}?search=${encodeURIComponent(q)}&status=${f}`);
    const leads = data.leads || [];

    if (!leads.length) { $('#leads-tbody').html(''); $('#leads-empty').show(); return; }
    $('#leads-empty').hide();

    let html = '';
    leads.forEach(l => {
        html += `<tr>
            <td style="color:var(--mt)">#${l.id}</td>
            <td><strong>${l.name}</strong><br><span style="color:var(--mt);font-size:.78rem">${l.email}</span></td>
            <td style="font-size:.83rem;color:var(--mt)">${l.brand||'—'}</td>
            <td style="font-size:.82rem;color:var(--mt)">${l.service}</td>
            <td>${statusBadge(l.status)}</td>
            <td style="font-size:.8rem;color:var(--mt)">${(l.created_at||l.date||'').split(' ')[0]}</td>
            <td>
                <button class="btn-edit" style="margin-right:4px" onclick='openLeadModal(${JSON.stringify(l)})'><i class="fa fa-pen"></i></button>
                <button class="btn-danger" onclick="deleteLead(${l.id})"><i class="fa fa-trash"></i></button>
            </td></tr>`;
    });
    $('#leads-tbody').html(html);
}

$('#lead-search').on('input', renderLeads);
$('#lead-filter').on('change', renderLeads);

function openLeadModal(lead = null) {
    currentLeadEdit = lead;
    const l = lead || { name:'',email:'',brand:'',service:'SaaS Product Development',status:'new',notes:'' };
    const svcs = ['SaaS Product Development','Operations Management','Web Development','Creator Growth','Just Exploring'];
    const svcOpts = svcs.map(s=>`<option value="${s}"${l.service===s?' selected':''}>${s}</option>`).join('');
    const statOpts = ['new','contacted','converted','lost'].map(s=>`<option value="${s}"${l.status===s?' selected':''}>${s.charAt(0).toUpperCase()+s.slice(1)}</option>`).join('');
    openModal(lead?'Edit Lead':'Add Lead',
        `<div class="form-group"><label>Full Name *</label><input class="form-ctrl" id="fl-name" value="${l.name}"></div>
         <div class="form-group"><label>Email *</label><input class="form-ctrl" id="fl-email" value="${l.email}"></div>
         <div class="form-group"><label>Brand</label><input class="form-ctrl" id="fl-brand" value="${l.brand||''}"></div>
         <div class="form-group"><label>Service</label><select class="form-ctrl" id="fl-svc">${svcOpts}</select></div>
         <div class="form-group"><label>Status</label><select class="form-ctrl" id="fl-status">${statOpts}</select></div>
         <div class="form-group"><label>Notes</label><textarea class="form-ctrl" id="fl-notes">${l.notes||''}</textarea></div>`,
        `<button class="btn-o" onclick="closeModal()">Cancel</button>
         <button class="btn-p" onclick="saveLead()">Save Lead</button>`
    );
}

async function saveLead() {
    const payload = {
        name: $('#fl-name').val().trim(), email: $('#fl-email').val().trim(),
        brand: $('#fl-brand').val().trim(), service: $('#fl-svc').val(),
        status: $('#fl-status').val(), notes: $('#fl-notes').val().trim()
    };
    if (!payload.name || !payload.email) { showToast('⚠️ Name and email required'); return; }
    if (currentLeadEdit?.id) {
        payload.id = currentLeadEdit.id;
        await apiFetch(API.leads, 'PUT', payload);
        showToast('✅ Lead updated!');
    } else {
        await apiFetch(API.leads, 'POST', payload);
        showToast('✅ Lead created!');
    }
    closeModal(); renderLeads(); renderDashboard();
}

async function deleteLead(id) {
    if (!confirm('Delete this lead?')) return;
    await apiFetch(API.leads, 'DELETE', { id });
    showToast('🗑️ Lead deleted'); renderLeads(); renderDashboard();
}

// ─────────────────────────────────────────
// MESSAGES
// ─────────────────────────────────────────
let selectedMsgId = null;

async function renderMessages() {
    const data = await apiFetch(API.messages);
    const msgs = data.messages || [];
    let html = '';
    msgs.forEach(m => {
        html += `<div class="msg-item ${m.is_read?'read':'unread'}" onclick="readMsg(${m.id})" id="mi-${m.id}">
            <div style="display:flex;justify-content:space-between;align-items:center">
                <strong style="font-size:.87rem">${m.subject}</strong>
                ${!m.is_read ? '<span style="width:8px;height:8px;background:var(--p);border-radius:50%;display:inline-block"></span>' : ''}
            </div>
            <div class="msg-preview" style="font-size:.78rem;color:var(--mt)">${(m.body||'').substring(0,60)}...</div>
            <div style="font-size:.73rem;color:var(--mt);margin-top:4px">${(m.created_at||'').split(' ')[0]}</div>
        </div>`;
    });
    $('#msg-list').html(html);
    if (selectedMsgId) readMsg(selectedMsgId);
}

async function readMsg(id) {
    selectedMsgId = id;
    const m = await apiFetch(`${API.messages}?id=${id}`);
    $(`#mi-${id}`).removeClass('unread').addClass('read').find('span[style*="border-radius:50%"]').remove();
    const unread = parseInt($('#msg-count').text()) - 1;
    $('#msg-count').text(Math.max(0, unread));

    $('#msg-view').html(`
        <div style="border-bottom:1px solid var(--bd);padding-bottom:16px;margin-bottom:20px">
            <h5 style="font-weight:700;margin-bottom:8px">${m.subject}</h5>
            <div style="display:flex;align-items:center;gap:12px">
                <div class="av" style="width:38px;height:38px;font-size:.85rem">M</div>
                <div><strong style="font-size:.9rem">Message #${m.id}</strong><br>
                <span style="font-size:.78rem;color:var(--mt)">${m.created_at}</span></div>
                <div style="margin-left:auto;display:flex;gap:8px">
                    <button class="btn-edit" onclick="replyMsg(${id})"><i class="fa fa-reply"></i> Reply</button>
                    <button class="btn-danger" onclick="deleteMsg(${id})"><i class="fa fa-trash"></i></button>
                </div>
            </div>
        </div>
        <div style="line-height:1.8;font-size:.92rem">${m.body}</div>
    `);
}

function replyMsg(id) {
    openModal('Reply',
        `<div class="form-group"><label>Subject</label><input class="form-ctrl" id="reply-sub" value="Re: Message"></div>
         <div class="form-group"><label>Message</label><textarea class="form-ctrl" id="reply-body" style="min-height:120px"></textarea></div>`,
        `<button class="btn-o" onclick="closeModal()">Cancel</button>
         <button class="btn-p" onclick="sendReply(${id})"><i class="fa fa-paper-plane"></i> Send</button>`
    );
}

async function sendReply(id) {
    const body = $('#reply-body').val().trim();
    if (!body) { showToast('⚠️ Write a message'); return; }
    await apiFetch(API.messages, 'POST', { subject: $('#reply-sub').val(), body });
    closeModal(); showToast('✅ Reply sent!');
}

async function deleteMsg(id) {
    if (!confirm('Delete this message?')) return;
    await apiFetch(API.messages, 'DELETE', { id });
    selectedMsgId = null;
    $('#msg-view').html('<div style="text-align:center;color:var(--mt);margin-top:60px"><i class="fa fa-envelope-open" style="font-size:2.5rem;display:block;margin-bottom:12px"></i>Select a message</div>');
    showToast('🗑️ Message deleted'); renderMessages();
}

function openMsgModal() {
    openModal('Compose',
        `<div class="form-group"><label>Subject</label><input class="form-ctrl" id="cm-sub"></div>
         <div class="form-group"><label>Message</label><textarea class="form-ctrl" id="cm-body" style="min-height:120px"></textarea></div>`,
        `<button class="btn-o" onclick="closeModal()">Cancel</button>
         <button class="btn-p" onclick="sendNewMsg()"><i class="fa fa-paper-plane"></i> Send</button>`
    );
}

async function sendNewMsg() {
    const subject = $('#cm-sub').val().trim(), body = $('#cm-body').val().trim();
    if (!subject || !body) { showToast('⚠️ Fill all fields'); return; }
    await apiFetch(API.messages, 'POST', { subject, body });
    closeModal(); showToast('✅ Message sent!'); renderMessages();
}

// ─────────────────────────────────────────
// SUBSCRIPTIONS
// ─────────────────────────────────────────
async function renderSubs() {
    const data = await apiFetch(API.subscriptions);
    const subs = data.subscriptions || [];
    let html = '';
    subs.forEach(s => {
        html += `<tr><td style="color:var(--mt)">#${s.id}</td>
            <td><strong>${s.user_name}</strong><br><span style="color:var(--mt);font-size:.78rem">${s.user_email}</span></td>
            <td><span class="badge badge-${s.plan}">${s.plan.charAt(0).toUpperCase()+s.plan.slice(1)}</span></td>
            <td style="font-weight:700;color:#6EE7B7">₹${s.amount}<span style="color:var(--mt);font-weight:400">/mo</span></td>
            <td><span class="badge badge-${s.status}">${s.status}</span></td>
            <td style="font-size:.82rem;color:var(--mt)">${s.expires_at||'—'}</td>
            <td><button class="btn-danger" onclick="cancelSub(${s.id})">Cancel</button></td></tr>`;
    });
    $('#subs-tbody').html(html);
}

async function cancelSub(id) {
    if (!confirm('Cancel this subscription?')) return;
    await apiFetch(API.subscriptions, 'DELETE', { id });
    showToast('✅ Subscription cancelled'); renderSubs();
}

// ─────────────────────────────────────────
// PRODUCTS
// ─────────────────────────────────────────
let editingProd = null;

async function renderProducts() {
    const products = await apiFetch(API.products);
    const statusLabel = { coming_soon:'Coming Soon', beta:'Beta', live:'Live' };
    let html = '';
    products.forEach(p => {
        const feats = (p.description||'').split(',').slice(0,3);
        html += `<div class="col-md-6 col-lg-3"><div class="prod-card">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px">
                <span style="font-size:1.6rem">📦</span>
                <span class="badge badge-${(p.status||'').replace('_','')}">${statusLabel[p.status]||p.status}</span>
            </div>
            <h5 style="font-weight:700;font-size:.95rem;margin-bottom:6px">${p.name}</h5>
            <p style="font-size:.82rem;color:var(--mt);margin-bottom:12px;line-height:1.5">${p.description||''}</p>
            <div style="font-weight:800;color:var(--pl);margin-bottom:14px">₹${p.price_mo}<span style="font-weight:400;color:var(--mt);font-size:.85rem">/mo</span></div>
            <div style="display:flex;gap:8px">
                <button class="btn-edit" style="flex:1;justify-content:center" onclick='openProdModal(${JSON.stringify(p)})'><i class="fa fa-pen"></i></button>
                <button class="btn-danger" onclick="deleteProd(${p.id})"><i class="fa fa-trash"></i></button>
            </div></div></div>`;
    });
    $('#products-grid').html(html);
}

function openProdModal(prod = null) {
    editingProd = prod;
    const p = prod || { name:'', description:'', price_mo:499, status:'coming_soon' };
    const statOpts = ['coming_soon','beta','live'].map(s=>`<option value="${s}"${p.status===s?' selected':''}>${s}</option>`).join('');
    openModal(prod?'Edit Product':'Add Product',
        `<div class="form-group"><label>Name *</label><input class="form-ctrl" id="pp-name" value="${p.name}"></div>
         <div class="form-group"><label>Description</label><textarea class="form-ctrl" id="pp-desc">${p.description||''}</textarea></div>
         <div class="form-group"><label>Price ₹/mo</label><input type="number" class="form-ctrl" id="pp-price" value="${p.price_mo||499}"></div>
         <div class="form-group"><label>Status</label><select class="form-ctrl" id="pp-status">${statOpts}</select></div>`,
        `<button class="btn-o" onclick="closeModal()">Cancel</button>
         <button class="btn-p" onclick="saveProd()">Save Product</button>`
    );
}

async function saveProd() {
    const payload = { name:$('#pp-name').val().trim(), desc:$('#pp-desc').val().trim(), price:+$('#pp-price').val(), status:$('#pp-status').val() };
    if (!payload.name) { showToast('⚠️ Name required'); return; }
    if (editingProd?.id) {
        payload.id = editingProd.id;
        await apiFetch(API.products, 'PUT', payload);
        showToast('✅ Product updated!');
    } else {
        await apiFetch(API.products, 'POST', payload);
        showToast('✅ Product created!');
    }
    closeModal(); renderProducts();
}

async function deleteProd(id) {
    if (!confirm('Delete this product?')) return;
    await apiFetch(API.products, 'DELETE', { id });
    showToast('🗑️ Deleted'); renderProducts();
}

// ─────────────────────────────────────────
// USERS
// ─────────────────────────────────────────
let editingUser = null;

async function renderUsers() {
    const users = await apiFetch(API.users);
    let html = '';
    (Array.isArray(users) ? users : []).forEach(u => {
        html += `<tr><td style="color:var(--mt)">#${u.id}</td>
            <td><div style="display:flex;align-items:center;gap:10px">
                <div class="av" style="width:32px;height:32px;font-size:.78rem;flex-shrink:0">${u.name.charAt(0)}</div>
                <div><strong style="font-size:.88rem">${u.name}</strong><br><span style="color:var(--mt);font-size:.76rem">${u.email}</span></div>
            </div></td>
            <td><span class="badge badge-${u.role}">${u.role.charAt(0).toUpperCase()+u.role.slice(1)}</span></td>
            <td><span class="badge badge-${u.plan}">${u.plan.charAt(0).toUpperCase()+u.plan.slice(1)}</span></td>
            <td><span class="badge badge-${u.is_active?'active':'lost'}">${u.is_active?'Active':'Inactive'}</span></td>
            <td style="font-size:.8rem;color:var(--mt)">${(u.created_at||'').split(' ')[0]}</td>
            <td>
                <button class="btn-edit" style="margin-right:4px" onclick='openUserModal(${JSON.stringify(u)})'><i class="fa fa-pen"></i></button>
                ${u.role!=='admin'?`<button class="btn-danger" onclick="deleteUser(${u.id})"><i class="fa fa-trash"></i></button>`:''}
            </td></tr>`;
    });
    $('#users-tbody').html(html);
}

function openUserModal(user = null) {
    editingUser = user;
    const u = user || { name:'', email:'', role:'client', plan:'starter' };
    const roleOpts = ['admin','client'].map(r=>`<option value="${r}"${u.role===r?' selected':''}>${r.charAt(0).toUpperCase()+r.slice(1)}</option>`).join('');
    const planOpts = ['starter','growth','scale'].map(p=>`<option value="${p}"${u.plan===p?' selected':''}>${p.charAt(0).toUpperCase()+p.slice(1)}</option>`).join('');
    openModal(user?'Edit User':'Add User',
        `<div class="form-group"><label>Name *</label><input class="form-ctrl" id="fu-name" value="${u.name}"></div>
         <div class="form-group"><label>Email *</label><input class="form-ctrl" id="fu-email" value="${u.email}"></div>
         ${!user?'<div class="form-group"><label>Password</label><input type="password" class="form-ctrl" id="fu-pass" placeholder="min 6 chars"></div>':''}
         <div class="form-group"><label>Role</label><select class="form-ctrl" id="fu-role">${roleOpts}</select></div>
         <div class="form-group"><label>Plan</label><select class="form-ctrl" id="fu-plan">${planOpts}</select></div>`,
        `<button class="btn-o" onclick="closeModal()">Cancel</button>
         <button class="btn-p" onclick="saveUser()">Save User</button>`
    );
}

async function saveUser() {
    const payload = { name:$('#fu-name').val().trim(), email:$('#fu-email').val().trim(), role:$('#fu-role').val(), plan:$('#fu-plan').val() };
    const pass = $('#fu-pass').val();
    if (pass) payload.password = pass;
    if (!payload.name||!payload.email) { showToast('⚠️ Name and email required'); return; }
    if (editingUser?.id) {
        payload.id = editingUser.id;
        await apiFetch(API.users, 'PUT', payload);
        showToast('✅ User updated!');
    } else {
        await apiFetch(API.users, 'POST', payload);
        showToast('✅ User created!');
    }
    closeModal(); renderUsers();
}

async function deleteUser(id) {
    if (!confirm('Delete this user?')) return;
    await apiFetch(API.users, 'DELETE', { id });
    showToast('🗑️ User deleted'); renderUsers();
}

// ─────────────────────────────────────────
// INIT
// ─────────────────────────────────────────
$(function(){ renderDashboard(); });
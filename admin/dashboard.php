<?php
include '../config/koneksi.php';
include '../header.php';

if(!isLogin()) {
    header("Location: ../auth/login.php");
    exit;
}

$checkCol = $conn->query("SHOW COLUMNS FROM berita LIKE 'status'");
if($checkCol->num_rows == 0) {
    $conn->query("ALTER TABLE berita ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'publish'");
}

$userRole = $_SESSION['user']['user_type'];
$userId   = $_SESSION['user']['id'];

$activeTab      = isset($_GET['tab']) ? $_GET['tab']        : 'semua';
$activeKategori = isset($_GET['kat']) ? intval($_GET['kat']) : 0;

$msg = $_GET['msg'] ?? '';
$msgMap = [
    'update_success'  => ['✅ Artikel berhasil diperbarui!',            'success'],
    'publish_success' => ['🚀 Artikel berhasil dipublikasikan!',        'success'],
    'hapus_success'   => ['🗑️ Artikel berhasil dihapus.',               'info'],
    'not_found'       => ['⚠️ Artikel tidak ditemukan.',                 'error'],
    'forbidden'       => ['🚫 Anda tidak punya akses ke artikel ini.',   'error'],
];
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=DM+Sans:wght@300;400;500;600;700&display=swap');

:root {
  --ink:        #1e2530;
  --ink-soft:   #4a5568;
  --ink-muted:  #718096;
  --ink-faint:  #a0aec0;
  --paper:      #ffffff;
  --paper-2:    #f7f8fa;
  --paper-3:    #edf0f4;
  --line:       #e2e8f0;
  --primary:    #4f6af0;
  --primary-lt: #eef1fd;
  --primary-dk: #3a52d4;
  --teal:       #3a9e8f;
  --teal-lt:    #e6f5f3;
  --sage:       #5a8a6a;
  --sage-lt:    #eaf2ec;
  --mauve:      #7a5a8a;
  --mauve-lt:   #f2eef5;
  --warm:       #8a6a3a;
  --warm-lt:    #f5f0e8;
  --rose:       #c05070;
  --rose-lt:    #faeef2;
  --slate:      #5a7a8a;
  --slate-lt:   #ecf2f5;
  --shadow-sm:  0 1px 3px rgba(0,0,0,.06);
  --shadow-md:  0 4px 16px rgba(0,0,0,.07);
  --shadow-lg:  0 12px 40px rgba(0,0,0,.10);
  --r-sm: 6px; --r-md: 10px; --r-lg: 16px; --r-xl: 20px;
}

body.dark {
  --ink:#e2e8f0; --ink-soft:#b0bec5; --ink-muted:#78909c; --ink-faint:#546e7a;
  --paper:#1a2332; --paper-2:#0f1c2d; --paper-3:#253549; --line:#334155;
  --primary-lt:#1e2d50; --teal-lt:#0e2d29; --sage-lt:#0e2418;
  --mauve-lt:#201530; --warm-lt:#2a1e0a; --rose-lt:#2d1018; --slate-lt:#1a2a32;
}

/* ── Toast ── */
.toast {
  position:fixed; top:20px; right:20px; z-index:9999;
  display:flex; align-items:center; gap:10px;
  padding:14px 20px; border-radius:var(--r-md);
  font-size:14px; font-weight:600;
  box-shadow:0 8px 32px rgba(0,0,0,0.15);
  animation:slideIn .3s ease, fadeOut .4s ease 3.5s forwards;
  max-width:360px;
}
.toast.success { background:#f0fdf4; border:1px solid #86efac; color:#166534; }
.toast.info    { background:#f0f9ff; border:1px solid #7dd3fc; color:#0c4a6e; }
.toast.error   { background:#fef2f2; border:1px solid #fecaca; color:#991b1b; }
body.dark .toast.success { background:#052e16; border-color:#166534; color:#86efac; }
body.dark .toast.info    { background:#0c1a2e; border-color:#0369a1; color:#7dd3fc; }
body.dark .toast.error   { background:#2d0a0a; border-color:#991b1b; color:#fca5a5; }
@keyframes slideIn { from{opacity:0;transform:translateX(30px)} to{opacity:1;transform:translateX(0)} }
@keyframes fadeOut { from{opacity:1} to{opacity:0;pointer-events:none} }

.db-wrap { max-width:1280px; margin:0 auto; padding:32px 24px 80px; font-family:'DM Sans',sans-serif; }

.db-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:32px; padding-bottom:24px; border-bottom:2px solid var(--line); gap:16px; flex-wrap:wrap; }
.db-header-left h1 { font-family:'Playfair Display',Georgia,serif; font-size:32px; font-weight:800; color:var(--ink); line-height:1.1; margin:0 0 4px; }
.db-header-left h1 span { color:var(--primary); }
.db-header-left p { font-size:14px; color:var(--ink-muted); margin:0; }

.btn-new {
  display:inline-flex; align-items:center; gap:8px;
  background:#444441; color:#F1EFE8;
  padding:12px 22px; border-radius:var(--r-md);
  font-size:14px; font-weight:600; text-decoration:none;
  transition:all .2s; white-space:nowrap;
}
.btn-new:hover { background:#2C2C2A; transform:translateY(-1px); }
.btn-new.btn-mauve { background:#3C3489; color:#EEEDFE; }
.btn-new.btn-mauve:hover { background:#26215C; }
body.dark .btn-new { background:#D3D1C7; color:#2C2C2A; }
body.dark .btn-new:hover { background:#B4B2A9; }
body.dark .btn-new.btn-mauve { background:#CECBF6; color:#26215C; }
body.dark .btn-new.btn-mauve:hover { background:#AFA9EC; }

/* ── Stats Strip ── */
.stats-strip { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:32px; }
.stat-box {
  background:var(--paper); border:1px solid var(--line); border-radius:var(--r-lg);
  padding:20px 22px; position:relative; overflow:hidden;
  transition:all .2s; box-shadow:var(--shadow-sm);
  cursor:pointer; text-decoration:none; display:block;
}
.stat-box::after { content:''; position:absolute; bottom:0; left:0; right:0; height:3px; }
.stat-box:hover  { transform:translateY(-3px); box-shadow:var(--shadow-md); }
.stat-box.s-blue::after  { background:#444441; }
.stat-box.s-teal::after  { background:#27500A; }
.stat-box.s-warm::after  { background:#633806; }
.stat-box.s-mauve::after { background:#3C3489; }
body.dark .stat-box.s-blue::after  { background:#D3D1C7; }
body.dark .stat-box.s-teal::after  { background:#C0DD97; }
body.dark .stat-box.s-warm::after  { background:#FAC775; }
body.dark .stat-box.s-mauve::after { background:#CECBF6; }
.stat-box .sb-icon  { font-size:26px; margin-bottom:10px; display:block; }
.stat-box .sb-num   { font-family:'Playfair Display',serif; font-size:36px; font-weight:800; line-height:1; display:block; margin-bottom:4px; }
.stat-box.s-blue  .sb-num { color:#444441; }
.stat-box.s-teal  .sb-num { color:#27500A; }
.stat-box.s-warm  .sb-num { color:#633806; }
.stat-box.s-mauve .sb-num { color:#3C3489; }
body.dark .stat-box.s-blue  .sb-num { color:#D3D1C7; }
body.dark .stat-box.s-teal  .sb-num { color:#C0DD97; }
body.dark .stat-box.s-warm  .sb-num { color:#FAC775; }
body.dark .stat-box.s-mauve .sb-num { color:#CECBF6; }
.stat-box.s-blue.active-card  { border-color:#444441; background:var(--paper-2); }
.stat-box.s-teal.active-card  { border-color:#27500A; background:var(--paper-2); }
.stat-box.s-warm.active-card  { border-color:#633806; background:var(--paper-2); }
.stat-box.s-mauve.active-card { border-color:#3C3489; background:var(--paper-2); }
.stat-box .sb-label { font-size:13px; font-weight:600; color:var(--ink-soft); }
.stat-box .sb-sub   { font-size:11px; color:var(--ink-faint); margin-top:2px; }

/* ── Layout Grid ── */
.db-grid { display:grid; grid-template-columns:240px 1fr; gap:24px; align-items:start; }

/* ── Sidebar ── */
.db-sidebar { position:sticky; top:80px; display:flex; flex-direction:column; gap:16px; }
.sidebar-card { background:var(--paper); border:1px solid var(--line); border-radius:var(--r-lg); overflow:hidden; box-shadow:var(--shadow-sm); }
.sc-head { padding:12px 16px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.8px; color:var(--ink-muted); border-bottom:1px solid var(--line); background:var(--paper-2); }
.sc-tabs { padding:6px; display:flex; flex-direction:column; gap:2px; }
.sc-tab { display:flex; align-items:center; justify-content:space-between; padding:9px 11px; border-radius:var(--r-sm); text-decoration:none; color:var(--ink-soft); font-size:13px; font-weight:500; transition:all .15s; cursor:pointer; border:none; background:transparent; width:100%; text-align:left; }
.sc-tab:hover { background:var(--paper-3); color:var(--ink); }
.sc-tab.active { background:var(--primary-lt); color:var(--primary); font-weight:700; }
.sc-tab .tab-icon { font-size:14px; margin-right:7px; }
.sc-tab .tab-badge { font-size:11px; font-weight:700; background:var(--paper-3); color:var(--ink-muted); padding:2px 7px; border-radius:20px; min-width:22px; text-align:center; }
.sc-tab.active .tab-badge { background:var(--primary); color:#fff; }
.sc-kats { padding:6px; display:flex; flex-direction:column; gap:2px; }
.sc-kat { display:flex; align-items:center; justify-content:space-between; padding:8px 11px; border-radius:var(--r-sm); text-decoration:none; color:var(--ink-soft); font-size:13px; font-weight:500; transition:all .15s; }
.sc-kat:hover { background:var(--paper-3); color:var(--ink); }
.sc-kat.active { background:var(--mauve-lt); color:var(--mauve); font-weight:700; }
.sc-kat .kat-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; margin-right:7px; }
.sc-kat .kat-count { font-size:11px; font-weight:700; background:var(--paper-3); color:var(--ink-faint); padding:2px 7px; border-radius:20px; }
.sc-kat.active .kat-count { background:var(--mauve); color:#fff; }

/* ── Toolbar ── */
.main-toolbar { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:12px; flex-wrap:wrap; }
.main-toolbar h2 { font-family:'Playfair Display',serif; font-size:20px; font-weight:800; color:var(--ink); margin:0; }
.main-toolbar h2 span { color:var(--primary); }
.toolbar-right { display:flex; align-items:center; gap:10px; }
.count-pill { font-size:12px; font-weight:700; background:var(--paper-3); color:var(--ink-muted); padding:4px 12px; border-radius:20px; }

.col-admin   { grid-template-columns: minmax(0,1fr) 110px 120px 90px 100px 175px; }
.col-penulis { grid-template-columns: minmax(0,1fr) 120px 90px 100px 175px; }

.art-table-wrap {
  background:var(--paper);
  border:1px solid var(--line);
  border-radius:var(--r-lg);
  overflow:hidden;
  box-shadow:var(--shadow-sm);
}

.art-table-head {
  display:grid;
  padding:11px 18px;
  background:var(--paper-2);
  border-bottom:1px solid var(--line);
  font-size:10.5px; font-weight:700;
  text-transform:uppercase; letter-spacing:.6px;
  color:var(--ink-muted);
  gap:10px;
  align-items:center;
}
.art-row {
  display:grid;
  padding:13px 18px;
  border-bottom:1px solid var(--line);
  gap:10px;
  align-items:center;
  transition:background .15s;
}
.art-row:last-child { border-bottom:none; }
.art-row:hover { background:var(--paper-2); }

.art-thumb {
  width:52px; height:38px;
  border-radius:var(--r-sm);
  object-fit:cover; flex-shrink:0;
}
.art-thumb-placeholder {
  width:52px; height:38px;
  border-radius:var(--r-sm);
  background:var(--paper-3);
  display:flex; align-items:center; justify-content:center;
  font-size:18px; flex-shrink:0;
}
.art-info { display:flex; align-items:center; gap:10px; min-width:0; overflow:hidden; }
.art-title {
  font-size:13px; font-weight:600; color:var(--ink); line-height:1.4;
  display:-webkit-box; -webkit-line-clamp:2;
  -webkit-box-orient:vertical; overflow:hidden;
  min-width:0;
}

.col-penulis-name { font-size:12px; color:var(--ink-muted); overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.col-kat  { overflow:hidden; }
.col-stat { }
.col-date { font-size:12px; color:var(--ink-muted); white-space:nowrap; }

.status-pill { display:inline-flex; align-items:center; gap:5px; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:700; white-space:nowrap; }
.status-publish { background:#EAF3DE; color:#27500A; }
.status-draft   { background:#FAEEDA; color:#633806; }
body.dark .status-publish { background:#173404; color:#C0DD97; }
body.dark .status-draft   { background:#412402; color:#FAC775; }

.kat-pill { display:inline-block; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; background:var(--primary-lt); color:var(--primary); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:100%; }

.art-actions {
  display:flex; gap:4px; align-items:center;
  flex-wrap:nowrap; justify-content:flex-start;
  overflow:visible; min-width:0;
}
.act-separator { width:1px; height:16px; background:var(--line); flex-shrink:0; margin:0 2px; }
.act-btn {
  display:inline-flex; align-items:center; justify-content:center;
  width:28px; height:28px;
  border-radius:var(--r-sm);
  border:1px solid var(--line);
  background:var(--paper);
  color:var(--ink-muted);
  text-decoration:none;
  font-size:13px;
  transition:all .15s;
  cursor:pointer; flex-shrink:0;
}
.act-btn:hover         { background:var(--paper-3); color:var(--ink); }
.act-btn.edit:hover    { border-color:var(--primary); color:var(--primary); background:var(--primary-lt); }
.act-btn.del:hover     { border-color:#A32D2D; color:#A32D2D; background:#FCEBEB; }
.act-btn.view:hover    { border-color:var(--teal); color:var(--teal); background:var(--teal-lt); }
body.dark .act-btn.del:hover { border-color:#F09595; color:#F09595; background:#501313; }

.act-btn.publish {
  width:auto; height:28px; padding:0 10px;
  font-size:11px; font-weight:600; letter-spacing:.2px;
  color:#27500A; background:#EAF3DE; border-color:#a3d46e;
  white-space:nowrap; flex-shrink:0;
}
.act-btn.publish:hover { background:#27500A; color:#fff; border-color:#27500A; }
body.dark .act-btn.publish { color:#C0DD97; background:#173404; border-color:#3a6014; }
body.dark .act-btn.publish:hover { background:#C0DD97; color:#173404; border-color:#C0DD97; }

/* ── Empty ── */
.empty-state { padding:60px 40px; text-align:center; background:var(--paper); border:1px solid var(--line); border-radius:var(--r-lg); }
.empty-state .es-icon { font-size:52px; margin-bottom:16px; }
.empty-state h3 { font-family:'Playfair Display',serif; font-size:20px; color:var(--ink); margin-bottom:8px; }
.empty-state p  { font-size:14px; color:var(--ink-muted); margin-bottom:20px; }

/* ── Comments ── */
.comment-list { display:flex; flex-direction:column; gap:10px; }
.comment-row { background:var(--paper); border:1px solid var(--line); border-radius:var(--r-md); padding:14px 16px; border-left:3px solid var(--primary); transition:all .2s; }
.comment-row:hover { box-shadow:var(--shadow-sm); transform:translateX(2px); }
.cr-top    { display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; }
.cr-author { font-size:13px; font-weight:700; color:var(--ink); }
.cr-time   { font-size:11px; color:var(--ink-faint); }
.cr-text   { font-size:13px; color:var(--ink-soft); line-height:1.5; margin-bottom:5px; }
.cr-art    { font-size:11px; color:var(--primary); font-style:italic; }

/* ── Kategori Panel ── */
.kat-panel { background:var(--paper); border:1px solid var(--line); border-radius:var(--r-lg); overflow:hidden; box-shadow:var(--shadow-sm); }
.kp-head   { padding:16px 20px; background:var(--paper-2); border-bottom:1px solid var(--line); }
.kp-head h3 { font-family:'Playfair Display',serif; font-size:16px; font-weight:800; color:var(--ink); margin:0 0 2px; }
.kp-head p  { font-size:12px; color:var(--ink-muted); margin:0; }
.kp-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:12px; padding:16px; }
.kp-card { border:1.5px solid var(--line); border-radius:var(--r-md); padding:16px; text-decoration:none; transition:all .2s; display:block; text-align:center; }
.kp-card:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); border-color:var(--primary); }
.kp-card .kc-num   { font-family:'Playfair Display',serif; font-size:32px; font-weight:800; color:var(--primary); line-height:1; display:block; }
.kp-card .kc-name  { font-size:12px; font-weight:600; color:var(--ink-soft); margin-top:4px; display:block; }
.kp-card .kc-label { font-size:10px; color:var(--ink-faint); margin-top:2px; display:block; }

/* ── Admin Stats ── */
.admin-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:28px; }
.admin-stat { background:var(--paper); border:1px solid var(--line); border-radius:var(--r-lg); padding:24px; box-shadow:var(--shadow-sm); transition:all .2s; }
.admin-stat:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); }

/* ── Responsive ── */
@media(max-width:1024px) {
  .db-grid { grid-template-columns:1fr; }
  .db-sidebar { position:static; flex-direction:row; flex-wrap:wrap; }
  .sidebar-card { flex:1; min-width:200px; }
  .stats-strip { grid-template-columns:repeat(2,1fr); }
}
@media(max-width:640px) {
  .db-wrap { padding:20px 16px 60px; }
  .stats-strip { grid-template-columns:1fr 1fr; }
  .art-table-head { display:none; }
  .col-admin,.col-penulis { grid-template-columns:1fr auto !important; }
  .art-row > *:not(:first-child):not(:last-child) { display:none; }
  .admin-grid { grid-template-columns:1fr; }
}

body.dark .admin-stat:nth-child(1) > div:first-of-type { color:#D3D1C7 !important; }
body.dark .admin-stat:nth-child(2) > div:first-of-type { color:#C0DD97 !important; }
body.dark .admin-stat:nth-child(3) > div:first-of-type { color:#FAC775 !important; }
body.dark .admin-stat:nth-child(1) { border-top-color:#D3D1C7 !important; }
body.dark .admin-stat:nth-child(2) { border-top-color:#C0DD97 !important; }
body.dark .admin-stat:nth-child(3) { border-top-color:#FAC775 !important; }

/* ════════════════════════════════════════
   CUSTOM CONFIRM MODAL
════════════════════════════════════════ */
.modal-overlay {
  display:none; position:fixed; inset:0; z-index:99999;
  background:rgba(15,10,20,.55);
  align-items:center; justify-content:center;
}
.modal-overlay.show { display:flex; }
.modal-box {
  background:var(--paper);
  border-radius:var(--r-xl);
  border:1px solid var(--line);
  width:100%; max-width:400px;
  overflow:hidden; margin:16px;
  box-shadow:0 24px 60px rgba(0,0,0,.18);
  animation:popIn .22s cubic-bezier(.34,1.56,.64,1) both;
}
@keyframes popIn {
  from { transform:scale(.88); opacity:0; }
  to   { transform:scale(1);   opacity:1; }
}
.modal-header {
  padding:20px 20px 0;
  display:flex; align-items:flex-start; gap:14px;
}
.modal-icon-wrap {
  width:42px; height:42px; border-radius:11px;
  display:flex; align-items:center; justify-content:center;
  flex-shrink:0; margin-top:2px;
}
.modal-icon-wrap.danger  { background:#FCEBEB; }
.modal-icon-wrap.publish { background:#EAF3DE; }
.modal-title {
  font-size:15px; font-weight:700; color:var(--ink);
  margin:0 0 5px; line-height:1.3;
  font-family:'DM Sans',sans-serif;
}
.modal-desc {
  font-size:13px; color:var(--ink-muted);
  margin:0; line-height:1.55;
}
.modal-preview {
  margin:14px 20px 0;
  padding:10px 12px;
  background:var(--paper-2);
  border-radius:var(--r-md);
  border-left:3px solid #E24B4A;
  display:flex; align-items:center; gap:10px;
}
.modal-preview.pub { border-left-color:#3a9e8f; }
.modal-preview-thumb {
  width:38px; height:28px; border-radius:5px;
  object-fit:cover; flex-shrink:0;
  background:var(--paper-3);
}
.modal-preview-title {
  font-size:12px; font-weight:500; color:var(--ink); line-height:1.4;
  display:-webkit-box; -webkit-line-clamp:2;
  -webkit-box-orient:vertical; overflow:hidden;
}
.modal-divider { height:1px; background:var(--line); margin:16px 20px 0; }
.modal-actions {
  padding:14px 20px 18px;
  display:flex; gap:8px; justify-content:flex-end;
}
.modal-btn {
  padding:9px 20px; border-radius:var(--r-md);
  font-size:13px; font-weight:600; cursor:pointer;
  border:none; transition:transform .1s, opacity .1s, background .15s;
  font-family:'DM Sans',sans-serif; line-height:1;
}
.modal-btn:active { transform:scale(.97); }
.modal-btn-cancel {
  background:var(--paper-2); color:var(--ink-soft);
  border:1px solid var(--line);
}
.modal-btn-cancel:hover { background:var(--paper-3); }
.modal-btn-danger  { background:#E24B4A; color:#fff; }
.modal-btn-danger:hover  { opacity:.88; }
.modal-btn-publish { background:#EAF3DE; color:#27500A; border:1px solid #a3d46e; }
.modal-btn-publish:hover { background:#27500A; color:#fff; border-color:#27500A; }
body.dark .modal-btn-publish { background:#173404; color:#C0DD97; border-color:#3a6014; }
body.dark .modal-btn-publish:hover { background:#C0DD97; color:#173404; }
</style>

<?php
if($msg && isset($msgMap[$msg])):
  [$msgText, $msgType] = $msgMap[$msg];
?>
<div class="toast <?= $msgType ?>" id="toast-msg"><?= $msgText ?></div>
<script>setTimeout(()=>{const t=document.getElementById('toast-msg');if(t)t.remove();},4000);</script>
<?php endif; ?>

<div class="db-wrap">

<?php if($userRole == 'Admin'): ?>
<?php
  $totalBerita   = $conn->query("SELECT COUNT(*) as t FROM berita")->fetch_assoc()['t'];
  $totalUser     = $conn->query("SELECT COUNT(*) as t FROM users")->fetch_assoc()['t'];
  $totalKomentar = $conn->query("SELECT COUNT(*) as t FROM komentar")->fetch_assoc()['t'];
?>

<div class="db-header">
  <div class="db-header-left">
    <h1>Dashboard <span>Admin</span></h1>
    <p>Pantau dan kelola seluruh aktivitas Wartakita</p>
  </div>
  <div style="display:flex;gap:10px;flex-wrap:wrap">
    <a href="profil.php" class="btn-new btn-mauve">👤 Profil Saya</a>
    <a href="berita_tambah.php" class="btn-new">✏️ Buat Artikel</a>
  </div>
</div>

<div class="admin-grid">
  <div class="admin-stat" style="border-top:3px solid #444441">
    <span style="font-size:28px;display:block;margin-bottom:10px">📰</span>
    <div style="font-family:'Playfair Display',serif;font-size:40px;font-weight:800;color:#444441;line-height:1"><?= $totalBerita ?></div>
    <div style="font-size:14px;font-weight:700;color:var(--ink);margin-top:6px">Total Berita</div>
    <div style="font-size:12px;color:var(--ink-muted)">Artikel diterbitkan</div>
  </div>
  <div class="admin-stat" style="border-top:3px solid #27500A">
    <span style="font-size:28px;display:block;margin-bottom:10px">👥</span>
    <div style="font-family:'Playfair Display',serif;font-size:40px;font-weight:800;color:#27500A;line-height:1"><?= $totalUser ?></div>
    <div style="font-size:14px;font-weight:700;color:var(--ink);margin-top:6px">Total Pengguna</div>
    <div style="font-size:12px;color:var(--ink-muted)">Akun terdaftar</div>
  </div>
  <div class="admin-stat" style="border-top:3px solid #633806">
    <span style="font-size:28px;display:block;margin-bottom:10px">💬</span>
    <div style="font-family:'Playfair Display',serif;font-size:40px;font-weight:800;color:#633806;line-height:1"><?= $totalKomentar ?></div>
    <div style="font-size:14px;font-weight:700;color:var(--ink);margin-top:6px">Total Komentar</div>
    <div style="font-size:12px;color:var(--ink-muted)">Diskusi aktif</div>
  </div>
</div>

<div class="kat-panel" style="margin-bottom:28px">
  <div class="kp-head">
    <h3>📂 Distribusi Kategori</h3>
    <p>Jumlah berita per kategori di seluruh platform</p>
  </div>
  <div class="kp-grid">
    <?php
    $kats = $conn->query("SELECT k.*, COUNT(b.id) as jml FROM kategori k LEFT JOIN berita b ON k.id=b.kategori_id GROUP BY k.id ORDER BY jml DESC");
    $colors = ['#4f6af0','#7a5a8a','#8a6a3a','#3a9e8f','#c05070','#3a7a9a','#7a8a3a','#6a5a9a'];
    $ci = 0;
    while($k = $kats->fetch_assoc()):
      $c = $colors[$ci % count($colors)]; $ci++;
    ?>
    <div class="kp-card" style="border-color:<?= $c ?>33">
      <span class="kc-num" style="color:<?= $c ?>"><?= $k['jml'] ?></span>
      <span class="kc-name"><?= htmlspecialchars($k['nama_kategori']) ?></span>
      <span class="kc-label">artikel</span>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<div class="main-toolbar">
  <h2>Berita <span>Terbaru</span></h2>
</div>
<?php
  $allBerita = $conn->query("SELECT b.*, k.nama_kategori, u.nama AS penulis FROM berita b LEFT JOIN kategori k ON b.kategori_id=k.id LEFT JOIN users u ON b.penulis_id=u.id ORDER BY b.created_at DESC LIMIT 20");
  renderArticleTable($allBerita, $conn, true);
?>


<?php elseif($userRole == 'Penulis'): ?>
<?php
  $stmtAll = $conn->prepare("SELECT COUNT(*) as t FROM berita WHERE penulis_id=?");
  $stmtAll->bind_param("i",$userId); $stmtAll->execute();
  $cAll = $stmtAll->get_result()->fetch_assoc()['t'];

  $stmtPub = $conn->prepare("SELECT COUNT(*) as t FROM berita WHERE penulis_id=? AND (COALESCE(status,'publish')='publish' OR status='')");
  $stmtPub->bind_param("i",$userId); $stmtPub->execute();
  $cPublish = $stmtPub->get_result()->fetch_assoc()['t'];

  $stmtDraft = $conn->prepare("SELECT COUNT(*) as t FROM berita WHERE penulis_id=? AND status='draft'");
  $stmtDraft->bind_param("i",$userId); $stmtDraft->execute();
  $cDraft = $stmtDraft->get_result()->fetch_assoc()['t'];

  $stmtKomen = $conn->prepare("SELECT COUNT(*) as t FROM komentar WHERE berita_id IN (SELECT id FROM berita WHERE penulis_id=?)");
  $stmtKomen->bind_param("i",$userId); $stmtKomen->execute();
  $cKomen = $stmtKomen->get_result()->fetch_assoc()['t'];

  $stmtKat = $conn->prepare("SELECT k.id, k.nama_kategori, COUNT(b.id) as jml FROM kategori k LEFT JOIN berita b ON k.id=b.kategori_id AND b.penulis_id=? GROUP BY k.id ORDER BY k.nama_kategori");
  $stmtKat->bind_param("i",$userId); $stmtKat->execute();
  $katResult = $stmtKat->get_result();
  $katsArr = [];
  while($kr = $katResult->fetch_assoc()) $katsArr[] = $kr;
?>

<div class="db-header">
  <div class="db-header-left">
    <h1>Dashboard <span>Penulis</span></h1>
    <p>Selamat datang kembali! Kelola dan publikasikan artikel Anda</p>
  </div>
  <div style="display:flex;gap:10px;flex-wrap:wrap">
    <a href="profil.php" class="btn-new btn-mauve">👤 Profil Saya</a>
    <a href="berita_tambah.php" class="btn-new">✏️ Artikel Baru</a>
  </div>
</div>

<div class="stats-strip">
  <a href="?tab=semua" class="stat-box s-blue <?= ($activeTab=='semua' && $activeKategori==0) ? 'active-card' : '' ?>">
    <span class="sb-icon">📝</span>
    <span class="sb-num"><?= $cAll ?></span>
    <div class="sb-label">Total Artikel</div>
    <div class="sb-sub">Semua artikel Anda</div>
  </a>
  <a href="?tab=publish" class="stat-box s-teal <?= $activeTab=='publish' ? 'active-card' : '' ?>">
    <span class="sb-icon">✅</span>
    <span class="sb-num"><?= $cPublish ?></span>
    <div class="sb-label">Diterbitkan</div>
    <div class="sb-sub">Artikel publik</div>
  </a>
  <a href="?tab=draft" class="stat-box s-warm <?= $activeTab=='draft' ? 'active-card' : '' ?>">
    <span class="sb-icon">📄</span>
    <span class="sb-num"><?= $cDraft ?></span>
    <div class="sb-label">Draft</div>
    <div class="sb-sub">Belum diterbitkan</div>
  </a>
  <a href="?tab=komentar" class="stat-box s-mauve <?= $activeTab=='komentar' ? 'active-card' : '' ?>">
    <span class="sb-icon">💬</span>
    <span class="sb-num"><?= $cKomen ?></span>
    <div class="sb-label">Komentar</div>
    <div class="sb-sub">Total diterima</div>
  </a>
</div>

<div class="db-grid">

  <aside class="db-sidebar">
    <div class="sidebar-card">
      <div class="sc-head">📂 Tampilan</div>
      <div class="sc-tabs">
        <?php
        $tabs = [
          ['semua',   'Semua Artikel', '📰', $cAll],
          ['publish', 'Diterbitkan',   '✅', $cPublish],
          ['draft',   'Draft',         '📄', $cDraft],
          ['komentar','Komentar',      '💬', $cKomen],
        ];
        foreach($tabs as [$tKey,$tLabel,$tIcon,$tBadge]):
          $isAct = ($activeTab==$tKey && $activeKategori==0) ? 'active' : '';
        ?>
        <a href="?tab=<?= $tKey ?>" class="sc-tab <?= $isAct ?>">
          <span><span class="tab-icon"><?= $tIcon ?></span><?= $tLabel ?></span>
          <span class="tab-badge"><?= $tBadge ?></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="sidebar-card">
      <div class="sc-head">🏷️ Filter Kategori</div>
      <div class="sc-kats">
        <a href="?tab=semua&kat=0" class="sc-kat <?= $activeKategori==0 && $activeTab!='komentar' ? 'active':'' ?>">
          <span style="display:flex;align-items:center;gap:6px">
            <span class="kat-dot" style="background:var(--ink-faint)"></span>Semua Kategori
          </span>
          <span class="kat-count"><?= $cAll ?></span>
        </a>
        <?php
        $colors2=['#4f6af0','#7a5a8a','#8a6a3a','#3a9e8f','#c05070','#3a7a9a']; $ci2=0;
        foreach($katsArr as $kRow):
          if($kRow['jml']==0) continue;
          $col=$colors2[$ci2%count($colors2)]; $ci2++;
          $isKA=($activeKategori==$kRow['id'])?'active':'';
        ?>
        <a href="?tab=semua&kat=<?= $kRow['id'] ?>" class="sc-kat <?= $isKA ?>">
          <span style="display:flex;align-items:center;gap:6px">
            <span class="kat-dot" style="background:<?= $col ?>"></span>
            <?= htmlspecialchars($kRow['nama_kategori']) ?>
          </span>
          <span class="kat-count"><?= $kRow['jml'] ?></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="sidebar-card">
      <div class="sc-head">⚡ Aksi Cepat</div>
      <div style="padding:6px">
        <a href="berita_tambah.php" class="sc-tab">
          <span><span class="tab-icon">✏️</span> Buat Artikel Baru</span>
        </a>
        <a href="profil.php" class="sc-tab">
          <span><span class="tab-icon">👤</span> Edit Profil</span>
        </a>
        <a href="../index.php" class="sc-tab">
          <span><span class="tab-icon">🏠</span> Lihat Homepage</span>
        </a>
        <a href="?tab=komentar" class="sc-tab <?= $activeTab=='komentar' ? 'active':'' ?>">
          <span><span class="tab-icon">💬</span> Lihat Komentar</span>
          <?php if($cKomen>0): ?>
          <span class="tab-badge" style="background:#791F1F;color:#FCEBEB"><?= $cKomen ?></span>
          <?php endif; ?>
        </a>
      </div>
    </div>
  </aside>

  <main class="db-main">

  <?php if($activeTab == 'komentar'): ?>
    <div class="main-toolbar">
      <h2>Komentar <span>Terbaru</span></h2>
      <div class="toolbar-right"><span class="count-pill"><?= $cKomen ?> komentar</span></div>
    </div>
    <?php
    $artIds = $conn->prepare("SELECT id FROM berita WHERE penulis_id=?");
    $artIds->bind_param("i",$userId); $artIds->execute();
    $artR = $artIds->get_result();
    $ids = []; while($row=$artR->fetch_assoc()) $ids[]=$row['id'];

    if(count($ids)>0):
      $ph = implode(',', array_fill(0,count($ids),'?'));
      $types = str_repeat('i',count($ids));
      $komStmt = $conn->prepare("SELECT km.*, u.nama, b.judul FROM komentar km JOIN users u ON km.user_id=u.id JOIN berita b ON km.berita_id=b.id WHERE km.berita_id IN ($ph) ORDER BY km.created_at DESC LIMIT 20");
      $komStmt->bind_param($types,...$ids);
      $komStmt->execute();
      $komRes = $komStmt->get_result();
    ?>
    <div class="comment-list">
      <?php if($komRes->num_rows>0): while($km=$komRes->fetch_assoc()): ?>
      <div class="comment-row">
        <div class="cr-top">
          <strong class="cr-author">👤 <?= htmlspecialchars($km['nama']) ?></strong>
          <span class="cr-time"><?= date("d M Y · H:i",strtotime($km['created_at'])) ?></span>
        </div>
        <p class="cr-text"><?= htmlspecialchars(substr($km['isi'],0,150)) ?><?= strlen($km['isi'])>150?'...':'' ?></p>
        <span class="cr-art">📰 <?= htmlspecialchars(substr($km['judul'],0,70)) ?>...</span>
      </div>
      <?php endwhile; else: ?>
      <div class="empty-state">
        <div class="es-icon">💬</div>
        <h3>Belum ada komentar</h3>
        <p>Komentar pada artikel Anda akan muncul di sini.</p>
      </div>
      <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
      <div class="es-icon">📝</div>
      <h3>Buat artikel dulu</h3>
      <p>Tulis artikel pertama Anda untuk melihat komentar.</p>
      <a href="berita_tambah.php" class="btn-new">✏️ Buat Artikel</a>
    </div>
    <?php endif; ?>

  <?php else: ?>
    <?php
    $tabTitles=['semua'=>'Semua <span>Artikel</span>','publish'=>'Artikel <span>Diterbitkan</span>','draft'=>'Artikel <span>Draft</span>'];
    $titleHTML = $tabTitles[$activeTab] ?? 'Semua <span>Artikel</span>';
    if($activeKategori>0){
      $katName='';
      foreach($katsArr as $kr){ if($kr['id']==$activeKategori){ $katName=$kr['nama_kategori']; break; } }
      $titleHTML.=' — <span style="color:var(--mauve)">'.htmlspecialchars($katName).'</span>';
    }

    $whereParts = ["b.penulis_id=?"];
    $params = [$userId]; $types = "i";

    if($activeTab=='publish'){
      $whereParts[] = "(COALESCE(b.status,'publish')='publish' OR b.status='')";
    } elseif($activeTab=='draft'){
      $whereParts[] = "b.status='draft'";
    }
    if($activeKategori>0){
      $whereParts[] = "b.kategori_id=?";
      $params[] = $activeKategori; $types.="i";
    }
    $whereSQL = implode(' AND ',$whereParts);

    $cntStmt = $conn->prepare("SELECT COUNT(*) as t FROM berita b WHERE $whereSQL");
    $cntStmt->bind_param($types,...$params); $cntStmt->execute();
    $countTotal = $cntStmt->get_result()->fetch_assoc()['t'];

    $bStmt = $conn->prepare("SELECT b.*, k.nama_kategori FROM berita b LEFT JOIN kategori k ON b.kategori_id=k.id WHERE $whereSQL ORDER BY b.created_at DESC");
    $bStmt->bind_param($types,...$params); $bStmt->execute();
    $beritaResult = $bStmt->get_result();
    ?>

    <div class="main-toolbar">
      <h2><?= $titleHTML ?></h2>
      <div class="toolbar-right">
        <span class="count-pill"><?= $countTotal ?> artikel</span>
        <a href="berita_tambah.php" class="btn-new" style="padding:8px 16px;font-size:13px">+ Baru</a>
      </div>
    </div>

    <?php if($countTotal>0): ?>
    <div class="art-table-wrap">
      <div class="art-table-head col-penulis">
        <div>Artikel</div>
        <div>Kategori</div>
        <div>Status</div>
        <div>Tanggal</div>
        <div>Aksi</div>
      </div>
      <?php while($b=$beritaResult->fetch_assoc()):
        $status  = (!isset($b['status'])||$b['status']==''||$b['status']=='publish') ? 'publish' : 'draft';
        $isDraft = ($status === 'draft');
        $judul_js   = addslashes(htmlspecialchars($b['judul']));
        $thumb_url  = !empty($b['gambar']) ? '../assets/uploads/'.htmlspecialchars($b['gambar']) : '';
      ?>
      <div class="art-row col-penulis">
        <div class="art-info">
          <?php if(!empty($b['gambar'])): ?>
            <img src="../assets/uploads/<?= htmlspecialchars($b['gambar']) ?>" class="art-thumb" alt="">
          <?php else: ?>
            <div class="art-thumb-placeholder">📰</div>
          <?php endif; ?>
          <div class="art-title"><?= htmlspecialchars($b['judul']) ?></div>
        </div>
        <div class="col-kat"><span class="kat-pill"><?= htmlspecialchars($b['nama_kategori']??'Umum') ?></span></div>
        <div class="col-stat">
          <?php if(!$isDraft): ?>
            <span class="status-pill status-publish">✅ Publik</span>
          <?php else: ?>
            <span class="status-pill status-draft">📄 Draft</span>
          <?php endif; ?>
        </div>
        <div class="col-date"><?= date("d M Y",strtotime($b['created_at'])) ?></div>
        <div class="art-actions">
          <?php if($isDraft): ?>
            <a href="publish_berita.php?id=<?= $b['id'] ?>" class="act-btn publish" title="Publikasikan"
               onclick="event.preventDefault(); openPublishModal(this, '<?= $judul_js ?>', '<?= $thumb_url ?>')">Publish</a>
            <span class="act-separator"></span>
          <?php endif; ?>
          <a href="../detail.php?id=<?= $b['id'] ?>" class="act-btn view" title="Lihat" target="_blank">👁</a>
          <a href="edit_berita.php?id=<?= $b['id'] ?>" class="act-btn edit" title="Edit">✏️</a>
          <a href="hapus_berita.php?id=<?= $b['id'] ?>" class="act-btn del" title="Hapus"
             onclick="event.preventDefault(); openHapusModal(this, '<?= $judul_js ?>', '<?= $thumb_url ?>')">🗑</a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
      <div class="es-icon"><?= $activeTab=='draft'?'📄':'📰' ?></div>
      <h3><?= $activeTab=='draft'?'Tidak ada draft':'Belum ada artikel' ?></h3>
      <p><?= $activeTab=='draft'?'Draft yang Anda simpan akan muncul di sini.':'Mulai tulis artikel pertama Anda!' ?></p>
      <a href="berita_tambah.php" class="btn-new" style="margin-top:4px">✏️ Buat Artikel Baru</a>
    </div>
    <?php endif; ?>
  <?php endif; ?>
  </main>
</div>

<?php else: ?>
<div style="text-align:center;max-width:440px;margin:80px auto;padding:48px 32px;background:var(--paper);border:1px solid var(--line);border-radius:var(--r-xl);box-shadow:var(--shadow-md)">
  <div style="font-size:64px;margin-bottom:20px">📖</div>
  <h2 style="font-family:'Playfair Display',serif;font-size:24px;color:var(--ink);margin-bottom:10px">Selamat Datang!</h2>
  <p style="color:var(--ink-muted);font-size:14px;margin-bottom:24px">Anda login sebagai pembaca. Hubungi admin untuk menjadi penulis.</p>
  <a href="../index.php" style="display:inline-flex;align-items:center;gap:8px;background:#444441;color:#F1EFE8;padding:12px 28px;border-radius:var(--r-md);font-weight:700;text-decoration:none;font-size:14px">← Kembali Beranda</a>
</div>
<?php endif; ?>

</div><!-- /.db-wrap -->

<!-- ════════════════════════════════════════
     CUSTOM CONFIRM MODAL HTML
════════════════════════════════════════ -->
<div class="modal-overlay" id="confirmModal">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-icon-wrap" id="modalIconWrap">
        <!-- icon diisi JS -->
      </div>
      <div>
        <p class="modal-title" id="modalTitle"></p>
        <p class="modal-desc"  id="modalDesc"></p>
      </div>
    </div>
    <div class="modal-preview" id="modalPreview" style="display:none">
      <img class="modal-preview-thumb" id="modalThumb" src="" alt="">
      <p class="modal-preview-title" id="modalPreviewTitle"></p>
    </div>
    <div class="modal-divider"></div>
    <div class="modal-actions">
      <button class="modal-btn modal-btn-cancel" onclick="closeModal()">Batal</button>
      <button class="modal-btn" id="modalConfirmBtn" onclick="doConfirm()">Konfirmasi</button>
    </div>
  </div>
</div>

<script>
let _modalTarget = null;

/* Buka modal HAPUS */
function openHapusModal(el, judul, thumb) {
  _modalTarget = el.href;

  document.getElementById('modalTitle').textContent = 'Hapus artikel ini?';
  document.getElementById('modalDesc').textContent  = 'Artikel yang dihapus tidak bisa dikembalikan. Pastikan Anda sudah yakin.';

  const iconWrap = document.getElementById('modalIconWrap');
  iconWrap.className = 'modal-icon-wrap danger';
  iconWrap.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none">
    <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6" stroke="#E24B4A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M10 11v5M14 11v5" stroke="#E24B4A" stroke-width="1.8" stroke-linecap="round"/>
  </svg>`;

  const btn = document.getElementById('modalConfirmBtn');
  btn.textContent = 'Ya, hapus';
  btn.className   = 'modal-btn modal-btn-danger';

  const preview = document.getElementById('modalPreview');
  preview.className = 'modal-preview';
  document.getElementById('modalPreviewTitle').textContent = judul;
  const img = document.getElementById('modalThumb');
  if(thumb) { img.src = thumb; img.style.display = 'block'; }
  else       { img.style.display = 'none'; }
  preview.style.display = 'flex';

  document.getElementById('confirmModal').classList.add('show');
}

/* Buka modal PUBLISH */
function openPublishModal(el, judul, thumb) {
  _modalTarget = el.href;

  document.getElementById('modalTitle').textContent = 'Publikasikan artikel ini?';
  document.getElementById('modalDesc').textContent  = 'Artikel akan langsung bisa dilihat oleh publik.';

  const iconWrap = document.getElementById('modalIconWrap');
  iconWrap.className = 'modal-icon-wrap publish';
  iconWrap.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="none">
    <path d="M12 19V5M5 12l7-7 7 7" stroke="#27500A" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>`;

  const btn = document.getElementById('modalConfirmBtn');
  btn.textContent = 'Ya, publikasikan';
  btn.className   = 'modal-btn modal-btn-publish';

  const preview = document.getElementById('modalPreview');
  preview.className = 'modal-preview pub';
  document.getElementById('modalPreviewTitle').textContent = judul;
  const img = document.getElementById('modalThumb');
  if(thumb) { img.src = thumb; img.style.display = 'block'; }
  else       { img.style.display = 'none'; }
  preview.style.display = 'flex';

  document.getElementById('confirmModal').classList.add('show');
}

function closeModal() {
  document.getElementById('confirmModal').classList.remove('show');
  _modalTarget = null;
}

function doConfirm() {
  if(_modalTarget) window.location.href = _modalTarget;
  closeModal();
}

/* Tutup jika klik luar modal */
document.getElementById('confirmModal').addEventListener('click', function(e) {
  if(e.target === this) closeModal();
});

/* Tutup dengan tombol Escape */
document.addEventListener('keydown', function(e) {
  if(e.key === 'Escape') closeModal();
});
</script>

<?php
/* ════════════════════════════════════════════════════
   renderArticleTable() — untuk panel Admin
════════════════════════════════════════════════════ */
function renderArticleTable($result, $conn, $showPenulis=false){
  if($result->num_rows==0): ?>
  <div class="empty-state">
    <div class="es-icon">📭</div>
    <h3>Belum ada berita</h3>
    <p>Tidak ada artikel yang ditemukan.</p>
  </div>
<?php return; endif;

  $colClass = $showPenulis ? 'col-admin' : 'col-penulis';
?>
<div class="art-table-wrap">
  <div class="art-table-head <?= $colClass ?>">
    <div>Artikel</div>
    <?= $showPenulis ? '<div>Penulis</div>' : '' ?>
    <div>Kategori</div>
    <div>Status</div>
    <div>Tanggal</div>
    <div>Aksi</div>
  </div>
  <?php while($b=$result->fetch_assoc()):
    $status  = (!isset($b['status'])||$b['status']==''||$b['status']=='publish') ? 'publish' : 'draft';
    $isDraft = ($status === 'draft');
    $judul_js  = addslashes(htmlspecialchars($b['judul']));
    $thumb_url = !empty($b['gambar']) ? '../assets/uploads/'.htmlspecialchars($b['gambar']) : '';
  ?>
  <div class="art-row <?= $colClass ?>">
    <div class="art-info">
      <?php if(!empty($b['gambar'])): ?>
        <img src="../assets/uploads/<?= htmlspecialchars($b['gambar']) ?>" class="art-thumb" alt="">
      <?php else: ?>
        <div class="art-thumb-placeholder">📰</div>
      <?php endif; ?>
      <div class="art-title"><?= htmlspecialchars($b['judul']) ?></div>
    </div>
    <?php if($showPenulis): ?>
    <div class="col-penulis-name"><?= htmlspecialchars($b['penulis']??'-') ?></div>
    <?php endif; ?>
    <div class="col-kat"><span class="kat-pill"><?= htmlspecialchars($b['nama_kategori']??'Umum') ?></span></div>
    <div class="col-stat">
      <?php if(!$isDraft): ?>
        <span class="status-pill status-publish">✅ Publik</span>
      <?php else: ?>
        <span class="status-pill status-draft">📄 Draft</span>
      <?php endif; ?>
    </div>
    <div class="col-date"><?= date("d M Y",strtotime($b['created_at'])) ?></div>
    <div class="art-actions">
      <?php if($isDraft): ?>
        <a href="publish_berita.php?id=<?= $b['id'] ?>" class="act-btn publish" title="Publikasikan"
           onclick="event.preventDefault(); openPublishModal(this, '<?= $judul_js ?>', '<?= $thumb_url ?>')">Publish</a>
        <span class="act-separator"></span>
      <?php endif; ?>
      <a href="../detail.php?id=<?= $b['id'] ?>" class="act-btn view" title="Lihat" target="_blank">👁</a>
      <a href="edit_berita.php?id=<?= $b['id'] ?>" class="act-btn edit" title="Edit">✏️</a>
      <a href="hapus_berita.php?id=<?= $b['id'] ?>" class="act-btn del" title="Hapus"
         onclick="event.preventDefault(); openHapusModal(this, '<?= $judul_js ?>', '<?= $thumb_url ?>')">🗑</a>
    </div>
  </div>
  <?php endwhile; ?>
</div>
<?php }

include '../footer.php';
?>
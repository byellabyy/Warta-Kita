<?php
include '../config/koneksi.php';
include '../header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --bg:        #f5f3ef;
  --surface:   #ffffff;
  --surface2:  #faf9f7;
  --border:    #e8e3db;
  --text-hi:   #1a1612;
  --text-mid:  #6b6056;
  --text-lo:   #aca196;
  --accent:    #c8571a;
  --accent2:   #1a6bc8;
  --accent3:   #1a9c6e;
  --gold:      #c89a1a;
  --sh-sm:  0 1px 4px rgba(26,22,18,0.07);
  --sh-md:  0 4px 20px rgba(26,22,18,0.10);
  --sh-lg:  0 12px 48px rgba(26,22,18,0.14);
  --r-lg:20px; --r-md:14px; --r-sm:9px;
  --serif:'Playfair Display',Georgia,serif;
  --sans:'Plus Jakarta Sans',system-ui,sans-serif;
}
body.dark {
  --bg:       #0a1628;
  --surface:  #0f1c2e;
  --surface2: #192840;
  --border:   rgba(255,255,255,0.08);
  --text-hi:  #f0f4ff;
  --text-mid: #8ba5c9;
  --text-lo:  #4e6a8c;
  --sh-sm: 0 1px 4px rgba(0,0,0,0.3);
  --sh-md: 0 4px 20px rgba(0,0,0,0.35);
  --sh-lg: 0 12px 48px rgba(0,0,0,0.5);
}

.db-wrap { background:var(--bg); min-height:100vh; padding:36px 24px 80px; font-family:var(--sans); transition:background 0.35s; position:relative; }
.db-wrap::before { content:''; position:fixed; inset:0; pointer-events:none; z-index:0; background-image: radial-gradient(circle at 15% 20%, rgba(200,87,26,0.05) 0%, transparent 45%), radial-gradient(circle at 85% 75%, rgba(26,107,200,0.05) 0%, transparent 45%); }
.db-inner { max-width:1180px; margin:0 auto; display:flex; flex-direction:column; gap:28px; position:relative; z-index:1; }

/* TOPBAR */
.db-topbar { display:flex; align-items:flex-end; justify-content:space-between; flex-wrap:wrap; gap:16px; padding-bottom:24px; border-bottom:1.5px solid var(--border); }
.db-eyebrow { font-size:11px; font-weight:700; letter-spacing:2.5px; text-transform:uppercase; color:var(--accent); margin-bottom:6px; }
.db-greeting h1 { font-family:var(--serif); font-size:32px; font-weight:700; color:var(--text-hi); line-height:1.1; margin-bottom:6px; }
.db-greeting p  { font-size:13px; color:var(--text-lo); }
.date-chip { display:inline-flex; align-items:center; gap:8px; font-size:12px; font-weight:600; color:var(--text-mid); background:var(--surface); border:1px solid var(--border); border-radius:40px; padding:9px 18px; box-shadow:var(--sh-sm); }

/* TOP ROW */
.top-row { display:grid; grid-template-columns:300px 1fr; gap:22px; align-items:stretch; }

/* PROFILE CARD */
.profile-card { background:var(--surface); border:1px solid var(--border); border-radius:var(--r-lg); box-shadow:var(--sh-md); padding:32px 24px 24px; display:flex; flex-direction:column; align-items:center; text-align:center; position:relative; overflow:hidden; transition:background 0.35s, border 0.35s; }
.profile-card::before { content:''; position:absolute; top:0; left:0; right:0; height:100px; background:linear-gradient(160deg, rgba(200,87,26,0.08), rgba(26,107,200,0.06)); }
.av-frame { position:relative; width:88px; height:88px; margin-bottom:18px; }
.av-frame::before { content:''; position:absolute; inset:-3px; border-radius:50%; background:conic-gradient(var(--accent), var(--gold), var(--accent2), var(--accent3), var(--accent)); animation:ringRotate 8s linear infinite; }
@keyframes ringRotate { to { transform:rotate(360deg); } }
.av-inner { position:absolute; inset:3px; border-radius:50%; background:var(--surface2); display:flex; align-items:center; justify-content:center; font-family:var(--serif); font-size:34px; font-weight:700; color:var(--accent); z-index:1; transition:background 0.35s; }
.profile-name { font-family:var(--serif); font-size:22px; font-weight:600; color:var(--text-hi); margin-bottom:4px; }
.profile-role { font-size:10px; font-weight:700; color:var(--accent3); letter-spacing:2.5px; text-transform:uppercase; margin-bottom:20px; }
.profile-sep  { width:100%; height:1px; background:var(--border); margin-bottom:18px; }
.pinfo-list { width:100%; display:flex; flex-direction:column; gap:12px; text-align:left; }
.pinfo-row  { display:flex; align-items:center; gap:12px; }
.pinfo-ico  { width:34px; height:34px; border-radius:10px; background:var(--surface2); border:1px solid var(--border); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.pinfo-ico i { font-size:12px; color:var(--accent); }
.pinfo-lbl { font-size:9.5px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--text-lo); }
.pinfo-val { font-size:12.5px; font-weight:500; color:var(--text-mid); word-break:break-all; }
.badge-row { display:flex; gap:7px; margin-top:18px; flex-wrap:wrap; justify-content:center; }
.badge { display:inline-flex; align-items:center; gap:4px; font-size:9.5px; font-weight:700; padding:4px 12px; border-radius:20px; letter-spacing:0.5px; text-transform:uppercase; }
.badge-red  { background:rgba(200,87,26,0.1);  color:var(--accent);  border:1px solid rgba(200,87,26,0.2); }
.badge-grn  { background:rgba(26,156,110,0.1); color:var(--accent3); border:1px solid rgba(26,156,110,0.2); }
.badge-gold { background:rgba(200,154,26,0.1); color:var(--gold);    border:1px solid rgba(200,154,26,0.2); }
.edit-btn { margin-top:20px; width:100%; display:flex; align-items:center; justify-content:center; gap:8px; padding:11px 20px; background:linear-gradient(135deg, var(--accent), #a84512); color:#fff; border-radius:var(--r-sm); font-family:var(--sans); font-size:12px; font-weight:700; text-decoration:none; transition:all 0.25s; box-shadow:0 4px 16px rgba(200,87,26,0.28); }
.edit-btn:hover { transform:translateY(-2px); box-shadow:0 8px 28px rgba(200,87,26,0.4); }

/* ── STAT CARDS GRID — all 4 equal ── */
.quick-stats {
  display: grid;
  grid-template-columns: 1fr 1fr;
  grid-template-rows: 1fr 1fr;
  gap: 16px;
}

.stat-card {
  background:var(--surface); border:1px solid var(--border);
  border-radius:var(--r-lg); box-shadow:var(--sh-md);
  padding:22px 20px 20px;
  display:flex; align-items:flex-start; gap:14px;
  text-decoration:none; color:inherit;
  position:relative; overflow:hidden; transition:all 0.25s;
}
.stat-card::after { content:''; position:absolute; bottom:0; left:0; right:0; height:3px; }
.stat-card.s-red::after  { background:linear-gradient(90deg, var(--accent), var(--gold)); }
.stat-card.s-blue::after { background:linear-gradient(90deg, var(--accent2), #0a4a9e); }
.stat-card.s-grn::after  { background:linear-gradient(90deg, var(--accent3), #0e7a55); }
.stat-card.s-gold::after { background:linear-gradient(90deg, var(--gold), var(--accent)); }
.stat-card:hover { transform:translateY(-4px); box-shadow:var(--sh-lg); }

.stat-ico { width:50px; height:50px; border-radius:var(--r-md); display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
.s-red  .stat-ico { background:rgba(200,87,26,0.1);  color:var(--accent); }
.s-blue .stat-ico { background:rgba(26,107,200,0.1); color:var(--accent2); }
.s-grn  .stat-ico { background:rgba(26,156,110,0.1); color:var(--accent3); }
.s-gold .stat-ico { background:rgba(200,154,26,0.12); color:var(--gold); }

.stat-lbl { font-size:9.5px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--text-lo); margin-bottom:4px; }
.stat-num { font-family:var(--serif); font-size:38px; line-height:1; font-weight:700; margin-bottom:4px; }
.s-red  .stat-num { color:var(--accent); }
.s-blue .stat-num { color:var(--accent2); }
.s-grn  .stat-num { color:var(--accent3); }
.s-gold .stat-num { color:var(--gold); }
.stat-sub { font-size:11px; color:var(--text-lo); font-weight:500; display:flex; align-items:center; gap:5px; }
.stat-deco { position:absolute; right:12px; bottom:6px; font-family:var(--serif); font-size:62px; font-weight:700; opacity:0.04; color:var(--text-hi); line-height:1; pointer-events:none; }

/* ── LEVEL MODAL ── */
.level-modal-overlay { display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.55); backdrop-filter:blur(4px); align-items:center; justify-content:center; padding:20px; }
.level-modal-overlay.open { display:flex; }
.level-modal { background:var(--surface); border:1px solid var(--border); border-radius:var(--r-lg); box-shadow:0 24px 80px rgba(0,0,0,0.35); width:100%; max-width:430px; max-height:88vh; overflow-y:auto; animation:modalIn 0.28s cubic-bezier(.22,.68,0,1.2); }
@keyframes modalIn { from{opacity:0;transform:scale(0.92) translateY(20px)} to{opacity:1;transform:scale(1) translateY(0)} }
.lm-head { display:flex; align-items:center; justify-content:space-between; padding:18px 20px 16px; background:var(--surface2); border-bottom:1px solid var(--border); }
.lm-title { font-family:var(--serif); font-size:17px; font-weight:600; color:var(--text-hi); }
.lm-close { width:32px; height:32px; border-radius:50%; background:transparent; border:1px solid var(--border); display:flex; align-items:center; justify-content:center; cursor:pointer; color:var(--text-mid); font-size:14px; transition:all 0.2s; }
.lm-close:hover { background:var(--accent); color:#fff; border-color:var(--accent); }
.lm-current { display:flex; align-items:center; gap:14px; padding:18px 20px 16px; border-bottom:1px solid var(--border); }
.lm-badge { width:56px; height:56px; border-radius:50%; background:rgba(200,154,26,0.12); border:2px solid rgba(200,154,26,0.35); display:flex; align-items:center; justify-content:center; font-size:26px; flex-shrink:0; }
.lm-clbl  { font-size:9.5px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--text-lo); margin-bottom:3px; }
.lm-cname { font-family:var(--serif); font-size:22px; color:var(--gold); line-height:1; margin-bottom:4px; }
.lm-cdesc { font-size:11.5px; color:var(--text-mid); }
.lm-progress { padding:14px 20px; border-bottom:1px solid var(--border); }
.lm-pb-labels { display:flex; justify-content:space-between; font-size:10px; color:var(--text-lo); margin-bottom:6px; }
.lm-pb-track  { height:6px; background:rgba(0,0,0,0.07); border-radius:4px; overflow:hidden; }
body.dark .lm-pb-track { background:rgba(255,255,255,0.08); }
.lm-pb-fill   { height:100%; background:linear-gradient(90deg, var(--gold), var(--accent)); border-radius:4px; }
.lm-levels { padding:14px 20px; display:flex; flex-direction:column; gap:8px; }
.lv-row { display:flex; align-items:center; gap:10px; padding:10px 13px; border-radius:11px; border:1px solid var(--border); transition:background 0.2s; }
.lv-row.active  { background:rgba(200,154,26,0.08); border-color:rgba(200,154,26,0.28); }
.lv-row.done-lv { opacity:0.4; }
.lv-emoji { font-size:18px; width:26px; text-align:center; flex-shrink:0; }
.lv-name  { font-size:12.5px; font-weight:600; color:var(--text-hi); }
.lv-row.done-lv .lv-name { color:var(--text-lo); }
.lv-cond  { font-size:10.5px; color:var(--text-mid); margin-top:1px; }
.lv-tag   { font-size:9px; font-weight:700; padding:3px 9px; border-radius:20px; text-transform:uppercase; letter-spacing:0.4px; flex-shrink:0; }
.tag-current { background:rgba(200,154,26,0.15); color:var(--gold);    border:1px solid rgba(200,154,26,0.3); }
.tag-next    { background:rgba(26,107,200,0.1);  color:var(--accent2); border:1px solid rgba(26,107,200,0.2); }
.tag-done    { background:rgba(26,156,110,0.1);  color:var(--accent3); border:1px solid rgba(26,156,110,0.2); }
.lm-tip { margin:0 20px 18px; padding:12px 14px; border-radius:11px; background:rgba(26,107,200,0.07); border:1px solid rgba(26,107,200,0.18); font-size:12px; color:var(--text-mid); display:flex; gap:9px; align-items:flex-start; line-height:1.55; }
.lm-tip i { color:var(--accent2); margin-top:2px; flex-shrink:0; }
.lm-tip strong { color:var(--accent2); font-weight:600; }

/* PANELS */
.panels-row { display:grid; grid-template-columns:repeat(auto-fit, minmax(420px,1fr)); gap:22px; }
.panel { background:var(--surface); border:1px solid var(--border); border-radius:var(--r-lg); box-shadow:var(--sh-md); overflow:hidden; transition:background 0.35s, border 0.35s; }
.panel-head { display:flex; align-items:center; justify-content:space-between; padding:18px 22px 16px; border-bottom:1px solid var(--border); background:var(--surface2); }
.panel-title { font-family:var(--serif); font-size:16px; font-weight:600; color:var(--text-hi); display:flex; align-items:center; gap:9px; }
.panel-ico { width:30px; height:30px; border-radius:9px; background:rgba(200,87,26,0.1); color:var(--accent); display:flex; align-items:center; justify-content:center; font-size:13px; }
.see-all { font-size:11px; font-weight:700; color:var(--accent); text-decoration:none; padding:5px 14px; border:1px solid rgba(200,87,26,0.25); border-radius:20px; background:rgba(200,87,26,0.07); transition:all 0.2s; }
.see-all:hover { background:var(--accent); color:#fff; border-color:var(--accent); }
.feed-list { max-height:340px; overflow-y:auto; scrollbar-width:thin; scrollbar-color:var(--accent) var(--surface2); }
.feed-item { display:flex; gap:14px; align-items:flex-start; padding:16px 22px; border-bottom:1px solid var(--border); transition:background 0.18s; }
.feed-item:last-child { border-bottom:none; }
.feed-item:hover { background:var(--surface2); }
.feed-num  { font-family:var(--serif); font-size:22px; color:var(--border); line-height:1; min-width:28px; flex-shrink:0; padding-top:1px; font-weight:700; }
.feed-body { flex:1; min-width:0; }
.feed-ttl  { font-size:13px; font-weight:600; color:var(--text-hi); margin-bottom:5px; line-height:1.45; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.feed-ttl a { color:inherit; text-decoration:none; }
.feed-ttl a:hover { color:var(--accent); }
.feed-excerpt { font-size:11.5px; color:var(--text-mid); margin-bottom:8px; font-style:italic; line-height:1.55; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.feed-foot { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
.fm-date { font-size:10px; font-weight:600; color:var(--text-lo); background:var(--surface2); padding:2px 9px; border-radius:8px; border:1px solid var(--border); }
.fm-link { font-size:10.5px; font-weight:700; color:var(--accent2); text-decoration:none; display:flex; align-items:center; gap:4px; transition:opacity 0.2s; }
.fm-link:hover { opacity:0.7; }
.empty-state { padding:50px 20px; text-align:center; }
.empty-state i { font-size:32px; color:var(--border); display:block; margin-bottom:12px; }
.empty-state p { font-size:13px; color:var(--text-lo); }

/* TIMELINE */
.timeline-card { background:var(--surface); border:1px solid var(--border); border-radius:var(--r-lg); box-shadow:var(--sh-md); overflow:hidden; }
.tl-body { padding:24px 26px; }
.tl-item { display:flex; gap:18px; position:relative; }
.tl-item:not(:last-child)::after { content:''; position:absolute; left:17px; top:38px; bottom:0; width:1px; background:var(--border); }
.tl-dot { width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:14px; flex-shrink:0; }
.tl-dot.red  { background:rgba(200,87,26,0.12);  color:var(--accent); }
.tl-dot.blue { background:rgba(26,107,200,0.10); color:var(--accent2); }
.tl-dot.grn  { background:rgba(26,156,110,0.10); color:var(--accent3); }
.tl-dot.gold { background:rgba(200,154,26,0.10); color:var(--gold); }
.tl-content { padding-bottom:26px; flex:1; }
.tl-lbl  { font-size:9.5px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--text-lo); margin-bottom:3px; padding-top:6px; }
.tl-text { font-size:13px; color:var(--text-mid); line-height:1.5; margin-bottom:4px; }
.tl-text a { color:var(--accent); text-decoration:none; font-weight:600; }
.tl-text a:hover { text-decoration:underline; }
.tl-time { font-size:10px; color:var(--text-lo); }

/* FOOTER */
.dash-footer { display:flex; align-items:center; justify-content:center; gap:12px; flex-wrap:wrap; padding-top:12px; border-top:1px solid var(--border); }
.cta-btn { display:inline-flex; align-items:center; gap:8px; padding:12px 26px; border-radius:var(--r-sm); font-family:var(--sans); font-size:12.5px; font-weight:700; text-decoration:none; letter-spacing:0.3px; transition:all 0.25s; }
.cta-primary { background:linear-gradient(135deg, var(--accent), #a84512); color:#fff; box-shadow:0 4px 20px rgba(200,87,26,0.3); }
.cta-primary:hover { transform:translateY(-2px); box-shadow:0 8px 32px rgba(200,87,26,0.4); }
.cta-outline { background:var(--surface); color:var(--text-mid); border:1px solid var(--border); }
.cta-outline:hover { border-color:var(--accent); color:var(--accent); background:rgba(200,87,26,0.05); }

/* ANIMATIONS */
.db-inner > * { animation:slideUp 0.45s cubic-bezier(.22,.68,0,1.2) both; }
.db-inner > *:nth-child(1){animation-delay:.05s} .db-inner > *:nth-child(2){animation-delay:.12s}
.db-inner > *:nth-child(3){animation-delay:.19s} .db-inner > *:nth-child(4){animation-delay:.26s}
.db-inner > *:nth-child(5){animation-delay:.33s} .db-inner > *:nth-child(6){animation-delay:.40s}
@keyframes slideUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }

@media (max-width:980px) { .top-row { grid-template-columns:1fr; } }
@media (max-width:660px) { .panels-row { grid-template-columns:1fr; } .db-wrap { padding:22px 14px 60px; } }
</style>

<?php
$userId        = $_SESSION['user']['id'];
$userName      = $_SESSION['user']['nama'];
$userEmail     = $_SESSION['user']['email'] ?? '-';
$joinDate      = $_SESSION['user']['created_at'] ?? date('Y-m-d');
$namaSingkatan = strtoupper(substr($userName, 0, 1));

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM komentar WHERE user_id = ?");
$stmt->bind_param("i",$userId); $stmt->execute();
$totalKomentar = $stmt->get_result()->fetch_assoc()['total']; $stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM komentar WHERE user_id = ? AND MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())");
$stmt->bind_param("i",$userId); $stmt->execute();
$komentarBulanIni = $stmt->get_result()->fetch_assoc()['total']; $stmt->close();

$recentKomentar = [];
$stmt = $conn->prepare("SELECT b.judul, k.isi, k.created_at, b.id as berita_id FROM komentar k JOIN berita b ON k.berita_id=b.id WHERE k.user_id=? ORDER BY k.created_at DESC LIMIT 5");
$stmt->bind_param("i",$userId); $stmt->execute();
$r = $stmt->get_result(); while($row=$r->fetch_assoc()) $recentKomentar[]=$row; $stmt->close();

$recentReads = [];
$stmt = $conn->prepare("SELECT b.judul, b.created_at, b.id FROM berita b JOIN komentar k ON b.id=k.berita_id WHERE k.user_id=? GROUP BY b.id ORDER BY MAX(k.created_at) DESC LIMIT 5");
$stmt->bind_param("i",$userId); $stmt->execute();
$r = $stmt->get_result(); while($row=$r->fetch_assoc()) $recentReads[]=$row; $stmt->close();

$totalBeritaDibaca = count($recentReads);

if ($totalKomentar >= 20)     { $level='Pro';   $lvE='🏆'; $lvMin=20; $lvNext=null; $lvNN=null; }
elseif ($totalKomentar >= 10) { $level='Aktif'; $lvE='⚡'; $lvMin=10; $lvNext=20;   $lvNN='Pro'; }
elseif ($totalKomentar >= 5)  { $level='Naik';  $lvE='📗'; $lvMin=5;  $lvNext=10;   $lvNN='Aktif'; }
else                          { $level='Baru';  $lvE='🌱'; $lvMin=0;  $lvNext=5;    $lvNN='Naik'; }
$progressPct = $lvNext ? min(100,round(($totalKomentar-$lvMin)/($lvNext-$lvMin)*100)) : 100;
$levels=[
  ['emoji'=>'🌱','name'=>'Baru',  'range'=>'0 – 4 komentar',    'min'=>0,'max'=>4],
  ['emoji'=>'📗','name'=>'Naik',  'range'=>'Mulai 5 komentar',  'min'=>5,'max'=>9],
  ['emoji'=>'⚡','name'=>'Aktif', 'range'=>'Mulai 10 komentar', 'min'=>10,'max'=>19],
  ['emoji'=>'🏆','name'=>'Pro',   'range'=>'Mulai 20 komentar', 'min'=>20,'max'=>null],
];
?>

<div class="db-wrap">
<div class="db-inner">

  <div class="db-topbar">
    <div class="db-greeting">
      <p class="db-eyebrow">✦ Ruang Pembaca</p>
      <h1>Halo, <?= htmlspecialchars(explode(' ',$userName)[0]) ?>!</h1>
      <p>Selamat datang di dashboard pembaca Anda</p>
    </div>
    <div class="date-chip"><i class="fas fa-calendar" style="color:var(--accent);font-size:12px;"></i> <?= date('l, d F Y') ?></div>
  </div>

  <div class="top-row">
    <div class="profile-card">
      <div class="av-frame"><div class="av-inner"><?= $namaSingkatan ?></div></div>
      <h2 class="profile-name"><?= htmlspecialchars($userName) ?></h2>
      <p class="profile-role">✦ Pembaca WartaKita</p>
      <div class="profile-sep"></div>
      <div class="pinfo-list">
        <div class="pinfo-row"><div class="pinfo-ico"><i class="fas fa-envelope"></i></div><div><p class="pinfo-lbl">Email</p><p class="pinfo-val"><?= htmlspecialchars($userEmail) ?></p></div></div>
        <div class="pinfo-row"><div class="pinfo-ico"><i class="fas fa-calendar-alt"></i></div><div><p class="pinfo-lbl">Bergabung Sejak</p><p class="pinfo-val"><?= date('d F Y',strtotime($joinDate)) ?></p></div></div>
        <div class="pinfo-row"><div class="pinfo-ico"><i class="fas fa-comments"></i></div><div><p class="pinfo-lbl">Total Komentar</p><p class="pinfo-val"><?= $totalKomentar ?> komentar</p></div></div>
        <div class="pinfo-row"><div class="pinfo-ico"><i class="fas fa-newspaper"></i></div><div><p class="pinfo-lbl">Artikel Dikunjungi</p><p class="pinfo-val"><?= $totalBeritaDibaca ?> artikel</p></div></div>
        <div class="pinfo-row"><div class="pinfo-ico"><i class="fas fa-medal"></i></div><div><p class="pinfo-lbl">Level</p><p class="pinfo-val"><?= $lvE ?> <?= $level ?></p></div></div>
      </div>
      <div class="badge-row">
        <span class="badge badge-red"><i class="fas fa-star"></i> Pembaca</span>
        <?php if($totalKomentar>=5): ?><span class="badge badge-grn"><i class="fas fa-fire"></i> Aktif</span><?php endif; ?>
        <?php if($totalKomentar>=10): ?><span class="badge badge-gold"><i class="fas fa-trophy"></i> Veteran</span><?php endif; ?>
      </div>
      <a href="edit-profil.php" class="edit-btn"><i class="fas fa-user-edit"></i> Edit Profil &amp; Pengaturan</a>
    </div>

    <div class="quick-stats">
      <a href="riwayat-komentar.php" class="stat-card s-red">
        <div class="stat-ico"><i class="fas fa-comments"></i></div>
        <div><p class="stat-lbl">Total Komentar</p><p class="stat-num"><?= $totalKomentar ?></p><p class="stat-sub"><i class="fas fa-arrow-right" style="font-size:9px;"></i> Sepanjang waktu</p></div>
        <span class="stat-deco"><?= $totalKomentar ?></span>
      </a>
      <a href="riwayat-baca.php" class="stat-card s-blue">
        <div class="stat-ico"><i class="fas fa-book-open"></i></div>
        <div><p class="stat-lbl">Berita Dibaca</p><p class="stat-num"><?= $totalBeritaDibaca ?></p><p class="stat-sub"><i class="fas fa-arrow-right" style="font-size:9px;"></i> Lihat riwayat</p></div>
        <span class="stat-deco"><?= $totalBeritaDibaca ?></span>
      </a>
      <a href="riwayat-komentar.php?bulan=ini" class="stat-card s-grn">
        <div class="stat-ico"><i class="fas fa-pen-alt"></i></div>
        <div><p class="stat-lbl">Komentar Bulan Ini</p><p class="stat-num"><?= $komentarBulanIni ?></p><p class="stat-sub"><i class="fas fa-arrow-right" style="font-size:9px;"></i> <?= date('F Y') ?></p></div>
        <span class="stat-deco"><?= $komentarBulanIni ?></span>
      </a>
      <!-- LEVEL — klik buka modal -->
      <div class="stat-card s-gold" onclick="openLevelModal()" style="cursor:pointer;">
        <div class="stat-ico"><i class="fas fa-medal"></i></div>
        <div>
          <p class="stat-lbl">Level Membaca</p>
          <p class="stat-num" style="font-size:26px;padding-top:6px;"><?= $lvE ?> <?= $level ?></p>
          <p class="stat-sub"><i class="fas fa-chevron-right" style="font-size:9px;"></i> Lihat detail</p>
        </div>
      </div>
    </div>
  </div>

  <div class="panels-row">
    <div class="panel">
      <div class="panel-head">
        <h2 class="panel-title"><span class="panel-ico"><i class="fas fa-comments"></i></span> Komentar Terbaru</h2>
        <a href="riwayat-komentar.php" class="see-all">Lihat Semua →</a>
      </div>
      <div class="feed-list">
        <?php if(count($recentKomentar)>0): foreach($recentKomentar as $i=>$item): ?>
        <div class="feed-item">
          <span class="feed-num"><?= str_pad($i+1,2,'0',STR_PAD_LEFT) ?></span>
          <div class="feed-body">
            <p class="feed-ttl"><?= htmlspecialchars($item['judul']) ?></p>
            <p class="feed-excerpt">"<?= htmlspecialchars(substr($item['isi'],0,110)) ?>…"</p>
            <div class="feed-foot">
              <span class="fm-date"><?= date('d M Y',strtotime($item['created_at'])) ?></span>
              <a href="../detail.php?id=<?= $item['berita_id'] ?>#komentar" class="fm-link">Baca komentar <i class="fas fa-arrow-right" style="font-size:8px;"></i></a>
            </div>
          </div>
        </div>
        <?php endforeach; else: ?>
        <div class="empty-state"><i class="fas fa-comment-slash"></i><p>Belum ada komentar. Mulai berdiskusi!</p></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-head">
        <h2 class="panel-title"><span class="panel-ico" style="background:rgba(26,107,200,0.1);color:var(--accent2);"><i class="fas fa-book-open"></i></span> Riwayat Membaca</h2>
        <a href="riwayat-baca.php" class="see-all" style="color:var(--accent2);border-color:rgba(26,107,200,0.25);background:rgba(26,107,200,0.07);">Lihat Semua →</a>
      </div>
      <div class="feed-list">
        <?php if(count($recentReads)>0): foreach($recentReads as $i=>$item): ?>
        <div class="feed-item">
          <span class="feed-num"><?= str_pad($i+1,2,'0',STR_PAD_LEFT) ?></span>
          <div class="feed-body">
            <p class="feed-ttl"><a href="../detail.php?id=<?= $item['id'] ?>"><?= htmlspecialchars($item['judul']) ?></a></p>
            <div class="feed-foot">
              <span class="fm-date"><?= date('d M Y',strtotime($item['created_at'])) ?></span>
              <a href="../detail.php?id=<?= $item['id'] ?>" class="fm-link" style="color:var(--accent2);">Baca lagi <i class="fas fa-arrow-right" style="font-size:8px;"></i></a>
            </div>
          </div>
        </div>
        <?php endforeach; else: ?>
        <div class="empty-state"><i class="fas fa-book"></i><p>Belum ada riwayat baca.</p></div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="timeline-card">
    <div class="panel-head" style="background:var(--surface2);">
      <h2 class="panel-title"><span class="panel-ico" style="background:rgba(200,154,26,0.1);color:var(--gold);"><i class="fas fa-history"></i></span> Aktivitas Terkini</h2>
    </div>
    <div class="tl-body">
      <?php if(count($recentKomentar)>0):
        $dots=['red','blue','grn','gold','red']; $icons=['fa-comment','fa-book-open','fa-star','fa-comment','fa-book-open'];
        foreach(array_slice($recentKomentar,0,4) as $i=>$item): $d=$dots[$i]; $ic=$icons[$i];
      ?>
      <div class="tl-item">
        <div class="tl-dot <?= $d ?>"><i class="fas <?= $ic ?>"></i></div>
        <div class="tl-content">
          <p class="tl-lbl">Berkomentar di artikel</p>
          <p class="tl-text"><a href="../detail.php?id=<?= $item['berita_id'] ?>#komentar"><?= htmlspecialchars(substr($item['judul'],0,70)) ?><?= strlen($item['judul'])>70?'…':'' ?></a></p>
          <span class="tl-time"><?= date('d M Y, H:i',strtotime($item['created_at'])) ?></span>
        </div>
      </div>
      <?php endforeach; else: ?>
      <div class="empty-state"><i class="fas fa-clock"></i><p>Belum ada aktivitas.</p></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="dash-footer">
    <a href="../index.php" class="cta-btn cta-primary"><i class="fas fa-home"></i> Kembali ke Beranda</a>
    <a href="edit-profil.php" class="cta-btn cta-outline"><i class="fas fa-cog"></i> Pengaturan Akun</a>
    <a href="riwayat-komentar.php" class="cta-btn cta-outline"><i class="fas fa-comments"></i> Semua Komentar</a>
    <a href="riwayat-baca.php" class="cta-btn cta-outline"><i class="fas fa-book"></i> Semua Riwayat</a>
  </div>
</div>
</div>

<!-- LEVEL MODAL -->
<div class="level-modal-overlay" id="levelModal" onclick="closeLevelOnOverlay(event)">
  <div class="level-modal">
    <div class="lm-head">
      <span class="lm-title">🏅 Level Membaca</span>
      <button class="lm-close" onclick="closeLevelModal()"><i class="fas fa-times"></i></button>
    </div>
    <div class="lm-current">
      <div class="lm-badge"><?= $lvE ?></div>
      <div>
        <p class="lm-clbl">Level saat ini</p>
        <p class="lm-cname"><?= $level ?></p>
        <?php if($lvNext!==null): ?><p class="lm-cdesc"><?= $totalKomentar ?> komentar · butuh <?= $lvNext-$totalKomentar ?> lagi</p>
        <?php else: ?><p class="lm-cdesc">Level tertinggi! Kamu luar biasa 🎉</p><?php endif; ?>
      </div>
    </div>
    <?php if($lvNext!==null): ?>
    <div class="lm-progress">
      <div class="lm-pb-labels"><span><?= $totalKomentar ?> komentar</span><span>Target: <?= $lvNext ?> komentar</span></div>
      <div class="lm-pb-track"><div class="lm-pb-fill" style="width:<?= $progressPct ?>%"></div></div>
    </div>
    <?php endif; ?>
    <div class="lm-levels">
      <?php foreach($levels as $lv):
        $isDone=$totalKomentar>($lv['max']??9999); $isCur=$lv['name']===$level;
        $cls=$isCur?'active':($isDone?'done-lv':'');
      ?>
      <div class="lv-row <?= $cls ?>">
        <span class="lv-emoji"><?= $lv['emoji'] ?></span>
        <div style="flex:1;min-width:0;"><p class="lv-name"><?= $lv['name'] ?></p><p class="lv-cond"><?= $lv['range'] ?></p></div>
        <?php if($isCur): ?><span class="lv-tag tag-current">Sekarang</span>
        <?php elseif($isDone): ?><span class="lv-tag tag-done">✓ Tercapai</span>
        <?php else: ?><span class="lv-tag tag-next">Terkunci</span><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if($lvNext!==null): ?>
    <div class="lm-tip"><i class="fas fa-lightbulb"></i><span>Tinggal <strong><?= $lvNext-$totalKomentar ?> komentar lagi</strong> untuk level <strong><?= $lvNN ?></strong>. Baca artikel &amp; ikut diskusi!</span></div>
    <?php else: ?>
    <div class="lm-tip"><i class="fas fa-crown" style="color:var(--gold);"></i><span>Kamu sudah mencapai level <strong>tertinggi</strong>! Terima kasih sudah aktif.</span></div>
    <?php endif; ?>
  </div>
</div>

<script>
function openLevelModal()  { document.getElementById('levelModal').classList.add('open'); document.body.style.overflow='hidden'; }
function closeLevelModal() { document.getElementById('levelModal').classList.remove('open'); document.body.style.overflow=''; }
function closeLevelOnOverlay(e) { if(e.target===document.getElementById('levelModal')) closeLevelModal(); }
document.addEventListener('keydown',e=>{ if(e.key==='Escape') closeLevelModal(); });
</script>

<?php include '../footer.php'; ?>
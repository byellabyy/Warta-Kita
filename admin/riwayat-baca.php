<?php
include '../config/koneksi.php';
include '../header.php';

$userId   = $_SESSION['user']['id'];
$userName = $_SESSION['user']['nama'];
$perPage  = 10;
$page     = max(1,(int)($_GET['page']??1));
$offset   = ($page-1)*$perPage;

$stmtC=$conn->prepare("SELECT COUNT(DISTINCT b.id) as total FROM berita b JOIN komentar k ON b.id=k.berita_id WHERE k.user_id=?");
$stmtC->bind_param("i",$userId); $stmtC->execute();
$totalRows=$stmtC->get_result()->fetch_assoc()['total']; $stmtC->close();
$totalPages=max(1,ceil($totalRows/$perPage));

$reads=[];
$stmt=$conn->prepare("SELECT b.id,b.judul,b.created_at,b.gambar,COUNT(k.id) as jml_komentar,MAX(k.created_at) as last_komentar FROM berita b JOIN komentar k ON b.id=k.berita_id WHERE k.user_id=? GROUP BY b.id ORDER BY last_komentar DESC LIMIT ? OFFSET ?");
$stmt->bind_param("iii",$userId,$perPage,$offset); $stmt->execute();
$r=$stmt->get_result(); while($row=$r->fetch_assoc()) $reads[]=$row; $stmt->close();
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

/* ════════════════════════════
   DARK NAVY PALETTE — unified
   ════════════════════════════ */
:root{
  /* Base layers — all dark navy tones */
  --bg:        #0d1117;   /* page background  */
  --surface:   #161b22;   /* card / panel      */
  --surface2:  #1c2333;   /* inner element     */
  --surface3:  #21283a;   /* hover / subtle    */

  /* Borders */
  --border:    rgba(99,120,160,0.14);
  --border2:   rgba(99,120,160,0.26);

  /* Text */
  --text-1:    #e6edf3;
  --text-2:    #8b949e;
  --text-3:    #484f58;

  /* Accent — amber gold */
  --accent:    #e3a435;
  --accent-dim:rgba(227,164,53,0.10);
  --accent-glow:rgba(227,164,53,0.22);

  /* Danger */
  --red:       #da3633;

  /* Misc */
  --r:         14px;
  --serif:     'Playfair Display', Georgia, serif;
  --sans:      'DM Sans', system-ui, sans-serif;
}

/* ── Page shell ── */
.rb{
  background: var(--bg);
  min-height: 100vh;
  padding: 52px 24px 120px;
  font-family: var(--sans);
  color: var(--text-1);
  position: relative;
}
/* Subtle navy ambient glow — no warm orange bleed */
.rb::before{
  content:'';
  position:fixed; inset:0;
  background:
    radial-gradient(ellipse 55% 35% at 15% 8%,  rgba(56,90,160,0.08) 0%, transparent 65%),
    radial-gradient(ellipse 40% 30% at 85% 88%, rgba(30,60,120,0.06) 0%, transparent 60%);
  pointer-events:none; z-index:0;
}
.rb-inner{ max-width:920px; margin:0 auto; position:relative; z-index:1; }

/* ── Header ── */
.rb-top{
  display:flex; align-items:center; gap:20px;
  margin-bottom:44px; padding-bottom:26px;
  border-bottom:1px solid var(--border);
}
.btn-back{
  display:inline-flex; align-items:center; gap:8px;
  font-size:12px; font-weight:500; letter-spacing:.4px;
  color:var(--text-2); text-decoration:none;
  padding:9px 18px;
  border:1px solid var(--border2); border-radius:40px;
  background:var(--surface2); transition:all .22s;
  white-space:nowrap; flex-shrink:0;
}
.btn-back:hover{ color:var(--accent); border-color:var(--accent); background:var(--accent-dim); }
.rb-eyebrow{
  font-size:10px; font-weight:600; letter-spacing:3px;
  text-transform:uppercase; color:var(--accent); margin-bottom:6px;
}
.rb-title{
  font-family:var(--serif); font-size:27px; font-weight:700;
  color:var(--text-1); line-height:1.15;
}
.rb-sub{ font-size:12px; color:var(--text-3); margin-top:5px; }

/* ════════════════════════════
   STAT CARDS — same navy as articles
   ════════════════════════════ */
.rb-stats{
  display:grid; grid-template-columns:repeat(3,1fr);
  gap:10px; margin-bottom:34px;
}
.stat-card{
  background:var(--surface);          /* same as article cards */
  border:1px solid var(--border);
  border-radius:var(--r);
  padding:22px 20px;
  position:relative; overflow:hidden;
  transition:border-color .22s, transform .22s;
}
.stat-card:hover{ border-color:var(--border2); transform:translateY(-2px); }
/* Top accent line on hover */
.stat-card::before{
  content:''; position:absolute; top:0; left:0; right:0; height:2px;
  background:linear-gradient(90deg, var(--accent), transparent);
  opacity:0; transition:opacity .22s;
}
.stat-card:hover::before{ opacity:1; }
.stat-icon{
  width:30px; height:30px; border-radius:8px;
  background:var(--surface3);
  border:1px solid var(--border);
  display:flex; align-items:center; justify-content:center;
  color:var(--accent); font-size:12px; margin-bottom:14px;
}
.stat-num{
  font-family:var(--serif); font-size:34px; font-weight:700;
  color:var(--text-1); line-height:1; margin-bottom:5px;
}
.stat-lbl{
  font-size:10px; color:var(--text-3);
  text-transform:uppercase; letter-spacing:1.5px; font-weight:500;
}

/* ── Section label ── */
.section-label{
  display:flex; align-items:center; gap:12px; margin-bottom:14px;
}
.section-label h2{
  font-family:var(--serif); font-size:16px; font-weight:600;
  color:var(--text-1); white-space:nowrap;
}
.section-divider{ flex:1; height:1px; background:var(--border); }
.count-pill{
  font-size:10.5px; font-weight:500; color:var(--text-3);
  background:var(--surface2); border:1px solid var(--border);
  padding:3px 11px; border-radius:20px; white-space:nowrap;
}

/* ════════════════════════════
   ARTICLE CARDS — uniform navy
   ════════════════════════════ */
.article-grid{ display:flex; flex-direction:column; gap:10px; }

.article-card{
  display:grid;
  grid-template-columns: 200px 1fr;
  height:148px;                       /* fixed — all cards identical height */
  background:var(--surface);          /* same #161b22 as stat cards */
  border:1px solid var(--border);
  border-radius:var(--r);
  overflow:hidden;
  transition:border-color .22s, box-shadow .22s, transform .22s;
  animation:fadeUp .4s both;
}
.article-card:hover{
  border-color:var(--border2);
  box-shadow:0 8px 28px rgba(0,0,0,0.35);
  transform:translateY(-2px);
}

/* Thumbnail — fixed 200 × 148 */
.ac-thumb{
  width:200px; height:148px;
  position:relative;
  background:var(--surface2);         /* same navy family */
  overflow:hidden; flex-shrink:0;
}
.ac-thumb img{
  position:absolute; inset:0;
  width:100%; height:100%;
  object-fit:cover; display:block;
  transition:transform .5s ease;
}
.article-card:hover .ac-thumb img{ transform:scale(1.07); }

.ac-placeholder{
  width:100%; height:100%;
  display:flex; flex-direction:column;
  align-items:center; justify-content:center; gap:8px;
  color:var(--text-3);
}
.ac-placeholder i{ font-size:22px; }
.ac-placeholder span{ font-size:9px; letter-spacing:1.2px; text-transform:uppercase; }

/* Right-edge fade */
.ac-thumb::after{
  content:''; position:absolute; inset:0;
  background:linear-gradient(90deg, transparent 55%, rgba(22,27,34,0.5));
  pointer-events:none;
}

/* Rank badge */
.ac-rank{
  position:absolute; top:10px; left:10px; z-index:2;
  width:26px; height:26px; border-radius:6px;
  background:rgba(13,17,23,0.75);
  border:1px solid rgba(255,255,255,0.1);
  color:var(--text-1); font-size:11px; font-weight:700;
  display:flex; align-items:center; justify-content:center;
  backdrop-filter:blur(6px);
  font-family:var(--serif);
}
.ac-rank.gold{ background:var(--accent); color:#111; border-color:transparent; }

/* Card body */
.ac-body{
  padding:16px 18px;
  display:flex; flex-direction:column;
  justify-content:space-between;
  overflow:hidden; min-width:0;
}
.ac-top{ display:flex; align-items:center; justify-content:space-between; gap:8px; }
.ac-date{
  font-size:10.5px; color:var(--text-3);
  display:flex; align-items:center; gap:4px;
}
.ac-date i{ font-size:9px; color:var(--accent); opacity:.6; }
.badge-new{
  font-size:8.5px; font-weight:700; letter-spacing:1.5px;
  text-transform:uppercase; color:#fff;
  background:var(--red); padding:2px 8px; border-radius:4px; flex-shrink:0;
}

.ac-title{
  font-family:var(--serif);
  font-size:14.5px; font-weight:600;
  color:var(--text-1); line-height:1.55;
  display:-webkit-box;
  -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
  flex:1; margin:8px 0;
}

.ac-bottom{ display:flex; align-items:center; justify-content:space-between; gap:8px; }
.ac-meta{ display:flex; align-items:center; gap:12px; }
.ac-meta-item{
  display:inline-flex; align-items:center; gap:4px;
  font-size:11px; color:var(--text-3);
}
.ac-meta-item i{ font-size:9.5px; color:var(--accent); opacity:.6; }

.ac-actions{ display:flex; gap:6px; flex-shrink:0; }
.ac-btn{
  display:inline-flex; align-items:center; gap:5px;
  font-size:11px; font-weight:600;
  text-decoration:none;
  padding:6px 13px; border-radius:8px;
  transition:all .18s; white-space:nowrap;
}
.ac-btn.read{
  background:var(--accent); color:#111;
  box-shadow:0 2px 8px var(--accent-glow);
}
.ac-btn.read:hover{ opacity:.85; box-shadow:0 4px 16px var(--accent-glow); }
.ac-btn.cmt{
  border:1px solid var(--border2);
  color:var(--text-2); background:transparent;
}
.ac-btn.cmt:hover{ border-color:var(--accent); color:var(--accent); background:var(--accent-dim); }

/* ── Empty state ── */
.rb-empty{
  text-align:center; padding:100px 24px;
  background:var(--surface); border:1px solid var(--border); border-radius:var(--r);
}
.rb-empty-icon{
  width:64px; height:64px; border-radius:16px;
  background:var(--surface2); border:1px solid var(--border);
  display:flex; align-items:center; justify-content:center;
  font-size:26px; color:var(--accent); margin:0 auto 20px;
}
.rb-empty h3{ font-family:var(--serif); font-size:20px; font-weight:600; color:var(--text-1); margin-bottom:8px; }
.rb-empty p{ font-size:13px; color:var(--text-3); margin-bottom:28px; line-height:1.7; }
.rb-empty a{
  display:inline-flex; align-items:center; gap:8px;
  padding:11px 26px; background:var(--accent);
  color:#111; border-radius:10px; font-size:13px; font-weight:600; text-decoration:none;
}

/* ── Pagination ── */
.rb-pag{ display:flex; justify-content:center; align-items:center; gap:5px; margin-top:32px; }
.pg-btn{
  display:inline-flex; align-items:center; justify-content:center;
  min-width:38px; height:38px; padding:0 10px;
  border-radius:9px; font-size:13px; font-weight:500;
  text-decoration:none;
  border:1px solid var(--border); background:var(--surface); color:var(--text-2);
  transition:all .18s;
}
.pg-btn:hover:not(.disabled):not(.active){ border-color:var(--accent); color:var(--accent); background:var(--accent-dim); }
.pg-btn.active{ background:var(--accent); color:#111; border-color:var(--accent); font-weight:700; }
.pg-btn.disabled{ opacity:.2; pointer-events:none; }
.pg-dots{ color:var(--text-3); font-size:13px; padding:0 4px; }

/* ── Animations ── */
<?php for($i=0;$i<12;$i++): ?>.article-card:nth-child(<?= $i+1 ?>){animation-delay:<?= $i*0.05 ?>s}
<?php endfor; ?>
@keyframes fadeUp{ from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }

/* ── Responsive ── */
@media(max-width:640px){
  .rb{ padding:24px 12px 80px; }
  .rb-title{ font-size:22px; }
  .rb-stats{ gap:7px; }
  .stat-num{ font-size:26px; }
  .stat-card{ padding:16px 14px; }
  .article-card{ grid-template-columns:110px 1fr; height:128px; }
  .ac-thumb{ width:110px; height:128px; }
  .ac-body{ padding:12px 13px; }
  .ac-title{ font-size:13px; }
  .ac-btn.cmt{ display:none; }
}
@media(max-width:420px){
  .article-card{ grid-template-columns:1fr; height:auto; }
  .ac-thumb{ width:100%; height:150px; }
  .rb-stats{ grid-template-columns:repeat(3,1fr); }
}
</style>

<div class="rb">
<div class="rb-inner">

  <!-- Header -->
  <div class="rb-top">
    <a href="dashboard_pembaca.php" class="btn-back">
      <i class="fas fa-arrow-left" style="font-size:10px;"></i> Dashboard
    </a>
    <div class="rb-headline">
      <p class="rb-eyebrow"><i class="fas fa-history" style="font-size:9px;margin-right:4px;"></i>Arsip Bacaan</p>
      <h1 class="rb-title">Riwayat Membaca</h1>
      <p class="rb-sub"><?= htmlspecialchars($userName) ?> &nbsp;&middot;&nbsp; <?= $totalRows ?> artikel telah dibaca</p>
    </div>
  </div>

  <!-- Stats — now same navy surface as cards -->
  <div class="rb-stats">
    <div class="stat-card">
      <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
      <div class="stat-num"><?= $totalRows ?></div>
      <div class="stat-lbl">Total Artikel</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
      <div class="stat-num"><?= $totalPages ?></div>
      <div class="stat-lbl">Halaman</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
      <?php
        $stmtM=$conn->prepare("SELECT COUNT(DISTINCT b.id) as total FROM berita b JOIN komentar k ON b.id=k.berita_id WHERE k.user_id=? AND MONTH(k.created_at)=MONTH(CURDATE()) AND YEAR(k.created_at)=YEAR(CURDATE())");
        $stmtM->bind_param("i",$userId); $stmtM->execute();
        $bulanIni=$stmtM->get_result()->fetch_assoc()['total']; $stmtM->close();
      ?>
      <div class="stat-num"><?= $bulanIni ?></div>
      <div class="stat-lbl">Bulan Ini</div>
    </div>
  </div>

  <!-- Section heading -->
  <div class="section-label">
    <h2>Artikel Dibaca</h2>
    <div class="section-divider"></div>
    <span class="count-pill"><?= $totalRows ?> artikel &middot; Hal <?= $page ?>/<?= $totalPages ?></span>
  </div>

  <!-- Article cards -->
  <?php if(count($reads)>0): ?>
  <div class="article-grid">
    <?php foreach($reads as $idx=>$item):
      $gn      = $offset + $idx + 1;
      $gambar  = $item['gambar'] ?? '';
      $paths   = ['../uploads/'.$gambar,'uploads/'.$gambar,'../../uploads/'.$gambar,'../assets/uploads/'.$gambar,$gambar];
      $finalImg= '';
      foreach($paths as $p){ if(!empty($gambar)&&file_exists($p)){$finalImg=$p;break;} }
      if(empty($finalImg)&&!empty($gambar)) $finalImg='../uploads/'.$gambar;
      $hasImg  = !empty($gambar);
      $isNew   = (strtotime($item['last_komentar']) > strtotime('-7 days'));
    ?>
    <div class="article-card">

      <!-- Thumbnail — locked 200 × 148 -->
      <div class="ac-thumb">
        <?php if($hasImg): ?>
          <img src="<?= htmlspecialchars($finalImg) ?>"
               alt="<?= htmlspecialchars($item['judul']) ?>"
               loading="lazy"
               onerror="this.style.display='none';document.getElementById('ph<?= $gn ?>').style.display='flex';">
          <div id="ph<?= $gn ?>" class="ac-placeholder" style="display:none;">
            <i class="fas fa-newspaper"></i><span>No Image</span>
          </div>
        <?php else: ?>
          <div class="ac-placeholder">
            <i class="fas fa-newspaper"></i><span>No Image</span>
          </div>
        <?php endif; ?>
        <div class="ac-rank <?= $gn<=3?'gold':'' ?>"><?= $gn ?></div>
      </div>

      <!-- Body -->
      <div class="ac-body">
        <div class="ac-top">
          <span class="ac-date">
            <i class="fas fa-calendar-alt"></i>
            <?= date('d M Y', strtotime($item['last_komentar'])) ?>
          </span>
          <?php if($isNew): ?><span class="badge-new">Baru</span><?php endif; ?>
        </div>

        <p class="ac-title"><?= htmlspecialchars($item['judul']) ?></p>

        <div class="ac-bottom">
          <div class="ac-meta">
            <span class="ac-meta-item">
              <i class="fas fa-comment-dots"></i>
              <?= $item['jml_komentar'] ?> komentar
            </span>
            <span class="ac-meta-item">
              <i class="fas fa-clock"></i>
              <?= date('H:i', strtotime($item['last_komentar'])) ?>
            </span>
          </div>
          <div class="ac-actions">
            <a href="../detail.php?id=<?= $item['id'] ?>" class="ac-btn read">
              <i class="fas fa-book-open" style="font-size:9px;"></i> Baca
            </a>
            <a href="../detail.php?id=<?= $item['id'] ?>#komentar" class="ac-btn cmt" title="Lihat komentar">
              <i class="fas fa-comments" style="font-size:9px;"></i>
            </a>
          </div>
        </div>
      </div>

    </div>
    <?php endforeach; ?>
  </div>

  <!-- Pagination -->
  <?php if($totalPages>1): ?>
  <div class="rb-pag">
    <a href="?page=<?= max(1,$page-1) ?>" class="pg-btn <?= $page<=1?'disabled':'' ?>">
      <i class="fas fa-chevron-left" style="font-size:10px;"></i>
    </a>
    <?php
      $range=2;
      for($p=1;$p<=$totalPages;$p++):
        if($p==1||$p==$totalPages||abs($p-$page)<=$range):
    ?>
      <a href="?page=<?= $p ?>" class="pg-btn <?= $p===$page?'active':'' ?>"><?= $p ?></a>
    <?php
        elseif(abs($p-$page)==$range+1): echo '<span class="pg-dots">···</span>';
        endif;
      endfor;
    ?>
    <a href="?page=<?= min($totalPages,$page+1) ?>" class="pg-btn <?= $page>=$totalPages?'disabled':'' ?>">
      <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    </a>
  </div>
  <?php endif; ?>

  <?php else: ?>
  <div class="rb-empty">
    <div class="rb-empty-icon"><i class="fas fa-book-open"></i></div>
    <h3>Belum Ada Riwayat Bacaan</h3>
    <p>Artikel yang kamu baca dan komentari<br>akan muncul di sini secara otomatis.</p>
    <a href="../index.php"><i class="fas fa-newspaper" style="font-size:11px;"></i> Jelajahi Berita</a>
  </div>
  <?php endif; ?>

</div>
</div>

<?php include '../footer.php'; ?>
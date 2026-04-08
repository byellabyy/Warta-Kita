<?php
include '../config/koneksi.php';
include '../header.php';

$userId   = $_SESSION['user']['id'];
$userName = $_SESSION['user']['nama'];

$filterBulan = isset($_GET['bulan']) && $_GET['bulan'] === 'ini';
$perPage = 10;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;

if ($filterBulan) {
  $stmtC = $conn->prepare("SELECT COUNT(*) as total FROM komentar k JOIN berita b ON k.berita_id=b.id WHERE k.user_id=? AND MONTH(k.created_at)=MONTH(CURDATE()) AND YEAR(k.created_at)=YEAR(CURDATE())");
} else {
  $stmtC = $conn->prepare("SELECT COUNT(*) as total FROM komentar k JOIN berita b ON k.berita_id=b.id WHERE k.user_id=?");
}
$stmtC->bind_param("i",$userId); $stmtC->execute();
$totalRows  = $stmtC->get_result()->fetch_assoc()['total']; $stmtC->close();
$totalPages = max(1, ceil($totalRows/$perPage));

$komentar = [];
if ($filterBulan) {
  $stmt = $conn->prepare("SELECT k.id,k.isi,k.created_at,b.id as berita_id,b.judul FROM komentar k JOIN berita b ON k.berita_id=b.id WHERE k.user_id=? AND MONTH(k.created_at)=MONTH(CURDATE()) AND YEAR(k.created_at)=YEAR(CURDATE()) ORDER BY k.created_at DESC LIMIT ? OFFSET ?");
} else {
  $stmt = $conn->prepare("SELECT k.id,k.isi,k.created_at,b.id as berita_id,b.judul FROM komentar k JOIN berita b ON k.berita_id=b.id WHERE k.user_id=? ORDER BY k.created_at DESC LIMIT ? OFFSET ?");
}
$stmt->bind_param("iii",$userId,$perPage,$offset); $stmt->execute();
$r=$stmt->get_result(); while($row=$r->fetch_assoc()) $komentar[]=$row; $stmt->close();
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#f5f3ef;--surface:#ffffff;--surface2:#faf9f7;--border:#e8e3db;
  --text-hi:#1a1612;--text-mid:#6b6056;--text-lo:#aca196;
  --accent:#c8571a;--accent2:#1a6bc8;--accent3:#1a9c6e;--gold:#c89a1a;
  --sh-sm:0 1px 4px rgba(26,22,18,0.07);--sh-md:0 4px 20px rgba(26,22,18,0.10);--sh-lg:0 12px 48px rgba(26,22,18,0.14);
  --r-lg:20px;--r-md:14px;--r-sm:9px;
  --serif:'Playfair Display',Georgia,serif;--sans:'Plus Jakarta Sans',system-ui,sans-serif;
}
body.dark{
  --bg:#0a1628;--surface:#0f1c2e;--surface2:#192840;--border:rgba(255,255,255,0.08);
  --text-hi:#f0f4ff;--text-mid:#8ba5c9;--text-lo:#4e6a8c;
  --sh-sm:0 1px 4px rgba(0,0,0,0.3);--sh-md:0 4px 20px rgba(0,0,0,0.35);--sh-lg:0 12px 48px rgba(0,0,0,0.5);
}

.rk-wrap{background:var(--bg);min-height:100vh;padding:36px 24px 80px;font-family:var(--sans);transition:background 0.35s;position:relative;}
.rk-wrap::before{content:'';position:fixed;inset:0;pointer-events:none;z-index:0;background-image:radial-gradient(circle at 10% 80%, rgba(200,87,26,0.05) 0%, transparent 45%);}
.rk-inner{max-width:860px;margin:0 auto;display:flex;flex-direction:column;gap:26px;position:relative;z-index:1;}

/* ===== HEADER FIX: sejajar kiri ===== */
.rk-header{
  display:flex;
  align-items:center;
  justify-content:flex-start;
  flex-wrap:wrap;
  gap:20px;
  padding-bottom:24px;
  border-bottom:1.5px solid var(--border);
}
.rk-back{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:var(--accent);text-decoration:none;padding:9px 18px;border:1px solid rgba(200,87,26,0.25);border-radius:40px;background:var(--surface);transition:all 0.22s;box-shadow:var(--sh-sm);flex-shrink:0;}
.rk-back:hover{background:var(--accent);color:#fff;border-color:var(--accent);}
.rk-eyebrow{font-size:10.5px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:var(--accent);margin-bottom:5px;}
.rk-head-text h1{font-family:var(--serif);font-size:22px;font-weight:700;color:var(--text-hi);margin-bottom:4px;}
.rk-head-text p{font-size:13px;color:var(--text-lo);}

.filter-bar{display:flex;gap:10px;flex-wrap:wrap;align-items:center;}
.filter-chip{display:inline-flex;align-items:center;gap:7px;font-size:12px;font-weight:700;padding:9px 20px;border-radius:40px;text-decoration:none;border:1.5px solid var(--border);background:var(--surface);color:var(--text-mid);transition:all 0.2s;box-shadow:var(--sh-sm);}
.filter-chip:hover,.filter-chip.active{background:var(--accent);color:#fff;border-color:var(--accent);box-shadow:0 4px 14px rgba(200,87,26,0.28);}
.rk-count-tag{font-size:11.5px;color:var(--text-lo);margin-left:auto;font-weight:500;}

.comment-list{display:flex;flex-direction:column;gap:16px;}
.comment-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);box-shadow:var(--sh-md);overflow:hidden;transition:all 0.25s;animation:fadeUp 0.4s both;}
.comment-card:hover{transform:translateY(-3px);box-shadow:var(--sh-lg);border-color:rgba(200,87,26,0.2);}

.cc-top{display:flex;align-items:center;justify-content:space-between;padding:14px 20px 12px;border-bottom:1px solid var(--border);background:var(--surface2);flex-wrap:wrap;gap:10px;}
.cc-article{display:flex;align-items:center;gap:8px;flex:1;min-width:0;}
.cc-article-ico{width:28px;height:28px;border-radius:8px;background:rgba(200,87,26,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:11px;color:var(--accent);}
.cc-article-link{font-family:var(--serif);font-size:13.5px;font-weight:600;color:var(--text-hi);text-decoration:none;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;transition:color 0.2s;}
.cc-article-link:hover{color:var(--accent);}
.cc-date-tag{font-size:10px;font-weight:700;color:var(--text-lo);background:var(--surface);padding:3px 12px;border-radius:12px;border:1px solid var(--border);flex-shrink:0;}

.cc-body{padding:18px 20px;display:flex;align-items:flex-start;gap:16px;}
.cc-avatar{width:38px;height:38px;border-radius:50%;background:rgba(200,87,26,0.1);border:2px solid rgba(200,87,26,0.15);display:flex;align-items:center;justify-content:center;font-family:var(--serif);font-size:16px;font-weight:700;color:var(--accent);flex-shrink:0;}
.cc-text{font-size:13.5px;color:var(--text-mid);line-height:1.65;flex:1;}

.cc-footer{padding:12px 20px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;}
.cc-view-btn{display:inline-flex;align-items:center;gap:6px;font-size:11.5px;font-weight:700;color:var(--accent3);text-decoration:none;padding:7px 16px;border:1px solid rgba(26,156,110,0.25);border-radius:40px;background:rgba(26,156,110,0.07);transition:all 0.2s;}
.cc-view-btn:hover{background:var(--accent3);color:#fff;border-color:var(--accent3);}

.rk-empty{text-align:center;padding:70px 20px;background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);box-shadow:var(--sh-md);}
.rk-empty i{font-size:48px;color:var(--border);display:block;margin-bottom:16px;}
.rk-empty p{font-size:14px;color:var(--text-lo);}

.rk-pag{display:flex;justify-content:center;align-items:center;gap:7px;flex-wrap:wrap;}
.pg-btn{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;border:1.5px solid var(--border);background:var(--surface);color:var(--text-mid);transition:all 0.2s;}
.pg-btn:hover{border-color:var(--accent);color:var(--accent);}
.pg-btn.active{background:var(--accent);color:#fff;border-color:var(--accent);}
.pg-btn.disabled{opacity:0.3;pointer-events:none;}

<?php for($i=0;$i<10;$i++): ?>.comment-list .comment-card:nth-child(<?= $i+1 ?>){animation-delay:<?= $i*0.06 ?>s;}<?php endfor; ?>
@keyframes fadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
@media(max-width:600px){.rk-wrap{padding:22px 14px 60px;}}
</style>

<div class="rk-wrap">
<div class="rk-inner">

  <div class="rk-header">
    <a href="dashboard_pembaca.php" class="rk-back"><i class="fas fa-arrow-left"></i> Dashboard</a>
    <div class="rk-head-text">
      <p class="rk-eyebrow">✦ Jejak Diskusi</p>
      <h1>💬 Riwayat Komentar</h1>
      <p><?= htmlspecialchars($userName) ?> · <?= $totalRows ?> komentar total</p>
    </div>
  </div>

  <div class="filter-bar">
    <a href="riwayat-komentar.php" class="filter-chip <?= !$filterBulan?'active':'' ?>"><i class="fas fa-list"></i> Semua</a>
    <a href="riwayat-komentar.php?bulan=ini" class="filter-chip <?= $filterBulan?'active':'' ?>"><i class="fas fa-calendar"></i> Bulan Ini</a>
    <span class="rk-count-tag">Menampilkan <?= count($komentar) ?> dari <?= $totalRows ?> komentar</span>
  </div>

  <?php if(count($komentar)>0): ?>
  <div class="comment-list">
    <?php foreach($komentar as $item): ?>
    <div class="comment-card">
      <div class="cc-top">
        <div class="cc-article">
          <div class="cc-article-ico"><i class="fas fa-newspaper"></i></div>
          <a href="../detail.php?id=<?= $item['berita_id'] ?>" class="cc-article-link"><?= htmlspecialchars($item['judul']) ?></a>
        </div>
        <span class="cc-date-tag"><i class="fas fa-clock" style="font-size:9px;margin-right:4px;"></i><?= date('d M Y, H:i',strtotime($item['created_at'])) ?></span>
      </div>
      <div class="cc-body">
        <div class="cc-avatar"><?= strtoupper(substr($userName,0,1)) ?></div>
        <p class="cc-text"><?= nl2br(htmlspecialchars($item['isi'])) ?></p>
      </div>
      <div class="cc-footer">
        <a href="../detail.php?id=<?= $item['berita_id'] ?>#komentar" class="cc-view-btn"><i class="fas fa-external-link-alt"></i> Lihat di Artikel</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <?php if($totalPages>1): ?>
  <div class="rk-pag">
    <a href="?<?= $filterBulan?'bulan=ini&':'' ?>page=<?= max(1,$page-1) ?>" class="pg-btn <?= $page<=1?'disabled':'' ?>"><i class="fas fa-chevron-left"></i></a>
    <?php for($p=1;$p<=$totalPages;$p++): ?><a href="?<?= $filterBulan?'bulan=ini&':'' ?>page=<?= $p ?>" class="pg-btn <?= $p===$page?'active':'' ?>"><?= $p ?></a><?php endfor; ?>
    <a href="?<?= $filterBulan?'bulan=ini&':'' ?>page=<?= min($totalPages,$page+1) ?>" class="pg-btn <?= $page>=$totalPages?'disabled':'' ?>"><i class="fas fa-chevron-right"></i></a>
  </div>
  <?php endif; ?>

  <?php else: ?>
  <div class="rk-empty">
    <i class="fas fa-comment-slash"></i>
    <p><?= $filterBulan?'Belum ada komentar bulan ini.':'Belum ada komentar sama sekali.' ?></p>
  </div>
  <?php endif; ?>

</div>
</div>

<?php include '../footer.php'; ?>
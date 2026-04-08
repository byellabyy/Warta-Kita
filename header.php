<?php 
if(session_status() === PHP_SESSION_NONE) session_start();

$depth = 0;
$path = dirname($_SERVER['PHP_SELF']);
if (strpos($path, '/admin') !== false || strpos($path, '\\admin') !== false) {
    $depth = 1;
} elseif (strpos($path, '/auth') !== false || strpos($path, '\\auth') !== false) {
    $depth = 1;
}
$basePath = $depth > 0 ? '../' : '';

// Deteksi halaman aktif
$currentFile = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>WartaKita - Portal Berita Indonesia</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow+Condensed:wght@600;700;800&family=Playfair+Display:ital,wght@0,700;0,800;1,600&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= $basePath ?>assets/style-dark.css">
<?php if (basename($_SERVER['PHP_SELF']) === 'dashboard.php' || strpos($_SERVER['SCRIPT_NAME'], 'dashboard.php') !== false): ?>
<link rel="stylesheet" href="<?= $basePath ?>assets/dashboard-styles.css">
<?php endif; ?>

<style>
/* ═══════════════════════════════════════
   LOGO STYLE — WartaKita
═══════════════════════════════════════ */
.logo-text {
  font-family: 'Bebas Neue', 'Barlow Condensed', sans-serif;
  font-size: 32px; font-weight: 400;
  letter-spacing: 3px; text-transform: uppercase;
  line-height: 1; color: var(--text-dark);
  text-decoration: none; display: inline-flex; align-items: center; gap: 0;
}
.logo-text .logo-warta { color: var(--text-dark); }
.logo-text .logo-kita  { color: var(--primary); }
.logo-text .logo-dot {
  display: inline-block; width: 7px; height: 7px;
  background: var(--primary); border-radius: 50%;
  margin: 0 3px 2px 3px; flex-shrink: 0;
}

/* ═══════════════════════════════════════
   SECTION HEADER
═══════════════════════════════════════ */
.sec-head {
  display: flex; align-items: center; justify-content: space-between;
  margin: 40px 0 20px; padding-bottom: 14px;
  border-bottom: 1px solid var(--border-light); position: relative;
}
.sec-head::before {
  content: ''; position: absolute; bottom: -1px; left: 0;
  width: 56px; height: 3px; background: var(--primary); border-radius: 2px;
}
.sec-head h2 {
  font-family: 'Barlow Condensed', 'DM Sans', sans-serif;
  font-size: 26px; font-weight: 800; color: var(--text-dark);
  margin: 0; letter-spacing: 1.5px; text-transform: uppercase;
}
.sec-head h2 em { font-style: normal; color: var(--primary); font-weight: 800; }
.sec-badge { display: none !important; }

/* ═══════════════════════════════════════
   NAVBAR USER PROFILE AVATAR
═══════════════════════════════════════ */
.navbar-user-profile {
  display: inline-flex; align-items: center; gap: 8px;
  text-decoration: none; padding: 4px 10px 4px 4px;
  border-radius: 999px; border: 1px solid transparent; transition: all .2s;
}
.navbar-user-profile:hover {
  border-color: var(--primary);
  background: rgba(79, 106, 240, 0.08);
}
.navbar-avatar-img {
  width: 34px; height: 34px; border-radius: 50%;
  object-fit: cover; border: 2px solid var(--primary);
  flex-shrink: 0; display: block;
}
.navbar-avatar-initials {
  width: 34px; height: 34px; border-radius: 50%;
  background: var(--primary); color: #fff;
  display: flex; align-items: center; justify-content: center;
  font-size: 14px; font-weight: 700; flex-shrink: 0;
  border: 2px solid var(--primary); font-family: 'DM Sans', sans-serif;
}
.navbar-user-name {
  font-size: 14px; font-weight: 600;
  color: var(--text-dark); white-space: nowrap;
}
.navbar-user-profile:hover .navbar-user-name { color: var(--primary); }

/* ── Tentang — pemisah tipis sebelum link ── */
.menu-item-tentang {
  position: relative;
  padding-left: 10px;
  margin-left: 4px;
}
.menu-item-tentang::before {
  content: '';
  position: absolute;
  left: 0; top: 50%;
  transform: translateY(-50%);
  width: 1px; height: 14px;
  background: currentColor;
  opacity: .25;
}

/* ═══════════════════════════════════════
   TOMBOL KEMBALI KE BERANDA — dark mode fix
═══════════════════════════════════════ */
.btn-back {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  padding: 14px 28px;
  background: #374151;
  color: #f9fafb !important;
  text-decoration: none;
  border-radius: 10px;
  font-weight: 600;
  font-size: 15px;
  margin-top: 40px;
  transition: background .2s, transform .2s;
  border: 1px solid transparent;
}
.btn-back:hover {
  background: #1f2937;
  transform: translateY(-2px);
}
body.dark .btn-back {
  background: #334155;
  color: #f1f5f9 !important;
  border-color: #475569;
}
body.dark .btn-back:hover {
  background: #475569;
}
</style>

</head>
<body>

<!-- NAVBAR TUNGGAL -->
<nav class="topbar">
  <div class="navbar-container">

    <a class="navbar-brand" href="<?= $basePath ?>index.php">
      <span class="brand-main">Warta</span><span class="brand-highlight">Kita</span><span class="brand-dot">.</span>
    </a>

    <div class="navbar-menu-wrapper">
      <div class="navbar-menu">
        <!-- Beranda -->
        <a href="<?= $basePath ?>index.php"
           class="menu-item <?= ($currentFile === 'index.php' && !isset($_GET['kategori'])) ? 'menu-active' : '' ?>">
          Beranda
        </a>

        <!-- Kategori dinamis dari DB -->
        <?php
        $current_kat  = isset($_GET['kategori']) ? $_GET['kategori'] : '';
        $kategori_nav = @mysqli_query($conn, "SELECT id, nama_kategori FROM kategori ORDER BY id LIMIT 5");
        if($kategori_nav){
          while($kat_nav = mysqli_fetch_assoc($kategori_nav)){
            $active_class = ($current_kat == $kat_nav['id']) ? ' menu-active' : '';
            echo '<a href="' . $basePath . 'index.php?kategori=' . $kat_nav['id'] . '" class="menu-item' . $active_class . '">'
               . htmlspecialchars($kat_nav['nama_kategori']) . '</a>';
          }
        }
        ?>

        <!-- Tentang Kami — nama file: tentang_kami.php -->
        <a href="<?= $basePath ?>tentang_kami.php"
           class="menu-item menu-item-tentang <?= ($currentFile === 'tentang_kami.php') ? 'menu-active' : '' ?>">
          Tentang
        </a>
      </div>
    </div>

    <div class="navbar-search">
      <form action="<?= $basePath ?>index.php" method="GET" class="search-form">
        <input type="text" name="search" class="search-input" placeholder="Cari berita..."
               value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        <button type="submit" class="search-btn">Cari</button>
      </form>
    </div>

    <div class="navbar-actions">
      <button id="themeToggle" class="theme-toggle" title="Mode Gelap">🌙</button>

      <?php if (isset($_SESSION['user'])): ?>
        <?php
          $namaUser = $_SESSION['user']['nama'] ?? 'User';
          $inisial  = strtoupper(mb_substr($namaUser, 0, 1));

          // Ambil foto langsung dari DB agar selalu fresh
          $fotoUser = '';
          if (!empty($conn)) {
            $uid      = intval($_SESSION['user']['id'] ?? 0);
            $resPhoto = mysqli_query($conn, "SELECT foto FROM users WHERE id=$uid LIMIT 1");
            if ($resPhoto && $rowPhoto = mysqli_fetch_assoc($resPhoto)) {
              $fotoUser = trim($rowPhoto['foto'] ?? '');
            }
          }
          if (empty($fotoUser)) $fotoUser = trim($_SESSION['user']['foto'] ?? '');

          // Path lengkap — foto disimpan di assets/uploads/profil/
          $fotoSrc = !empty($fotoUser)
            ? $basePath . 'assets/uploads/profil/' . $fotoUser
            : '';
        ?>

        <!-- Avatar + Nama -->
        <a href="<?= $basePath ?>admin/profil.php" class="navbar-user-profile" title="Lihat Profil">
          <?php if (!empty($fotoSrc)): ?>
            <img src="<?= htmlspecialchars($fotoSrc) ?>"
                 class="navbar-avatar-img"
                 alt="Foto <?= htmlspecialchars($namaUser) ?>"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
            <div class="navbar-avatar-initials" style="display:none"><?= $inisial ?></div>
          <?php else: ?>
            <div class="navbar-avatar-initials"><?= $inisial ?></div>
          <?php endif; ?>
          <span class="navbar-user-name"><?= htmlspecialchars($namaUser) ?></span>
        </a>

        <?php if ($_SESSION['user']['user_type'] == 'Admin' || $_SESSION['user']['user_type'] == 'Penulis'): ?>
          <a class="btn-link" href="<?= $basePath ?>admin/dashboard.php">Dashboard</a>
        <?php else: ?>
          <a class="btn-link" href="<?= $basePath ?>admin/dashboard_pembaca.php">Dashboard</a>
        <?php endif; ?>

        <a class="btn-link btn-logout" href="<?= $basePath ?>auth/logout.php">Logout</a>

      <?php else: ?>
        <a class="btn-link" href="<?= $basePath ?>auth/login.php">Login</a>
        <a class="btn-link btn-register" href="<?= $basePath ?>register.php">Daftar</a>
      <?php endif; ?>
    </div>

  </div>
</nav>

<script src="<?= $basePath ?>assets/theme.js"></script>
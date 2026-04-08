<?php 
if(session_status() === PHP_SESSION_NONE) session_start();

// Get current directory depth
$depth = 0;
$path = dirname($_SERVER['PHP_SELF']);
if (strpos($path, '/admin') !== false || strpos($path, '\\admin') !== false) {
    $depth = 1;
} elseif (strpos($path, '/auth') !== false || strpos($path, '\\auth') !== false) {
    $depth = 1;
}

$basePath = $depth > 0 ? '../' : '';
?>

<!-- Main Navigation -->
<nav class="topbar">
    <div class="navbar-container">
        <a class="navbar-brand" href="<?= $basePath ?>index.php">
            <span class="brand-main">Warta</span><span class="brand-highlight">Kita</span><span class="brand-dot">.</span>
        </a>
        
        <div class="navbar-menu-wrapper">
            <div class="navbar-menu">
                <a href="<?= $basePath ?>index.php" class="menu-item <?= !isset($_GET['kategori']) ? 'menu-active' : '' ?>">Beranda</a>
                <?php
                $current_kat = isset($_GET['kategori']) ? $_GET['kategori'] : '';
                $kategori_nav = @mysqli_query($conn, "SELECT id, nama_kategori FROM kategori ORDER BY id LIMIT 5");
                if($kategori_nav){
                    while($kat_nav = mysqli_fetch_assoc($kategori_nav)){
                        $active_class = ($current_kat == $kat_nav['id']) ? ' menu-active' : '';
                        echo '<a href="' . $basePath . 'index.php?kategori=' . $kat_nav['id'] . '" class="menu-item' . $active_class . '">' . htmlspecialchars($kat_nav['nama_kategori']) . '</a>';
                    }
                }
                ?>
            </div>
        </div>

        <div class="navbar-search">
            <form action="<?= $basePath ?>index.php" method="GET" class="search-form">
                <input type="text" name="search" class="search-input" placeholder="Cari berita..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                <button type="submit" class="search-btn">Cari</button>
            </form>
        </div>

        <div class="navbar-actions">
            <button id="themeToggle" class="theme-toggle" title="Mode Gelap">🌙</button>

            <?php if (isset($_SESSION['user'])): ?>
                <span class="user-name"><?= htmlspecialchars($_SESSION['user']['nama']) ?></span>
                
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


<?php
if(session_status() === PHP_SESSION_NONE) session_start();

// Determine base path
$basePath = '';
$path = dirname($_SERVER['PHP_SELF']);
if (strpos($path, '/admin') !== false || strpos($path, '\\admin') !== false) {
    $basePath = '../';
} elseif (strpos($path, '/auth') !== false || strpos($path, '\\auth') !== false) {
    $basePath = '../';
}
?>

<footer>
    <div class="footer-content">
        <div class="footer-brand">
            <div class="logo">
                <a href="<?= $basePath ?>index.php">Warta<span>Kita</span></a>
            </div>
            <p>Portal berita terpercaya menyajikan informasi terkini dan akurat untuk masyarakat Indonesia dengan integritas tinggi.</p>
        </div>
        
        <div class="footer-column">
            <h4>Kategori</h4>
            <ul>
                <?php
                $kat_footer = $conn->query("SELECT id, nama_kategori FROM kategori ORDER BY id LIMIT 5");
                while($kf = $kat_footer->fetch_assoc()){
                    echo '<li><a href="' . $basePath . 'index.php?kategori=' . $kf['id'] . '">' . htmlspecialchars($kf['nama_kategori']) . '</a></li>';
                }
                ?>
            </ul>
        </div>
        
        <div class="footer-column">
            <h4>Tentang</h4>
            <ul>
                <li><a href="tentang_kami.php">Tentang Kami</a></li>
                <li><a href="#">Redaksi</a></li>
                <li><a href="#">Pedoman Media</a></li>
                <li><a href="#">Kontak</a></li>
            </ul>
        </div>
        
        <div class="footer-column">
            <h4>Ikuti Kami</h4>
            <ul>
                <li><a href="#">Facebook</a></li>
                <li><a href="#">Twitter</a></li>
                <li><a href="#">Instagram</a></li>
                <li><a href="#">YouTube</a></li>
            </ul>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>© <?= date("Y") ?> WartaKita. All rights reserved. | Portal Berita Terpercaya Indonesia</p>
    </div>
</footer>

</body>
</html>


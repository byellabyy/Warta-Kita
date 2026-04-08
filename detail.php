<?php
include 'config/koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Handle comment submission — HARUS sebelum include header.php
if(isset($_POST['komentar']) && isLogin()){
    $isi = trim($_POST['isi_komentar']);
    if($isi !== ''){
        $user_id = $_SESSION['user']['id'];
        $stmt = $conn->prepare("INSERT INTO komentar (berita_id, user_id, isi) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $id, $user_id, $isi);
        if($stmt->execute()){
            header("Location: detail.php?id=$id");
            exit;
        }
    }
}

// Baru include header setelah semua redirect selesai
include 'header.php';

$stmt = $conn->prepare("
    SELECT berita.*, kategori.nama_kategori, users.nama
    FROM berita
    LEFT JOIN kategori ON berita.kategori_id = kategori.id
    LEFT JOIN users ON berita.penulis_id = users.id
    WHERE berita.id=?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if(!$data){
    echo "<div class='container'><div class='no-news-message'><p>🚫 Berita tidak ditemukan</p></div></div>";
    include 'footer.php';
    exit;
}
?>

<div class="container">

    <article class="article-detail">

        <div class="article-header">
            <span class="article-category">
                <?= htmlspecialchars($data['nama_kategori']) ?>
            </span>

            <h1>
                <?= htmlspecialchars($data['judul']) ?>
            </h1>

            <div class="article-meta">
                <span>👤 <?= htmlspecialchars($data['nama']) ?></span>
                <span>📅 <?= date("d M Y", strtotime($data['created_at'])) ?></span>
            </div>
        </div>

        <?php if($data['gambar']) : ?>
        <div class="article-image">
            <img loading="lazy" src="assets/uploads/<?= $data['gambar'] ?>" alt="<?= htmlspecialchars($data['judul']) ?>">
        </div>
        <?php endif; ?>

        <div class="isi-berita">
            <?= nl2br(htmlspecialchars($data['isi'])) ?>
        </div>

    </article>

</div>

<!-- COMMENTS SECTION -->
<div class="container">

    <section class="comments-section">

        <?php
        $komstmt = $conn->prepare("
            SELECT komentar.*, users.nama 
            FROM komentar 
            JOIN users ON komentar.user_id = users.id 
            WHERE komentar.berita_id = ? 
            ORDER BY komentar.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $komstmt->bind_param("iii", $id, $limit, $offset);
        $komstmt->execute();
        $komresult = $komstmt->get_result();

        // Get total comments for pagination
        $total_stmt = $conn->prepare("SELECT COUNT(*) as total FROM komentar WHERE berita_id = ?");
        $total_stmt->bind_param("i", $id);
        $total_stmt->execute();
        $total_comments = $total_stmt->get_result()->fetch_assoc()['total'];
        $total_pages = ceil($total_comments / $limit);
        ?>

        <p class="comments-count">💬 <strong><?= $total_comments ?></strong> Komentar</p>

        <?php if($total_comments > 0): ?>
            <div class="comments-list">
                <?php while($kom = $komresult->fetch_assoc()): ?>
                    <div class="comment">
                        <div class="comment-header">
                            <strong class="comment-author"><?= htmlspecialchars($kom['nama']) ?></strong>
                            <small class="comment-time"><?= date("d M Y • H:i", strtotime($kom['created_at'])) ?></small>
                        </div>
                        <p class="comment-text"><?= nl2br(htmlspecialchars($kom['isi'])) ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="no-comments" style="text-align: center; color: var(--text-base); padding: 20px;">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
        <?php endif; ?>

        <!-- Comments Pagination -->
        <?php if($total_pages > 1): ?>
            <div class="pagination" style="justify-content: center; margin-top: 30px;">
                <?php if($page > 1): ?>
                    <a href="?id=<?= $id ?>&page=<?= $page - 1 ?>" class="page-link">‹ Sebelumnya</a>
                <?php endif; ?>
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?id=<?= $id ?>&page=<?= $i ?>" class="page-link <?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <?php if($page < $total_pages): ?>
                    <a href="?id=<?= $id ?>&page=<?= $page + 1 ?>" class="page-link">Selanjutnya ›</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- COMMENT FORM -->
        <div class="comment-form-section">
            <?php if(isLogin()): ?>
                <h3 class="comment-form-title">Tulis Komentar</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="isi_komentar">Komentar Anda:</label>
                        <textarea id="isi_komentar" name="isi_komentar" placeholder="Bagikan pendapat atau pertanyaan Anda..." rows="4" required></textarea>
                    </div>
                    <div class="form-submit">
                        <button type="submit" name="komentar" class="btn">Kirim Komentar</button>
                    </div>
                </form>
            <?php else: ?>
                <p class="login-message">
                    <a href="auth/login.php" class="login-link">Login</a> terlebih dahulu untuk berkomentar.
                </p>
            <?php endif; ?>
        </div>

    </section>

</div>

<!-- BERITA SERUPA -->
<div class="container">
    <div class="section-header">
        <h2 class="section-title">📰 Berita <span>Serupa</span></h2>
    </div>
    <div class="news-grid">
        <?php
        $related_stmt = $conn->prepare("
            SELECT b.*, k.nama_kategori 
            FROM berita b
            LEFT JOIN kategori k ON b.kategori_id = k.id 
            WHERE b.kategori_id = ? AND b.id != ? 
            ORDER BY b.created_at DESC LIMIT 4
        ");
        $related_stmt->bind_param("ii", $data['kategori_id'], $id);
        $related_stmt->execute();
        $related_result = $related_stmt->get_result();
        if($related_result->num_rows > 0):
            while($related = $related_result->fetch_assoc()):
        ?>
            <a href="detail.php?id=<?= $related['id'] ?>" class="news-card">
                <?php if($related['gambar']): ?>
                <div class="news-card-image">
                    <img src="assets/uploads/<?= $related['gambar'] ?>" alt="<?= htmlspecialchars($related['judul']) ?>">
                    <span class="news-card-category"><?= htmlspecialchars($related['nama_kategori']) ?></span>
                </div>
                <?php endif; ?>
                <div class="news-content">
                    <h3><?= htmlspecialchars($related['judul']) ?></h3>
                    <p><?= substr(strip_tags($related['isi']), 0, 120) ?>...</p>
                    <div class="read-more">Baca →</div>
                </div>
            </a>
        <?php
            endwhile;
        else:
        ?>
            <div class="no-news-message">
                <p>Belum ada berita serupa</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- NAVIGASI ARTIKEL -->
<div class="container">
    <div class="section-header">
        <h2 class="section-title">📄 Artikel <span>Lainnya</span></h2>
    </div>
    <div style="display: flex; gap: 20px; justify-content: center; margin-bottom: 40px;">
        <?php
        // Previous article
        $prev_stmt = $conn->prepare("SELECT id, judul FROM berita WHERE created_at < ? ORDER BY created_at DESC LIMIT 1");
        $prev_stmt->bind_param("s", $data['created_at']);
        $prev_stmt->execute();
        $prev = $prev_stmt->get_result()->fetch_assoc();
        if($prev):
        ?>
        <a href="detail.php?id=<?= $prev['id'] ?>" class="btn btn-secondary" style="flex: 1; text-align: center;">← <?= substr($prev['judul'], 0, 40) ?>...</a>
        <?php endif; ?>

        <?php
        // Next article
        $next_stmt = $conn->prepare("SELECT id, judul FROM berita WHERE created_at > ? ORDER BY created_at ASC LIMIT 1");
        $next_stmt->bind_param("s", $data['created_at']);
        $next_stmt->execute();
        $next = $next_stmt->get_result()->fetch_assoc();
        if($next):
        ?>
        <a href="detail.php?id=<?= $next['id'] ?>" class="btn" style="flex: 1; text-align: center;"><?= substr($next['judul'], 0, 40) ?>... →</a>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
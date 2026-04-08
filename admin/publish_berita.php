<?php
// ── publish_berita.php ──
// Mengubah status artikel dari 'draft' → 'publish'
// Harus dipanggil SEBELUM output HTML apapun
include '../config/koneksi.php';

// Wajib login sebagai penulis atau admin
if(!isLogin() || (!isPenulis() && !isAdmin())) {
    header("Location: ../auth/login.php");
    exit;
}

$id     = isset($_GET['id']) ? intval($_GET['id']) : 0;
$userId = $_SESSION['user']['id'];

if($id <= 0) {
    header("Location: dashboard.php?msg=not_found");
    exit;
}

// Ambil data artikel
$stmt = $conn->prepare("SELECT id, penulis_id, status FROM berita WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$art = $stmt->get_result()->fetch_assoc();

if(!$art) {
    header("Location: dashboard.php?msg=not_found");
    exit;
}

// Hanya pemilik artikel atau admin yang boleh publish
if(!isAdmin() && $art['penulis_id'] != $userId) {
    header("Location: dashboard.php?msg=forbidden");
    exit;
}

// Update status ke publish
$upd = $conn->prepare("UPDATE berita SET status='publish' WHERE id=?");
$upd->bind_param("i", $id);
$upd->execute();

header("Location: dashboard.php?msg=publish_success&tab=publish");
exit;
?>
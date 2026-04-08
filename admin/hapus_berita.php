<?php
include '../config/koneksi.php';
$id = $_GET['id'];

$data = $conn->query("SELECT gambar, penulis_id FROM berita WHERE id=$id")->fetch_assoc();

if(!$data) {
    header("Location: dashboard.php");
    exit;
}

// Cek izin hapus (penulis hanya bisa hapus artikel mereka sendiri)
if(!isAdmin() && $data['penulis_id'] != $_SESSION['user']['id']){
    die("Anda tidak bisa hapus artikel ini!");
}

if(file_exists("../assets/uploads/".$data['gambar']) && $data['gambar']){
    unlink("../assets/uploads/".$data['gambar']);
}

$conn->query("DELETE FROM berita WHERE id=$id");
header("Location: dashboard.php");
?>
<?php
session_start();
include '../config/koneksi.php';

// Simpan halaman sebelumnya SEBELUM apapun
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../index.php';

// Jika belum konfirmasi, tampilkan halaman konfirmasi dulu
if(!isset($_POST['confirm_logout']) && !isset($_POST['cancel_logout'])){
    $nama_user = isset($_SESSION['user']['nama']) ? $_SESSION['user']['nama'] : 'Pengguna';
    $inisial   = strtoupper(mb_substr($nama_user, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Keluar — WartaKita</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Source+Sans+3:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --red: #c0392b; --dark: #111; --mid: #555; --muted: #999;
  --serif: 'Playfair Display', Georgia, serif;
  --sans: 'Source Sans 3', sans-serif;
}
html, body { width: 100%; height: 100%; font-family: var(--sans); overflow: hidden; }
body {
  display: flex; align-items: center; justify-content: center; padding: 24px;
  background: #e8e4df;
}
.fake-bg {
  position: fixed; inset: 0; z-index: 0;
  background:
    repeating-linear-gradient(0deg, transparent, transparent 39px, rgba(0,0,0,0.04) 39px, rgba(0,0,0,0.04) 40px),
    repeating-linear-gradient(90deg, transparent, transparent 79px, rgba(0,0,0,0.03) 79px, rgba(0,0,0,0.03) 80px),
    #ede9e4;
}
.overlay {
  position: fixed; inset: 0; z-index: 10;
  background: rgba(10,8,6,0.55);
  backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
  display: flex; align-items: center; justify-content: center; padding: 24px;
}
.modal {
  background: #fff; border-radius: 24px; padding: 48px 44px 44px;
  max-width: 420px; width: 100%; text-align: center; position: relative;
  animation: popIn .4s cubic-bezier(.34,1.56,.64,1) both;
  box-shadow: 0 0 0 1px rgba(0,0,0,0.06), 0 24px 64px rgba(0,0,0,0.22), 0 8px 24px rgba(0,0,0,0.12);
}
@keyframes popIn {
  from { opacity:0; transform: scale(0.88) translateY(20px); }
  to   { opacity:1; transform: scale(1) translateY(0); }
}
.modal::before {
  content: ''; position: absolute; top: 0; left: 50%; transform: translateX(-50%);
  width: 60px; height: 4px;
  background: linear-gradient(90deg, var(--red), #e05c4e);
  border-radius: 0 0 4px 4px;
}
.avatar {
  width: 68px; height: 68px; border-radius: 50%;
  background: linear-gradient(135deg, #fde8e6, #fcd0cc);
  border: 3px solid #fff;
  box-shadow: 0 0 0 2px rgba(192,57,43,0.2), 0 4px 16px rgba(192,57,43,0.15);
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 22px; position: relative;
  font-family: var(--serif); font-size: 26px; font-weight: 700; color: var(--red);
}
.avatar-badge {
  position: absolute; bottom: 0; right: 0;
  width: 22px; height: 22px; background: var(--red); border-radius: 50%;
  border: 2px solid #fff; display: flex; align-items: center; justify-content: center; font-size: 11px;
}
.brand { font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--muted); margin-bottom: 10px; }
h1 { font-family: var(--serif); font-size: 27px; font-weight: 700; color: var(--dark); line-height: 1.2; margin-bottom: 10px; }
h1 em { font-style: italic; font-weight: 400; color: var(--red); }
.subtitle { font-size: 14.5px; color: var(--mid); font-weight: 300; line-height: 1.7; margin-bottom: 32px; }
.subtitle strong { color: var(--dark); font-weight: 600; }
.divider { height: 1px; background: linear-gradient(90deg, transparent, rgba(0,0,0,0.08), transparent); margin-bottom: 28px; }
.btn-group { display: flex; flex-direction: column; gap: 10px; }
.btn-out {
  width: 100%; padding: 15px;
  background: linear-gradient(135deg, #c0392b 0%, #e05c4e 100%);
  color: #fff; border: none; border-radius: 100px;
  font-family: var(--sans); font-size: 15px; font-weight: 600;
  cursor: pointer; letter-spacing: .3px;
  transition: transform .2s, box-shadow .2s;
  box-shadow: 0 4px 16px rgba(192,57,43,0.35), 0 1px 3px rgba(0,0,0,0.1);
  display: flex; align-items: center; justify-content: center; gap: 8px;
}
.btn-out:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(192,57,43,0.45); }
.btn-out:active { transform: scale(0.98); }
.btn-out svg { width: 17px; height: 17px; flex-shrink: 0; }
.btn-cancel {
  width: 100%; padding: 14px; background: transparent;
  color: var(--mid); border: 1.5px solid rgba(0,0,0,0.12); border-radius: 100px;
  font-family: var(--sans); font-size: 14.5px; font-weight: 500; cursor: pointer;
  transition: all .2s;
}
.btn-cancel:hover { border-color: rgba(0,0,0,0.25); color: var(--dark); background: rgba(0,0,0,0.03); }
.modal-footer { margin-top: 24px; font-size: 12px; color: var(--muted); }
.modal-footer a { color: var(--red); text-decoration: none; }
@media (max-width: 480px) { .modal { padding: 40px 28px 36px; border-radius: 20px; } h1 { font-size: 24px; } }
</style>
</head>
<body>
<div class="fake-bg"></div>
<div class="overlay">
  <div class="modal">
    <div class="avatar">
      <?= $inisial ?>
      <span class="avatar-badge">👋</span>
    </div>
    <p class="brand">WartaKita</p>
    <h1>Yakin mau <em>keluar</em>?</h1>
    <p class="subtitle">
      Sampai jumpa, <strong><?= htmlspecialchars($nama_user) ?></strong>!<br>
      Sesimu akan diakhiri. Kamu bisa login kembali kapan saja.
    </p>
    <div class="divider"></div>
    <form method="POST" action="logout.php">
      <input type="hidden" name="referer" value="<?= htmlspecialchars($referer) ?>">
      <div class="btn-group">
        <button type="submit" name="confirm_logout" class="btn-out">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
          Ya, Keluar Sekarang
        </button>
        <button type="submit" name="cancel_logout" class="btn-cancel">← Batal, Kembali</button>
      </div>
    </form>
    <p class="modal-footer">Butuh bantuan? <a href="mailto:imgurlsgaby@gmail.com">Hubungi kami</a></p>
  </div>
</div>
</body>
</html>
<?php
    exit;
}

// Jika batal
if(isset($_POST['cancel_logout'])){
    $back = isset($_POST['referer']) ? $_POST['referer'] : '../index.php';
    header("Location: $back");
    exit;
}

// Jika konfirmasi logout
if(isset($_POST['confirm_logout'])){
    $back = isset($_POST['referer']) ? $_POST['referer'] : '../index.php';
    $nama = isset($_SESSION['user']['nama']) ? $_SESSION['user']['nama'] : 'Kamu';

    // Simpan pesan toast ke session SEBELUM destroy
    session_write_close();
    session_start();
    $_SESSION['toast'] = [
        'type'    => 'logout',
        'nama'    => $nama,
        'pesan'   => 'Sampai jumpa, ' . $nama . '! Kamu berhasil keluar.',
    ];
    session_write_close();

    // Destroy session user tapi pertahankan session baru untuk toast
    session_start();
    $toast_backup = $_SESSION['toast'];
    session_unset();
    session_destroy();

    // Buat session baru khusus toast
    session_start();
    $_SESSION['toast'] = $toast_backup;

    header("Location: $back");
    exit;
}
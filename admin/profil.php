<?php
include '../config/koneksi.php';
include '../header.php';

if(!isLogin()) {
    header("Location: ../auth/login.php");
    exit;
}

$userId   = $_SESSION['user']['id'];
$userRole = $_SESSION['user']['user_type'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$checkBio  = $conn->query("SHOW COLUMNS FROM users LIKE 'bio'");
$checkFoto = $conn->query("SHOW COLUMNS FROM users LIKE 'foto'");
if($checkBio->num_rows==0)  $conn->query("ALTER TABLE users ADD COLUMN bio TEXT DEFAULT NULL");
if($checkFoto->num_rows==0) $conn->query("ALTER TABLE users ADD COLUMN foto VARCHAR(255) DEFAULT NULL");

$stmt2 = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt2->bind_param("i", $userId);
$stmt2->execute();
$user = $stmt2->get_result()->fetch_assoc();

$stmtArtikel = $conn->prepare("SELECT COUNT(*) as t FROM berita WHERE penulis_id=?");
$stmtArtikel->bind_param("i",$userId); $stmtArtikel->execute();
$cArtikel = $stmtArtikel->get_result()->fetch_assoc()['t'];

$stmtKomen = $conn->prepare("SELECT COUNT(*) as t FROM komentar WHERE user_id=?");
$stmtKomen->bind_param("i",$userId); $stmtKomen->execute();
$cKomen = $stmtKomen->get_result()->fetch_assoc()['t'];

$msg = ''; $msgType = '';

if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['action'])){

  if($_POST['action']=='update_profil'){
    $nama  = trim($_POST['nama']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $bio   = trim($_POST['bio']   ?? '');

    if(empty($nama)||empty($email)){
      $msg='Nama dan email tidak boleh kosong.'; $msgType='error';
    } elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
      $msg='Format email tidak valid.'; $msgType='error';
    } else {
      $cekEmail = $conn->prepare("SELECT id FROM users WHERE email=? AND id!=?");
      $cekEmail->bind_param("si",$email,$userId); $cekEmail->execute();
      if($cekEmail->get_result()->num_rows>0){
        $msg='Email sudah digunakan akun lain.'; $msgType='error';
      } else {
        $fotoNama = $user['foto'] ?? '';
        if(isset($_FILES['foto']) && $_FILES['foto']['error']==0){
          $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
          $maxSize = 2*1024*1024;
          if(!in_array($_FILES['foto']['type'],$allowed)){
            $msg='Format foto harus JPG, PNG, GIF, atau WEBP.'; $msgType='error';
            goto endProcess;
          }
          if($_FILES['foto']['size']>$maxSize){
            $msg='Ukuran foto maksimal 2MB.'; $msgType='error';
            goto endProcess;
          }
          $ext = pathinfo($_FILES['foto']['name'],PATHINFO_EXTENSION);
          $fotoNama = 'user_'.$userId.'_'.time().'.'.$ext;
          $uploadDir = '../assets/uploads/profil/';
          if(!is_dir($uploadDir)) mkdir($uploadDir,0755,true);
          $oldFoto = $user['foto'] ?? '';
          if(!empty($oldFoto) && file_exists($uploadDir.$oldFoto)){
            unlink($uploadDir.$oldFoto);
          }
          move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir.$fotoNama);
        }

        $upStmt = $conn->prepare("UPDATE users SET nama=?, email=?, bio=?, foto=? WHERE id=?");
        $upStmt->bind_param("ssssi",$nama,$email,$bio,$fotoNama,$userId);
        if($upStmt->execute()){
          $_SESSION['user']['nama']  = $nama;
          $_SESSION['user']['email'] = $email;
          $stmt3 = $conn->prepare("SELECT * FROM users WHERE id=?");
          $stmt3->bind_param("i",$userId); $stmt3->execute();
          $user = $stmt3->get_result()->fetch_assoc();
          $msg='Profil berhasil diperbarui!'; $msgType='success';
        } else {
          $msg='Gagal memperbarui profil.'; $msgType='error';
        }
      }
    }
    endProcess:;
  }

  if($_POST['action']=='ganti_password'){
    $pwLama = $_POST['pw_lama']  ?? '';
    $pwBaru = $_POST['pw_baru']  ?? '';
    $pwUlang= $_POST['pw_ulang'] ?? '';

    if(empty($pwLama)||empty($pwBaru)||empty($pwUlang)){
      $msg='Semua kolom password wajib diisi.'; $msgType='error';
    } elseif(!password_verify($pwLama,$user['password'])){
      $msg='Password lama tidak sesuai.'; $msgType='error';
    } elseif(strlen($pwBaru)<6){
      $msg='Password baru minimal 6 karakter.'; $msgType='error';
    } elseif($pwBaru !== $pwUlang){
      $msg='Konfirmasi password tidak cocok.'; $msgType='error';
    } else {
      $hash = password_hash($pwBaru, PASSWORD_DEFAULT);
      $pwStmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
      $pwStmt->bind_param("si",$hash,$userId);
      if($pwStmt->execute()){
        $msg='Password berhasil diubah!'; $msgType='success';
      } else {
        $msg='Gagal mengubah password.'; $msgType='error';
      }
    }
  }
}

$artTerbaru = $conn->prepare("SELECT b.*, k.nama_kategori FROM berita b LEFT JOIN kategori k ON b.kategori_id=k.id WHERE b.penulis_id=? ORDER BY b.created_at DESC LIMIT 5");
$artTerbaru->bind_param("i",$userId); $artTerbaru->execute();
$artResult = $artTerbaru->get_result();
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap');

:root{
  --ink:#1e2530;--ink-soft:#4a5568;--ink-muted:#718096;--ink-faint:#a0aec0;
  --paper:#fff;--paper-2:#f7f8fa;--paper-3:#edf0f4;--line:#e2e8f0;
  --primary:#4f6af0;--primary-lt:#eef1fd;--primary-dk:#3a52d4;
  --teal:#3a9e8f;--teal-lt:#e6f5f3;
  --slate:#5a7a8a;--slate-lt:#ecf2f5;
  --sage:#5a8a6a;--sage-lt:#eaf2ec;
  --mauve:#7a5a8a;--mauve-lt:#f2eef5;
  --warm:#8a6a3a;--warm-lt:#f5f0e8;
  --rose:#c05070;--rose-lt:#faeef2;
  --shadow-sm:0 1px 3px rgba(0,0,0,.06);
  --shadow-md:0 4px 16px rgba(0,0,0,.07);
  --shadow-lg:0 12px 40px rgba(0,0,0,.10);
  --r-sm:6px;--r-md:10px;--r-lg:16px;--r-xl:20px;
}
body.dark{
  --ink:#e2e8f0;--ink-soft:#b0bec5;--ink-muted:#78909c;--ink-faint:#546e7a;
  --paper:#1a2332;--paper-2:#0f1c2d;--paper-3:#253549;--line:#334155;
  --primary-lt:#1e2d50;--teal-lt:#0e2d29;--slate-lt:#1a2a32;
  --sage-lt:#0e2418;--mauve-lt:#201530;--warm-lt:#2a1e0a;--rose-lt:#2d1018;
}

.pf-wrap{max-width:1100px;margin:0 auto;padding:32px 24px 80px;font-family:'DM Sans',sans-serif;}

.pf-back{display:inline-flex;align-items:center;gap:8px;color:var(--ink-muted);font-size:13px;font-weight:600;text-decoration:none;margin-bottom:24px;transition:color .15s;}
.pf-back:hover{color:var(--primary);}

/* ── Hero ── */
.pf-hero{background:var(--paper);border:1px solid var(--line);border-radius:var(--r-xl);overflow:hidden;box-shadow:var(--shadow-md);margin-bottom:28px;}
.pf-hero-banner{height:120px;background:linear-gradient(135deg,#3d5a80 0%,#5a6fa8 50%,#7a6fa8 100%);position:relative;}
.pf-hero-banner::after{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");}

.pf-hero-body{padding:0 28px 28px;display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:16px;}
.pf-avatar-wrap{margin-top:-44px;position:relative;}
.pf-avatar{width:88px;height:88px;border-radius:50%;border:4px solid var(--paper);object-fit:cover;background:var(--paper-3);display:flex;align-items:center;justify-content:center;font-size:36px;box-shadow:var(--shadow-md);}
.pf-avatar-initials{width:88px;height:88px;border-radius:50%;border:4px solid var(--paper);background:linear-gradient(135deg,#4f6af0,#7a6fa8);display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:800;color:#fff;box-shadow:var(--shadow-md);font-family:'Playfair Display',serif;}

.pf-info{flex:1;min-width:200px;padding-top:12px;}
.pf-name{font-family:'Playfair Display',serif;font-size:26px;font-weight:800;color:var(--ink);margin:0 0 4px;}
.pf-role-badge{display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;}
.role-admin  {background:#F1EFE8;color:#2C2C2A;}
.role-penulis{background:#EEEDFE;color:#26215C;}
.role-pembaca{background:#FAEEDA;color:#412402;}
body.dark .role-admin  {background:#2C2C2A;color:#D3D1C7;}
body.dark .role-penulis{background:#26215C;color:#CECBF6;}
body.dark .role-pembaca{background:#412402;color:#FAC775;}
.pf-email{font-size:13px;color:var(--ink-muted);margin-top:6px;}
.pf-joined{font-size:12px;color:var(--ink-faint);margin-top:2px;}

.pf-stats{display:flex;gap:20px;padding-top:20px;flex-wrap:wrap;}
.pf-stat{text-align:center;}
.pf-stat .ps-num{font-family:'Playfair Display',serif;font-size:28px;font-weight:800;color:#444441;display:block;line-height:1;}
body.dark .pf-stat .ps-num{color:#D3D1C7;}
.pf-stat .ps-num.ps-role{color:#3C3489;font-size:18px;padding-top:4px;}
body.dark .pf-stat .ps-num.ps-role{color:#CECBF6;}
.pf-stat .ps-lbl{font-size:11px;color:var(--ink-muted);font-weight:600;margin-top:2px;}

/* ── Alert ── */
.pf-alert{padding:14px 18px;border-radius:var(--r-md);font-size:14px;font-weight:600;margin-bottom:20px;display:flex;align-items:center;gap:10px;}
.pf-alert.success{background:#EAF3DE;color:#27500A;border:1px solid #C0DD97;}
.pf-alert.error  {background:#FCEBEB;color:#791F1F;border:1px solid #F09595;}
body.dark .pf-alert.success{background:#173404;color:#C0DD97;border-color:#27500A;}
body.dark .pf-alert.error  {background:#501313;color:#F09595;border-color:#791F1F;}

/* ── Two column layout ── */
.pf-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;}

/* ── Cards ── */
.pf-card{background:var(--paper);border:1px solid var(--line);border-radius:var(--r-lg);overflow:hidden;box-shadow:var(--shadow-sm);}
.pf-card-head{padding:18px 22px;background:var(--paper-2);border-bottom:1px solid var(--line);}
.pf-card-head h3{font-family:'Playfair Display',serif;font-size:17px;font-weight:800;color:var(--ink);margin:0 0 2px;}
.pf-card-head p{font-size:12px;color:var(--ink-muted);margin:0;}
.pf-card-body{padding:22px;}

/* ── Form ── */
.form-group{margin-bottom:18px;}
.form-group label{display:block;font-size:12px;font-weight:700;color:var(--ink-soft);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;}
.form-group input,
.form-group textarea,
.form-group select{width:100%;padding:11px 14px;border:1.5px solid var(--line);border-radius:var(--r-md);font-size:14px;font-family:'DM Sans',sans-serif;color:var(--ink);background:var(--paper);transition:border-color .2s,box-shadow .2s;outline:none;box-sizing:border-box;}
.form-group input:focus,
.form-group textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px var(--primary-lt);}
.form-group textarea{resize:vertical;min-height:90px;}
.form-group .hint{font-size:11px;color:var(--ink-faint);margin-top:4px;}

/* Foto preview */
.foto-preview-wrap{display:flex;align-items:center;gap:14px;margin-bottom:18px;}
.foto-preview{width:64px;height:64px;border-radius:50%;object-fit:cover;border:2px solid var(--line);background:var(--paper-3);display:flex;align-items:center;justify-content:center;font-size:24px;}
.foto-info{font-size:12px;color:var(--ink-muted);}

/* ── Submit btn netral ── */
.btn-submit{
  display:inline-flex;align-items:center;gap:8px;
  background:#444441;color:#F1EFE8;
  padding:12px 24px;border-radius:var(--r-md);
  font-size:14px;font-weight:700;border:none;cursor:pointer;
  transition:all .2s;font-family:'DM Sans',sans-serif;
  box-shadow:none;
}
.btn-submit:hover{background:#2C2C2A;transform:translateY(-1px);}
.btn-submit.danger{background:#791F1F;color:#FCEBEB;}
.btn-submit.danger:hover{background:#501313;}

body.dark .btn-submit{background:#D3D1C7;color:#2C2C2A;}
body.dark .btn-submit:hover{background:#B4B2A9;}
body.dark .btn-submit.danger{background:#F09595;color:#501313;}
body.dark .btn-submit.danger:hover{background:#F7C1C1;}

/* ── Recent articles ── */
.recent-art-list{display:flex;flex-direction:column;gap:0;}
.ra-item{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--line);}
.ra-item:last-child{border-bottom:none;}
.ra-thumb{width:48px;height:36px;border-radius:var(--r-sm);object-fit:cover;flex-shrink:0;background:var(--paper-3);display:flex;align-items:center;justify-content:center;font-size:16px;}
.ra-body{flex:1;min-width:0;}
.ra-title{font-size:13px;font-weight:600;color:var(--ink);line-height:1.3;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.ra-meta{font-size:11px;color:var(--ink-faint);margin-top:2px;}
.ra-status{font-size:10px;font-weight:700;padding:2px 7px;border-radius:20px;flex-shrink:0;}
.ra-status.pub{background:#EAF3DE;color:#27500A;}
.ra-status.drf{background:#FAEEDA;color:#633806;}
body.dark .ra-status.pub{background:#173404;color:#C0DD97;}
body.dark .ra-status.drf{background:#412402;color:#FAC775;}

/* ── Password strength ── */
.pw-strength{height:4px;border-radius:2px;background:var(--paper-3);margin-top:6px;overflow:hidden;}
.pw-strength-bar{height:100%;border-radius:2px;transition:width .3s,background .3s;width:0%;}

.info-row{display:flex;justify-content:space-between;align-items:center;padding:9px 0;border-bottom:1px solid var(--line);}
.info-row:last-child{border-bottom:none;}

/* ── Quick action links netral ── */
.qa-link{display:flex;align-items:center;gap:10px;padding:11px 14px;border:1px solid var(--line);border-radius:var(--r-md);text-decoration:none;color:var(--ink-soft);font-size:13px;font-weight:600;transition:all .15s;margin-bottom:6px;}
.qa-link:last-child{margin-bottom:0;}
.qa-link:hover.qa-blue  {border-color:#444441;color:#444441;background:#F1EFE8;}
.qa-link:hover.qa-sage  {border-color:#27500A;color:#27500A;background:#EAF3DE;}
.qa-link:hover.qa-mauve {border-color:#3C3489;color:#3C3489;background:#EEEDFE;}
.qa-link:hover.qa-rose  {border-color:#791F1F;color:#791F1F;background:#FCEBEB;}

body.dark .qa-link:hover.qa-blue  {border-color:#D3D1C7;color:#D3D1C7;background:#2C2C2A;}
body.dark .qa-link:hover.qa-sage  {border-color:#C0DD97;color:#C0DD97;background:#173404;}
body.dark .qa-link:hover.qa-mauve {border-color:#CECBF6;color:#CECBF6;background:#26215C;}
body.dark .qa-link:hover.qa-rose  {border-color:#F09595;color:#F09595;background:#501313;}

/* ── Responsive ── */
@media(max-width:768px){
  .pf-grid{grid-template-columns:1fr;}
  .pf-hero-body{flex-direction:column;align-items:flex-start;}
  .pf-stats{gap:14px;}
  .pf-wrap{padding:20px 16px 60px;}
}
</style>

<div class="pf-wrap">

  <a href="dashboard.php" class="pf-back">← Kembali ke Dashboard</a>

  <?php if($msg): ?>
  <div class="pf-alert <?= $msgType ?>">
    <?= $msgType=='success' ? '✅' : '❌' ?> <?= htmlspecialchars($msg) ?>
  </div>
  <?php endif; ?>

  <!-- Hero Card -->
  <div class="pf-hero">
    <div class="pf-hero-banner"></div>
    <div class="pf-hero-body">
      <div style="display:flex;align-items:flex-end;gap:18px;flex-wrap:wrap">
        <div class="pf-avatar-wrap">
          <?php
          $userFoto = $user['foto'] ?? '';
          $fotoPath = '../assets/uploads/profil/'.$userFoto;
          if(!empty($userFoto) && file_exists($fotoPath)):
          ?>
            <img src="<?= htmlspecialchars($fotoPath) ?>" class="pf-avatar" alt="Foto Profil" id="previewImg">
          <?php else:
            $initial = strtoupper(mb_substr($user['nama'],0,1));
          ?>
            <div class="pf-avatar-initials" id="previewImg"><?= $initial ?></div>
          <?php endif; ?>
        </div>
        <div class="pf-info">
          <h2 class="pf-name"><?= htmlspecialchars($user['nama']) ?></h2>
          <?php
            $roleClass=['Admin'=>'role-admin','Penulis'=>'role-penulis','Pembaca'=>'role-pembaca'];
            $roleIcon=['Admin'=>'🔑','Penulis'=>'✍️','Pembaca'=>'📖'];
            $rc = $roleClass[$userRole] ?? 'role-pembaca';
            $ri = $roleIcon[$userRole] ?? '👤';
          ?>
          <span class="pf-role-badge <?= $rc ?>"><?= $ri ?> <?= htmlspecialchars($userRole) ?></span>
          <div class="pf-email">📧 <?= htmlspecialchars($user['email']) ?></div>
          <div class="pf-joined">📅 Bergabung <?= date("d F Y", strtotime($user['created_at'] ?? 'now')) ?></div>
        </div>
      </div>
      <div class="pf-stats">
        <div class="pf-stat">
          <span class="ps-num"><?= $cArtikel ?></span>
          <span class="ps-lbl">Artikel</span>
        </div>
        <div class="pf-stat">
          <span class="ps-num"><?= $cKomen ?></span>
          <span class="ps-lbl">Komentar</span>
        </div>
        <div class="pf-stat">
          <span class="ps-num ps-role"><?= $userRole ?></span>
          <span class="ps-lbl">Role</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Grid -->
  <div class="pf-grid">

    <!-- Kolom Kiri -->
    <div style="display:flex;flex-direction:column;gap:24px">

      <!-- Edit Profil -->
      <div class="pf-card">
        <div class="pf-card-head">
          <h3>✏️ Edit Profil</h3>
          <p>Perbarui informasi akun Anda</p>
        </div>
        <div class="pf-card-body">
          <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update_profil">

            <div class="foto-preview-wrap">
              <?php
              $userFotoEdit = $user['foto'] ?? '';
              if(!empty($userFotoEdit) && file_exists('../assets/uploads/profil/'.$userFotoEdit)): ?>
                <img src="../assets/uploads/profil/<?= htmlspecialchars($userFotoEdit) ?>" class="foto-preview" id="fotoPreview" alt="">
              <?php else: ?>
                <div class="foto-preview" id="fotoPreview"><?= strtoupper(mb_substr($user['nama'],0,1)) ?></div>
              <?php endif; ?>
              <div class="foto-info">
                <div style="font-size:13px;font-weight:600;color:var(--ink)">Foto Profil</div>
                <div>JPG, PNG, WEBP · Maks 2MB</div>
                <label for="fotoInput" style="color:var(--primary);cursor:pointer;font-size:12px;font-weight:700">Ganti Foto →</label>
              </div>
            </div>
            <input type="file" id="fotoInput" name="foto" accept="image/*" style="display:none" onchange="previewFoto(this)">

            <div class="form-group">
              <label>Nama Lengkap *</label>
              <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required placeholder="Nama lengkap Anda">
            </div>
            <div class="form-group">
              <label>Email *</label>
              <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required placeholder="email@contoh.com">
            </div>
            <div class="form-group">
              <label>Bio / Tentang Saya</label>
              <textarea name="bio" placeholder="Ceritakan sedikit tentang diri Anda..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
              <div class="hint">Tampil di halaman profil publik Anda</div>
            </div>
            <button type="submit" class="btn-submit">💾 Simpan Perubahan</button>
          </form>
        </div>
      </div>

      <!-- Ganti Password -->
      <div class="pf-card">
        <div class="pf-card-head">
          <h3>🔐 Ganti Password</h3>
          <p>Disarankan rutin mengganti password</p>
        </div>
        <div class="pf-card-body">
          <form method="POST">
            <input type="hidden" name="action" value="ganti_password">
            <div class="form-group">
              <label>Password Lama *</label>
              <input type="password" name="pw_lama" required placeholder="Masukkan password saat ini" autocomplete="current-password">
            </div>
            <div class="form-group">
              <label>Password Baru *</label>
              <input type="password" name="pw_baru" id="pwBaru" required placeholder="Minimal 6 karakter" autocomplete="new-password" oninput="checkPwStrength(this.value)">
              <div class="pw-strength"><div class="pw-strength-bar" id="pwBar"></div></div>
              <div class="hint" id="pwHint">Masukkan password baru</div>
            </div>
            <div class="form-group">
              <label>Konfirmasi Password Baru *</label>
              <input type="password" name="pw_ulang" required placeholder="Ulangi password baru" autocomplete="new-password">
            </div>
            <button type="submit" class="btn-submit">🔒 Ubah Password</button>
          </form>
        </div>
      </div>

    </div>

    <!-- Kolom Kanan -->
    <div style="display:flex;flex-direction:column;gap:24px">

      <!-- Artikel Terbaru -->
      <?php if($userRole!='Pembaca'): ?>
      <div class="pf-card">
        <div class="pf-card-head">
          <h3>📰 Artikel Terbaru</h3>
          <p>5 artikel terakhir yang Anda tulis</p>
        </div>
        <div class="pf-card-body" style="padding:16px 20px">
          <?php if($artResult->num_rows > 0): ?>
          <div class="recent-art-list">
            <?php while($art = $artResult->fetch_assoc()):
              $artStatus = (!isset($art['status'])||$art['status']==''||$art['status']=='publish') ? 'pub' : 'drf';
              $artStatusLabel = $artStatus=='pub' ? '🟢 Publik' : '📄 Draft';
            ?>
            <div class="ra-item">
              <?php if(!empty($art['gambar'])): ?>
                <img src="../assets/uploads/<?= htmlspecialchars($art['gambar']) ?>" class="ra-thumb" alt="">
              <?php else: ?>
                <div class="ra-thumb">📰</div>
              <?php endif; ?>
              <div class="ra-body">
                <div class="ra-title"><?= htmlspecialchars($art['judul']) ?></div>
                <div class="ra-meta">
                  <?= htmlspecialchars($art['nama_kategori']??'Umum') ?> ·
                  <?= date("d M Y", strtotime($art['created_at'])) ?>
                </div>
              </div>
              <span class="ra-status <?= $artStatus ?>"><?= $artStatusLabel ?></span>
            </div>
            <?php endwhile; ?>
          </div>
          <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--line)">
            <a href="dashboard.php" style="font-size:13px;font-weight:700;color:var(--primary);text-decoration:none">Lihat semua artikel →</a>
          </div>
          <?php else: ?>
          <div style="text-align:center;padding:28px 0">
            <div style="font-size:36px;margin-bottom:8px">📝</div>
            <div style="font-size:14px;color:var(--ink-muted)">Belum ada artikel</div>
            <a href="berita_tambah.php" style="display:inline-block;margin-top:12px;background:#444441;color:#F1EFE8;padding:8px 18px;border-radius:var(--r-md);font-size:13px;font-weight:700;text-decoration:none">✏️ Buat Artikel</a>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- Info Akun -->
      <div class="pf-card">
        <div class="pf-card-head">
          <h3>ℹ️ Info Akun</h3>
          <p>Detail informasi akun Anda</p>
        </div>
        <div class="pf-card-body">
          <?php
          $infos = [
            ['ID Akun',       '#'.$user['id'],                                    '🆔'],
            ['Username',      $user['nama'],                                       '👤'],
            ['Email',         $user['email'],                                      '📧'],
            ['Role',          $userRole,                                           '🎭'],
            ['Status',        'Aktif',                                             '✅'],
            ['Bergabung',     date("d F Y",strtotime($user['created_at']??'now')), '📅'],
            ['Terakhir Login', date("d M Y · H:i"),                               '🕐'],
          ];
          foreach($infos as [$label,$val,$ico]): ?>
          <div class="info-row">
            <span style="font-size:12px;color:var(--ink-muted);font-weight:600"><?= $ico ?> <?= $label ?></span>
            <span style="font-size:13px;font-weight:600;color:var(--ink)"><?= htmlspecialchars($val) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Aksi Cepat -->
      <div class="pf-card">
        <div class="pf-card-head">
          <h3>⚡ Aksi Cepat</h3>
        </div>
        <div class="pf-card-body">
          <a href="dashboard.php" class="qa-link qa-blue">📊 <span>Dashboard</span></a>
          <?php if($userRole!='Pembaca'): ?>
          <a href="berita_tambah.php" class="qa-link qa-sage">✏️ <span>Buat Artikel Baru</span></a>
          <?php endif; ?>
          <a href="../index.php" class="qa-link qa-mauve">🏠 <span>Kembali ke Homepage</span></a>
          <a href="../auth/logout.php" class="qa-link qa-rose">🚪 <span>Logout</span></a>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
function previewFoto(input){
  if(input.files && input.files[0]){
    const reader = new FileReader();
    reader.onload = e => {
      const prev = document.getElementById('fotoPreview');
      if(prev){
        const img = document.createElement('img');
        img.src = e.target.result;
        img.className = 'foto-preview';
        img.id = 'fotoPreview';
        img.alt = '';
        prev.replaceWith(img);
      }
      const heroAvatar = document.getElementById('previewImg');
      if(heroAvatar){
        const heroImg = document.createElement('img');
        heroImg.src = e.target.result;
        heroImg.className = heroAvatar.className;
        heroImg.id = 'previewImg';
        heroImg.alt = '';
        heroAvatar.replaceWith(heroImg);
      }
    };
    reader.readAsDataURL(input.files[0]);
  }
}

function checkPwStrength(val){
  const bar  = document.getElementById('pwBar');
  const hint = document.getElementById('pwHint');
  if(!bar) return;
  let score = 0;
  if(val.length >= 6)  score++;
  if(val.length >= 10) score++;
  if(/[A-Z]/.test(val)) score++;
  if(/[0-9]/.test(val)) score++;
  if(/[^A-Za-z0-9]/.test(val)) score++;

  const levels = [
    {w:'0%',   bg:'',        label:'Masukkan password baru'},
    {w:'20%',  bg:'#791F1F', label:'Sangat lemah'},
    {w:'40%',  bg:'#633806', label:'Lemah'},
    {w:'60%',  bg:'#3B6D11', label:'Cukup'},
    {w:'80%',  bg:'#27500A', label:'Kuat'},
    {w:'100%', bg:'#173404', label:'Sangat kuat 💪'},
  ];
  const lv = levels[Math.min(score, levels.length-1)];
  bar.style.width = lv.w;
  bar.style.background = lv.bg;
  hint.textContent = lv.label;
}
</script>

<?php include '../footer.php'; ?>
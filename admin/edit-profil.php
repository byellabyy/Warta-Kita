<?php
include '../config/koneksi.php';
include '../header.php';

$userId    = $_SESSION['user']['id'];
$userName  = $_SESSION['user']['nama'];
$userEmail = $_SESSION['user']['email'] ?? '';
$success   = '';
$error     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  if ($action === 'update_profil') {
    $namaBaru  = trim($_POST['nama']  ?? '');
    $emailBaru = trim($_POST['email'] ?? '');
    if ($namaBaru===''||$emailBaru==='') { $error='Nama dan email tidak boleh kosong.'; }
    elseif (!filter_var($emailBaru,FILTER_VALIDATE_EMAIL)) { $error='Format email tidak valid.'; }
    else {
      $s=$conn->prepare("SELECT id FROM users WHERE email=? AND id!=?");
      $s->bind_param("si",$emailBaru,$userId); $s->execute();
      if ($s->get_result()->num_rows>0) { $error='Email sudah digunakan akun lain.'; }
      else {
        $u=$conn->prepare("UPDATE users SET nama=?,email=? WHERE id=?");
        $u->bind_param("ssi",$namaBaru,$emailBaru,$userId);
        if ($u->execute()) { $_SESSION['user']['nama']=$namaBaru; $_SESSION['user']['email']=$emailBaru; $userName=$namaBaru; $userEmail=$emailBaru; $success='Profil berhasil diperbarui.'; }
        else { $error='Gagal memperbarui profil.'; }
        $u->close();
      }
      $s->close();
    }
  }
  if ($action === 'ganti_password') {
    $passLama=$_POST['password_lama']??''; $passBaru=$_POST['password_baru']??''; $passUlang=$_POST['password_ulang']??'';
    if ($passLama===''||$passBaru===''||$passUlang==='') { $error='Semua field password harus diisi.'; }
    elseif (strlen($passBaru)<6) { $error='Password baru minimal 6 karakter.'; }
    elseif ($passBaru!==$passUlang) { $error='Konfirmasi password tidak cocok.'; }
    else {
      $sp=$conn->prepare("SELECT password FROM users WHERE id=?");
      $sp->bind_param("i",$userId); $sp->execute();
      $hashLama=$sp->get_result()->fetch_assoc()['password']; $sp->close();
      if (!password_verify($passLama,$hashLama)) { $error='Password lama tidak sesuai.'; }
      else {
        $hashBaru=password_hash($passBaru,PASSWORD_DEFAULT);
        $up=$conn->prepare("UPDATE users SET password=? WHERE id=?");
        $up->bind_param("si",$hashBaru,$userId);
        $success=$up->execute()?'Password berhasil diperbarui.':'Gagal memperbarui password.'; $up->close();
      }
    }
  }
}

$namaSingkatan = strtoupper(substr($userName,0,1));
$joinDate      = $_SESSION['user']['created_at'] ?? date('Y-m-d');
$stmt=$conn->prepare("SELECT COUNT(*) as total FROM komentar WHERE user_id=?");
$stmt->bind_param("i",$userId); $stmt->execute();
$totalKomentar=$stmt->get_result()->fetch_assoc()['total']; $stmt->close();
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#f5f3ef;--surface:#ffffff;--surface2:#faf9f7;--border:#e8e3db;
  --text-hi:#1a1612;--text-mid:#6b6056;--text-lo:#aca196;
  --accent:#c8571a;--accent2:#1a6bc8;--accent3:#1a9c6e;--gold:#c89a1a;
  --rose:#c81a3a;--green:#16a34a;
  --sh-sm:0 1px 4px rgba(26,22,18,0.07);--sh-md:0 4px 20px rgba(26,22,18,0.10);--sh-lg:0 12px 48px rgba(26,22,18,0.14);
  --r-lg:20px;--r-md:14px;--r-sm:9px;
  --serif:'Playfair Display',Georgia,serif;--sans:'Plus Jakarta Sans',system-ui,sans-serif;
}
body.dark{
  --bg:#0a1628;--surface:#0f1c2e;--surface2:#192840;--border:rgba(255,255,255,0.08);
  --text-hi:#f0f4ff;--text-mid:#8ba5c9;--text-lo:#4e6a8c;
  --green:#22c55e;--rose:#f0607a;
  --sh-sm:0 1px 4px rgba(0,0,0,0.3);--sh-md:0 4px 20px rgba(0,0,0,0.35);--sh-lg:0 12px 48px rgba(0,0,0,0.5);
}

.ep-wrap{background:var(--bg);min-height:100vh;padding:36px 24px 80px;font-family:var(--sans);transition:background 0.35s;position:relative;}
.ep-wrap::before{content:'';position:fixed;inset:0;pointer-events:none;z-index:0;background-image:radial-gradient(circle at 90% 20%,rgba(200,87,26,0.05) 0%,transparent 45%),radial-gradient(circle at 10% 80%,rgba(26,107,200,0.04) 0%,transparent 45%);}
.ep-inner{max-width:980px;margin:0 auto;display:flex;flex-direction:column;gap:26px;position:relative;z-index:1;}

/* ===== HEADER FIX: sejajar kiri ===== */
.ep-header{
  display:flex;
  align-items:center;
  justify-content:flex-start;
  flex-wrap:wrap;
  gap:20px;
  padding-bottom:24px;
  border-bottom:1.5px solid var(--border);
}
.ep-back{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:var(--accent);text-decoration:none;padding:9px 18px;border:1px solid rgba(200,87,26,0.25);border-radius:40px;background:var(--surface);transition:all 0.22s;box-shadow:var(--sh-sm);flex-shrink:0;}
.ep-back:hover{background:var(--accent);color:#fff;border-color:var(--accent);}
.ep-eyebrow{font-size:10.5px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:var(--accent);margin-bottom:5px;}
.ep-head-text h1{font-family:var(--serif);font-size:22px;font-weight:700;color:var(--text-hi);margin-bottom:4px;}
.ep-head-text p{font-size:13px;color:var(--text-lo);}

.ep-alert{padding:16px 20px;border-radius:var(--r-md);font-size:13.5px;font-weight:600;display:flex;align-items:center;gap:12px;}
.ep-alert.success{background:rgba(22,163,74,0.1);color:var(--green);border:1px solid rgba(22,163,74,0.25);}
.ep-alert.error{background:rgba(200,26,58,0.08);color:var(--rose);border:1px solid rgba(200,26,58,0.22);}

.ep-layout{display:grid;grid-template-columns:268px 1fr;gap:22px;align-items:start;}

/* Profile preview */
.profile-preview{background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);box-shadow:var(--sh-md);padding:30px 22px 24px;display:flex;flex-direction:column;align-items:center;text-align:center;position:relative;overflow:hidden;transition:background 0.35s,border 0.35s;}
.profile-preview::before{content:'';position:absolute;top:0;left:0;right:0;height:90px;background:linear-gradient(160deg,rgba(200,87,26,0.08),rgba(26,107,200,0.06));}
.pp-av-frame{position:relative;width:86px;height:86px;margin-bottom:16px;}
.pp-av-frame::before{content:'';position:absolute;inset:-3px;border-radius:50%;background:conic-gradient(var(--accent),var(--gold),var(--accent2),var(--accent3),var(--accent));animation:spin 8s linear infinite;}
@keyframes spin{to{transform:rotate(360deg)}}
.pp-av-inner{position:absolute;inset:3px;border-radius:50%;background:var(--surface2);display:flex;align-items:center;justify-content:center;font-family:var(--serif);font-size:32px;font-weight:700;color:var(--accent);z-index:1;transition:background 0.35s;}
.pp-name{font-family:var(--serif);font-size:19px;font-weight:600;color:var(--text-hi);margin-bottom:3px;}
.pp-email{font-size:11.5px;color:var(--text-lo);margin-bottom:18px;word-break:break-all;}
.pp-div{width:100%;height:1px;background:var(--border);margin-bottom:18px;}
.pp-stat-val{font-family:var(--serif);font-size:30px;color:var(--accent);line-height:1;margin-bottom:3px;}
.pp-stat-lbl{font-size:9.5px;font-weight:700;color:var(--text-lo);text-transform:uppercase;letter-spacing:1px;}
.pp-join{font-size:11px;color:var(--text-lo);margin-top:16px;display:flex;align-items:center;gap:6px;}

/* Form cards */
.forms-col{display:flex;flex-direction:column;gap:20px;}
.form-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);box-shadow:var(--sh-md);overflow:hidden;transition:background 0.35s,border 0.35s;}
.form-card-head{display:flex;align-items:center;gap:14px;padding:18px 24px 16px;background:var(--surface2);border-bottom:1px solid var(--border);}
.fch-icon{width:40px;height:40px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0;}
.fch-icon.blue{background:rgba(26,107,200,0.1);color:var(--accent2);}
.fch-icon.red{background:rgba(200,26,58,0.09);color:var(--rose);}
.fch-title{font-family:var(--serif);font-size:16px;font-weight:600;color:var(--text-hi);margin-bottom:2px;}
.fch-sub{font-size:11px;color:var(--text-lo);}
.form-body{padding:26px;}

.field-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:18px;}
.field-grp{margin-bottom:18px;}
.field-grp:last-of-type{margin-bottom:0;}
.field-grp label{display:block;font-size:11px;font-weight:700;color:var(--text-mid);text-transform:uppercase;letter-spacing:1.2px;margin-bottom:8px;}
.field-grp input{width:100%;padding:12px 16px;background:var(--surface2);border:1.5px solid var(--border);border-radius:var(--r-sm);font-family:var(--sans);font-size:14px;color:var(--text-hi);transition:border 0.2s,box-shadow 0.2s,background 0.35s;outline:none;}
.field-grp input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(200,87,26,0.1);}
.field-grp input::placeholder{color:var(--text-lo);}

.eye-wrap{position:relative;}
.eye-wrap input{padding-right:44px;}
.eye-btn{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:transparent;border:none;color:var(--text-lo);cursor:pointer;font-size:14px;padding:0;transition:color 0.2s;}
.eye-btn:hover{color:var(--accent);}

.pwd-str{margin-top:8px;display:flex;gap:5px;align-items:center;}
.pwd-bar{height:4px;flex:1;border-radius:4px;background:var(--border);transition:background 0.3s;}
.pwd-bar.weak{background:var(--rose);}
.pwd-bar.medium{background:var(--gold);}
.pwd-bar.strong{background:var(--accent3);}
.pwd-str-lbl{font-size:10px;font-weight:700;color:var(--text-lo);min-width:50px;text-align:right;}

.btn-save{display:inline-flex;align-items:center;gap:8px;padding:12px 30px;border:none;border-radius:var(--r-sm);font-family:var(--sans);font-size:13px;font-weight:700;cursor:pointer;transition:all 0.25s;margin-top:22px;letter-spacing:0.3px;}
.btn-save.blue{background:linear-gradient(135deg,var(--accent2),#0f4ea0);color:#fff;box-shadow:0 4px 18px rgba(26,107,200,0.28);}
.btn-save.blue:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(26,107,200,0.4);}
.btn-save.red{background:linear-gradient(135deg,var(--rose),#9c1030);color:#fff;box-shadow:0 4px 18px rgba(200,26,58,0.22);}
.btn-save.red:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(200,26,58,0.35);}

.ep-inner>*{animation:fadeUp 0.4s both;}
.ep-inner>*:nth-child(1){animation-delay:.05s}.ep-inner>*:nth-child(2){animation-delay:.10s}
.ep-inner>*:nth-child(3){animation-delay:.16s}.ep-inner>*:nth-child(4){animation-delay:.22s}
@keyframes fadeUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}

@media(max-width:860px){.ep-layout{grid-template-columns:1fr;}}
@media(max-width:520px){.field-row{grid-template-columns:1fr;}.ep-wrap{padding:22px 14px 60px;}}
</style>

<div class="ep-wrap">
<div class="ep-inner">

  <div class="ep-header">
    <a href="dashboard_pembaca.php" class="ep-back"><i class="fas fa-arrow-left"></i> Dashboard</a>
    <div class="ep-head-text">
      <p class="ep-eyebrow">✦ Kelola Akun</p>
      <h1>⚙️ Pengaturan Akun</h1>
      <p>Kelola profil dan keamanan akun Anda</p>
    </div>
  </div>

  <?php if($success): ?>
  <div class="ep-alert success"><i class="fas fa-check-circle" style="font-size:18px;"></i> <?= htmlspecialchars($success) ?></div>
  <?php elseif($error): ?>
  <div class="ep-alert error"><i class="fas fa-exclamation-circle" style="font-size:18px;"></i> <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="ep-layout">
    <div class="profile-preview">
      <div class="pp-av-frame"><div class="pp-av-inner" id="previewInitial"><?= $namaSingkatan ?></div></div>
      <p class="pp-name" id="previewName"><?= htmlspecialchars($userName) ?></p>
      <p class="pp-email" id="previewEmail"><?= htmlspecialchars($userEmail) ?></p>
      <div class="pp-div"></div>
      <div><p class="pp-stat-val"><?= $totalKomentar ?></p><p class="pp-stat-lbl">Komentar</p></div>
      <p class="pp-join"><i class="fas fa-calendar-alt" style="color:var(--accent);"></i> Bergabung <?= date('d M Y',strtotime($joinDate)) ?></p>
    </div>

    <div class="forms-col">
      <div class="form-card">
        <div class="form-card-head">
          <div class="fch-icon blue"><i class="fas fa-user-edit"></i></div>
          <div><p class="fch-title">Informasi Profil</p><p class="fch-sub">Perbarui nama dan alamat email Anda</p></div>
        </div>
        <div class="form-body">
          <form method="POST">
            <input type="hidden" name="action" value="update_profil">
            <div class="field-row">
              <div class="field-grp">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($userName) ?>" placeholder="Nama lengkap Anda" oninput="updatePreview()" required>
              </div>
              <div class="field-grp">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($userEmail) ?>" placeholder="email@contoh.com" oninput="updatePreview()" required>
              </div>
            </div>
            <button type="submit" class="btn-save blue"><i class="fas fa-save"></i> Simpan Perubahan</button>
          </form>
        </div>
      </div>

      <div class="form-card">
        <div class="form-card-head">
          <div class="fch-icon red"><i class="fas fa-lock"></i></div>
          <div><p class="fch-title">Keamanan Akun</p><p class="fch-sub">Perbarui password untuk menjaga keamanan</p></div>
        </div>
        <div class="form-body">
          <form method="POST">
            <input type="hidden" name="action" value="ganti_password">
            <div class="field-grp">
              <label>Password Saat Ini</label>
              <div class="eye-wrap">
                <input type="password" name="password_lama" id="passLama" placeholder="Masukkan password lama" required>
                <button type="button" class="eye-btn" onclick="toggleEye('passLama',this)"><i class="fas fa-eye"></i></button>
              </div>
            </div>
            <div class="field-row">
              <div class="field-grp">
                <label>Password Baru</label>
                <div class="eye-wrap">
                  <input type="password" name="password_baru" id="passBaru" placeholder="Min. 6 karakter" oninput="checkStrength(this.value)" required>
                  <button type="button" class="eye-btn" onclick="toggleEye('passBaru',this)"><i class="fas fa-eye"></i></button>
                </div>
                <div class="pwd-str">
                  <div class="pwd-bar" id="b1"></div><div class="pwd-bar" id="b2"></div><div class="pwd-bar" id="b3"></div>
                  <span class="pwd-str-lbl" id="pwdLbl">—</span>
                </div>
              </div>
              <div class="field-grp">
                <label>Konfirmasi Password Baru</label>
                <div class="eye-wrap">
                  <input type="password" name="password_ulang" id="passUlang" placeholder="Ulangi password baru" required>
                  <button type="button" class="eye-btn" onclick="toggleEye('passUlang',this)"><i class="fas fa-eye"></i></button>
                </div>
              </div>
            </div>
            <button type="submit" class="btn-save red"><i class="fas fa-key"></i> Perbarui Password</button>
          </form>
        </div>
      </div>
    </div>
  </div>

</div>
</div>

<script>
function updatePreview(){
  const nama=document.getElementById('nama').value||'?';
  const email=document.getElementById('email').value||'';
  document.getElementById('previewName').textContent=nama;
  document.getElementById('previewEmail').textContent=email;
  document.getElementById('previewInitial').textContent=nama.charAt(0).toUpperCase();
}
function toggleEye(id,btn){
  const inp=document.getElementById(id);
  const p=inp.type==='password';
  inp.type=p?'text':'password';
  btn.querySelector('i').className=p?'fas fa-eye-slash':'fas fa-eye';
}
function checkStrength(val){
  let s=0;
  if(val.length>=6)s++;if(val.length>=10)s++;
  if(/[A-Z]/.test(val)&&/[0-9]/.test(val))s++;
  const cls=['','weak','medium','strong'];
  ['b1','b2','b3'].forEach((id,i)=>{
    const el=document.getElementById(id);
    el.className='pwd-bar'+(i<s?' '+cls[s]:'');
  });
  document.getElementById('pwdLbl').textContent=['—','Lemah','Sedang','Kuat'][s];
}
</script>

<?php include '../footer.php'; ?>
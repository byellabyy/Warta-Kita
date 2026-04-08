<?php
session_start();
require_once "config/koneksi.php";

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $nama             = trim($_POST['nama_user']);
    $email            = trim($_POST['email']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role             = $_POST['role'];

    if ($role === 'user')    $role = 'Pembaca';
    elseif ($role === 'penulis') $role = 'Penulis';

    if (empty($nama) || empty($email) || empty($password)) {
        $error = "Semua field harus diisi.";
    } elseif (strlen($password) < 6) {
        $error = "Kata sandi minimal 6 karakter.";
    } elseif ($password !== $confirm_password) {
        $error = "Konfirmasi kata sandi tidak cocok.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Email sudah terdaftar.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt   = $conn->prepare("INSERT INTO users (nama, email, password, user_type) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nama, $email, $hashed, $role);
            if ($stmt->execute()) {
                $uid  = $conn->insert_id;
                $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->bind_param("i", $uid);
                $stmt->execute();
                $_SESSION['user'] = $stmt->get_result()->fetch_assoc();
                header("Location: index.php");
                exit;
            } else {
                $error = "Gagal mendaftar. Coba lagi.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Wartakita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,700;1,500;1,700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:       #f0ede8;
            --card:     #ffffff;
            --border:   #d4cdc3;
            --text:     #111111;
            --sub:      #3d3d3d;
            --muted:    #777777;
            --accent:   #b91c1c;
            --input-bg: #f7f5f2;
            --shadow:   0 8px 40px rgba(0,0,0,0.13);
            --serif: 'Cormorant Garamond', Georgia, serif;
            --sans:  'DM Sans', sans-serif;
            --r: 12px;
            --t: .2s ease;
        }
        [data-theme="dark"] {
            --bg:       #0d0d0d;
            --card:     #1c1c1c;
            --border:   #363636;
            --text:     #f2f2f2;
            --sub:      #c0c0c0;
            --muted:    #888888;
            --accent:   #f87171;
            --input-bg: #272727;
            --shadow:   0 8px 40px rgba(0,0,0,0.55);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { height: 100%; }
        body {
            font-family: var(--sans);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 40px 16px;
            transition: background var(--t), color var(--t);
        }

        /* ── THEME TOGGLE ── */
        .theme-btn {
            position: fixed;
            top: 16px; right: 16px;
            width: 38px; height: 38px;
            border-radius: 50%;
            border: 1.5px solid var(--border);
            background: var(--card);
            color: var(--text);
            font-size: 15px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all var(--t);
            z-index: 9999;
            box-shadow: 0 2px 10px rgba(0,0,0,.18);
        }
        .theme-btn:hover { border-color: var(--accent); }

        /* ── CARD ── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 44px 44px;
            width: 100%;
            max-width: 440px;
            box-shadow: var(--shadow);
            transition: background var(--t), border-color var(--t), box-shadow var(--t);
            animation: up .45s ease both;
        }
        @keyframes up {
            from { opacity:0; transform:translateY(14px); }
            to   { opacity:1; transform:translateY(0); }
        }

        /* ── BRAND ── */
        .brand { text-align: center; margin-bottom: 26px; }
        .brand-name {
            font-family: var(--serif);
            font-size: 2.1rem;
            font-weight: 700;
            font-style: italic;
            color: var(--text);
            text-decoration: none;
            letter-spacing: -0.5px;
            transition: color var(--t);
        }
        .brand-name span { color: var(--accent); }
        .brand-tag {
            margin-top: 5px;
            font-size: 12.5px;
            color: var(--sub);
            font-weight: 400;
        }

        .line { height: 1px; background: var(--border); margin: 0 0 26px; transition: background var(--t); }

        /* ── HEADING ── */
        .heading {
            font-family: var(--serif);
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 4px;
        }
        .sub-heading {
            font-size: 13.5px;
            color: var(--sub);
            margin-bottom: 24px;
            font-weight: 400;
        }

        /* ── ERROR ── */
        .err {
            background: rgba(185,28,28,.1);
            border: 1px solid rgba(185,28,28,.35);
            border-left: 3px solid var(--accent);
            color: var(--accent);
            padding: 11px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ── FORM ── */
        .grp { margin-bottom: 16px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        .lbl {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--sub);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 7px;
        }

        .inp {
            width: 100%;
            padding: 11px 13px;
            background: var(--input-bg);
            border: 1.5px solid var(--border);
            border-radius: var(--r);
            font-family: var(--sans);
            font-size: 14px;
            font-weight: 400;
            color: var(--text);
            outline: none;
            transition: border-color var(--t), box-shadow var(--t), background var(--t), color var(--t);
            -webkit-appearance: none;
        }
        .inp::placeholder { color: var(--muted); }
        .inp:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(185,28,28,.12);
            background: var(--card);
        }

        /* password strength */
        .pw-bars { display:flex; gap:4px; margin-top:6px; }
        .pw-bar {
            flex:1; height:3px;
            background: var(--border);
            border-radius:2px;
            transition: background .3s ease;
        }
        .pw-bar.w { background:#dc2626; }
        .pw-bar.m { background:#d97706; }
        .pw-bar.s { background:#16a34a; }

        /* ── ROLE PILLS ── */
        .role-grp { display:flex; gap:10px; }
        .role-opt { flex:1; position:relative; }
        .role-opt input { position:absolute; opacity:0; width:0; height:0; }
        .role-lbl {
            display:flex; flex-direction:column;
            align-items:center; gap:5px;
            padding:13px 8px;
            background: var(--input-bg);
            border: 1.5px solid var(--border);
            border-radius: var(--r);
            cursor:pointer;
            transition: all var(--t);
        }
        .role-lbl .ico { font-size:22px; line-height:1; }
        .role-lbl .nm  { font-size:12px; font-weight:600; color:var(--sub); }
        .role-opt input:checked + .role-lbl {
            border-color: var(--accent);
            background: rgba(185,28,28,.07);
            box-shadow: 0 0 0 3px rgba(185,28,28,.1);
        }
        .role-opt input:checked + .role-lbl .nm { color: var(--accent); }
        .role-lbl:hover { border-color: var(--muted); }

        /* ── SUBMIT ── */
        .btn {
            width:100%; padding:13px; margin-top:10px;
            background: var(--text);
            color: var(--bg);
            border:none; border-radius:var(--r);
            font-family:var(--sans);
            font-size:15px; font-weight:600;
            cursor:pointer; transition:all var(--t);
            letter-spacing:.2px;
        }
        .btn:hover { opacity:.85; transform:translateY(-1px); box-shadow:0 6px 20px rgba(0,0,0,.22); }
        .btn:active { transform:translateY(0); opacity:1; }

        /* ── FOOTER ── */
        .foot {
            text-align:center; margin-top:20px;
            font-size:13.5px; color:var(--sub);
        }
        .foot a { color:var(--accent); font-weight:600; text-decoration:none; }
        .foot a:hover { text-decoration:underline; }

        @media (max-width:480px) {
            .card { padding:32px 20px; }
            .row  { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

<button class="theme-btn" id="themeBtn" aria-label="Ganti tema">🌙</button>

<div class="card">
    <div class="brand">
        <a href="index.php" class="brand-name">Warta<span>kita</span></a>
        <p class="brand-tag">Portal Berita Terpercaya</p>
    </div>

    <div class="line"></div>

    <h1 class="heading">Buat akun baru</h1>
    <p class="sub-heading">Bergabunglah dan mulai membaca atau menulis berita</p>

    <?php if ($error): ?>
    <div class="err"><span>⚠</span> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="grp">
            <label class="lbl" for="nama_user">Nama Lengkap</label>
            <input class="inp" id="nama_user" name="nama_user" type="text"
                   placeholder="Nama Anda" required
                   value="<?= htmlspecialchars($_POST['nama_user'] ?? '') ?>">
        </div>

        <div class="grp">
            <label class="lbl" for="email">Alamat Email</label>
            <input class="inp" id="email" name="email" type="email"
                   placeholder="nama@email.com" required
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>

        <div class="grp row">
            <div>
                <label class="lbl" for="password">Kata Sandi</label>
                <input class="inp" id="password" name="password"
                       type="password" placeholder="Min. 6 karakter" required>
                <div class="pw-bars">
                    <div class="pw-bar" id="b1"></div>
                    <div class="pw-bar" id="b2"></div>
                    <div class="pw-bar" id="b3"></div>
                    <div class="pw-bar" id="b4"></div>
                </div>
            </div>
            <div>
                <label class="lbl" for="confirm_password">Konfirmasi</label>
                <input class="inp" id="confirm_password" name="confirm_password"
                       type="password" placeholder="Ulangi sandi" required>
            </div>
        </div>

        <div class="grp">
            <label class="lbl">Tipe Akun</label>
            <div class="role-grp">
                <label class="role-opt">
                    <input type="radio" name="role" value="user"
                           <?= (($_POST['role'] ?? '') === 'user' ? 'checked' : '') ?>>
                    <span class="role-lbl">
                        <span class="ico">📖</span>
                        <span class="nm">Pembaca</span>
                    </span>
                </label>
                <label class="role-opt">
                    <input type="radio" name="role" value="penulis"
                           <?= (($_POST['role'] ?? '') === 'penulis' ? 'checked' : '') ?>>
                    <span class="role-lbl">
                        <span class="ico">✍️</span>
                        <span class="nm">Penulis</span>
                    </span>
                </label>
            </div>
        </div>

        <button class="btn" type="submit" name="register">Buat Akun</button>
    </form>

    <p class="foot">
        Sudah punya akun? <a href="auth/login.php">Masuk di sini</a>
    </p>
</div>

<script>
/* ── Theme ── */
(function () {
    const btn  = document.getElementById('themeBtn');
    const root = document.documentElement;
    apply(localStorage.getItem('wk-theme') || 'light');

    btn.addEventListener('click', () => {
        const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
        apply(next);
        localStorage.setItem('wk-theme', next);
    });

    function apply(t) {
        root.dataset.theme = t;
        btn.textContent = t === 'dark' ? '☀️' : '🌙';
    }
})();

/* ── Password strength ── */
document.getElementById('password').addEventListener('input', function () {
    const v = this.value;
    let score = 0;
    if (v.length >= 6)  score++;
    if (v.length >= 10) score++;
    if (/[A-Z]/.test(v) && /[0-9]/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;

    ['b1','b2','b3','b4'].forEach((id, i) => {
        const el = document.getElementById(id);
        el.className = 'pw-bar';
        if (i < score) el.classList.add(score <= 1 ? 'w' : score <= 2 ? 'm' : 's');
    });
});
</script>
</body>
</html>
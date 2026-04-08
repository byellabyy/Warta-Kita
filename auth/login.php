<?php
session_start();
require_once "../config/koneksi.php";

if (isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit;
}

$error = '';
if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header("Location: " . ($user['user_type'] === 'Admin' ? '../admin/dashboard.php' : '../index.php'));
        exit;
    } else {
        $error = "Email atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Wartakita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,700;1,500;1,700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* ── TOKENS ── */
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

        /* KUNCI: halaman standalone penuh — tidak pakai navbar/footer */
        html { height: 100%; }
        body {
            font-family: var(--sans);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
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
            padding: 48px 44px;
            width: 100%;
            max-width: 420px;
            box-shadow: var(--shadow);
            transition: background var(--t), border-color var(--t), box-shadow var(--t);
            animation: up .45s ease both;
        }
        @keyframes up {
            from { opacity:0; transform:translateY(14px); }
            to   { opacity:1; transform:translateY(0); }
        }

        /* ── BRAND ── */
        .brand { text-align: center; margin-bottom: 28px; }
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

        .line { height: 1px; background: var(--border); margin: 0 0 28px; transition: background var(--t); }

        /* ── HEADING ── */
        .heading {
            font-family: var(--serif);
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 5px;
            line-height: 1.2;
        }
        .sub-heading {
            font-size: 13.5px;
            color: var(--sub);
            margin-bottom: 26px;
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
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ── FORM ── */
        .grp { margin-bottom: 18px; }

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
            padding: 12px 14px;
            background: var(--input-bg);
            border: 1.5px solid var(--border);
            border-radius: var(--r);
            font-family: var(--sans);
            font-size: 14.5px;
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

        /* ── SUBMIT ── */
        .btn {
            width: 100%;
            padding: 13px;
            margin-top: 6px;
            background: var(--text);
            color: var(--bg);
            border: none;
            border-radius: var(--r);
            font-family: var(--sans);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--t);
            letter-spacing: 0.2px;
        }
        .btn:hover { opacity:.85; transform:translateY(-1px); box-shadow:0 6px 20px rgba(0,0,0,.22); }
        .btn:active { transform:translateY(0); opacity:1; }

        /* ── FOOTER LINK ── */
        .foot {
            text-align: center;
            margin-top: 22px;
            font-size: 13.5px;
            color: var(--sub);
        }
        .foot a { color: var(--accent); font-weight: 600; text-decoration: none; }
        .foot a:hover { text-decoration: underline; }

        @media (max-width: 480px) {
            .card { padding: 36px 24px; }
        }
    </style>
</head>
<body>

<button class="theme-btn" id="themeBtn" aria-label="Ganti tema">🌙</button>

<div class="card">
    <div class="brand">
        <a href="../index.php" class="brand-name">Warta<span>kita</span></a>
        <p class="brand-tag">Portal Berita Terpercaya</p>
    </div>

    <div class="line"></div>

    <h1 class="heading">Selamat datang</h1>
    <p class="sub-heading">Masuk untuk melanjutkan ke akun Anda</p>

    <?php if ($error): ?>
    <div class="err"><span>⚠</span> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="grp">
            <label class="lbl" for="email">Email</label>
            <input class="inp" id="email" name="email" type="email"
                   placeholder="nama@email.com" required
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="grp">
            <label class="lbl" for="password">Kata Sandi</label>
            <input class="inp" id="password" name="password"
                   type="password" placeholder="••••••••" required>
        </div>
        <button class="btn" type="submit" name="login">Masuk</button>
    </form>

    <p class="foot">
        Belum punya akun? <a href="../register.php">Daftar sekarang</a>
    </p>
</div>

<script>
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
</script>
</body>
</html>
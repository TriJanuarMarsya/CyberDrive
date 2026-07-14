<?php
include __DIR__ . '/database.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password)) {
        $error = "Semua field wajib diisi!";
    } elseif (strlen($username) < 3) {
        $error = "Username minimal 3 karakter!";
    } elseif (strlen($password) < 4) {
        $error = "Password minimal 4 karakter!";
    } elseif ($password !== $confirm) {
        $error = "Konfirmasi password tidak cocok!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } else {
        $cek = mysqli_query($conn, "SELECT id_user FROM users WHERE username = '$username' OR email = '$email'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username atau email sudah terdaftar!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $res = mysqli_query($conn, "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hash')");
            if ($res) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Cyber</title>
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { height: auto; overflow-x: hidden; }
        :root { --neon-blue: #00f0ff; --neon-purple: #b400ff; --neon-pink: #ff0080; --dark-bg: #0a0a0f; --darker-bg: #050508; --card-bg: rgba(15,15,25,0.9); --text-light: #e0e0ff; --text-dim: #6a6a8a; }
        body { font-family: 'Rajdhani', sans-serif; background: var(--dark-bg); color: var(--text-light); min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative; overflow-x: hidden; padding: 40px 0; }
        .bg-grid { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-image: linear-gradient(rgba(0,240,255,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(0,240,255,0.03) 1px, transparent 1px); background-size: 50px 50px; z-index: 0; animation: gridMove 20s linear infinite; pointer-events: none; }
        @keyframes gridMove { 0% { transform: perspective(500px) rotateX(60deg) translateY(0); } 100% { transform: perspective(500px) rotateX(60deg) translateY(50px); } }
        .bg-glow { position: fixed; width: 500px; height: 500px; border-radius: 50%; filter: blur(150px); opacity: 0.12; z-index: 0; }
        .glow-1 { top: -200px; left: -100px; background: var(--neon-purple); animation: floatGlow 8s ease-in-out infinite; }
        .glow-2 { bottom: -200px; right: -100px; background: var(--neon-pink); animation: floatGlow 8s ease-in-out infinite 4s; }
        @keyframes floatGlow { 0%, 100% { transform: translate(0,0); } 50% { transform: translate(20px,20px); } }
        .scanline { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(0,240,255,0.01) 2px, rgba(0,240,255,0.01) 4px); pointer-events: none; z-index: 999; overflow: hidden; }
        .login-wrapper { position: relative; z-index: 10; width: 100%; max-width: 420px; padding: 20px; }
        .login-header { text-align: center; margin-bottom: 35px; }
        .login-header .logo { font-family: 'Orbitron', sans-serif; font-size: 2.2rem; font-weight: 900; background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; letter-spacing: 5px; display: inline-block; }
        .login-header .logo span { -webkit-text-fill-color: var(--neon-pink); }
        .login-header .subtitle { color: var(--text-dim); font-size: 0.9rem; letter-spacing: 2px; text-transform: uppercase; margin-top: 8px; }
        .login-box { background: var(--card-bg); border: 1px solid rgba(0,240,255,0.1); border-radius: 16px; padding: 40px 35px; backdrop-filter: blur(20px); position: relative; overflow: hidden; }
        .login-box::before { content: ''; position: absolute; top: -1px; left: 50%; transform: translateX(-50%); width: 150px; height: 2px; background: linear-gradient(90deg, transparent, var(--neon-purple), transparent); }
        .login-box h2 { font-family: 'Orbitron', sans-serif; font-size: 1.2rem; font-weight: 700; text-align: center; margin-bottom: 30px; }
        .error-msg { background: rgba(255,50,50,0.1); border: 1px solid rgba(255,50,50,0.3); color: #ff5050; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; text-align: center; }
        .success-msg { background: rgba(0,255,100,0.1); border: 1px solid rgba(0,255,100,0.3); color: #00ff64; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; text-align: center; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase; color: var(--text-dim); margin-bottom: 8px; font-weight: 600; }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%; padding: 14px 18px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: var(--text-light); font-family: 'Rajdhani', sans-serif; font-size: 1rem; transition: all 0.3s;
        }
        .form-group input:focus { outline: none; border-color: var(--neon-blue); box-shadow: 0 0 20px rgba(0,240,255,0.15); }
        .form-group input::placeholder { color: rgba(255,255,255,0.2); }
        .btn-register {
            width: 100%; padding: 14px; background: linear-gradient(135deg, var(--neon-purple), var(--neon-pink)); color: white; font-family: 'Orbitron', sans-serif; font-size: 0.9rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s; position: relative; overflow: hidden; margin-top: 5px;
        }
        .btn-register::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent); transition: left 0.5s; }
        .btn-register:hover::before { left: 100%; }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 10px 40px rgba(180,0,255,0.3); }
        .login-link { text-align: center; margin-top: 25px; color: var(--text-dim); font-size: 0.9rem; }
        .login-link a { color: var(--neon-blue); text-decoration: none; font-weight: 600; transition: all 0.3s; }
        .login-link a:hover { text-shadow: 0 0 10px rgba(0,240,255,0.5); }
        .home-link { text-align: center; margin-top: 15px; }
        .home-link a { color: var(--text-dim); text-decoration: none; font-size: 0.85rem; letter-spacing: 1px; transition: color 0.3s; }
        .home-link a:hover { color: var(--neon-blue); }
        @media (max-width: 480px) {
            body { padding: 20px 0; }
            .login-wrapper { padding: 12px; }
            .login-header .logo { font-size: 1.6rem; letter-spacing: 3px; }
            .login-header .subtitle { font-size: 0.75rem; }
            .login-header { margin-bottom: 20px; }
            .login-box { padding: 28px 20px; }
            .login-box h2 { font-size: 1rem; margin-bottom: 22px; }
            .form-group input[type="text"],
            .form-group input[type="email"],
            .form-group input[type="password"] { padding: 12px 14px; font-size: 1rem; }
            .btn-register { padding: 13px; font-size: 0.8rem; letter-spacing: 2px; }
        }
    </style>
</head>
<body>
    <div class="bg-grid"></div>
    <div class="bg-glow glow-1"></div>
    <div class="bg-glow glow-2"></div>
    <div class="scanline"></div>

    <div class="login-wrapper">
        <div class="login-header">
            <div class="logo">CYBER<span>.</span></div>
            <div class="subtitle">Platform Kreatif Digital</div>
        </div>

        <div class="login-box">
            <h2>Daftar Akun Baru</h2>

            <?php if ($error): ?>
                <div class="error-msg"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="success-msg"><?= htmlspecialchars($success); ?> <a href="login.php" style="color:#00ff64;">Login →</a></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Pilih username unik..." required autocomplete="off" minlength="3" value="<?= htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Masukkan email..." required value="<?= htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Buat password (min 4 karakter)..." required minlength="4">
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" placeholder="Ulangi password..." required minlength="4">
                </div>
                <button type="submit" name="register" class="btn-register">Daftar</button>
            </form>

            <div class="login-link">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </div>
        </div>

        <div class="home-link">
            <a href="../Web.html">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
<?php
include __DIR__ . '/database.php';
requireLogin();

$user_id = $_SESSION['id_user'];
$message = "";
$message_type = "";

// ============ ABSEN MASUK ============
if (isset($_POST['absen'])) {
    $today = date('Y-m-d');
    $time = date('H:i:s');
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $cek = mysqli_query($conn, "SELECT * FROM attendance WHERE id_user = '$user_id' AND date_attendance = '$today'");
    if (mysqli_num_rows($cek) == 0) {
        mysqli_query($conn, "INSERT INTO attendance (id_user, date_attendance, time_attendance, status) VALUES ('$user_id', '$today', '$time', '$status')");
        $message = "Absen masuk berhasil dicatat!";
        $message_type = "success";
    } else {
        $message = "Anda sudah melakukan absen masuk hari ini!";
        $message_type = "info";
    }
}

// ============ ABSEN PULANG ============
if (isset($_POST['absen_pulang'])) {
    $today = date('Y-m-d');
    $time = date('H:i:s');

    $cek = mysqli_query($conn, "SELECT * FROM attendance WHERE id_user = '$user_id' AND date_attendance = '$today'");
    if (mysqli_num_rows($cek) > 0) {
        $row = mysqli_fetch_assoc($cek);
        if ($row['time_checkout'] === null || $row['time_checkout'] === '00:00:00') {
            mysqli_query($conn, "UPDATE attendance SET time_checkout = '$time' WHERE id_user = '$user_id' AND date_attendance = '$today'");
            $message = "Absen pulang berhasil dicatat! Jam pulang: " . date('H:i:s', strtotime($time));
            $message_type = "success";
        } else {
            $message = "Anda sudah melakukan absen pulang hari ini!";
            $message_type = "info";
        }
    } else {
        $message = "Anda belum absen masuk hari ini! Silakan absen masuk terlebih dahulu.";
        $message_type = "error";
    }
}

$history = mysqli_query($conn, "SELECT * FROM attendance WHERE id_user = '$user_id' ORDER BY date_attendance DESC");
$today_record = mysqli_query($conn, "SELECT * FROM attendance WHERE id_user = '$user_id' AND date_attendance = '" . date('Y-m-d') . "'");
$today_row = mysqli_fetch_assoc($today_record);
$already_checkin = $today_row !== null;
$already_checkout = $already_checkin && $today_row['time_checkout'] !== null && $today_row['time_checkout'] !== '00:00:00';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi - Cyber</title>
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/responsive.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --neon-blue: #00f0ff; --neon-purple: #b400ff; --neon-pink: #ff0080; --dark-bg: #0a0a0f; --card-bg: rgba(15,15,25,0.8); --text-light: #e0e0ff; --text-dim: #6a6a8a; }
        body { font-family: 'Rajdhani', sans-serif; background: var(--dark-bg); color: var(--text-light); min-height: 100vh; }
        nav { padding: 20px 50px; display: flex; justify-content: space-between; align-items: center; background: rgba(5,5,8,0.95); border-bottom: 1px solid rgba(0,240,255,0.1); }
        .logo { font-family: 'Orbitron', sans-serif; font-size: 1.5rem; font-weight: 900; background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; text-decoration: none; letter-spacing: 3px; }
        .logo span { -webkit-text-fill-color: var(--neon-pink); }
        .nav-right { display: flex; align-items: center; gap: 25px; }
        .nav-links { display: flex; gap: 25px; list-style: none; }
        .nav-links a { color: var(--text-dim); text-decoration: none; font-size: 0.9rem; font-weight: 500; letter-spacing: 2px; text-transform: uppercase; transition: all 0.3s; }
        .nav-links a:hover { color: var(--neon-blue); text-shadow: 0 0 15px rgba(0,240,255,0.5); }
        .user-badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 14px; border: 1px solid rgba(0,240,255,0.2); border-radius: 50px; color: var(--neon-blue); font-size: 0.8rem; letter-spacing: 1px; }
        .btn-logout { padding: 6px 16px; background: rgba(255,50,50,0.1); border: 1px solid rgba(255,50,50,0.3); color: #ff5050; text-decoration: none; border-radius: 4px; font-size: 0.8rem; font-weight: 600; letter-spacing: 1px; transition: all 0.3s; }
        .btn-logout:hover { background: rgba(255,50,50,0.25); }
        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .msg { padding: 14px 20px; border-radius: 8px; margin-bottom: 25px; font-weight: 500; }
        .msg.success { background: rgba(0,255,100,0.1); border: 1px solid rgba(0,255,100,0.3); color: #00ff64; }
        .msg.info { background: rgba(0,240,255,0.1); border: 1px solid rgba(0,240,255,0.3); color: var(--neon-blue); }
        .msg.error { background: rgba(255,50,50,0.1); border: 1px solid rgba(255,50,50,0.3); color: #ff5050; }
        .absen-box { background: var(--card-bg); border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; padding: 35px; margin-bottom: 30px; overflow-x: auto; }
        .section-title { font-family: 'Orbitron', sans-serif; font-size: 1.1rem; font-weight: 700; margin-bottom: 25px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 0.85rem; letter-spacing: 1px; text-transform: uppercase; color: var(--text-dim); margin-bottom: 8px; }
        .form-group select { width: 100%; padding: 12px 16px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 6px; color: var(--text-light); font-family: 'Rajdhani', sans-serif; font-size: 1rem; cursor: pointer; }
        .form-group select:focus { outline: none; border-color: var(--neon-blue); }
        .form-group select option { background: #1a1a2e; color: var(--text-light); }
        .btn-submit { display: inline-flex; align-items: center; gap: 10px; padding: 12px 30px; background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple)); color: #050508; font-family: 'Orbitron', sans-serif; font-size: 0.85rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; border: none; border-radius: 4px; cursor: pointer; transition: all 0.3s; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(0,240,255,0.3); }
        .btn-checkout { background: linear-gradient(135deg, #ff0080, #ff4040); display: inline-flex; align-items: center; gap: 10px; padding: 12px 30px; color: white; font-family: 'Orbitron', sans-serif; font-size: 0.85rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; border: none; border-radius: 4px; cursor: pointer; transition: all 0.3s; }
        .btn-checkout:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(255,0,128,0.3); }
        .btn-disabled { opacity: 0.4; cursor: not-allowed; transform: none !important; box-shadow: none !important; }
        .btn-disabled:hover { transform: none !important; box-shadow: none !important; }
        .absen-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .today-card { background: rgba(0,240,255,0.03); border: 1px solid rgba(0,240,255,0.1); border-radius: 10px; padding: 20px; text-align: center; }
        .today-card h4 { font-family: 'Orbitron', sans-serif; font-size: 0.8rem; color: var(--text-dim); letter-spacing: 2px; text-transform: uppercase; margin-bottom: 10px; }
        .today-card .time { font-family: 'Orbitron', sans-serif; font-size: 1.8rem; font-weight: 700; color: var(--neon-blue); }
        .today-card .status-text { font-size: 0.85rem; color: var(--text-dim); margin-top: 5px; }
        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 12px 16px; text-align: left; font-family: 'Orbitron', sans-serif; font-size: 0.7rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--neon-blue); background: rgba(0,240,255,0.05); border-bottom: 1px solid rgba(0,240,255,0.15); }
        tbody td { padding: 12px 16px; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 0.9rem; }
        tbody tr:hover { background: rgba(255,255,255,0.02); }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; letter-spacing: 1px; }
        .status-hadir { background: rgba(0,255,100,0.1); color: #00ff64; border: 1px solid rgba(0,255,100,0.3); }
        .status-izin { background: rgba(255,200,0,0.1); color: #ffc800; border: 1px solid rgba(255,200,0,0.3); }
        .status-sakit { background: rgba(255,50,50,0.1); color: #ff5050; border: 1px solid rgba(255,50,50,0.3); }
        .time-checkout { color: var(--neon-pink); font-weight: 600; }
        .time-empty { color: var(--text-dim); font-style: italic; font-size: 0.8rem; }
        .no-data { text-align: center; padding: 40px; color: var(--text-dim); font-style: italic; }
        @media (max-width: 768px) { .absen-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <nav>
        <a href="../Web.html" class="logo">CYBER<span>.</span></a>
        <div class="hamburger"><span></span><span></span><span></span></div>
        <div class="nav-right">
            <ul class="nav-links">
                <li><a href="../Web.html">Home</a></li>
                <li><a href="index.php">Feed</a></li>
                <li><a href="upload.php">Upload</a></li>
                <li><a href="absensi.php">Absensi</a></li>
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                    <li><a href="admin/dashboard.php" style="color:var(--neon-pink);">Admin Panel</a></li>
                <?php endif; ?>
            </ul>
            <div class="user-badge">👤 <?= htmlspecialchars($_SESSION['username']); ?></div>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>

    <div class="container">
        <?php if ($message): ?>
            <div class="msg <?= $message_type; ?>"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <!-- Status Hari Ini -->
        <div class="absen-grid">
            <div class="today-card">
                <h4>Jam Masuk</h4>
                <?php if ($already_checkin): ?>
                    <div class="time"><?= date('H:i', strtotime($today_row['time_attendance'])); ?></div>
                    <div class="status-text">✓ Sudah absen</div>
                <?php else: ?>
                    <div class="time" style="color:var(--text-dim);">--:--</div>
                    <div class="status-text">Belum absen</div>
                <?php endif; ?>
            </div>
            <div class="today-card">
                <h4>Jam Pulang</h4>
                <?php if ($already_checkout): ?>
                    <div class="time" style="color:var(--neon-pink);"><?= date('H:i', strtotime($today_row['time_checkout'])); ?></div>
                    <div class="status-text">✓ Sudah checkout</div>
                <?php elseif ($already_checkin): ?>
                    <div class="time" style="color:var(--text-dim);">--:--</div>
                    <div class="status-text">Menunggu checkout</div>
                <?php else: ?>
                    <div class="time" style="color:var(--text-dim);">--:--</div>
                    <div class="status-text">Belum absen masuk</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Form Absen Masuk -->
        <div class="absen-box">
            <div class="section-title">📋 Absen Masuk</div>
            <form action="" method="POST">
                <div class="form-group">
                    <label>Status Kehadiran</label>
                    <select name="status" <?= $already_checkin ? 'disabled' : ''; ?>>
                        <option value="Hadir">✅ Hadir</option>
                        <option value="Izin">📝 Izin</option>
                        <option value="Sakit">🤒 Sakit</option>
                    </select>
                </div>
                <button type="submit" name="absen" class="btn-submit <?= $already_checkin ? 'btn-disabled' : ''; ?>" <?= $already_checkin ? 'disabled' : ''; ?>>
                    ✓ Absen Masuk
                </button>
            </form>
        </div>

        <!-- Form Absen Pulang -->
        <div class="absen-box">
            <div class="section-title">🕐 Absen Pulang</div>
            <?php if (!$already_checkin): ?>
                <p style="color:var(--text-dim); margin-bottom:15px;">Anda harus absen masuk terlebih dahulu sebelum bisa absen pulang.</p>
            <?php elseif ($already_checkout): ?>
                <p style="color:var(--neon-pink); margin-bottom:15px;">✓ Anda sudah melakukan absen pulang hari ini pada pukul <?= date('H:i', strtotime($today_row['time_checkout'])); ?></p>
            <?php else: ?>
                <p style="color:var(--text-dim); margin-bottom:15px;">Tekan tombol di bawah saat waktu pulang tiba.</p>
            <?php endif; ?>
            <form action="" method="POST">
                <button type="submit" name="absen_pulang" class="btn-checkout <?= (!$already_checkin || $already_checkout) ? 'btn-disabled' : ''; ?>" <?= (!$already_checkin || $already_checkout) ? 'disabled' : ''; ?>>
                    🚪 Absen Pulang
                </button>
            </form>
        </div>

        <div class="section-title" style="margin-top: 40px;">📊 Riwayat Absensi</div>
        <div class="absen-box">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; $has_data = false; while($row = mysqli_fetch_assoc($history)): $has_data = true; $status_class = strtolower($row['status']); ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= date('d F Y', strtotime($row['date_attendance'])); ?></td>
                            <td><?= date('H:i', strtotime($row['time_attendance'])); ?></td>
                            <td>
                                <?php if ($row['time_checkout'] && $row['time_checkout'] !== '00:00:00'): ?>
                                    <span class="time-checkout"><?= date('H:i', strtotime($row['time_checkout'])); ?></span>
                                <?php else: ?>
                                    <span class="time-empty">-</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="status-badge status-<?= $status_class; ?>"><?= $row['status']; ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if (!$has_data): ?>
                        <tr><td colspan="5" class="no-data">Belum ada riwayat absensi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="../js/shared.js"></script>
</body>
<?php
include __DIR__ . '/../database.php';
requireAdmin();

$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$total_videos = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM videos"))['total'];
$total_scripts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM scripts"))['total'];
$total_comments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM video_comments"))['total'] +
                  mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM script_comments"))['total'];
$total_attendance = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance"))['total'];
$today_attendance = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance WHERE date_attendance = '" . date('Y-m-d') . "'"))['total'];

$recent_users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
$recent_videos = mysqli_query($conn, "SELECT v.*, u.username FROM videos v JOIN users u ON v.id_user = u.id_user ORDER BY v.created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Cyber</title>
    <link rel="icon" type="image/svg+xml" href="../../favicon.svg">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/responsive.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --neon-blue: #00f0ff; --neon-purple: #b400ff; --neon-pink: #ff0080; --dark-bg: #0a0a0f; --card-bg: rgba(15,15,25,0.8); --text-light: #e0e0ff; --text-dim: #6a6a8a; }
        body { font-family: 'Rajdhani', sans-serif; background: var(--dark-bg); color: var(--text-light); min-height: 100vh; }
        nav { padding: 16px 40px; display: flex; justify-content: space-between; align-items: center; background: rgba(5,5,8,0.95); border-bottom: 1px solid rgba(0,240,255,0.1); }
        .logo { font-family: 'Orbitron', sans-serif; font-size: 1.3rem; font-weight: 900; background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; text-decoration: none; letter-spacing: 3px; }
        .logo span { -webkit-text-fill-color: var(--neon-pink); }
        .admin-badge { padding: 4px 12px; background: rgba(255,0,128,0.1); border: 1px solid rgba(255,0,128,0.3); color: var(--neon-pink); border-radius: 50px; font-size: 0.7rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; margin-left: 10px; }
        .nav-right { display: flex; align-items: center; gap: 20px; }
        .nav-links { display: flex; gap: 20px; list-style: none; }
        .nav-links a { color: var(--text-dim); text-decoration: none; font-size: 0.8rem; font-weight: 500; letter-spacing: 1.5px; text-transform: uppercase; transition: all 0.3s; padding: 6px 0; }
        .nav-links a:hover, .nav-links a.active { color: var(--neon-blue); }
        .btn-logout { padding: 6px 14px; background: rgba(255,50,50,0.1); border: 1px solid rgba(255,50,50,0.3); color: #ff5050; text-decoration: none; border-radius: 4px; font-size: 0.75rem; font-weight: 600; letter-spacing: 1px; transition: all 0.3s; }
        .btn-logout:hover { background: rgba(255,50,50,0.25); }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-header h1 { font-family: 'Orbitron', sans-serif; font-size: 1.4rem; font-weight: 700; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 35px; }
        .stat-card { background: var(--card-bg); border: 1px solid rgba(255,255,255,0.05); border-radius: 10px; padding: 22px; text-align: center; transition: all 0.3s; }
        .stat-card:hover { border-color: rgba(0,240,255,0.2); transform: translateY(-3px); }
        .stat-card .icon { font-size: 1.8rem; margin-bottom: 8px; }
        .stat-card .number { font-family: 'Orbitron', sans-serif; font-size: 2rem; font-weight: 900; background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .stat-card .label { color: var(--text-dim); font-size: 0.8rem; letter-spacing: 1.5px; text-transform: uppercase; margin-top: 4px; }
        .section-title { font-family: 'Orbitron', sans-serif; font-size: 1rem; font-weight: 700; margin-bottom: 18px; padding-bottom: 10px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .recent-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
        .recent-box { background: var(--card-bg); border: 1px solid rgba(255,255,255,0.05); border-radius: 10px; padding: 22px; }
        .recent-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 0.9rem; }
        .recent-item:last-child { border-bottom: none; }
        .recent-item .name { color: var(--neon-blue); font-weight: 600; }
        .recent-item .date { color: var(--text-dim); font-size: 0.8rem; }
        .admin-tag { display: inline-block; padding: 2px 8px; background: rgba(255,0,128,0.1); border: 1px solid rgba(255,0,128,0.3); color: var(--neon-pink); border-radius: 3px; font-size: 0.65rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; margin-left: 6px; }
        .empty { color: var(--text-dim); font-style: italic; text-align: center; padding: 20px; }
        @media (max-width: 768px) { .recent-grid { grid-template-columns: 1fr; } .stats-grid { grid-template-columns: repeat(2,1fr); } }
    </style>
</head>
<body>
    <nav>
        <div style="display:flex; align-items:center; gap:8px;">
            <a href="../../Web.html" class="logo">CYBER<span>.</span></a>
            <span class="admin-badge">Admin Panel</span>
        </div>
        <div class="hamburger"><span></span><span></span><span></span></div>
        <div class="nav-right">
            <ul class="nav-links">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="videos.php">Videos</a></li>
                <li><a href="scripts.php">Scripts</a></li>
                <li><a href="attendance.php">Absensi</a></li>
                <li><a href="../index.php">Feed</a></li>
            </ul>
            <a href="../logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>📊 Dashboard Admin</h1>
            <span style="color:var(--text-dim); font-size:0.85rem;">Selamat datang, <strong style="color:var(--neon-blue);"><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
        </div>

        <div class="stats-grid">
            <div class="stat-card"><div class="icon">👥</div><div class="number"><?= $total_users; ?></div><div class="label">Users</div></div>
            <div class="stat-card"><div class="icon">🎥</div><div class="number"><?= $total_videos; ?></div><div class="label">Videos</div></div>
            <div class="stat-card"><div class="icon">📄</div><div class="number"><?= $total_scripts; ?></div><div class="label">Scripts</div></div>
            <div class="stat-card"><div class="icon">💬</div><div class="number"><?= $total_comments; ?></div><div class="label">Comments</div></div>
            <div class="stat-card"><div class="icon">📋</div><div class="number"><?= $total_attendance; ?></div><div class="label">Total Absen</div></div>
            <div class="stat-card"><div class="icon">📅</div><div class="number"><?= $today_attendance; ?></div><div class="label">Absen Hari Ini</div></div>
        </div>

        <div class="recent-grid">
            <div class="recent-box">
                <div class="section-title">👥 User Terbaru</div>
                <?php while ($u = mysqli_fetch_assoc($recent_users)): ?>
                    <div class="recent-item">
                        <div>
                            <span class="name">@<?= htmlspecialchars($u['username']); ?></span>
                            <?php if ($u['is_admin']): ?><span class="admin-tag">Admin</span><?php endif; ?>
                        </div>
                        <span class="date"><?= date('d M Y', strtotime($u['created_at'])); ?></span>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="recent-box">
                <div class="section-title">🎥 Video Terbaru</div>
                <?php while ($v = mysqli_fetch_assoc($recent_videos)): ?>
                    <div class="recent-item">
                        <div>
                            <span class="name"><?= htmlspecialchars($v['title']); ?></span>
                            <div style="font-size:0.75rem; color:var(--text-dim);">by @<?= htmlspecialchars($v['username']); ?></div>
                        </div>
                        <span class="date"><?= date('d M Y', strtotime($v['created_at'])); ?></span>
                    </div>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($recent_videos) == 0): ?>
                    <div class="empty">Belum ada video.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="../../js/shared.js"></script>
</body>
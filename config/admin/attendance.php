<?php
include __DIR__ . '/../database.php';
requireAdmin();

$filter_user = isset($_GET['user']) ? intval($_GET['user']) : 0;
$filter_date = isset($_GET['date']) ? $_GET['date'] : '';

$where = "1=1";
if ($filter_user > 0) $where .= " AND a.id_user = $filter_user";
if ($filter_date) $where .= " AND a.date_attendance = '" . mysqli_real_escape_string($conn, $filter_date) . "'";

$attendance = mysqli_query($conn, "
    SELECT a.*, u.username 
    FROM attendance a 
    JOIN users u ON a.id_user = u.id_user 
    WHERE $where 
    ORDER BY a.date_attendance DESC, a.time_attendance DESC
");

$users = mysqli_query($conn, "SELECT id_user, username FROM users ORDER BY username ASC");

// Stats
$stats_total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance WHERE $where"))['total'];
$stats_hadir = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance WHERE $where AND status = 'Hadir'"))['total'];
$stats_izin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance WHERE $where AND status = 'Izin'"))['total'];
$stats_sakit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance WHERE $where AND status = 'Sakit'"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi - Admin Cyber</title>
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
        .nav-links a { color: var(--text-dim); text-decoration: none; font-size: 0.8rem; font-weight: 500; letter-spacing: 1.5px; text-transform: uppercase; transition: all 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: var(--neon-blue); }
        .btn-logout { padding: 6px 14px; background: rgba(255,50,50,0.1); border: 1px solid rgba(255,50,50,0.3); color: #ff5050; text-decoration: none; border-radius: 4px; font-size: 0.75rem; font-weight: 600; letter-spacing: 1px; transition: all 0.3s; }
        .btn-logout:hover { background: rgba(255,50,50,0.25); }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .page-header h1 { font-family: 'Orbitron', sans-serif; font-size: 1.3rem; font-weight: 700; }
        .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 25px; }
        .stat-mini { background: var(--card-bg); border: 1px solid rgba(255,255,255,0.05); border-radius: 8px; padding: 16px; text-align: center; }
        .stat-mini .num { font-family: 'Orbitron', sans-serif; font-size: 1.6rem; font-weight: 900; }
        .stat-mini .lbl { color: var(--text-dim); font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; margin-top: 4px; }
        .num.hadir { background: linear-gradient(135deg, #00ff64, #00cc50); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .num.izin { background: linear-gradient(135deg, #ffc800, #ff9900); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .num.sakit { background: linear-gradient(135deg, #ff5050, #ff0000); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .num.total { background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .filter-box { background: var(--card-bg); border: 1px solid rgba(255,255,255,0.05); border-radius: 10px; padding: 18px 22px; margin-bottom: 20px; display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; }
        .filter-group { display: flex; flex-direction: column; gap: 4px; }
        .filter-group label { font-size: 0.7rem; letter-spacing: 1.5px; text-transform: uppercase; color: var(--text-dim); font-weight: 600; }
        .filter-group select, .filter-group input { padding: 8px 12px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 5px; color: var(--text-light); font-family: 'Rajdhani', sans-serif; font-size: 0.9rem; }
        .filter-group select:focus, .filter-group input:focus { outline: none; border-color: var(--neon-blue); }
        .filter-group select option { background: #1a1a2e; }
        .btn-filter { padding: 8px 20px; background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple)); color: #050508; font-family: 'Orbitron', sans-serif; font-size: 0.75rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; border: none; border-radius: 5px; cursor: pointer; transition: all 0.3s; }
        .btn-filter:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,240,255,0.3); }
        .btn-reset-filter { padding: 8px 16px; background: transparent; border: 1px solid rgba(255,255,255,0.1); color: var(--text-dim); font-family: 'Rajdhani', sans-serif; font-size: 0.8rem; font-weight: 600; border-radius: 5px; cursor: pointer; transition: all 0.3s; text-decoration: none; }
        .btn-reset-filter:hover { border-color: var(--neon-blue); color: var(--neon-blue); }
        .table-box { background: var(--card-bg); border: 1px solid rgba(255,255,255,0.05); border-radius: 10px; padding: 20px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 10px 14px; text-align: left; font-family: 'Orbitron', sans-serif; font-size: 0.7rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--neon-blue); background: rgba(0,240,255,0.05); border-bottom: 1px solid rgba(0,240,255,0.15); white-space: nowrap; }
        tbody td { padding: 10px 14px; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 0.85rem; }
        tbody tr:hover { background: rgba(255,255,255,0.02); }
        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 50px; font-size: 0.7rem; font-weight: 600; letter-spacing: 1px; }
        .status-hadir { background: rgba(0,255,100,0.1); color: #00ff64; border: 1px solid rgba(0,255,100,0.3); }
        .status-izin { background: rgba(255,200,0,0.1); color: #ffc800; border: 1px solid rgba(255,200,0,0.3); }
        .status-sakit { background: rgba(255,50,50,0.1); color: #ff5050; border: 1px solid rgba(255,50,50,0.3); }
        .time-checkout { color: var(--neon-pink); font-weight: 600; }
        .time-empty { color: var(--text-dim); font-style: italic; font-size: 0.8rem; }
        .empty { text-align: center; padding: 40px; color: var(--text-dim); font-style: italic; }
        @media (max-width: 768px) { .stats-row { grid-template-columns: repeat(2,1fr); } .filter-box { flex-direction: column; } }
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
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="videos.php">Videos</a></li>
                <li><a href="scripts.php">Scripts</a></li>
                <li><a href="attendance.php" class="active">Absensi</a></li>
                <li><a href="../index.php">Feed</a></li>
            </ul>
            <a href="../logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>📋 Laporan Absensi</h1>
        </div>

        <div class="stats-row">
            <div class="stat-mini"><div class="num total"><?= $stats_total; ?></div><div class="lbl">Total</div></div>
            <div class="stat-mini"><div class="num hadir"><?= $stats_hadir; ?></div><div class="lbl">Hadir</div></div>
            <div class="stat-mini"><div class="num izin"><?= $stats_izin; ?></div><div class="lbl">Izin</div></div>
            <div class="stat-mini"><div class="num sakit"><?= $stats_sakit; ?></div><div class="lbl">Sakit</div></div>
        </div>

        <form class="filter-box" method="GET">
            <div class="filter-group">
                <label>User</label>
                <select name="user">
                    <option value="0">Semua User</option>
                    <?php while ($u = mysqli_fetch_assoc($users)): ?>
                        <option value="<?= $u['id_user']; ?>" <?= $filter_user == $u['id_user'] ? 'selected' : ''; ?>>@<?= htmlspecialchars($u['username']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="filter-group">
                <label>Tanggal</label>
                <input type="date" name="date" value="<?= htmlspecialchars($filter_date); ?>">
            </div>
            <button type="submit" class="btn-filter">Filter</button>
            <a href="attendance.php" class="btn-reset-filter">Reset</a>
        </form>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>User</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($a = mysqli_fetch_assoc($attendance)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td style="font-weight:600; color:var(--neon-blue);">@<?= htmlspecialchars($a['username']); ?></td>
                            <td><?= date('d F Y', strtotime($a['date_attendance'])); ?></td>
                            <td><?= date('H:i', strtotime($a['time_attendance'])); ?></td>
                            <td>
                                <?php if ($a['time_checkout'] && $a['time_checkout'] !== '00:00:00'): ?>
                                    <span class="time-checkout"><?= date('H:i', strtotime($a['time_checkout'])); ?></span>
                                <?php else: ?>
                                    <span class="time-empty">-</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="status-badge status-<?= strtolower($a['status']); ?>"><?= $a['status']; ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($no == 1): ?>
                        <tr><td colspan="6" class="empty">Tidak ada data absensi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="../../js/shared.js"></script>
</body>
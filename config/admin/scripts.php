<?php
include __DIR__ . '/../database.php';
requireAdmin();

$message = "";
$message_type = "";

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = mysqli_query($conn, "SELECT script_file FROM scripts WHERE id_script = $id");
    if ($row = mysqli_fetch_assoc($res)) {
        $file = __DIR__ . '/../../uploads/scripts/' . $row['script_file'];
        if (file_exists($file)) unlink($file);
        mysqli_query($conn, "DELETE FROM script_comments WHERE id_script = $id");
        mysqli_query($conn, "DELETE FROM scripts WHERE id_script = $id");
        $message = "Skrip berhasil dihapus.";
        $message_type = "success";
    }
    header("Location: scripts.php");
    exit;
}

$scripts = mysqli_query($conn, "SELECT s.*, u.username FROM scripts s JOIN users u ON s.id_user = u.id_user ORDER BY s.created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Scripts - Admin Cyber</title>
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
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .page-header h1 { font-family: 'Orbitron', sans-serif; font-size: 1.3rem; font-weight: 700; }
        .msg { padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
        .msg.success { background: rgba(0,255,100,0.1); border: 1px solid rgba(0,255,100,0.3); color: #00ff64; }
        .table-box { background: var(--card-bg); border: 1px solid rgba(255,255,255,0.05); border-radius: 10px; padding: 20px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 10px 14px; text-align: left; font-family: 'Orbitron', sans-serif; font-size: 0.7rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--neon-blue); background: rgba(0,240,255,0.05); border-bottom: 1px solid rgba(0,240,255,0.15); white-space: nowrap; }
        tbody td { padding: 10px 14px; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 0.85rem; }
        tbody tr:hover { background: rgba(255,255,255,0.02); }
        .btn-sm { padding: 4px 10px; border-radius: 3px; font-size: 0.7rem; font-weight: 600; text-decoration: none; letter-spacing: 1px; transition: all 0.3s; border: none; cursor: pointer; }
        .btn-danger { background: rgba(255,50,50,0.1); border: 1px solid rgba(255,50,50,0.3); color: #ff5050; }
        .btn-danger:hover { background: rgba(255,50,50,0.25); }
        .btn-view { background: rgba(0,240,255,0.1); border: 1px solid rgba(0,240,255,0.3); color: var(--neon-blue); }
        .btn-view:hover { background: rgba(0,240,255,0.25); }
        .empty { text-align: center; padding: 40px; color: var(--text-dim); font-style: italic; }
        @media (max-width: 768px) { }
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
                <li><a href="scripts.php" class="active">Scripts</a></li>
                <li><a href="attendance.php">Absensi</a></li>
                <li><a href="../index.php">Feed</a></li>
            </ul>
            <a href="../logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>📄 Kelola Skrip</h1>
            <span style="color:var(--text-dim); font-size:0.85rem;">Total: <?= mysqli_num_rows($scripts); ?> skrip</span>
        </div>

        <?php if ($message): ?>
            <div class="msg <?= $message_type; ?>"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>File</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($s = mysqli_fetch_assoc($scripts)): ?>
                        <tr>
                            <td>#<?= $s['id_script']; ?></td>
                            <td style="font-weight:600;"><?= htmlspecialchars($s['title']); ?></td>
                            <td style="color:var(--neon-blue);">@<?= htmlspecialchars($s['username']); ?></td>
                            <td><span style="padding:2px 8px; background:rgba(180,0,255,0.1); border:1px solid rgba(180,0,255,0.3); color:var(--neon-purple); border-radius:3px; font-size:0.7rem; font-weight:600;"><?= strtoupper(pathinfo($s['script_file'], PATHINFO_EXTENSION)); ?></span></td>
                            <td style="color:var(--text-dim); font-size:0.8rem;"><?= date('d M Y H:i', strtotime($s['created_at'])); ?></td>
                            <td>
                                <div style="display:flex; gap:6px;">
                                    <a href="../../uploads/scripts/<?= htmlspecialchars($s['script_file']); ?>" target="_blank" class="btn-sm btn-view">📖 Buka</a>
                                    <a href="scripts.php?delete=<?= $s['id_script']; ?>" class="btn-sm btn-danger" onclick="return confirm('Yakin hapus skrip ini?')">🗑 Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if (mysqli_num_rows($scripts) == 0): ?>
                        <tr><td colspan="6" class="empty">Belum ada skrip.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="../../js/shared.js"></script>
</body>
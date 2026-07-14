<?php
include __DIR__ . '/../database.php';
requireAdmin();

$message = "";
$message_type = "";

// Toggle admin
if (isset($_GET['toggle_admin'])) {
    $id = intval($_GET['toggle_admin']);
    if ($id != $_SESSION['id_user']) {
        $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT is_admin FROM users WHERE id_user = $id"));
        $new_val = $row['is_admin'] ? 0 : 1;
        mysqli_query($conn, "UPDATE users SET is_admin = $new_val WHERE id_user = $id");
        $message = "Status admin diperbarui.";
        $message_type = "success";
    }
    header("Location: users.php");
    exit;
}

// Hapus user
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id != $_SESSION['id_user']) {
        mysqli_query($conn, "DELETE FROM users WHERE id_user = $id");
        $message = "User berhasil dihapus.";
        $message_type = "success";
    }
    header("Location: users.php");
    exit;
}

// Reset password
if (isset($_POST['reset_password'])) {
    $id = intval($_POST['user_id']);
    $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE users SET password = '$new_pass' WHERE id_user = $id");
    $message = "Password berhasil direset.";
    $message_type = "success";
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Users - Admin Cyber</title>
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
        .admin-tag { display: inline-block; padding: 2px 8px; background: rgba(255,0,128,0.1); border: 1px solid rgba(255,0,128,0.3); color: var(--neon-pink); border-radius: 3px; font-size: 0.65rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
        .user-tag { display: inline-block; padding: 2px 8px; background: rgba(0,240,255,0.1); border: 1px solid rgba(0,240,255,0.3); color: var(--neon-blue); border-radius: 3px; font-size: 0.65rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
        .btn-sm { padding: 4px 10px; border-radius: 3px; font-size: 0.7rem; font-weight: 600; text-decoration: none; letter-spacing: 1px; transition: all 0.3s; border: none; cursor: pointer; }
        .btn-promote { background: rgba(0,255,100,0.1); border: 1px solid rgba(0,255,100,0.3); color: #00ff64; }
        .btn-promote:hover { background: rgba(0,255,100,0.25); }
        .btn-demote { background: rgba(255,200,0,0.1); border: 1px solid rgba(255,200,0,0.3); color: #ffc800; }
        .btn-demote:hover { background: rgba(255,200,0,0.25); }
        .btn-danger { background: rgba(255,50,50,0.1); border: 1px solid rgba(255,50,50,0.3); color: #ff5050; }
        .btn-danger:hover { background: rgba(255,50,50,0.25); }
        .btn-reset { background: rgba(180,0,255,0.1); border: 1px solid rgba(180,0,255,0.3); color: var(--neon-purple); }
        .btn-reset:hover { background: rgba(180,0,255,0.25); }
        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .modal-bg { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center; }
        .modal-bg.show { display: flex; }
        .modal { background: var(--card-bg); border: 1px solid rgba(0,240,255,0.15); border-radius: 12px; padding: 30px; width: 380px; max-width: 90%; }
        .modal h3 { font-family: 'Orbitron', sans-serif; font-size: 1rem; margin-bottom: 20px; }
        .modal input { width: 100%; padding: 10px 14px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 6px; color: var(--text-light); font-family: 'Rajdhani', sans-serif; font-size: 1rem; margin-bottom: 15px; }
        .modal input:focus { outline: none; border-color: var(--neon-blue); }
        .modal-btns { display: flex; gap: 10px; justify-content: flex-end; }
        @media (max-width: 768px) { .page-header { flex-direction: column; gap: 10px; } }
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
                <li><a href="users.php" class="active">Users</a></li>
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
            <h1>👥 Kelola Pengguna</h1>
            <span style="color:var(--text-dim); font-size:0.85rem;">Total: <?= mysqli_num_rows($users); ?> user</span>
        </div>

        <?php if ($message): ?>
            <div class="msg <?= $message_type; ?>"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($u = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td>#<?= $u['id_user']; ?></td>
                            <td style="font-weight:600;"><?= htmlspecialchars($u['username']); ?></td>
                            <td style="color:var(--text-dim);"><?= htmlspecialchars($u['email']); ?></td>
                            <td>
                                <?php if ($u['is_admin']): ?>
                                    <span class="admin-tag">Admin</span>
                                <?php else: ?>
                                    <span class="user-tag">User</span>
                                <?php endif; ?>
                            </td>
                            <td style="color:var(--text-dim); font-size:0.8rem;"><?= date('d M Y', strtotime($u['created_at'])); ?></td>
                            <td>
                                <div class="actions">
                                    <?php if ($u['id_user'] != $_SESSION['id_user']): ?>
                                        <?php if ($u['is_admin']): ?>
                                            <a href="users.php?toggle_admin=<?= $u['id_user']; ?>" class="btn-sm btn-demote" onclick="return confirm('Jadikan user biasa?')">↓ Demote</a>
                                        <?php else: ?>
                                            <a href="users.php?toggle_admin=<?= $u['id_user']; ?>" class="btn-sm btn-promote" onclick="return confirm('Jadikan admin?')">↑ Promote</a>
                                        <?php endif; ?>
                                        <button class="btn-sm btn-reset" onclick="openReset(<?= $u['id_user']; ?>, '<?= htmlspecialchars($u['username']); ?>')">🔑 Reset Pass</button>
                                        <a href="users.php?delete=<?= $u['id_user']; ?>" class="btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini? Semua datanya ikut terhapus!')">🗑 Hapus</a>
                                    <?php else: ?>
                                        <span style="color:var(--text-dim); font-size:0.75rem;">← Anda</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Reset Password -->
    <div class="modal-bg" id="resetModal">
        <div class="modal">
            <h3>🔑 Reset Password</h3>
            <form action="" method="POST">
                <input type="hidden" name="user_id" id="resetUserId">
                <p style="margin-bottom:10px; color:var(--text-dim);">User: <strong style="color:var(--neon-blue);" id="resetUsername"></strong></p>
                <input type="password" name="new_password" placeholder="Password baru..." required minlength="4">
                <div class="modal-btns">
                    <button type="button" class="btn-sm btn-demote" onclick="closeReset()">Batal</button>
                    <button type="submit" name="reset_password" class="btn-sm btn-reset">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openReset(id, name) {
            document.getElementById('resetUserId').value = id;
            document.getElementById('resetUsername').textContent = name;
            document.getElementById('resetModal').classList.add('show');
        }
        function closeReset() {
            document.getElementById('resetModal').classList.remove('show');
        }
    </script>
    <script src="../../js/shared.js"></script>
</body>
</html>
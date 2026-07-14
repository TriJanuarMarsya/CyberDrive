<?php
include __DIR__ . '/database.php';
requireLogin();

if (isset($_POST['submit_comment'])) {
    $user_id = $_SESSION['id_user'];
    $text = mysqli_real_escape_string($conn, $_POST['comment_text']);
    
    if (!empty($_POST['id_video'])) {
        $id_vid = intval($_POST['id_video']);
        mysqli_query($conn, "INSERT INTO video_comments (id_video, id_user, comment_text) VALUES ('$id_vid', '$user_id', '$text')");
    } elseif (!empty($_POST['id_script'])) {
        $id_scr = intval($_POST['id_script']);
        mysqli_query($conn, "INSERT INTO script_comments (id_script, id_user, comment_text) VALUES ('$id_scr', '$user_id', '$text')");
    }
    header("Location: index.php");
    exit;
}

$videos = mysqli_query($conn, "SELECT v.*, u.username FROM videos v JOIN users u ON v.id_user = u.id_user ORDER BY v.id_video DESC");
$scripts = mysqli_query($conn, "SELECT s.*, u.username FROM scripts s JOIN users u ON s.id_user = u.id_user ORDER BY s.id_script DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feed Konten - Cyber</title>
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/responsive.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --neon-blue: #00f0ff;
            --neon-purple: #b400ff;
            --neon-pink: #ff0080;
            --dark-bg: #0a0a0f;
            --card-bg: rgba(15, 15, 25, 0.8);
            --text-light: #e0e0ff;
            --text-dim: #6a6a8a;
        }
        body { font-family: 'Rajdhani', sans-serif; background: var(--dark-bg); color: var(--text-light); min-height: 100vh; }
        nav { padding: 20px 50px; display: flex; justify-content: space-between; align-items: center; background: rgba(5,5,8,0.95); border-bottom: 1px solid rgba(0,240,255,0.1); }
        .logo { font-family: 'Orbitron', sans-serif; font-size: 1.5rem; font-weight: 900; background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; text-decoration: none; letter-spacing: 3px; }
        .logo span { -webkit-text-fill-color: var(--neon-pink); }
        .nav-links { display: flex; gap: 25px; list-style: none; }
        .nav-links a { color: var(--text-dim); text-decoration: none; font-size: 0.9rem; font-weight: 500; letter-spacing: 2px; text-transform: uppercase; transition: all 0.3s; }
        .nav-links a:hover { color: var(--neon-blue); text-shadow: 0 0 15px rgba(0,240,255,0.5); }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .feed-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
        .feed-col { display: flex; flex-direction: column; gap: 20px; }
        .feed-header { font-family: 'Orbitron', sans-serif; font-size: 1.1rem; font-weight: 700; padding-bottom: 12px; border-bottom: 2px solid rgba(0,240,255,0.15); }
        .item { background: var(--card-bg); border: 1px solid rgba(255,255,255,0.05); border-radius: 10px; padding: 20px; transition: border-color 0.3s; }
        .item:hover { border-color: rgba(0,240,255,0.15); }
        .item h4 { font-family: 'Orbitron', sans-serif; font-size: 0.95rem; margin-bottom: 6px; }
        .item .meta { font-size: 0.8rem; color: var(--text-dim); margin-bottom: 4px; }
        .item .sound { color: var(--neon-purple); font-size: 0.8rem; margin-bottom: 12px; display: block; }
        .item video { width: 100%; border-radius: 6px; margin-bottom: 10px; }
        .item .desc { color: var(--text-dim); font-size: 0.9rem; margin-bottom: 10px; line-height: 1.5; }
        .item .file-link { display: inline-block; padding: 8px 16px; background: rgba(0,240,255,0.1); border: 1px solid rgba(0,240,255,0.25); color: var(--neon-blue); text-decoration: none; border-radius: 4px; font-size: 0.85rem; font-weight: 600; transition: all 0.3s; }
        .item .file-link:hover { background: rgba(0,240,255,0.2); }
        .comments { background: rgba(255,255,255,0.02); padding: 14px; margin-top: 12px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.03); }
        .comments h5 { font-family: 'Orbitron', sans-serif; font-size: 0.75rem; color: var(--text-dim); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 10px; }
        .comment-item { padding: 6px 0; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 0.9rem; }
        .comment-item:last-of-type { border-bottom: none; }
        .comment-item strong { color: var(--neon-blue); }
        .comment-form { display: flex; gap: 8px; margin-top: 10px; }
        .comment-form input[type="text"] { flex: 1; padding: 8px 12px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: var(--text-light); font-family: 'Rajdhani', sans-serif; font-size: 0.9rem; }
        .comment-form input[type="text"]:focus { outline: none; border-color: var(--neon-blue); }
        .comment-form button { padding: 8px 16px; background: rgba(0,240,255,0.15); border: 1px solid rgba(0,240,255,0.3); color: var(--neon-blue); border-radius: 4px; cursor: pointer; font-family: 'Rajdhani', sans-serif; font-weight: 600; font-size: 0.85rem; transition: all 0.3s; }
        .comment-form button:hover { background: rgba(0,240,255,0.25); }
        .no-content { text-align: center; padding: 40px; color: var(--text-dim); font-style: italic; background: var(--card-bg); border-radius: 10px; border: 1px solid rgba(255,255,255,0.05); }
        @media (max-width: 768px) { .feed-grid { grid-template-columns: 1fr; } }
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
            <a href="logout.php" style="padding:6px 16px; background:rgba(255,50,50,0.1); border:1px solid rgba(255,50,50,0.3); color:#ff5050; text-decoration:none; border-radius:4px; font-size:0.8rem; font-weight:600; letter-spacing:1px; transition:all 0.3s;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="feed-grid">
            <div class="feed-col">
                <div class="feed-header">🎥 Feed Video</div>
                <?php $has_video = false; while($v = mysqli_fetch_assoc($videos)): $has_video = true; ?>
                    <div class="item">
                        <h4><?= htmlspecialchars($v['title']); ?></h4>
                        <div class="meta">Diupload oleh: @<?= htmlspecialchars($v['username']); ?></div>
                        <span class="sound">🎵 <?= htmlspecialchars($v['sound_name'] ?: 'Original Sound'); ?></span>
                        <video controls preload="metadata">
                            <source src="../uploads/videos/<?= htmlspecialchars($v['video_file']); ?>" type="video/mp4">
                        </video>
                        <div class="comments">
                            <h5>Komentar</h5>
                            <?php
                            $vid_id = $v['id_video'];
                            $c_query = mysqli_query($conn, "SELECT vc.*, u.username FROM video_comments vc JOIN users u ON vc.id_user = u.id_user WHERE vc.id_video = '$vid_id' ORDER BY vc.id_comment ASC");
                            while($c = mysqli_fetch_assoc($c_query)) {
                                echo '<div class="comment-item"><strong>@' . htmlspecialchars($c['username']) . ':</strong> ' . htmlspecialchars($c['comment_text']) . '</div>';
                            }
                            ?>
                            <form action="" method="POST" class="comment-form">
                                <input type="hidden" name="id_video" value="<?= $v['id_video']; ?>">
                                <input type="text" name="comment_text" placeholder="Tulis komentar..." required>
                                <button type="submit" name="submit_comment">Kirim</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
                <?php if (!$has_video): ?>
                    <div class="no-content">Belum ada video. <a href="upload.php" style="color:var(--neon-blue);">Upload sekarang!</a></div>
                <?php endif; ?>
            </div>

            <div class="feed-col">
                <div class="feed-header">📄 Feed Skrip / Dokumen</div>
                <?php $has_script = false; while($s = mysqli_fetch_assoc($scripts)): $has_script = true; ?>
                    <div class="item">
                        <h4><?= htmlspecialchars($s['title']); ?></h4>
                        <div class="meta">Penulis: @<?= htmlspecialchars($s['username']); ?></div>
                        <p class="desc"><?= htmlspecialchars($s['description'] ?: 'Tidak ada deskripsi'); ?></p>
                        <a href="../uploads/scripts/<?= htmlspecialchars($s['script_file']); ?>" target="_blank" class="file-link">📖 Buka / Download File Skrip</a>
                        <div class="comments">
                            <h5>Komentar</h5>
                            <?php
                            $scr_id = $s['id_script'];
                            $sc_query = mysqli_query($conn, "SELECT sc.*, u.username FROM script_comments sc JOIN users u ON sc.id_user = u.id_user WHERE sc.id_script = '$scr_id' ORDER BY sc.id_comment ASC");
                            while($sc = mysqli_fetch_assoc($sc_query)) {
                                echo '<div class="comment-item"><strong>@' . htmlspecialchars($sc['username']) . ':</strong> ' . htmlspecialchars($sc['comment_text']) . '</div>';
                            }
                            ?>
                            <form action="" method="POST" class="comment-form">
                                <input type="hidden" name="id_script" value="<?= $s['id_script']; ?>">
                                <input type="text" name="comment_text" placeholder="Tulis komentar..." required>
                                <button type="submit" name="submit_comment">Kirim</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
                <?php if (!$has_script): ?>
                    <div class="no-content">Belum ada skrip. <a href="upload.php" style="color:var(--neon-blue);">Upload sekarang!</a></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="../js/shared.js"></script>
</body>
</html>
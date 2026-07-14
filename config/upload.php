<?php
include __DIR__ . '/database.php';
requireLogin();

$message = "";
$message_type = "";

$ROOT = dirname(__DIR__);

// ============ UPLOAD VIDEO ============
if (isset($_POST['upload_video'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $sound = mysqli_real_escape_string($conn, $_POST['sound_name']);
    $user_id = $_SESSION['id_user'];

    if (empty(trim($_POST['title']))) {
        $message = "Judul video wajib diisi!";
        $message_type = "error";
    } elseif (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
        $message = "Pilih file video terlebih dahulu!";
        $message_type = "error";
    } else {
        $allowed_video = ['video/mp4', 'video/webm', 'video/ogg', 'video/quicktime', 'video/x-msvideo', 'video/x-matroska', 'application/octet-stream', ''];
        $file_type = $_FILES['video']['type'];
        $ext = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['mp4', 'webm', 'ogg', 'ogv', 'mov', 'avi', 'mkv'];

        if (!in_array($ext, $allowed_ext)) {
            $message = "Format video tidak didukung! (MP4, WebM, OGG, MOV)";
            $message_type = "error";
        } elseif ($_FILES['video']['size'] > 100 * 1024 * 1024) {
            $message = "Ukuran video maksimal 100MB!";
            $message_type = "error";
        } else {
            $filename = 'vid_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $target_dir = $ROOT . '/uploads/videos/';
            $target = $target_dir . $filename;

            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            if (move_uploaded_file($_FILES['video']['tmp_name'], $target)) {
                $query = "INSERT INTO videos (id_user, title, video_file, sound_name) VALUES ('$user_id', '$title', '$filename', '$sound')";
                if (mysqli_query($conn, $query)) {
                    $message = "Video berhasil diunggah!";
                    $message_type = "success";
                } else {
                    $message = "Gagal menyimpan ke database: " . mysqli_error($conn);
                    $message_type = "error";
                    unlink($target);
                }
            } else {
                $message = "Gagal memindahkan file video ke server!";
                $message_type = "error";
            }
        }
    }
}

// ============ UPLOAD SKRIP ============
if (isset($_POST['upload_script'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $user_id = $_SESSION['id_user'];

    if (empty(trim($_POST['title']))) {
        $message = "Judul skrip wajib diisi!";
        $message_type = "error";
    } elseif (!isset($_FILES['script']) || $_FILES['script']['error'] !== UPLOAD_ERR_OK) {
        $message = "Pilih file skrip terlebih dahulu!";
        $message_type = "error";
    } else {
        $allowed_ext = ['pdf', 'docx', 'doc', 'txt', 'rtf', 'odt'];
        $ext = strtolower(pathinfo($_FILES['script']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext)) {
            $message = "Format file tidak didukung! (PDF, DOCX, DOC, TXT)";
            $message_type = "error";
        } elseif ($_FILES['script']['size'] > 20 * 1024 * 1024) {
            $message = "Ukuran file maksimal 20MB!";
            $message_type = "error";
        } else {
            $filename = 'scr_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $target_dir = $ROOT . '/uploads/scripts/';
            $target = $target_dir . $filename;

            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            if (move_uploaded_file($_FILES['script']['tmp_name'], $target)) {
                $query = "INSERT INTO scripts (id_user, title, script_file, description) VALUES ('$user_id', '$title', '$filename', '$desc')";
                if (mysqli_query($conn, $query)) {
                    $message = "Skrip berhasil diunggah!";
                    $message_type = "success";
                } else {
                    $message = "Gagal menyimpan ke database: " . mysqli_error($conn);
                    $message_type = "error";
                    unlink($target);
                }
            } else {
                $message = "Gagal memindahkan file skrip ke server!";
                $message_type = "error";
            }
        }
    }
}

// ============ DELETE KONTEN ============
if (isset($_GET['delete_video'])) {
    $id = intval($_GET['delete_video']);
    $user_id = $_SESSION['id_user'];
    $res = mysqli_query($conn, "SELECT video_file FROM videos WHERE id_video = $id AND id_user = $user_id");
    if ($row = mysqli_fetch_assoc($res)) {
        $file_path = $ROOT . '/uploads/videos/' . $row['video_file'];
        if (file_exists($file_path)) unlink($file_path);
        mysqli_query($conn, "DELETE FROM videos WHERE id_video = $id");
        $message = "Video berhasil dihapus.";
        $message_type = "success";
    }
    header("Location: upload.php");
    exit;
}

if (isset($_GET['delete_script'])) {
    $id = intval($_GET['delete_script']);
    $user_id = $_SESSION['id_user'];
    $res = mysqli_query($conn, "SELECT script_file FROM scripts WHERE id_script = $id AND id_user = $user_id");
    if ($row = mysqli_fetch_assoc($res)) {
        $file_path = $ROOT . '/uploads/scripts/' . $row['script_file'];
        if (file_exists($file_path)) unlink($file_path);
        mysqli_query($conn, "DELETE FROM scripts WHERE id_script = $id");
        $message = "Skrip berhasil dihapus.";
        $message_type = "success";
    }
    header("Location: upload.php");
    exit;
}

$user_id = $_SESSION['id_user'];
$my_videos = mysqli_query($conn, "SELECT * FROM videos WHERE id_user = $user_id ORDER BY id_video DESC");
$my_scripts = mysqli_query($conn, "SELECT * FROM scripts WHERE id_user = $user_id ORDER BY id_script DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Konten - Cyber</title>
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
            --darker-bg: #050508;
            --card-bg: rgba(15, 15, 25, 0.8);
            --text-light: #e0e0ff;
            --text-dim: #6a6a8a;
        }
        body {
            font-family: 'Rajdhani', sans-serif;
            background: var(--dark-bg);
            color: var(--text-light);
            min-height: 100vh;
        }
        nav {
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(5, 5, 8, 0.95);
            border-bottom: 1px solid rgba(0, 240, 255, 0.1);
        }
        .logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
            letter-spacing: 3px;
        }
        .logo span { -webkit-text-fill-color: var(--neon-pink); }
        .nav-links { display: flex; gap: 25px; list-style: none; }
        .nav-links a {
            color: var(--text-dim);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            transition: all 0.3s;
        }
        .nav-links a:hover { color: var(--neon-blue); text-shadow: 0 0 15px rgba(0, 240, 255, 0.5); }
        .container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .user-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            border: 1px solid rgba(0, 240, 255, 0.2);
            border-radius: 50px;
            color: var(--neon-blue);
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
        .msg {
            padding: 14px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-weight: 500;
        }
        .msg.success { background: rgba(0, 255, 100, 0.1); border: 1px solid rgba(0, 255, 100, 0.3); color: #00ff64; }
        .msg.error { background: rgba(255, 50, 50, 0.1); border: 1px solid rgba(255, 50, 50, 0.3); color: #ff3232; }
        .upload-box {
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 35px;
            margin-bottom: 30px;
        }
        .upload-box h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 25px;
        }
        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--text-dim);
            margin-bottom: 6px;
        }
        .form-group input[type="text"],
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            color: var(--text-light);
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        .form-group input[type="text"]:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--neon-blue);
            box-shadow: 0 0 10px rgba(0, 240, 255, 0.15);
        }
        .form-group textarea { resize: vertical; min-height: 80px; }
        .file-input-wrapper input[type="file"] {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            color: var(--text-light);
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            cursor: pointer;
        }
        .btn-upload {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 30px;
            background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple));
            color: var(--darker-bg);
            font-family: 'Orbitron', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 5px;
        }
        .btn-upload:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 240, 255, 0.3);
        }
        .section-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.3rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .content-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; }
        .content-card {
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 20px;
            transition: all 0.3s;
        }
        .content-card:hover { border-color: rgba(0, 240, 255, 0.2); transform: translateY(-3px); }
        .content-card h4 { font-family: 'Orbitron', sans-serif; font-size: 0.95rem; margin-bottom: 8px; }
        .content-card .meta { font-size: 0.8rem; color: var(--text-dim); margin-bottom: 10px; }
        .content-card video { width: 100%; border-radius: 6px; margin-bottom: 10px; }
        .btn-delete {
            display: inline-block;
            padding: 6px 14px;
            background: rgba(255, 50, 50, 0.1);
            border: 1px solid rgba(255, 50, 50, 0.3);
            color: #ff5050;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 8px;
        }
        .btn-delete:hover { background: rgba(255, 50, 50, 0.25); }
        .btn-view {
            display: inline-block;
            padding: 6px 14px;
            background: rgba(0, 240, 255, 0.1);
            border: 1px solid rgba(0, 240, 255, 0.3);
            color: var(--neon-blue);
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 8px;
            margin-right: 6px;
        }
        .btn-view:hover { background: rgba(0, 240, 255, 0.25); }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: var(--text-dim);
            font-style: italic;
        }
        @media (max-width: 768px) {
            .upload-box { padding: 20px; }
        }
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
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
            <h1 class="section-title" style="margin:0; border:none; padding:0;">Upload Panel</h1>
            <div class="user-badge">👤 <?= htmlspecialchars($_SESSION['username']); ?></div>
        </div>

        <?php if ($message): ?>
            <div class="msg <?= $message_type; ?>"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="upload-box">
            <h3>🎥 Upload Video + Sound Info</h3>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Judul Video</label>
                    <input type="text" name="title" placeholder="Masukkan judul video..." required>
                </div>
                <div class="form-group">
                    <label>Nama Sound / Musik</label>
                    <input type="text" name="sound_name" placeholder="Contoh: Original Audio - Budi">
                </div>
                <div class="form-group">
                    <label>Pilih File Video (MP4/WebM/OGG, max 100MB)</label>
                    <div class="file-input-wrapper">
                        <input type="file" name="video" accept="video/mp4,video/webm,video/ogg" required>
                    </div>
                </div>
                <button type="submit" name="upload_video" class="btn-upload">⬆ Unggah Video</button>
            </form>
        </div>

        <div class="upload-box">
            <h3>📄 Upload Skrip / Dokumen</h3>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Judul Skrip</label>
                    <input type="text" name="title" placeholder="Masukkan judul skrip..." required>
                </div>
                <div class="form-group">
                    <label>Deskripsi / Sinopsis</label>
                    <textarea name="description" rows="3" placeholder="Tuliskan deskripsi singkat..."></textarea>
                </div>
                <div class="form-group">
                    <label>Pilih File (PDF/DOCX/TXT, max 20MB)</label>
                    <div class="file-input-wrapper">
                        <input type="file" name="script" accept=".pdf,.docx,.doc,.txt,.rtf,.odt" required>
                    </div>
                </div>
                <button type="submit" name="upload_script" class="btn-upload">⬆ Unggah Skrip</button>
            </form>
        </div>

        <h2 class="section-title">🎬 Video Saya</h2>
        <div class="content-grid">
            <?php
            $has_video = false;
            while ($v = mysqli_fetch_assoc($my_videos)):
                $has_video = true;
            ?>
                <div class="content-card">
                    <h4><?= htmlspecialchars($v['title']); ?></h4>
                    <div class="meta">🎵 <?= htmlspecialchars($v['sound_name'] ?: 'Tanpa judul'); ?></div>
                    <video controls>
                        <source src="../uploads/videos/<?= htmlspecialchars($v['video_file']); ?>" type="video/mp4">
                    </video>
                    <a href="upload.php?delete_video=<?= $v['id_video']; ?>" class="btn-delete" onclick="return confirm('Yakin hapus video ini?')">🗑 Hapus</a>
                </div>
            <?php endwhile; ?>
            <?php if (!$has_video): ?>
                <div class="empty-state" style="grid-column: 1/-1;">Belum ada video yang diunggah.</div>
            <?php endif; ?>
        </div>

        <h2 class="section-title" style="margin-top:40px;">📑 Skrip Saya</h2>
        <div class="content-grid">
            <?php
            $has_script = false;
            while ($s = mysqli_fetch_assoc($my_scripts)):
                $has_script = true;
            ?>
                <div class="content-card">
                    <h4><?= htmlspecialchars($s['title']); ?></h4>
                    <div class="meta">📄 <?= strtoupper(pathinfo($s['script_file'], PATHINFO_EXTENSION)); ?></div>
                    <p style="color:var(--text-dim); font-size:0.9rem; margin-bottom:10px;"><?= htmlspecialchars($s['description'] ?: 'Tidak ada deskripsi'); ?></p>
                    <a href="../uploads/scripts/<?= htmlspecialchars($s['script_file']); ?>" target="_blank" class="btn-view">📖 Buka</a>
                    <a href="upload.php?delete_script=<?= $s['id_script']; ?>" class="btn-delete" onclick="return confirm('Yakin hapus skrip ini?')">🗑 Hapus</a>
                </div>
            <?php endwhile; ?>
            <?php if (!$has_script): ?>
                <div class="empty-state" style="grid-column: 1/-1;">Belum ada skrip yang diunggah.</div>
            <?php endif; ?>
        </div>
    </div>
    <script src="../js/shared.js"></script>
</body>
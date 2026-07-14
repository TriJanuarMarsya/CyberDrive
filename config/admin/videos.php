<?php
include __DIR__ . '/../database.php';
requireAdmin();

$message = "";
$message_type = "";

// Hapus video
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = mysqli_query($conn, "SELECT video_file FROM videos WHERE id_video = $id");
    if ($row = mysqli_fetch_assoc($res)) {
        $file = __DIR__ . '/../../uploads/videos/' . $row['video_file'];
        if (file_exists($file)) unlink($file);
        mysqli_query($conn, "DELETE FROM video_comments WHERE id_video = $id");
        mysqli_query($conn, "DELETE FROM videos WHERE id_video = $id");
        $message = "Video berhasil dihapus.";
        $message_type = "success";
    }
    header("Location: videos.php");
    exit;
}

$videos = mysqli_query($conn, "SELECT v.*, u.username FROM videos v JOIN users u ON v.id_user = u.id_user ORDER BY v.created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Videos - Admin Cyber</title>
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

        /* Video Player Modal */
        .video-modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.95);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }
        .video-modal-overlay.active { display: flex; }
        .video-modal {
            background: #0d0d15;
            border: 1px solid rgba(0,240,255,0.2);
            border-radius: 16px;
            max-width: 960px;
            width: 100%;
            overflow: hidden;
            box-shadow: 0 0 60px rgba(0,240,255,0.15), 0 0 120px rgba(180,0,255,0.1);
            animation: modalIn 0.3s ease;
        }
        @keyframes modalIn { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .video-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            border-bottom: 1px solid rgba(0,240,255,0.1);
            background: rgba(0,240,255,0.03);
        }
        .video-modal-header h3 { font-family: 'Orbitron', sans-serif; font-size: 0.9rem; font-weight: 700; }
        .video-modal-header .meta { font-size: 0.8rem; color: var(--text-dim); margin-top: 3px; }
        .btn-close-modal {
            width: 36px; height: 36px;
            background: rgba(255,50,50,0.1);
            border: 1px solid rgba(255,50,50,0.3);
            color: #ff5050;
            border-radius: 50%;
            font-size: 1.1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        .btn-close-modal:hover { background: rgba(255,50,50,0.3); transform: rotate(90deg); }
        .video-modal-body { padding: 0; background: #000; position: relative; }
        .video-modal-body video {
            width: 100%;
            max-height: 540px;
            display: block;
            background: #000;
            outline: none;
        }
        .video-modal-footer {
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(0,240,255,0.1);
            background: rgba(0,240,255,0.02);
            flex-wrap: wrap;
            gap: 10px;
        }
        .video-modal-footer .sound-info { font-size: 0.85rem; color: var(--neon-purple); }
        .video-modal-footer .date-info { font-size: 0.8rem; color: var(--text-dim); }
        .volume-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            background: rgba(0,255,100,0.1);
            border: 1px solid rgba(0,255,100,0.3);
            color: #00ff64;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Thumbnail preview in table */
        .thumb-preview {
            width: 50px;
            height: 35px;
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid rgba(0,240,255,0.2);
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            display: inline-block;
        }
        .thumb-preview:hover { border-color: var(--neon-blue); box-shadow: 0 0 10px rgba(0,240,255,0.3); }
        .thumb-preview video { width: 100%; height: 100%; object-fit: cover; pointer-events: none; }
        .thumb-overlay {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 18px; height: 18px;
            background: rgba(0,240,255,0.85);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.5rem;
            color: #050508;
            font-weight: 900;
            pointer-events: none;
        }

        /* Grid view */
        .view-toggle { display: flex; gap: 6px; }
        .view-btn { padding: 6px 12px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); color: var(--text-dim); border-radius: 4px; cursor: pointer; font-size: 0.8rem; transition: all 0.3s; }
        .view-btn.active { background: rgba(0,240,255,0.1); border-color: rgba(0,240,255,0.3); color: var(--neon-blue); }

        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 18px;
            display: none;
        }
        .video-grid.active { display: grid; }
        .table-box.hidden { display: none; }

        .video-card {
            background: var(--card-bg);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s;
            cursor: pointer;
        }
        .video-card:hover { border-color: rgba(0,240,255,0.2); transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.3); }
        .video-card .thumb {
            width: 100%;
            height: 160px;
            background: #000;
            position: relative;
            overflow: hidden;
        }
        .video-card .thumb video { width: 100%; height: 100%; object-fit: cover; pointer-events: none; }
        .video-card .thumb .play-overlay {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 50px; height: 50px;
            background: rgba(0,240,255,0.85);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #050508;
            font-weight: 900;
            transition: all 0.3s;
        }
        .video-card:hover .play-overlay { transform: translate(-50%, -50%) scale(1.1); box-shadow: 0 0 20px rgba(0,240,255,0.5); }
        .video-card .card-info { padding: 14px; }
        .video-card .card-info h4 { font-family: 'Orbitron', sans-serif; font-size: 0.85rem; margin-bottom: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .video-card .card-meta { font-size: 0.78rem; color: var(--text-dim); margin-bottom: 4px; }
        .video-card .card-sound { font-size: 0.78rem; color: var(--neon-purple); margin-bottom: 10px; }
        .video-card .card-actions { display: flex; gap: 8px; }
        .video-card .card-actions .btn-sm { flex: 1; text-align: center; }

        @media (max-width: 768px) { .video-modal { margin: 10px; } }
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
                <li><a href="videos.php" class="active">Videos</a></li>
                <li><a href="scripts.php">Scripts</a></li>
                <li><a href="attendance.php">Absensi</a></li>
                <li><a href="../index.php">Feed</a></li>
            </ul>
            <a href="../logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>

    <!-- Video Player Modal -->
    <div class="video-modal-overlay" id="videoModal">
        <div class="video-modal">
            <div class="video-modal-header">
                <div>
                    <h3 id="modalTitle">-</h3>
                    <div class="meta" id="modalUploader">-</div>
                </div>
                <button class="btn-close-modal" onclick="closeModal()">&times;</button>
            </div>
            <div class="video-modal-body">
                <video id="modalVideo" controls playsinline preload="auto"></video>
                <div id="videoError" style="display:none; padding:30px; text-align:center; color:var(--text-dim);">
                    <p style="font-size:1.2rem; margin-bottom:10px;">⚠️ Gagal memutar video</p>
                    <p style="font-size:0.85rem;">File mungkin belum di-upload atau format tidak didukung browser.</p>
                </div>
            </div>
            <div class="video-modal-footer">
                <div class="sound-info" id="modalSound">-</div>
                <div class="volume-badge" id="volumeBadge">🔊 Audio Aktif</div>
                <div class="date-info" id="modalDate">-</div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="page-header">
            <h1>🎥 Kelola Video</h1>
            <div style="display:flex; align-items:center; gap:15px;">
                <span style="color:var(--text-dim); font-size:0.85rem;">Total: <?= mysqli_num_rows($videos); ?> video</span>
                <div class="view-toggle">
                    <button class="view-btn active" onclick="toggleView('table')">☰ Tabel</button>
                    <button class="view-btn" onclick="toggleView('grid')">▦ Grid</button>
                </div>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="msg <?= $message_type; ?>"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <!-- TABLE VIEW -->
        <div class="table-box" id="tableView">
            <table>
                <thead>
                    <tr>
                        <th>Preview</th>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Upload Oleh</th>
                        <th>Sound</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $videos_arr = [];
                    while ($v = mysqli_fetch_assoc($videos)) $videos_arr[] = $v;
                    mysqli_data_seek($videos, 0);
                    ?>
                    <?php foreach ($videos_arr as $v): ?>
                        <tr>
                            <td>
                                <div class="thumb-preview" onclick="openModal(<?= htmlspecialchars(json_encode($v)); ?>)">
                                    <video src="../../uploads/videos/<?= htmlspecialchars($v['video_file']); ?>" muted preload="metadata"></video>
                                    <div class="thumb-overlay">▶</div>
                                </div>
                            </td>
                            <td>#<?= $v['id_video']; ?></td>
                            <td style="font-weight:600;"><?= htmlspecialchars($v['title']); ?></td>
                            <td style="color:var(--neon-blue);">@<?= htmlspecialchars($v['username']); ?></td>
                            <td style="color:var(--neon-purple); font-size:0.82rem;"><?= htmlspecialchars($v['sound_name'] ?: '-'); ?></td>
                            <td style="color:var(--text-dim); font-size:0.8rem;"><?= date('d M Y H:i', strtotime($v['created_at'])); ?></td>
                            <td>
                                <div style="display:flex; gap:6px;">
                                    <button onclick="openModal(<?= htmlspecialchars(json_encode($v)); ?>)" class="btn-sm btn-view">▶ Play</button>
                                    <a href="videos.php?delete=<?= $v['id_video']; ?>" class="btn-sm btn-danger" onclick="return confirm('Yakin hapus video ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($videos_arr)): ?>
                        <tr><td colspan="7" class="empty">Belum ada video.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- GRID VIEW -->
        <div class="video-grid" id="gridView">
            <?php foreach ($videos_arr as $v): ?>
                <div class="video-card" onclick="openModal(<?= htmlspecialchars(json_encode($v)); ?>)">
                    <div class="thumb">
                        <video src="../../uploads/videos/<?= htmlspecialchars($v['video_file']); ?>" muted preload="metadata"></video>
                        <div class="play-overlay">▶</div>
                    </div>
                    <div class="card-info">
                        <h4><?= htmlspecialchars($v['title']); ?></h4>
                        <div class="card-meta">@<?= htmlspecialchars($v['username']); ?> &middot; <?= date('d M Y', strtotime($v['created_at'])); ?></div>
                        <div class="card-sound">🎵 <?= htmlspecialchars($v['sound_name'] ?: 'Original Sound'); ?></div>
                        <div class="card-actions">
                            <button onclick="event.stopPropagation(); openModal(<?= htmlspecialchars(json_encode($v)); ?>)" class="btn-sm btn-view">▶ Play</button>
                            <a href="videos.php?delete=<?= $v['id_video']; ?>" class="btn-sm btn-danger" onclick="event.stopPropagation(); return confirm('Yakin hapus video ini?')">Hapus</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($videos_arr)): ?>
                <div class="empty" style="grid-column: 1/-1;">Belum ada video.</div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function openModal(video) {
            const modal = document.getElementById('videoModal');
            const player = document.getElementById('modalVideo');
            const errBox = document.getElementById('videoError');

            document.getElementById('modalTitle').textContent = video.title;
            document.getElementById('modalUploader').textContent = 'Upload oleh: @' + video.username;
            document.getElementById('modalSound').textContent = '🎵 Sound: ' + (video.sound_name || 'Original Sound');
            document.getElementById('modalDate').textContent = '📅 ' + new Date(video.created_at).toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric', hour:'2-digit', minute:'2-digit' });

            const videoUrl = '../../uploads/videos/' + video.video_file;

            // Reset
            errBox.style.display = 'none';
            player.style.display = 'block';

            // Detect format from extension
            const ext = video.video_file.split('.').pop().toLowerCase();
            const mimeMap = {
                'mp4': 'video/mp4',
                'webm': 'video/webm',
                'ogg': 'video/ogg',
                'ogv': 'video/ogg',
                'mov': 'video/mp4',
                'avi': 'video/x-msvideo',
                'mkv': 'video/x-matroska'
            };
            const mime = mimeMap[ext] || 'video/mp4';

            // Set source with correct MIME type
            player.innerHTML = '<source src="' + videoUrl + '" type="' + mime + '">';
            player.load();

            modal.classList.add('active');

            // Play with audio
            player.muted = false;
            player.volume = 1.0;

            const playPromise = player.play();
            if (playPromise !== undefined) {
                playPromise.then(() => {
                    document.getElementById('volumeBadge').textContent = '🔊 Audio Aktif';
                }).catch(err => {
                    console.log('Autoplay blocked, trying muted play:', err);
                    player.muted = true;
                    player.play().then(() => {
                        setTimeout(() => { player.muted = false; }, 200);
                        document.getElementById('volumeBadge').textContent = '🔊 Audio Aktif';
                    }).catch(e => {
                        console.error('Cannot play:', e);
                        player.style.display = 'none';
                        errBox.style.display = 'block';
                    });
                });
            }

            // Handle video error events
            player.onerror = function() {
                console.error('Video error:', player.error);
                player.style.display = 'none';
                errBox.style.display = 'block';
            };
        }

        function closeModal() {
            const modal = document.getElementById('videoModal');
            const player = document.getElementById('modalVideo');
            player.pause();
            player.removeAttribute('src');
            player.innerHTML = '';
            player.load();
            modal.classList.remove('active');
        }

        document.getElementById('videoModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });

        function toggleView(view) {
            const table = document.getElementById('tableView');
            const grid = document.getElementById('gridView');
            const btns = document.querySelectorAll('.view-btn');

            btns.forEach(b => b.classList.remove('active'));

            if (view === 'grid') {
                table.classList.add('hidden');
                grid.classList.add('active');
                btns[1].classList.add('active');
            } else {
                table.classList.remove('hidden');
                grid.classList.remove('active');
                btns[0].classList.add('active');
            }
        }

        // Auto-preview on hover (table thumbnails) - muted
        document.querySelectorAll('.thumb-preview video').forEach(v => {
            const parent = v.closest('.thumb-preview');
            parent.addEventListener('mouseenter', () => { v.muted = true; v.play().catch(()=>{}); });
            parent.addEventListener('mouseleave', () => { v.pause(); v.currentTime = 0; });
        });
    </script>
    <script src="../../js/shared.js"></script>
</body>
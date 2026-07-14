<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_website_kreatif";

$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $db");
mysqli_select_db($conn, $db);

mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS users (
        id_user INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        is_admin TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB
");

// Tambah kolom is_admin jika belum ada (database lama)
$col_check = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'is_admin'");
if (mysqli_num_rows($col_check) == 0) {
    mysqli_query($conn, "ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0 AFTER password");
}

mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS videos (
        id_video INT AUTO_INCREMENT PRIMARY KEY,
        id_user INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        video_file VARCHAR(255) NOT NULL,
        sound_name VARCHAR(255) DEFAULT '',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
    ) ENGINE=InnoDB
");

mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS scripts (
        id_script INT AUTO_INCREMENT PRIMARY KEY,
        id_user INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        script_file VARCHAR(255) NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
    ) ENGINE=InnoDB
");

mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS video_comments (
        id_comment INT AUTO_INCREMENT PRIMARY KEY,
        id_video INT NOT NULL,
        id_user INT NOT NULL,
        comment_text TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_video) REFERENCES videos(id_video) ON DELETE CASCADE,
        FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
    ) ENGINE=InnoDB
");

mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS script_comments (
        id_comment INT AUTO_INCREMENT PRIMARY KEY,
        id_script INT NOT NULL,
        id_user INT NOT NULL,
        comment_text TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_script) REFERENCES scripts(id_script) ON DELETE CASCADE,
        FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
    ) ENGINE=InnoDB
");

mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS attendance (
        id_attendance INT AUTO_INCREMENT PRIMARY KEY,
        id_user INT NOT NULL,
        date_attendance DATE NOT NULL,
        time_attendance TIME NOT NULL,
        time_checkout TIME DEFAULT NULL,
        status VARCHAR(20) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_attendance (id_user, date_attendance),
        FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
    ) ENGINE=InnoDB
");

// Tambah kolom time_checkout jika belum ada
$col_check2 = mysqli_query($conn, "SHOW COLUMNS FROM attendance LIKE 'time_checkout'");
if (mysqli_num_rows($col_check2) == 0) {
    mysqli_query($conn, "ALTER TABLE attendance ADD COLUMN time_checkout TIME DEFAULT NULL AFTER time_attendance");
}

// Buat akun admin default jika belum ada
$admin_check = mysqli_query($conn, "SELECT id_user FROM users WHERE username = 'admin'");
if (mysqli_num_rows($admin_check) == 0) {
    $admin_hash = password_hash('admin123', PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (username, email, password, is_admin) VALUES ('admin', 'admin@cyber.com', '$admin_hash', 1)");
}

// Fungsi cek login
function isLoggedIn() {
    return isset($_SESSION['id_user']);
}

// Fungsi redirect ke login
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

// Fungsi cek admin
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

// Fungsi wajib admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: index.php");
        exit;
    }
}
?>
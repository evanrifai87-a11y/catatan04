<?php
session_start();
if (!isset($_SESSION['nama_user'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard Aplikasi Siswa</title>
    <style>
        body { font-family: Arial; background: #f8f9fa; padding: 20px; }
        .menu a {
            display: inline-block; margin: 10px; padding: 10px 15px;
            background: #007BFF; color: white; text-decoration: none; border-radius: 6px;
        }
        .menu a:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h2>Selamat datang, <?= htmlspecialchars($_SESSION['nama_user']) ?> 👋</h2>
    <p>Login pada: <?= $_SESSION['waktu_login'] ?></p>
    <p>Kunjungan terakhir: <?= $_COOKIE['last_visit'] ?? "Pertama kali" ?></p>

    <div class="menu">
        <a href="catatan.php">📝 Catatan Siswa</a>
        <a href="data_siswa.php">📘 Data JSON Siswa</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
</body>
</html>

<?php
session_start();

if (isset($_SESSION['nama_user'])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $nama = trim($_POST['nama']);
    if (!empty($nama)) {
        $_SESSION['nama_user'] = $nama;
        $_SESSION['waktu_login'] = date("Y-m-d H:i:s");
        setcookie("last_visit", date("Y-m-d H:i:s"), time() + (86400 * 3));
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Nama tidak boleh kosong!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Aplikasi Siswa</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial; background: #eef; text-align: center; margin-top: 100px; }
        form { background: white; display: inline-block; padding: 20px; border-radius: 8px; }
        input, button { padding: 8px; margin: 8px; width: 200px; }
    </style>
</head>
<body>
    <h2>🔐 Login Aplikasi Siswa</h2>
    <form method="post">
        <input type="text" name="nama" placeholder="Masukkan nama..." required><br>
        <button type="submit" name="login">Login</button>
    </form>
    <p style="color:red;"><?= $error ?? "" ?></p>
</body>
</html>

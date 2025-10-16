<?php
session_start();
if (!isset($_SESSION['nama_user'])) {
    header("Location: index.php");
    exit;
}

$nama_file = "catatan_siswa.txt";

if (isset($_POST['tambah'])) {
    $catatan = trim($_POST['catatan']);
    if ($catatan !== "") {
        $isi = "[" . date("Y-m-d H:i:s") . "] " . $_SESSION['nama_user'] . ": $catatan\n";
        file_put_contents($nama_file, $isi, FILE_APPEND);
    }
}

$isi_file = file_exists($nama_file) ? file($nama_file) : [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Catatan Siswa</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        textarea { width: 100%; height: 80px; }
        pre { background: white; padding: 10px; border-radius: 6px; }
        a { text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
    <h2>📝 Catatan Siswa</h2>
    <form method="post">
        <textarea name="catatan" placeholder="Tulis catatan baru..."></textarea><br>
        <button type="submit" name="tambah">Tambah Catatan</button>
    </form>

    <h3>Isi Catatan:</h3>
    <pre><?php foreach ($isi_file as $line) echo htmlspecialchars($line); ?></pre>
    <p><a href="dashboard.php">⬅️ Kembali</a></p>
</body>
</html>

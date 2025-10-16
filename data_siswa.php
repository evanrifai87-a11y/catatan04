<?php
session_start();
if (!isset($_SESSION['nama_user'])) {
    header("Location: index.php");
    exit;
}

$nama_file = "siswa.json";

if (!file_exists($nama_file)) {
    $awal = [
        ["nama" => "Budi", "umur" => 17, "kelas" => "XI IPA 2", "hobi" => ["membaca", "berenang"]]
    ];
    file_put_contents($nama_file, json_encode($awal, JSON_PRETTY_PRINT));
}

if (isset($_POST['tambah'])) {
    $data = json_decode(file_get_contents($nama_file), true);
    $data[] = [
        "nama" => $_POST['nama'],
        "umur" => (int)$_POST['umur'],
        "kelas" => $_POST['kelas'],
        "hobi" => array_map('trim', explode(',', $_POST['hobi']))
    ];
    file_put_contents($nama_file, json_encode($data, JSON_PRETTY_PRINT));
}

$data = json_decode(file_get_contents($nama_file), true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data JSON Siswa</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        a { text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
    <h2>📘 Data Siswa</h2>
    <table>
        <tr><th>No</th><th>Nama</th><th>Umur</th><th>Kelas</th><th>Hobi</th></tr>
        <?php foreach ($data as $i => $s): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($s['nama']) ?></td>
            <td><?= htmlspecialchars($s['umur']) ?></td>
            <td><?= htmlspecialchars($s['kelas']) ?></td>
            <td><?= implode(', ', $s['hobi']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3>Tambah Siswa Baru:</h3>
    <form method="post">
        Nama: <input type="text" name="nama" required><br><br>
        Umur: <input type="number" name="umur" required><br><br>
        Kelas: <input type="text" name="kelas" required><br><br>
        Hobi (pisahkan dengan koma): <input type="text" name="hobi" required><br><br>
        <button type="submit" name="tambah">Tambah</button>
    </form>
    <p><a href="dashboard.php">⬅️ Kembali</a></p>
</body>
</html>

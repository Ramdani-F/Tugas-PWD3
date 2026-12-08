<?php
// READ: menampilkan semua data buku
include "koneksi.php";
$hasil = $conn->query("SELECT * FROM buku ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h1>📚 Data Buku Perpustakaan</h1>
    <a class="btn btn-tambah" href="tambah.php">+ Tambah Buku</a>

    <table>
        <tr>
            <th>No</th><th>Judul</th><th>Penulis</th><th>Penerbit</th>
            <th>Edisi</th><th>Stok</th><th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = $hasil->fetch_assoc()): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['penulis']) ?></td>
            <td><?= htmlspecialchars($row['penerbit']) ?></td>
            <td><?= htmlspecialchars($row['edisi']) ?></td>
            <td><?= $row['stok'] ?></td>
            <td>
                <a class="btn btn-edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                <a class="btn btn-hapus" href="hapus.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Yakin hapus buku ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>

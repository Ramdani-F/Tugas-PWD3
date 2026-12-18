<?php
// READ: menampilkan semua data buku (wajib login)
require "auth.php";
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
    <div class="topbar">
        <span>Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></span>
        <a class="btn btn-hapus" href="logout.php">Logout</a>
    </div>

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
            <td class="aksi">
                <a class="btn btn-edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                <form method="post" action="hapus.php" onsubmit="return confirm('Yakin hapus buku ini?')">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                    <button class="btn btn-hapus" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>

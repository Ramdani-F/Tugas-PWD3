<?php
// CREATE: menambahkan buku baru
require "auth.php";
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $stmt = $conn->prepare("INSERT INTO buku (judul, penulis, penerbit, edisi, stok) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $_POST['judul'], $_POST['penulis'], $_POST['penerbit'], $_POST['edisi'], $_POST['stok']);
    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Tambah Buku Baru</h2>
    <form method="post">
        <label>Judul</label>    <input type="text" name="judul" required>
        <label>Penulis</label>  <input type="text" name="penulis" required>
        <label>Penerbit</label> <input type="text" name="penerbit" required>
        <label>Edisi</label>    <input type="text" name="edisi" placeholder="contoh: Edisi 2" required>
        <label>Stok</label>     <input type="number" name="stok" min="0" required>
        <br><br>
        <button class="btn btn-simpan" type="submit" name="simpan">Simpan</button>
        <a class="btn btn-hapus" href="index.php">Batal</a>
    </form>
</div>
</body>
</html>

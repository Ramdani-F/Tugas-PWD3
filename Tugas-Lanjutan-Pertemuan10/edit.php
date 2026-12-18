<?php
// UPDATE: mengubah stok dan edisi buku
require "auth.php";
include "koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

if (isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE buku SET edisi = ?, stok = ? WHERE id = ?");
    $stmt->bind_param("sii", $_POST['edisi'], $_POST['stok'], $id);
    $stmt->execute();
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM buku WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$buku = $stmt->get_result()->fetch_assoc();
if (!$buku) { die("Buku tidak ditemukan."); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Update Buku</h2>
    <form method="post">
        <label>Judul</label>   <input type="text" value="<?= htmlspecialchars($buku['judul']) ?>" readonly>
        <label>Penulis</label> <input type="text" value="<?= htmlspecialchars($buku['penulis']) ?>" readonly>
        <label>Edisi</label>   <input type="text" name="edisi" value="<?= htmlspecialchars($buku['edisi']) ?>" required>
        <label>Stok</label>    <input type="number" name="stok" min="0" value="<?= $buku['stok'] ?>" required>
        <br><br>
        <button class="btn btn-simpan" type="submit" name="update">Update</button>
        <a class="btn btn-hapus" href="index.php">Batal</a>
    </form>
</div>
</body>
</html>

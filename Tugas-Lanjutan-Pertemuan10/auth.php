<?php
// Dipasang di halaman yang wajib login.
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Token CSRF untuk aksi yang mengubah data (hapus)
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

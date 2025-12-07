<?php
require 'db.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = (int)$_GET['id'];

$stmt = $conn->prepare("DELETE FROM buku WHERE id = ?");
$stmt->bind_param("i", $id);
$ok = $stmt->execute();

if ($ok) set_flash('success', 'Buku berhasil dihapus');
else set_flash('error', 'Gagal menghapus buku');

header('Location: index.php');
exit;

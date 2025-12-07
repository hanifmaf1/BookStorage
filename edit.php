<?php
require 'db.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM buku WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();
if (!$data) {
    set_flash('error', 'Data tidak ditemukan');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $tahun = (int)$_POST['tahun'];
    $penerbit = trim($_POST['penerbit']);

    $u = $conn->prepare("UPDATE buku SET judul=?, penulis=?, tahun=?, penerbit=? WHERE id=?");
    $u->bind_param("ssisi", $judul, $penulis, $tahun, $penerbit, $id);
    $ok = $u->execute();

    if ($ok) set_flash('success', 'Buku berhasil diperbarui');
    else set_flash('error', 'Gagal memperbarui buku');

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>BookStorage | Edit Book</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container-top" style="max-width:700px;">
        <div class="header" style="margin-bottom:12px;">
            <div class="title">
                <div class="logo-dot">EB</div>
                <div>
                    <div class="h1">Edit Buku</div>
                    <div style="font-size:13px; color:var(--muted)">Mengubah data buku</div>
                </div>
            </div>
            <a href="index.php" class="btn-ghost">Kembali</a>
        </div>

        <form method="POST" class="mt-2">
            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input required name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Penulis</label>
                <input required name="penulis" class="form-control" value="<?= htmlspecialchars($data['penulis']) ?>">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun</label>
                    <input required type="number" name="tahun" class="form-control" value="<?= htmlspecialchars($data['tahun']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Penerbit</label>
                    <input required name="penerbit" class="form-control" value="<?= htmlspecialchars($data['penerbit']) ?>">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn-primary-gradient" type="submit">Update</button>
                <a href="index.php" class="btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</body>

</html>
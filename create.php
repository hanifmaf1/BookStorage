<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $tahun = (int)$_POST['tahun'];
    $penerbit = trim($_POST['penerbit']);

    $stmt = $conn->prepare("INSERT INTO buku (judul, penulis, tahun, penerbit) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $judul, $penulis, $tahun, $penerbit);
    $ok = $stmt->execute();

    if ($ok) {
        set_flash('success', 'Buku berhasil ditambahkan');
    } else {
        set_flash('error', 'Gagal menambahkan buku');
    }
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>BookStorage | Add Book</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container-top" style="max-width:700px;">
        <div class="header" style="margin-bottom:12px;">
            <div class="title">
                <div class="logo-dot">+B</div>
                <div>
                    <div class="h1">Tambah Buku</div>
                    <div style="font-size:13px; color:var(--muted)">Isi form berikut untuk menambahkan buku</div>
                </div>
            </div>
            <a href="index.php" class="btn-ghost">Kembali</a>
        </div>

        <form method="POST" class="mt-2">
            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input required name="judul" class="form-control" placeholder="Contoh: Belajar PHP Modern">
            </div>

            <div class="mb-3">
                <label class="form-label">Penulis</label>
                <input required name="penulis" class="form-control" placeholder="Nama penulis">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun</label>
                    <input required type="number" name="tahun" class="form-control" value="<?= date('Y') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Penerbit</label>
                    <input required name="penerbit" class="form-control" placeholder="Penerbit">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn-primary-gradient" type="submit">Simpan</button>
                <a href="index.php" class="btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</body>

</html>
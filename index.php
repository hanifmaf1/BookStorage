<?php
require 'db.php';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($q !== '') {
    $stmt = $conn->prepare("SELECT * FROM buku WHERE judul LIKE CONCAT('%',?,'%') OR penulis LIKE CONCAT('%',?,'%') OR penerbit LIKE CONCAT('%',?,'%') ORDER BY id DESC");
    $stmt->bind_param("sss", $q, $q, $q);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query("SELECT * FROM buku ORDER BY id DESC");
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>BookStorage | Home</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/js/jquery.min.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="container-top">

        <div class="header">
            <div class="title">
                <div class="logo-dot">PB</div>
                <div>
                    <div class="h1">Perpustakaan — Koleksi Buku</div>
                    <div style="font-size:13px; color:var(--muted)">Manajemen sederhana - modern UI</div>
                </div>
            </div>

            <div class="controls">
                <form method="GET" class="d-flex" style="align-items:center;">
                    <input class="input-search" name="q" placeholder="Search judul / penulis / penerbit..." value="<?= htmlspecialchars($q) ?>">
                    <button type="submit" class="btn-ghost ms-2">Search</button>
                </form>

                <a href="create.php" class="btn-primary-gradient ms-3">+ Tambah Buku</a>
            </div>
        </div>

        <div class="grid">
            <?php if ($res && $res->num_rows > 0) : ?>
                <?php while ($row = $res->fetch_assoc()) : ?>
                    <div class="book-card">
                        <div class="cover"><?= htmlspecialchars(substr($row['judul'], 0, 18)) ?></div>
                        <div class="judul"><?= htmlspecialchars($row['judul']) ?></div>
                        <div class="meta">Penulis: <?= htmlspecialchars($row['penulis']) ?> • Tahun: <?= htmlspecialchars($row['tahun']) ?></div>
                        <div class="meta">Penerbit: <?= htmlspecialchars($row['penerbit']) ?></div>

                        <div class="card-actions mt-2">
                            <a href="edit.php?id=<?= $row['id'] ?>" class="action-btn btn-edit">Edit</a>
                            <button class="action-btn btn-delete deleteBtn" data-id="<?= $row['id'] ?>">Hapus</button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="empty" style="grid-column:1/-1;">
                    <img src="https://img.icons8.com/fluency/96/null/books.png" style="opacity:.8" alt="">
                    <p style="margin-top:12px">Belum ada buku. Klik <strong>Tambah Buku</strong> untuk menambahkan.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <script>
        $(function() {
            $('.deleteBtn').on('click', function() {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Hapus buku?',
                    text: "Data akan dihapus permanen.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#F43F5E'
                }).then((res) => {
                    if (res.isConfirmed) {
                        window.location = 'delete.php?id=' + id;
                    }
                });
            });

            <?php if ($flash) : ?>
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: '<?= $flash['type'] ?>',
                    title: '<?= addslashes($flash['message']) ?>',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
            <?php endif; ?>
        });
    </script>

</body>

</html>
<?php
require 'config/database.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $judul     = trim($_POST['judul']);
    $pengarang = trim($_POST['pengarang']);
    $penerbit  = trim($_POST['penerbit']);
    $tahun     = trim($_POST['tahun']);
    $stok      = trim($_POST['stok']);
    
    if (empty($judul) || empty($pengarang) || empty($penerbit)) {
        echo "Semua field wajib diisi!";
        exit;
    }

    if (!is_numeric($stok) || !is_numeric($tahun)) {
        echo "Tahun dan stok harus angka!";
        exit;
    }

    if ($judul == "" || $pengarang == "" || $penerbit == "" || $tahun == "" || $stok == "") {
        $error = "Semua field wajib diisi!";
    } elseif (!is_numeric($tahun) || !is_numeric($stok)) {
        $error = "Tahun dan stok harus berupa angka!";
    } else {

        $stmt = mysqli_prepare($conn, "INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, stok) VALUES (?, ?, ?, ?, ?)");

        mysqli_stmt_bind_param($stmt, "sssii", $judul, $pengarang, $penerbit, $tahun, $stok);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?success=1");
            exit;
        } else {
            $error = "Gagal menambahkan data!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container mt-5">
    <h2 class="mb-4">Tambah Buku</h2>

    <?php if ($error != "") : ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control">
        </div>

        <div class="mb-3">
            <label>Pengarang</label>
            <input type="text" name="pengarang" class="form-control">
        </div>

        <div class="mb-3">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control">
        </div>

        <div class="mb-3">
            <label>Tahun Terbit</label>
            <input type="number" name="tahun" class="form-control">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>

    </form>
</div>

</body>
</html>
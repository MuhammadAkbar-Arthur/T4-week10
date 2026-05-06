<?php
require 'config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php?success=1");
    exit;
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM buku WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $judul     = htmlspecialchars($_POST['judul']);
    $pengarang = htmlspecialchars($_POST['pengarang']);
    $penerbit  = htmlspecialchars($_POST['penerbit']);
    $tahun     = $_POST['tahun'];
    $stok      = $_POST['stok'];
    if (empty($judul) || empty($pengarang) || empty($penerbit)) {
        echo "Semua field wajib diisi!";
        exit;
    }

    if (!is_numeric($stok) || !is_numeric($tahun)) {
        echo "Tahun dan stok harus angka!";
        exit;
    }

    if ($judul && $pengarang && $penerbit && $tahun && $stok !== "") {

        $stmt = $conn->prepare("UPDATE buku SET judul=?, pengarang=?, penerbit=?, tahun_terbit=?, stok=? WHERE id=?");
        $stmt->bind_param("ssssii", $judul, $pengarang, $penerbit, $tahun, $stok, $id);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            echo "Gagal update data!";
        }

    } else {
        echo "Semua field wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Edit Data Buku</h2>

    <form method="POST">
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control"
                   value="<?= htmlspecialchars($data['judul']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Pengarang</label>
            <input type="text" name="pengarang" class="form-control"
                   value="<?= htmlspecialchars($data['pengarang']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Penerbit</label>
            <input type="text" name="penerbit" class="form-control"
                   value="<?= htmlspecialchars($data['penerbit']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Tahun Terbit</label>
            <input type="number" name="tahun" class="form-control"
                   value="<?= $data['tahun_terbit'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control"
                   value="<?= $data['stok'] ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>
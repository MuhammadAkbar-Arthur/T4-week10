<?php
require 'config/database.php';
$query = "SELECT * FROM buku ORDER BY id DESC"; //descending supaya yg terbaru
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">
    <title>Data Buku</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-dark text-light">

    <div class="container mt-5">

        <h2 class="mb-4 text-center">Data Buku</h2>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                Data berhasil diproses!
            </div>
            <?php endif; ?>

        <a href="create.php" class="btn btn-primary mb-3">+ Tambah Buku</a>

        <table class="table table-dark table-striped table-hover">
            
            <thead>
                
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php $no = 1; ?>
            <?php while($row = mysqli_fetch_assoc($result)) : ?>
            
                <tr class="<?= $row['stok'] < 3 ? 'table-danger' : '' ?>">

                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['judul']); ?></td>
                    <td><?= htmlspecialchars($row['pengarang']); ?></td>
                    <td><?= htmlspecialchars($row['penerbit']); ?></td>
                    <td><?= htmlspecialchars($row['tahun_terbit']); ?></td>
                    <td><?= htmlspecialchars($row['stok']); ?></td>
                    <td>

                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?= $row['id']; ?>" 
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus data ini?');">
                        Delete
                        </a>

                    </td>

            </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</body>

</html>
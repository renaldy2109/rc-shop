<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: ../login.php');
    exit;
}

include '../../config/db.php';

$stmt = $pdo->query("SELECT * FROM pembeli ORDER BY id_pembeli DESC");
$pembeli = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Pelanggan - rc shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="../index.php"><i class="fas fa-home me-2"></i>Dashboard Admin</a>
    <a href="add.php" class="btn btn-outline-light btn-sm ms-auto">
      <i class="fas fa-plus me-2"></i>Tambah Pelanggan
    </a>
  </div>
</nav>

<div class="container mt-4">

  <!-- Judul Halaman -->
  <h2>Daftar Pelanggan</h2>

  <!-- Tabel Pelanggan -->
  <?php if (empty($pembeli)): ?>
    <div class="alert alert-info text-center mt-4">
      <i class="fas fa-users me-2"></i>Belum ada pelanggan.
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead class="bg-light">
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Alamat</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pembeli as $p): ?>
          <tr>
            <td><?= $p['id_pembeli'] ?></td>
            <td><?= htmlspecialchars($p['nama']) ?></td>
            <td><?= htmlspecialchars($p['email']) ?></td>
            <td><?= htmlspecialchars($p['telepon']) ?></td>
            <td><?= htmlspecialchars($p['alamat']) ?></td>
            <td>
              <a href="edit.php?id=<?= $p['id_pembeli'] ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="delete.php?id=<?= $p['id_pembeli'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
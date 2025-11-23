<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header('Location: ../login.php'); exit; }
include '../../config/db.php';
$pembeli = $pdo->query('SELECT * FROM pembeli ORDER BY id_pembeli DESC')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'><title>Pelanggan</title>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class='navbar navbar-dark bg-dark'>
  <div class='container'>
    <a class='navbar-brand' href='../index.php'>rc shop Admin</a>
    <a href='add.php' class='btn btn-sm btn-outline-light'>+ Tambah</a>
  </div>
</nav>
<div class='container mt-4'>
  <h3>Daftar Pelanggan</h3>
  <table class='table table-striped'>
    <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php if (!empty($pembeli)): ?>
        <?php foreach ($pembeli as $p): ?>
        <tr>
          <td><?= $p['id_pembeli'] ?></td>
          <td><?= htmlspecialchars($p['nama']) ?></td>
          <td><?= htmlspecialchars($p['email']) ?></td>
          <td><?= htmlspecialchars($p['telepon']) ?></td>
          <td>
            <a href='edit.php?id=<?= $p['id_pembeli'] ?>' class='btn btn-warning btn-sm'>Edit</a>
            <a href='delete.php?id=<?= $p['id_pembeli'] ?>' class='btn btn-danger btn-sm' onclick='return confirm(Hapus?)'>Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan='5' class='text-center'>Belum ada pelanggan</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>


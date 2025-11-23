<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header('Location: ../login.php'); exit; }
include '../../config/db.php';

$transaksi = $pdo->query('
    SELECT t.id_transaksi, p.nama AS nama_pembeli, b.nama_barang, t.jumlah, t.total_harga, t.tanggal
    FROM transaksi_beli t
    JOIN pembeli p ON t.id_pembeli = p.id_pembeli
    JOIN barang b ON t.id_barang = b.id_barang
    ORDER BY t.tanggal DESC
')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Transaksi - rc shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
  
</head>
<body>
<nav class='navbar navbar-dark bg-dark'>
  <div class='container'>
    <a class='navbar-brand' href='../index.php'>rc shop Admin</a>
    <a href='add.php' class='btn btn-sm btn-outline-light'>+ Tambah Transaksi</a>
  </div>
</nav>
<div class='container mt-4'>
  <h3>Transaksi Penjualan</h3>
  <p class='text-muted'>Penjual: <strong>rc shop</strong></p>
  <table class='table table-striped'>
    <thead>
      <tr><th>ID</th><th>Pelanggan</th><th>Barang</th><th>Jumlah</th><th>Total</th><th>Tanggal</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php if (!empty($transaksi)): ?>
        <?php foreach ($transaksi as $t): ?>
        <tr>
          <td><?= $t['id_transaksi'] ?></td>
          <td><?= htmlspecialchars($t['nama_pembeli']) ?></td>
          <td><?= htmlspecialchars($t['nama_barang']) ?></td>
          <td><?= $t['jumlah'] ?></td>
          <td>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
          <td><?= $t['tanggal'] ?></td>
          <td>
            <a href='delete.php?id=<?= $t['id_transaksi'] ?>' class='btn btn-danger btn-sm' onclick='return confirm(Batalkan transaksi ini?)'>Batalkan</a>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan='7' class='text-center'>Belum ada transaksi</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>


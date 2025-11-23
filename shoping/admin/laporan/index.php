<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: ../login.php');
    exit;
}
include '../../config/db.php';

// Ambil data transaksi
$stmt = $pdo->query("
    SELECT t.id_transaksi, p.nama AS nama_pembeli, p.email, b.nama_barang, t.jumlah, t.total_harga, t.tanggal
    FROM transaksi_beli t
    JOIN pembeli p ON t.id_pembeli = p.id_pembeli
    JOIN barang b ON t.id_barang = b.id_barang
    ORDER BY t.tanggal DESC
");
$transaksi = $stmt->fetchAll();

// Hitung total penjualan
$total_penjualan = $pdo->query("SELECT SUM(total_harga) FROM transaksi_beli")->fetchColumn();
$total_transaksi = count($transaksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Penjualan - rc shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="../index.php"><i class="fas fa-chart-line me-2"></i>Laporan Penjualan</a>
    <div class="d-flex gap-2">
      <a href="print.php" target="_blank" class="btn btn-primary btn-sm">
        <i class="fas fa-print me-1"></i> Cetak Laporan
      </a>
      <a href="../index.php" class="btn btn-outline-light btn-sm">Kembali</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Ringkasan Penjualan</h5>
    </div>
    <div class="card-body">
      <div class="row text-center">
        <div class="col-md-4">
          <h3><?= $total_transaksi ?></h3>
          <p class="text-muted">Total Transaksi</p>
        </div>
        <div class="col-md-4">
          <h3>Rp <?= number_format($total_penjualan ?? 0, 0, ',', '.') ?></h3>
          <p class="text-muted">Total Penjualan</p>
        </div>
        <div class="col-md-4">
          <h3>rc shop</h3>
          <p class="text-muted">Penjual</p>
        </div>
      </div>
    </div>
  </div>

  <div class="card mt-4 shadow-sm">
    <div class="card-header bg-light">
      <h6 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Transaksi</h6>
    </div>
    <div class="card-body">
      <?php if (empty($transaksi)): ?>
        <div class="alert alert-info text-center">Belum ada transaksi.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Email</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Tanggal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($transaksi as $t): ?>
              <tr>
                <td><?= $t['id_transaksi'] ?></td>
                <td><?= htmlspecialchars($t['nama_pembeli']) ?></td>
                <td><?= htmlspecialchars($t['email']) ?></td>
                <td><?= htmlspecialchars($t['nama_barang']) ?></td>
                <td><?= $t['jumlah'] ?></td>
                <td>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
                <td><?= date('d M Y H:i', strtotime($t['tanggal'])) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
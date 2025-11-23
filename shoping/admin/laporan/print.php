<?php
include '../../config/db.php';

$stmt = $pdo->query("
    SELECT t.id_transaksi, p.nama AS nama_pembeli, p.email, b.nama_barang, t.jumlah, t.total_harga, t.tanggal
    FROM transaksi_beli t
    JOIN pembeli p ON t.id_pembeli = p.id_pembeli
    JOIN barang b ON t.id_barang = b.id_barang
    ORDER BY t.tanggal DESC
");
$transaksi = $stmt->fetchAll();
$total_penjualan = $pdo->query("SELECT SUM(total_harga) FROM transaksi_beli")->fetchColumn();
$total_transaksi = count($transaksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Penjualan - Cetak</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      background: white;
      color: black;
    }
    .header {
      text-align: center;
      margin-bottom: 30px;
      border-bottom: 2px solid #000;
      padding-bottom: 15px;
    }
    .summary {
      display: flex;
      justify-content: space-around;
      margin-bottom: 20px;
      padding: 15px;
      background: #f8f9fa;
      border: 1px solid #dee2e6;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #000;
      padding: 8px;
      text-align: left;
    }
    th {
      background: #e9ecef;
    }
    @media print {
      body { padding: 0; }
      .no-print { display: none; }
    }
  </style>
</head>
<body>

  <div class="header">
    <h2>LAPORAN PENJUALAN</h2>
    <p><strong>rc shop</strong><br>
    <?= date('d F Y') ?></p>
  </div>

  <div class="summary">
    <div>Total Transaksi: <strong><?= $total_transaksi ?></strong></div>
    <div>Total Penjualan: <strong>Rp <?= number_format($total_penjualan ?? 0, 0, ',', '.') ?></strong></div>
  </div>

  <?php if (!empty($transaksi)): ?>
    <table>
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
  <?php else: ?>
    <p>Tidak ada data transaksi.</p>
  <?php endif; ?>

  <div class="no-print text-center mt-4">
    <button onclick="window.print()" class="btn btn-primary">
      <i class="fas fa-print me-2"></i>Cetak Sekarang
    </button>
    <a href="index.php" class="btn btn-secondary ms-2">Kembali</a>
  </div>

</body>
</html>
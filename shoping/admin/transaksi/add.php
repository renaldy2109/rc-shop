<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header('Location: ../login.php'); exit; }
include '../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pembeli = $_POST['id_pembeli'];
    $id_barang = $_POST['id_barang'];
    $jumlah = (int)$_POST['jumlah'];

    $stmt = $pdo->prepare('SELECT harga, stok FROM barang WHERE id_barang = ?');
    $stmt->execute([$id_barang]);
    $barang = $stmt->fetch();
    if (!$barang || $jumlah > $barang['stok']) {
        die('<div class="alert alert-danger text-center m-3">❌ Stok tidak mencukupi atau barang tidak ditemukan!</div>');
    }

    $total = $barang['harga'] * $jumlah;
    $pdo->prepare('UPDATE barang SET stok = stok - ? WHERE id_barang = ?')->execute([$jumlah, $id_barang]);
    $pdo->prepare('INSERT INTO transaksi_beli (id_pembeli, id_barang, jumlah, total_harga) VALUES (?, ?, ?, ?)')
         ->execute([$id_pembeli, $id_barang, $jumlah, $total]);

    echo '<div class="alert alert-success text-center m-3">✅ Pembelian berhasil! Terima kasih telah berbelanja di <strong>rc shop</strong>.</div>';
    echo '<meta http-equiv="refresh" content="2;url=index.php">';
    exit;
}

$pembeli = $pdo->query('SELECT * FROM pembeli ORDER BY nama')->fetchAll();
$barang = $pdo->query('SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang')->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Transaksi - rc shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="../index.php"><i class="fas fa-shopping-cart me-2"></i>rc shop Admin</a>
  </div>
</nav>

<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
          <h4 class="mb-0"><i class="fas fa-plus me-2"></i>Tambah Transaksi Baru</h4>
        </div>
        <div class="card-body">
          <p class="text-muted mb-3"><i class="fas fa-store me-2"></i><strong>Penjual:</strong> rc shop</p>

          <form method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
              <label for="id_pembeli" class="form-label">Pelanggan</label>
              <select id="id_pembeli" name="id_pembeli" class="form-select" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php foreach ($pembeli as $p): ?>
                <option value="<?= $p['id_pembeli'] ?>"><?= htmlspecialchars($p['nama']) ?> (<?= $p['email'] ?>)</option>
                <?php endforeach; ?>
              </select>
              <div class="invalid-feedback">Harap pilih pelanggan.</div>
            </div>

            <div class="mb-3">
              <label for="id_barang" class="form-label">Barang</label>
              <select id="id_barang" name="id_barang" class="form-select" required>
                <option value="">-- Pilih Barang --</option>
                <?php foreach ($barang as $b): ?>
                <option value="<?= $b['id_barang'] ?>" data-stok="<?= $b['stok'] ?>">
                  <?= htmlspecialchars($b['nama_barang']) ?> - Stok: <?= $b['stok'] ?>
                </option>
                <?php endforeach; ?>
              </select>
              <div class="invalid-feedback">Harap pilih barang.</div>
            </div>

            <div class="mb-3">
              <label for="jumlah" class="form-label">Jumlah</label>
              <input type="number" id="jumlah" name="jumlah" class="form-control" min="1" placeholder="1" required>
              <div class="invalid-feedback">Jumlah minimal 1.</div>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-success flex-grow-1">
                <i class="fas fa-shopping-bag me-2"></i>Proses Pembelian
              </button>
              <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-times me-2"></i>Batal
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>
</body>
</html>
<?php
include '../config/db.php';
$barang = $pdo->query("SELECT * FROM barang WHERE stok > 0 ORDER BY id_barang DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>rc shop - Belanja Online</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">
      <i class="fas fa-store me-2"></i>rc shop
    </a>
    <a href="../admin/login.php" class="btn btn-outline-light btn-sm">Login Admin</a>
  </div>
</nav>

<div class="container mt-4">
  <div class="text-center mb-4">
    <h2>Koleksi Terbaru dari <strong>rc shop</strong></h2>
    <p class="text-muted">Semua produk dijual langsung oleh rc shop</p>
  </div>

  <?php if (empty($barang)): ?>
    <div class="alert alert-info text-center">
      <i class="fas fa-box-open me-2"></i>Maaf, saat ini belum ada barang tersedia.
    </div>
  <?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
      <?php foreach ($barang as $b): ?>
<div class="col-md-4 mb-4">
  <div class="card h-100 shadow-sm">
    <div class="ratio ratio-1x1">
      <?php if (!empty($b['gambar']) && file_exists('../assets/images/' . $b['gambar'])): ?>
        <img src="../assets/images/<?= htmlspecialchars($b['gambar']) ?>" 
             class="card-img-top" 
             alt="<?= htmlspecialchars($b['nama_barang']) ?>">
      <?php else: ?>
        <img src="https://via.placeholder.com/400x400?text=No+Image" 
             class="card-img-top" 
             alt="No Image">
      <?php endif; ?>
    </div>
    <div class="card-body d-flex flex-column">
      <h5 class="card-title"><?= htmlspecialchars($b['nama_barang']) ?></h5>
      <p class="card-text text-primary fw-bold">Rp <?= number_format($b['harga'], 0, ',', '.') ?></p>
      <p class="text-muted small mb-2"><i class="fas fa-box me-2"></i>Stok: <?= $b['stok'] ?></p>
      <div class="mt-auto">
        <a href="product.php?id=<?= $b['id_barang'] ?>" class="btn btn-outline-primary w-100">
          <i class="fas fa-eye me-2"></i>Lihat Detail
        </a>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<footer class="text-center text-muted py-3 mt-4">
  <p>&copy; 2025 rc shop. Semua hak dilindungi.</p>
</footer>

</body>
</html>
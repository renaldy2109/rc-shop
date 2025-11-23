<?php
include '../config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM barang WHERE id_barang = ? AND stok > 0");
$stmt->execute([$id]);
$barang = $stmt->fetch();

if (!$barang) {
    die("<div class='alert alert-danger text-center mt-4'>Barang tidak ditemukan atau stok habis.</div>");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($barang['nama_barang']) ?> - rc shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="fas fa-store me-2"></i>rc shop</a>
    <a href="../admin/login.php" class="btn btn-outline-light btn-sm ms-auto">Login Admin</a>
  </div>
</nav>

<div class="container mt-4">
  <div class="row">
    <!-- Gambar Produk -->
    <div class="col-md-6">
      <div class="ratio ratio-1x1">
        <?php if (!empty($barang['gambar']) && file_exists('../assets/images/' . $barang['gambar'])): ?>
          <img src="../assets/images/<?= htmlspecialchars($barang['gambar']) ?>" 
               class="img-fluid rounded shadow" 
               alt="<?= htmlspecialchars($barang['nama_barang']) ?>">
        <?php else: ?>
          <img src="https://via.placeholder.com/600?text=No+Image" 
               class="img-fluid rounded shadow" 
               alt="No Image">
        <?php endif; ?>
      </div>
    </div>

    <!-- Detail Produk -->
    <div class="col-md-6">
      <h2><?= htmlspecialchars($barang['nama_barang']) ?></h2>
      <p class="text-primary fs-4 fw-bold">Rp <?= number_format($barang['harga'], 0, ',', '.') ?></p>
      <p class="text-muted"><i class="fas fa-box me-2"></i>Stok: <?= $barang['stok'] ?></p>

      <hr>

      <div class="mb-3">
        <label>Jumlah</label>
        <input type="number" id="jumlah" class="form-control" min="1" max="<?= $barang['stok'] ?>" value="1">
      </div>

      <button id="btn-beli" class="btn btn-success w-100 mb-2">
        <i class="fas fa-shopping-cart me-2"></i>Beli Sekarang
      </button>

      <a href="index.php" class="btn btn-outline-secondary w-100">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Toko
      </a>
    </div>
  </div>
</div>

<!-- Modal Konfirmasi Beli -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="checkoutModalLabel"><i class="fas fa-shopping-cart me-2"></i>Checkout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="checkoutForm">
          <input type="hidden" name="id_barang" value="<?= $barang['id_barang'] ?>">
          <input type="hidden" name="jumlah" id="jumlahHidden">

          <div class="mb-3">
            <label>Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Telepon</label>
            <input type="tel" name="telepon" class="form-control">
          </div>

          <div class="mb-3">
            <label>Alamat Lengkap <span class="text-danger">*</span></label>
            <textarea name="alamat" class="form-control" rows="3" required></textarea>
          </div>

          <div class="alert alert-info">
            <strong>Total Harga:</strong> Rp <span id="totalHarga"><?= number_format($barang['harga'], 0, ',', '.') ?></span><br>
            <small>Ditambah biaya pengiriman akan dihitung setelah konfirmasi.</small>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success flex-grow-1">
              <i class="fas fa-check me-2"></i>Selesaikan Pembelian
            </button>
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
              Batal
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('btn-beli').addEventListener('click', function() {
  const jumlah = parseInt(document.getElementById('jumlah').value);
  const stok = <?= $barang['stok'] ?>;
  const harga = <?= $barang['harga'] ?>;

  if (jumlah < 1 || jumlah > stok) {
    alert(`Jumlah harus antara 1 dan ${stok}`);
    return;
  }

  // Update total harga di modal
  document.getElementById('totalHarga').textContent = (harga * jumlah).toLocaleString('id-ID');
  document.getElementById('jumlahHidden').value = jumlah;

  // Tampilkan modal
  const modal = new bootstrap.Modal(document.getElementById('checkoutModal'));
  modal.show();
});

// Submit form checkout
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch('checkout.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    alert('Pembelian berhasil! Terima kasih telah berbelanja di rc shop.');
    window.location.href = 'index.php';
  })
  .catch(error => {
    alert('Terjadi kesalahan. Silakan coba lagi.');
  });
});
</script>
</body>
</html>
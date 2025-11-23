<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header('Location: ../login.php'); exit; }
include '../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $gambar = $_FILES['gambar']['name'] ?? null;

    if ($gambar) {
        $target_dir = "../../assets/images/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $target_file = $target_dir . basename($gambar);
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    }

    $pdo->prepare('INSERT INTO barang (nama_barang, harga, stok, gambar) VALUES (?, ?, ?, ?)')
         ->execute([$nama, $harga, $stok, $gambar]);
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Barang - rc shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="../index.php"><i class="fas fa-box-open me-2"></i>rc shop Admin</a>
  </div>
</nav>

<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <h4 class="mb-0"><i class="fas fa-plus me-2"></i>Tambah Barang Baru</h4>
        </div>
        <div class="card-body">
          <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            <div class="mb-3">
              <label for="nama_barang" class="form-label">Nama Barang</label>
              <input type="text" id="nama_barang" name="nama_barang" class="form-control" placeholder="Contoh: Kaos Polos Hitam" required>
              <div class="invalid-feedback">Harap isi nama barang.</div>
            </div>

            <div class="mb-3">
              <label for="harga" class="form-label">Harga (Rp)</label>
              <input type="number" id="harga" name="harga" class="form-control" placeholder="100000" min="1" step="0.01" required>
              <div class="invalid-feedback">Harga harus diisi dan lebih dari 0.</div>
            </div>

            <div class="mb-3">
              <label for="stok" class="form-label">Stok Awal</label>
              <input type="number" id="stok" name="stok" class="form-control" placeholder="10" min="0" required>
              <div class="invalid-feedback">Stok tidak boleh negatif.</div>
            </div>

            <div class="mb-3">
              <label for="gambar" class="form-label">Gambar Barang (Opsional)</label>
              <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
              <div class="form-text">Format: JPG, PNG, maks. 2MB</div>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-success flex-grow-1">
                <i class="fas fa-save me-2"></i>Simpan Barang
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
<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header('Location: ../login.php'); exit; }
include '../../config/db.php';

if ($_POST) {
    $pdo->prepare('INSERT INTO pembeli (nama, email, telepon, alamat) VALUES (?, ?, ?, ?)')
         ->execute([$_POST['nama'], $_POST['email'], $_POST['telepon'], $_POST['alamat']]);
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Pelanggan - rc shop</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- CSS Custom -->
  <link href="../../assets/css/style.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="../index.php"><i class="fas fa-users me-2"></i>rc shop Admin</a>
  </div>
</nav>

<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <h4 class="mb-0"><i class="fas fa-plus me-2"></i>Tambah Pelanggan Baru</h4>
        </div>
        <div class="card-body">
          <form method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
              <label for="nama" class="form-label">Nama Lengkap</label>
              <input type="text" id="nama" name="nama" class="form-control" placeholder="Contoh: Andi Saputra" required>
              <div class="invalid-feedback">Harap isi nama pelanggan.</div>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" id="email" name="email" class="form-control" placeholder="contoh@email.com" required>
              <div class="invalid-feedback">Email tidak valid.</div>
            </div>

            <div class="mb-3">
              <label for="telepon" class="form-label">Telepon</label>
              <input type="tel" id="telepon" name="telepon" class="form-control" placeholder="081234567890">
            </div>

            <div class="mb-3">
              <label for="alamat" class="form-label">Alamat Lengkap</label>
              <textarea id="alamat" name="alamat" class="form-control" rows="3" placeholder="Jl. Merdeka No. 10, Jakarta Pusat"></textarea>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-success flex-grow-1">
                <i class="fas fa-save me-2"></i>Simpan Pelanggan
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

<!-- JavaScript Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Validasi Form -->
<script>
// Aktifkan validasi Bootstrap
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
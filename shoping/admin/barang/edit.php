<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header('Location: ../login.php'); exit; }
include '../../config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare('SELECT * FROM barang WHERE id_barang = ?');
$stmt->execute([$id]);
$barang = $stmt->fetch();
if (!$barang) { die('Barang tidak ditemukan'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_barang = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $gambar = $_FILES['gambar']['name'] ?? null;

    if ($gambar) {
        $target_path = '../../assets/images/' . basename($gambar);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $target_path);
        $pdo->prepare('UPDATE barang SET nama_barang=?, harga=?, stok=?, gambar=? WHERE id_barang=?')
             ->execute([$nama_barang, $harga, $stok, $gambar, $id]);
    } else {
        $pdo->prepare('UPDATE barang SET nama_barang=?, harga=?, stok=? WHERE id_barang=?')
             ->execute([$nama_barang, $harga, $stok, $id]);
    }
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Barang - rc shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
  
</head>
<body>
<nav class='navbar navbar-dark bg-dark'>
  <div class='container'><a class='navbar-brand' href='../index.php'>rc shop</a></div>
</nav>
<div class='container mt-4'>
  <h3>Edit Barang</h3>
  <form method='POST' enctype='multipart/form-data'>
    <div class='mb-3'><label>Nama Barang</label>
    <input type='text' name='nama_barang' class='form-control' value='<?= htmlspecialchars($barang['nama_barang']) ?>' required></div>
    <div class='mb-3'><label>Harga</label>
    <input type='number' step='0.01' name='harga' class='form-control' value='<?= $barang['harga'] ?>' required></div>
    <div class='mb-3'><label>Stok</label>
    <input type='number' name='stok' class='form-control' value='<?= $barang['stok'] ?>' required></div>
    <?php if (!empty($barang['gambar'])): ?>
    <div class='mb-3'><label>Gambar Saat Ini</label><br>
    <img src='../../assets/images/<?= htmlspecialchars($barang['gambar']) ?>' width='100'></div>
    <?php endif; ?>
    <div class='mb-3'><label>Ganti Gambar (Opsional)</label>
    <input type='file' name='gambar' class='form-control' accept='image/*'></div>
    <button type='submit' class='btn btn-primary'>Update</button>
  </form>
</div>
</body>
</html>


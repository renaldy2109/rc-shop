<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header('Location: ../login.php'); exit; }
include '../../config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare('SELECT * FROM pembeli WHERE id_pembeli = ?');
$stmt->execute([$id]);
$pembeli = $stmt->fetch();
if (!$pembeli) die('Tidak ditemukan');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare('UPDATE pembeli SET nama=?, email=?, telepon=?, alamat=? WHERE id_pembeli=?')
         ->execute([$_POST['nama'], $_POST['email'], $_POST['telepon'], $_POST['alamat'], $id]);
    header('Location: index.php');
    exit;
}
?>
<form method='POST' class='container mt-4'>
  <h3>Edit Pelanggan</h3>
  <div class='mb-3'><input type='text' name='nama' value='<?= htmlspecialchars($pembeli['nama']) ?>' class='form-control' required></div>
  <div class='mb-3'><input type='email' name='email' value='<?= htmlspecialchars($pembeli['email']) ?>' class='form-control' required></div>
  <div class='mb-3'><input type='text' name='telepon' value='<?= htmlspecialchars($pembeli['telepon']) ?>' class='form-control'></div>
  <div class='mb-3'><textarea name='alamat' class='form-control'><?= htmlspecialchars($pembeli['alamat']) ?></textarea></div>
  <button type='submit' class='btn btn-primary'>Update</button>
  <a href='index.php' class='btn btn-secondary ms-2'>Batal</a>
</form>


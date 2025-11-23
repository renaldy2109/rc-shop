<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header('Location: ../login.php'); exit; }
include '../../config/db.php';
$id = $_GET['id'] ?? 0;
$pdo->prepare('DELETE FROM transaksi_beli WHERE id_transaksi = ?')->execute([$id]);
header('Location: index.php');
exit;
?>

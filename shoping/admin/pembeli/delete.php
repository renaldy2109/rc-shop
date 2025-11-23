<?php
session_start();
if (!isset($_SESSION['logged_in'])) { header('Location: ../login.php'); exit; }
include '../../config/db.php';
$id = $_GET['id'] ?? 0;
$pdo->prepare('DELETE FROM pembeli WHERE id_pembeli = ?')->execute([$id]);
header('Location: index.php');
exit;
?>

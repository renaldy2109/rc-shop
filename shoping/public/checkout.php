<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id_barang = intval($_POST['id_barang']);
$jumlah = intval($_POST['jumlah']);
$nama = trim($_POST['nama']);
$email = trim($_POST['email']);
$telepon = trim($_POST['telepon']);
$alamat = trim($_POST['alamat']);

// Validasi dasar
if (empty($nama) || empty($email) || empty($alamat)) {
    die("Data pelanggan tidak lengkap.");
}

// Ambil data barang
$stmt = $pdo->prepare("SELECT harga, stok FROM barang WHERE id_barang = ?");
$stmt->execute([$id_barang]);
$barang = $stmt->fetch();

if (!$barang || $jumlah > $barang['stok']) {
    die("Stok tidak mencukupi atau barang tidak ditemukan.");
}

$total_harga = $barang['harga'] * $jumlah;

// Simpan pelanggan (jika belum ada)
$stmt = $pdo->prepare("INSERT INTO pembeli (nama, email, telepon, alamat) VALUES (?, ?, ?, ?)");
$stmt->execute([$nama, $email, $telepon, $alamat]);
$id_pembeli = $pdo->lastInsertId();

// Kurangi stok
$stmt = $pdo->prepare("UPDATE barang SET stok = stok - ? WHERE id_barang = ?");
$stmt->execute([$jumlah, $id_barang]);

// Simpan transaksi
$stmt = $pdo->prepare("INSERT INTO transaksi_beli (id_pembeli, id_barang, jumlah, total_harga) VALUES (?, ?, ?, ?)");
$stmt->execute([$id_pembeli, $id_barang, $jumlah, $total_harga]);

echo "Pembelian berhasil!";
?>
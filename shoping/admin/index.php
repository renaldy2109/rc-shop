<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

include '../config/db.php';

// Statistik Umum
$total_barang = $pdo->query('SELECT COUNT(*) FROM barang')->fetchColumn();
$total_pembeli = $pdo->query('SELECT COUNT(*) FROM pembeli')->fetchColumn();
$total_transaksi = $pdo->query('SELECT COUNT(*) FROM transaksi_beli')->fetchColumn();

// === Laporan Penjualan ===
$today = $pdo->query("SELECT SUM(total_harga) FROM transaksi_beli WHERE DATE(tanggal) = CURDATE()")->fetchColumn();
$this_week = $pdo->query("SELECT SUM(total_harga) FROM transaksi_beli WHERE YEARWEEK(tanggal, 1) = YEARWEEK(CURDATE(), 1)")->fetchColumn();
$this_month = $pdo->query("SELECT SUM(total_harga) FROM transaksi_beli WHERE YEAR(tanggal) = YEAR(CURDATE()) AND MONTH(tanggal) = MONTH(CURDATE())")->fetchColumn();

// === Produk Terlaris ===
$produk_terlaris = $pdo->query("
    SELECT b.nama_barang, SUM(t.jumlah) as total_terjual
    FROM transaksi_beli t
    JOIN barang b ON t.id_barang = b.id_barang
    GROUP BY t.id_barang
    ORDER BY total_terjual DESC
    LIMIT 5
")->fetchAll();

// === Produk Stok Rendah ===
$stok_rendah = $pdo->query("
    SELECT nama_barang, stok
    FROM barang
    WHERE stok <= 5 AND stok > 0
    ORDER BY stok ASC
    LIMIT 5
")->fetchAll();

// === Produk Habis ===
$habis = $pdo->query("SELECT COUNT(*) FROM barang WHERE stok = 0")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - rc shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      color: #333;
    }
    .card {
      border: none;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      overflow: hidden;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
    .stat-card {
      position: relative;
      overflow: hidden;
    }
    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 5px;
      height: 100%;
      background: var(--primary);
    }
    .stat-card.bg-success::before { background: var(--success); }
    .stat-card.bg-info::before { background: var(--info); }
    .stat-card.bg-warning::before { background: var(--warning); }

    /* Gradient Background */
    .bg-primary-gradient {
      background: linear-gradient(135deg, #4361ee, #3a56d4);
    }
    .bg-success-gradient {
      background: linear-gradient(135deg, #4cc9f0, #3a9dc6);
    }
    .bg-info-gradient {
      background: linear-gradient(135deg, #00c4ff, #0096e6);
    }
    .bg-warning-gradient {
      background: linear-gradient(135deg, #ff9e00, #e68f00);
    }

    /* Button Hover */
    .btn-primary {
      background: linear-gradient(135deg, #4361ee, #3a56d4);
      border: none;
    }
    .btn-primary:hover {
      background: linear-gradient(135deg, #3a56d4, #2d42a8);
      transform: translateY(-2px);
    }
    .btn-success {
      background: linear-gradient(135deg, #4cc9f0, #3a9dc6);
      border: none;
    }
    .btn-success:hover {
      background: linear-gradient(135deg, #3a9dc6, #2c7ba3);
      transform: translateY(-2px);
    }
    .btn-info {
      background: linear-gradient(135deg, #00c4ff, #0096e6);
      border: none;
    }
    .btn-info:hover {
      background: linear-gradient(135deg, #0096e6, #007ac2);
      transform: translateY(-2px);
    }
    .btn-warning {
      background: linear-gradient(135deg, #ff9e00, #e68f00);
      border: none;
    }
    .btn-warning:hover {
      background: linear-gradient(135deg, #e68f00, #c87a00);
      transform: translateY(-2px);
    }

    /* Table Styling */
    .table th {
      background-color: #f8f9fa;
      font-weight: 600;
      color: #6c757d;
      border-bottom: 2px solid #dee2e6;
    }
    .table tbody tr:hover {
      background-color: #f1f5ff;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#"><i class="fas fa-home me-2"></i>Dashboard Admin</a>
    <a href="logout.php" class="btn btn-outline-light btn-sm ms-auto">Logout</a>
  </div>
</nav>

<div class="container mt-4">

  <!-- Selamat Datang -->
  <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
  <p class="text-muted">Hari ini: <?= date('d F Y') ?></p>

  <!-- Statistik Kotak Interaktif -->
  <div class="row mt-4 g-3">
    <div class="col-md-3">
      <a href="barang/index.php" class="text-decoration-none text-white">
        <div class="card stat-card bg-primary-gradient shadow-sm h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <h5 class="card-title mb-0"><i class="fas fa-box-open me-2"></i>Barang</h5>
            <p class="display-5 mb-0"><?= $total_barang ?></p>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-3">
      <a href="pembeli/index.php" class="text-decoration-none text-white">
        <div class="card stat-card bg-success-gradient shadow-sm h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <h5 class="card-title mb-0"><i class="fas fa-users me-2"></i>Pelanggan</h5>
            <p class="display-5 mb-0"><?= $total_pembeli ?></p>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-3">
      <a href="transaksi/index.php" class="text-decoration-none text-white">
        <div class="card stat-card bg-info-gradient shadow-sm h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <h5 class="card-title mb-0"><i class="fas fa-shopping-cart me-2"></i>Transaksi</h5>
            <p class="display-5 mb-0"><?= $total_transaksi ?></p>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-3">
      <a href="laporan/index.php" class="text-decoration-none text-white">
        <div class="card stat-card bg-warning-gradient shadow-sm h-100">
          <div class="card-body d-flex flex-column justify-content-between">
            <h5 class="card-title mb-0"><i class="fas fa-chart-line me-2"></i>Laporan</h5>
            <p class="display-5 mb-0"><?= $total_transaksi ?></p>
          </div>
        </div>
      </a>
    </div>
  </div>

  <!-- 🔥 Penjualan (Sesuai Contoh) -->
  <div class="row mt-4">
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header bg-primary-gradient text-white">
          <h5 class="mb-0"><i class="fas fa-coins me-2"></i>Penjualan</h5>
        </div>
        <div class="card-body">
          <div class="row text-center">
            <div class="col-md-4">
              <p class="mb-0">Hari Ini</p>
              <h6 class="text-success fw-bold">Rp <?= number_format($today ?? 0, 0, ',', '.') ?></h6>
            </div>
            <div class="col-md-4">
              <p class="mb-0">Minggu Ini</p>
              <h6 class="text-success fw-bold">Rp <?= number_format($this_week ?? 0, 0, ',', '.') ?></h6>
            </div>
            <div class="col-md-4">
              <p class="mb-0">Bulan Ini</p>
              <h6 class="text-success fw-bold">Rp <?= number_format($this_month ?? 0, 0, ',', '.') ?></h6>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- 🎯 Produk Terlaris (Sesuai Contoh) -->
  <div class="row mt-4">
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header bg-success-gradient text-white">
          <h5 class="mb-0"><i class="fas fa-fire me-2"></i>Produk Terlaris</h5>
        </div>
        <div class="card-body">
          <?php if (!empty($produk_terlaris)): ?>
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th>Jumlah Terjual</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($produk_terlaris as $i => $p): ?>
                  <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($p['nama_barang']) ?></td>
                    <td><span class="badge bg-success"><?= $p['total_terjual'] ?></span></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-muted">Belum ada produk terjual.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

   <!-- ⚠️ Produk Stok Rendah (Opsional) -->
  <?php if (!empty($stok_rendah)): ?>
  <div class="row mt-4">
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header bg-warning-gradient text-dark">
          <h5 class="mb-0"><i class="fas fa-exclamation-circle me-2"></i>Stok Menipis</h5>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Produk</th>
                  <th>Stok Tersisa</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($stok_rendah as $s): ?>
                <tr>
                  <td><?= htmlspecialchars($s['nama_barang']) ?></td>
                  <td>
                    <span class="badge bg-warning text-dark"><?= $s['stok'] ?></span>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <a href="barang/index.php" class="btn btn-outline-warning btn-sm mt-2">Lihat Semua Barang</a>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

 <!-- 📊 Grafik Penjualan -->
<div class="row mt-4">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header bg-primary-gradient text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Grafik Penjualan 7 Hari Terakhir</h5>
        <button id="exportBtn" class="btn btn-light btn-sm">
          <i class="fas fa-download me-1"></i>Export Grafik
        </button>
      </div>
      <div class="card-body">
        <canvas id="salesChart" height="100"></canvas>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data dari PHP
const labels = [
  <?php
  $dates = [];
  $sales = [];
  for ($i = 6; $i >= 0; $i--) {
      $date = date('Y-m-d', strtotime("-$i days"));
      $label = date('d M', strtotime($date));
      $total = $pdo->prepare("SELECT SUM(total_harga) FROM transaksi_beli WHERE DATE(tanggal) = ?");
      $total->execute([$date]);
      $sum = $total->fetchColumn() ?? 0;
      $dates[] = $label;
      $sales[] = (float)$sum;
  }
  echo '"' . implode('", "', $dates) . '"';
  ?>
];

const data = {
  labels: labels,
  datasets: [{
    label: 'Penjualan (Rp)',
    data: [<?php echo implode(', ', $sales); ?>],
    backgroundColor: 'rgba(67, 97, 238, 0.6)',
    borderColor: 'rgba(67, 97, 238, 1)',
    borderWidth: 2,
    borderRadius: 6,
    borderSkipped: false,
  }]
};

const config = {
  type: 'bar',
  data: data,
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false },
      tooltip: {
        callbacks: {
          label: function(context) {
            return 'Rp ' + Number(context.parsed.y).toLocaleString('id-ID');
          }
        }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        ticks: {
          callback: function(value) {
            return 'Rp ' + value.toLocaleString('id-ID');
          }
        }
      }
    }
  }
};

// Inisialisasi grafik
const ctx = document.getElementById('salesChart').getContext('2d');
const myChart = new Chart(ctx, config);

// Fitur Export
document.getElementById('exportBtn').addEventListener('click', function() {
  const link = document.createElement('a');
  link.download = 'grafik-penjualan-rcshop-' + new Date().toISOString().slice(0,10) + '.png';
  link.href = myChart.toBase64Image('image/png', 1.0);
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
});
</script>
<?php
session_start();
require "../koneksi.php";

$id_user = $_SESSION['id_user'];
$query = mysqli_query($conn, "SELECT nama_lengkap FROM User WHERE id_user = '$id_user'");
$data = mysqli_fetch_assoc($query);
$nama_admin = $data['nama_lengkap'];

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Ambil statistik dari database
$total_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM User"));
$total_produk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM Produk"));
$total_brand = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM Brand"));
$total_kategori = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM Kategori"));
$total_pengiriman = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM Pengiriman"));
$total_coupon = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM Coupon_code"));
$total_transaksi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM Transaksi"));

?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - ENPEROR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f0f0;
      animation: fadeIn 1s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .topbar {
      background-color: #3d40d8;
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .sidebar {
      width: 250px;
      min-height: 100vh;
      background-color: #20247b;
      padding: 20px 10px;
    }

    .nav-link {
      color: white;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 8px;
      transition: background-color 0.3s;
    }

    .nav-link:hover {
      background-color: #ffffff;
      color: #20247b;
    }

    .main-content {
      padding: 20px;
      flex-grow: 1;
      background-color: #f8f9fa;
      animation: slideUp 1s ease;
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(50px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .stat-card {
      background: white;
      padding: 15px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
      animation: fadeIn 1.2s ease;
    }

    .logout-btn a {
      background-color: #dc3545;
      color: white;
      padding: 10px;
      border-radius: 10px;
      text-decoration: none;
      display: block;
      margin-top: 20px;
    }

    .logout-btn a:hover {
      background-color: #c82333;
    }
  </style>
</head>
<body>

<div class="topbar">
  <div class="brand d-flex align-items-center">
    <i class="bi bi-controller fs-4 me-2"></i>
    <span class="fw-bold">ENPEROR</span>
  </div>
  <a href="profil_admin.php"><div class="fw-bold bg-white text-dark p-2 rounded">
    <?php echo "Hi," . htmlspecialchars($nama_admin); ?>
  </div></a>
</div>


<div class="d-flex">
  <!-- Sidebar -->
  <div class="sidebar d-flex flex-column">
    <a href="admin.php" class="nav-link"><i class="bi bi-display me-2"></i>Dashboard</a>
    <a href="daftar_produk.php" class="nav-link"><i class="bi bi-box me-2"></i>Produk</a>
    <a href="daftar_admin.php" class="nav-link"><i class="bi bi-person me-2"></i>User</a>
    <a href="brand.php" class="nav-link"><i class="bi bi-layers me-2"></i>Brand</a>
    <a href="pengiriman.php" class="nav-link"><i class="bi bi-truck me-2"></i>Pengiriman</a>
    <a href="daftar_kategori.php" class="nav-link"><i class="bi bi-list-task me-2"></i>Kategori</a>
    <a href="coupon.php" class="nav-link"><i class="bi bi-ticket-perforated me-2"></i>Coupon Code</a>
    <a href="rating_ulasan.php" class="nav-link"><i class="bi bi-chat-left-text me-2"></i>Ulasan</a>
    <a href="transaksi.php" class="nav-link"><i class="bi bi-cash-coin me-2"></i>Transaksi</a>
    <a href="faq.php" class="nav-link"><i class="bi bi-question-circle me-2"></i>FAQ</a>

    <div class="logout-btn">
      <a href="logout.php">LOGOUT</a>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content w-100">
    <div class="row g-3 mb-3">
      <div class="col-md-3"><div class="stat-card">Total User <br><strong><?= $total_user ?></strong></div></div>
      <div class="col-md-3"><div class="stat-card">Total Produk <br><strong><?= $total_produk ?></strong></div></div>
      <div class="col-md-3"><div class="stat-card">Total Brand <br><strong><?= $total_brand ?></strong></div></div>
      <div class="col-md-3"><div class="stat-card">Total Kategori <br><strong><?= $total_kategori ?></strong></div></div>
      <div class="col-md-3"><div class="stat-card">Total Pengiriman <br><strong><?= $total_pengiriman ?></strong></div></div>
      <div class="col-md-3"><div class="stat-card">Total Kupon <br><strong><?= $total_coupon ?></strong></div></div>
      <div class="col-md-3"><div class="stat-card">Transaksi <br><strong><?= $total_transaksi ?></strong></div></div>
    </div>

    
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

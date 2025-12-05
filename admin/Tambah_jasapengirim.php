<?php
require '../koneksi.php';

$success = "";
$error = "";

// Proses saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_jasa = trim($_POST['nama_jasa_pengiriman']);
    $estimasi = trim($_POST['estimasi']);
    $biaya = trim($_POST['biaya']);

    // Validasi dasar
    if (empty($nama_jasa) || empty($estimasi) || empty($biaya)) {
        $error = "Semua kolom wajib diisi.";
    } elseif (!is_numeric($biaya)) {
        $error = "Biaya harus berupa angka.";
    } else {
        // Masukkan data ke DB
        $stmt = mysqli_prepare($conn, "INSERT INTO Pengiriman (nama_jasa_pengiriman, estimasi, biaya) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssd", $nama_jasa, $estimasi, $biaya);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Data pengiriman berhasil ditambahkan.";
        } else {
            $error = "Gagal menambahkan data. " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Jasa Pengiriman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<style>
     .navbar {
      background-color: #3F48CC;
    }

    .navbar-brand, .nav-link, .dropdown-item {
      color: white !important;
    }

    .navbar-brand i {
      margin-right: 8px;
    }

    .dropdown-menu {
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      padding: 10px 0;
    }

    .dropdown-item {
      font-size: 14px;
      display: flex;
      align-items: center;
    }

    .dropdown-item i {
      width: 20px;
      text-align: center;
      margin-right: 8px;
    }

    .dropdown-item span {
      color: #000;
    }
</style>
<body class="bg-light">
<!-- Navbar Start -->
  <nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand fw-bold me-auto" href="#"><i class="bi bi-controller"></i> ENPEROR</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="admin.php"><i class="bi bi-house"></i> HOME</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="daftar_kategori.php"><i class="bi bi-list"></i> KATEGORI</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="daftar_produk.php"><i class="bi bi-box"></i> PRODUK</a>
        </li>

        <!-- Dropdown User -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="daftar_admin.php" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle me-1"></i> USER
          </a>
          <ul class="dropdown-menu dropdown-menu-end bg-white text-dark">
            <li><a class="dropdown-item" href="brand.php"><i class="bi bi-layers text-dark"></i><span> Brand</span></a></li>
            <li><a class="dropdown-item" href="coupon.php"><i class="bi bi-ticket-perforated text-dark"></i><span> Coupon Code</span></a></li>
            <li><a class="dropdown-item" href="transaksi.php"><i class="bi bi-receipt text-dark"></i><span> Transaksi</span></a></li>
            <li><a class="dropdown-item" href="pengiriman.php"><i class="bi bi-truck text-dark"></i><span> Pengiriman</span></a></li>
            <li><a class="dropdown-item" href="profil_admin.php"><i class="bi bi-person text-dark"></i><span> My Account</span></a></li>
            <li><a class="dropdown-item" href="faq.php"><i class="bi bi-question-circle text-dark"></i><span> Faq</span></a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right text-dark"></i><span> Log Out</span></a></li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>
  <!-- Navbar End -->
<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Tambah Jasa Pengiriman</h5>
    </div>
    <div class="card-body">
      <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
      <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="mb-3">
          <label for="nama_jasa_pengiriman" class="form-label">Nama Jasa Pengiriman</label>
          <input type="text" class="form-control" id="nama_jasa_pengiriman" name="nama_jasa_pengiriman" required>
        </div>
        <div class="mb-3">
          <label for="estimasi" class="form-label">Estimasi Waktu (cth: 2-4 hari)</label>
          <input type="text" class="form-control" id="estimasi" name="estimasi" required>
        </div>
        <div class="mb-3">
          <label for="biaya" class="form-label">Biaya Pengiriman (Rp)</label>
          <input type="number" step="0.01" class="form-control" id="biaya" name="biaya" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="pengiriman.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

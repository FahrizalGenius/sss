<?php
session_start();
require '../koneksi.php';

// Ambil data FAQ dari database
$query = "SELECT * FROM FAQ ORDER BY urutan_tampil ASC";
$result = mysqli_query($conn, $query); // Tambahan ini untuk menghindari error
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>FAQ Management Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Bootstrap CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #fff;
      font-family: 'Segoe UI', sans-serif;
    }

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

    .table thead {
      background-color: #e0e3ff;
    }

    .btn-create {
      background-color: #5c6ef8;
      color: white;
    }

    .btn-action {
      background: none;
      border: none;
      padding: 0 5px;
      font-size: 16px;
    }

    .btn-edit {
      color: black;
    }

    .btn-delete {
      color: red;
    }

    .container-main {
      padding: 40px 20px;
    }

    .table-wrapper {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 0 0 1px #dee2e6;
    }

    .table-header {
      background-color: #E0E0FF;
      color: #000;
    }
  </style>
</head>
<body>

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
<!-- CONTENT -->
<div class="container container-main text-center">
  <h5 class="fw-bold mb-4">FAQ MANAGEMENT PANEL</h5>

  <div class="text-start mb-3">
    <a href="tambah_faq.php" class="btn btn-create"><i class="bi bi-plus-circle me-1"></i> Create new</a>
  </div>

  <div class="table-wrapper overflow-hidden rounded-top">
    <table class="table mb-0">
      <thead class="text-center table-header">
        <tr>
          <th>ID</th>
          <th>Pertanyaan</th>
          <th>Urutan Tampil</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id_faq'] ?></td>
              <td class="text-start"><?= htmlspecialchars($row['pertanyaan']) ?></td>
              <td><?= $row['urutan_tampil'] ?></td>
              <td class="text-center">
                <a href="edit_faq.php?id=<?= $row['id_faq'] ?>" class="btn-action btn-edit"><i class="bi bi-pencil-fill"></i></a>
                <a href="hapus_faq.php?id=<?= $row['id_faq'] ?>" onclick="return confirm('Yakin ingin menghapus FAQ ini?')" class="btn-action btn-delete"><i class="bi bi-trash-fill"></i></a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="4" class="text-center text-muted">Belum ada data FAQ.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

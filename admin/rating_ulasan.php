<?php
session_start();
require '../koneksi.php'; // sesuaikan dengan file koneksi kamu

// Proses aksi moderasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_ulasan'];
    if (isset($_POST['terima'])) {
        $query = "UPDATE Rating_Ulasan SET status_ulasan='Diterima' WHERE id_ulasan=$id";
    } elseif (isset($_POST['tolak'])) {
        $query = "UPDATE Rating_Ulasan SET status_ulasan='Ditolak' WHERE id_ulasan=$id";
    } elseif (isset($_POST['hapus'])) {
        $query = "DELETE FROM Rating_Ulasan WHERE id_ulasan=$id";
    }
    mysqli_query($conn, $query);
}

// Filter query
$where = [];
if (!empty($_GET['status'])) {
    $status = $_GET['status'];
    $where[] = "status_ulasan = '$status'";
}
if (!empty($_GET['rating'])) {
    $rating = $_GET['rating'] === 'tertinggi' ? 'DESC' : 'ASC';
    $order = "ORDER BY rating $rating";
} else {
    $order = '';
}

$whereSQL = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
$sql = "SELECT * FROM Rating_Ulasan $whereSQL $order";
$result = mysqli_query($conn, $sql);
?>

<!-- Bagian HEAD dan NAVBAR -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moderasi Ulasan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }

    h3 {
      margin: 30px 0 20px;
      text-align: center;
    }

    .form-select {
      max-width: 200px;
    }

    .table {
      background-color: white;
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

<h3>Moderasi Ulasan</h3>

<!-- Filter -->
<form class="mb-3" method="GET">
  <div class="d-flex">
    <select name="rating" class="form-select me-2" onchange="this.form.submit()">
      <option value="">Filter by Rating</option>
      <option value="tertinggi">Tertinggi</option>
      <option value="terendah">Terendah</option>
    </select>

    <select name="status" class="form-select" onchange="this.form.submit()">
      <option value="">Filter by Status</option>
      <option value="Pending">Pending</option>
      <option value="Diterima">Diterima</option>
      <option value="Ditolak">Ditolak</option>
    </select>
  </div>
</form>

<!-- Table -->
<table class="table table-bordered text-center">
  <thead class="table-light">
    <tr>
      <th>ID</th><th>User</th><th>Produk</th><th>Rating</th><th>Komentar</th>
      <th>Foto</th><th>Status</th><th>Tanggal</th><th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
      <td><?= $row['id_ulasan'] ?></td>
      <td><?= $row['id_user'] ?></td>
      <td><?= $row['id_produk'] ?></td>
      <td><?= $row['rating'] ?></td>
      <td><?= $row['komentar'] ?></td>
      <td>
        <?php if (!empty($row['foto_ulasan'])): ?>
          <img src="<?= $row['foto_ulasan'] ?>" width="80">
        <?php else: ?> -
        <?php endif; ?>
      </td>
      <td><?= $row['status_ulasan'] ?></td>
      <td><?= date('d-m-Y', strtotime($row['tanggal_ulasan'])) ?></td>
      <td>
        <form method="POST" style="display:inline-block;">
          <input type="hidden" name="id_ulasan" value="<?= $row['id_ulasan'] ?>">
          <?php if ($row['status_ulasan'] == 'Pending'): ?>
            <button name="terima" class="btn btn-success btn-sm">Terima</button>
            <button name="tolak" class="btn btn-warning btn-sm">Tolak</button>
          <?php endif; ?>
          <button name="hapus" class="btn btn-danger btn-sm">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

</body>
</html>

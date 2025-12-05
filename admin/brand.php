<?php
session_start();
require '../koneksi.php';

// Handle POST brand
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    if (!empty($brand)) {
        mysqli_query($conn, "INSERT INTO brand (nama_brand) VALUES ('$brand')");
        header("Location: brand.php");
        exit;
    }
}

// Handle Hapus brand
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM brand WHERE id_brand = $id");
    header("Location: brand.php");
    exit;
}

// Ambil semua brand
$brand_result = mysqli_query($conn, "SELECT * FROM brand ORDER BY id_brand ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Brand</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff;
      font-family: 'Segoe UI', sans-serif;
    }
    .card-brand {
      background-color: #e0e0e0;
      padding: 30px;
      border-radius: 10px;
      max-width: 800px;
      margin: 20px auto;
      animation: fadeIn 1s ease;
    }
    .form-label {
      font-weight: bold;
    }
    .btn-save {
      background-color: #3F48CC;
      color: white;
      font-weight: bold;
    }
    .btn-save:hover {
      background-color: #2d36a3;
    }
    .table-wrapper {
      max-width: 800px;
      margin: auto;
      animation: fadeIn 1.2s ease;
    }
    .table th, .table td {
      padding: 10px;
      vertical-align: middle;
    }
    td:last-child {
      text-align: right;
    }
    .btn-icon {
      padding: 5px 10px;
      margin-left: 4px;
    }
    .list-title {
      font-weight: bold;
      margin: 30px auto 10px auto;
      max-width: 800px;
    }
    @keyframes fadeIn {
      0% {opacity: 0; transform: translateY(20px);}
      100% {opacity: 1; transform: translateY(0);}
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

<!-- Header -->
<div class="container mt-4 mb-1">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <h5 class="fw-bold text-start">TAMBAH BRAND</h5>
    </div>
  </div>
</div>

<!-- Form Tambah Brand -->
<div class="card-brand shadow-sm">
  <form action="brand.php" method="post">
    <div class="mb-3">
      <label for="brand" class="form-label">BRAND</label>
      <input type="text" class="form-control" id="brand" name="brand" required>
    </div>
    <button type="submit" class="btn btn-save">SIMPAN</button>
  </form>
</div>

<!-- List Brand -->
<div class="list-title">List Brand</div>
<div class="table-wrapper">
  <table class="table table-bordered">
    <thead>
      <tr><th>No</th><th>Nama Brand</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      while ($row = mysqli_fetch_assoc($brand_result)) {
        echo "<tr>
                <td>{$no}</td>
                <td>" . htmlspecialchars($row['nama_brand']) . "</td>
                <td>
                  <a href='brand.php?hapus={$row['id_brand']}' class='btn btn-danger btn-sm btn-icon' onclick=\"return confirm('Yakin hapus brand ini?')\"><i class='bi bi-trash'></i></a>
                  <a href='edit_brand.php?id={$row['id_brand']}' class='btn btn-warning btn-sm btn-icon'><i class='bi bi-pencil-square'></i></a>
                </td>
              </tr>";
        $no++;
      }
      ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

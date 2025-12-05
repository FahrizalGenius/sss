<?php
require '../koneksi.php';

// Proses tambah kategori
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kategori'])) {
    $kategori = trim($_POST['kategori']);
    if (!empty($kategori)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO Kategori (nama_kategori) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $kategori);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: daftar_kategori.php");
        exit;
    }
}

// Proses hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM Kategori WHERE id_kategori = $id");
    header("Location: daftar_kategori.php");
    exit;
}

// Ambil data kategori
$kategori_result = mysqli_query($conn, "SELECT * FROM Kategori ORDER BY id_kategori DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Kategori - ENPEROR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
      animation: fadeIn 0.6s ease-in-out;
    }

    .form-container {
      background-color: #e2e3f3;
      padding: 20px;
      border-radius: 12px;
      animation: slideDown 0.5s ease-in-out;
    }

    .kategori-list {
      margin-top: 40px;
      animation: fadeInUp 0.6s ease-in-out;
    }

    .kategori-item {
      border-bottom: 1px solid #ccc;
      padding: 10px 0;
    }

    .kategori-actions i {
      font-size: 1.2rem;
      margin-left: 8px;
      cursor: pointer;
    }

    .bi-trash { color: red; }
    .bi-pencil-square { color: #3F48CC; }
    .bi-plus-circle { color: green; }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideDown {
      from { transform: translateY(-20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    @keyframes fadeInUp {
      from { transform: translateY(30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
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

<!-- Content -->
<div class="container mt-5">
  <h5 class="fw-bold mb-3"><i class="bi bi-plus-circle"></i> Tambah Kategori</h5>
  <div class="form-container">
    <form method="POST" action="">
      <div class="mb-3">
        <label for="kategori" class="form-label">Nama Kategori</label>
        <input type="text" class="form-control" id="kategori" name="kategori" required>
      </div>
      <button type="submit" class="btn btn-success"><i class="bi bi-plus-circle"></i> Simpan</button>
    </form>
  </div>

  <!-- List Kategori -->
  <div class="kategori-list">
    <h6 class="fw-bold mt-4">List Kategori</h6>
    <?php
      if (mysqli_num_rows($kategori_result) > 0):
        $no = 1;
        while ($row = mysqli_fetch_assoc($kategori_result)):
    ?>
      <div class="row kategori-item align-items-center">
        <div class="col-1"><?= $no++ ?>.</div>
        <div class="col-7"><?= htmlspecialchars($row['nama_kategori']) ?></div>
        <div class="col text-end kategori-actions">
          <a href="edit_kategori.php?id=<?= $row['id_kategori'] ?>"><i class="bi bi-pencil-square"></i></a>
          <a href="?hapus=<?= $row['id_kategori'] ?>" onclick="return confirm('Hapus kategori ini?')"><i class="bi bi-trash"></i></a>
        </div>
      </div>
    <?php endwhile; else: ?>
      <p class="text-muted">Belum ada kategori.</p>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
require '../koneksi.php';

if (!isset($_GET['id'])) {
    die("ID brand tidak ditemukan.");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT nama_brand FROM brand WHERE id_brand = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($nama_brand);
if (!$stmt->fetch()) {
    $stmt->close();
    die("Brand tidak ditemukan.");
}
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_brand = trim($_POST['brand']);
    if (!empty($new_brand)) {
        $update = $conn->prepare("UPDATE brand SET nama_brand = ? WHERE id_brand = ?");
        $update->bind_param("si", $new_brand, $id);
        if ($update->execute()) {
            $update->close();
            header("Location: brand.php");
            exit;
        } else {
            $update->close();
            $error = "Gagal memperbarui brand.";
        }
    } else {
        $error = "Nama brand tidak boleh kosong.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Edit Brand</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background-color: #fff;
      font-family: 'Segoe UI', sans-serif;
      animation: fadeInBody 0.8s ease forwards;
      opacity: 0;
    }
    @keyframes fadeInBody {
      to {
        opacity: 1;
      }
    }

    .form-container {
      background-color: #e0e0e0;
      padding: 30px;
      border-radius: 10px;
      max-width: 600px;
      margin: 40px auto;
      animation: fadeInUp 1s ease forwards;
      opacity: 0;
      transform: translateY(20px);
    }
    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .btn-save {
      background-color: #3F48CC;
      color: white;
      font-weight: bold;
      transition: background-color 0.3s ease, transform 0.15s ease;
      will-change: transform;
    }
    .btn-save:hover {
      background-color: #2d36a3;
      transform: scale(1.05);
    }
    .btn-save:active {
      transform: scale(0.95);
    }
    .alert {
      animation: fadeInAlert 0.5s ease forwards;
      opacity: 0;
    }
    @keyframes fadeInAlert {
      to {
        opacity: 1;
      }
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

<div class="form-container shadow-sm">
  <h5 class="fw-bold mb-4">EDIT BRAND</h5>

  <?php if (!empty($error)) : ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" action="">
    <div class="mb-3">
      <label for="brand" class="form-label">Nama Brand</label>
      <input type="text" class="form-control" id="brand" name="brand" value="<?= htmlspecialchars($nama_brand) ?>" required />
    </div>
    <button type="submit" class="btn btn-save">SIMPAN PERUBAHAN</button>
    <a href="brand.php" class="btn btn-secondary ms-2">BATAL</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

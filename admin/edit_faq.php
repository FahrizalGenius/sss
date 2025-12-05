<?php
session_start();
require '../koneksi.php';

if (!isset($_GET['id'])) {
  header("Location: faq.php");
  exit();
}

$id = intval($_GET['id']);
$query = "SELECT * FROM FAQ WHERE id_faq = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$faq = $result->fetch_assoc();

if (!$faq) {
  echo "FAQ tidak ditemukan.";
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pertanyaan = $_POST['pertanyaan'];
  $jawaban = $_POST['jawaban'];
  $urutan = $_POST['urutan_tampil'];

  $update = "UPDATE FAQ SET pertanyaan = ?, jawaban = ?, urutan_tampil = ? WHERE id_faq = ?";
  $stmt = $conn->prepare($update);
  $stmt->bind_param("ssii", $pertanyaan, $jawaban, $urutan, $id);

  if ($stmt->execute()) {
    header("Location: faq.php");
    exit();
  } else {
    $error = "Gagal memperbarui FAQ.";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah FAQ</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #e0e0ff, #ffffff);
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      flex-direction: column;
    }

    .form-wrapper {
      background: #fff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 600px;
      animation: fadeInUp 0.6s ease;
      margin: 40px auto;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .form-title {
      font-weight: bold;
      font-size: 22px;
      margin-bottom: 25px;
      color: #3F48CC;
    }

    .btn-submit {
      background-color: #3F48CC;
      color: white;
    }

    .btn-submit:hover {
      background-color: #2e36aa;
    }

    .form-control:focus {
      border-color: #5c6ef8;
      box-shadow: 0 0 0 0.2rem rgba(92, 110, 248, 0.25);
    }

    .navbar {
      background-color: #3F48CC;
    }

    .navbar-brand, .nav-link {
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
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
          <i class="bi bi-person-circle me-1"></i> USER
        </a>
        <ul class="dropdown-menu dropdown-menu-end bg-white text-dark">
          <li><a class="dropdown-item" href="profil_admin.php"><i class="bi bi-person text-dark"></i><span> My Account</span></a></li>
          <li><a class="dropdown-item" href="brand.php"><i class="bi bi-layers text-dark"></i><span> Brand</span></a></li>
          <li><a class="dropdown-item" href="coupon.php"><i class="bi bi-ticket-perforated text-dark"></i><span> Coupon Code</span></a></li>
          <li><a class="dropdown-item" href="transaksi.php"><i class="bi bi-receipt text-dark"></i><span> Transaksi</span></a></li>
          <li><a class="dropdown-item" href="pengiriman.php"><i class="bi bi-truck text-dark"></i><span> Pengiriman</span></a></li>
          <li><a class="dropdown-item" href="faq.php"><i class="bi bi-question-circle text-dark"></i><span> FAQ</span></a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right text-dark"></i><span> Log Out</span></a></li>
        </ul>
      </li>
    </ul>
  </div>
</nav>
<!-- Navbar End -->


  <!-- Form Start -->
  <div class="form-wrapper">
    <h2 class="form-title"><i class="bi bi-pencil-fill me-2"></i>Edit FAQ</h2>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label for="pertanyaan" class="form-label">Pertanyaan</label>
        <input type="text" class="form-control" id="pertanyaan" name="pertanyaan"
          value="<?= htmlspecialchars($faq['pertanyaan']) ?>" required>
      </div>
      <div class="mb-3">
        <label for="jawaban" class="form-label">Jawaban</label>
        <textarea class="form-control" id="jawaban" name="jawaban" rows="4" required><?= htmlspecialchars($faq['jawaban']) ?></textarea>
      </div>
      <div class="mb-3">
        <label for="urutan_tampil" class="form-label">Urutan Tampil</label>
        <input type="number" class="form-control" id="urutan_tampil" name="urutan_tampil"
          value="<?= $faq['urutan_tampil'] ?>" required min="1">
      </div>
      <div class="d-flex justify-content-between">
        <a href="faq.php" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-submit"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
      </div>
    </form>
  </div>
  <!-- Form End -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

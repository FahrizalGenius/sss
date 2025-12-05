<?php
require '../koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: coupon.php');
    exit;
}

$id = intval($_GET['id']);
$error = '';

// Ambil data kupon berdasarkan id
$stmt = $conn->prepare("SELECT * FROM Coupon_Code WHERE id_coupon = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$coupon = $result->fetch_assoc();
$stmt->close();

if (!$coupon) {
    header('Location: coupon.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = trim($_POST['kode'] ?? '');
    $diskon = intval($_POST['diskon_persen'] ?? 0);
    $kuota = intval($_POST['kuota'] ?? 0);
    $tanggal_mulai = $_POST['tanggal_mulai'] ?? '';
    $tanggal_berakhir = $_POST['tanggal_berakhir'] ?? '';

    $formatTanggal = '/^\d{4}-\d{2}-\d{2}$/';

    if (!$kode || $diskon <= 0 || $diskon > 100 || $kuota <= 0) {
        $error = "Data tidak valid. Pastikan semua kolom terisi dengan benar.";
    } elseif (!preg_match($formatTanggal, $tanggal_mulai) || !preg_match($formatTanggal, $tanggal_berakhir)) {
        $error = "Format tanggal tidak valid (YYYY-MM-DD).";
    } elseif (strtotime($tanggal_berakhir) < strtotime($tanggal_mulai)) {
        $error = "Tanggal Berakhir harus sama atau lebih besar dari Tanggal Mulai.";
    } else {
        // Cek kode unik selain ID yang sedang di-edit
        $check = $conn->prepare("SELECT id_coupon FROM Coupon_Code WHERE kode = ? AND id_coupon != ?");
        $check->bind_param("si", $kode, $id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Kode kupon '$kode' sudah digunakan oleh kupon lain.";
        } else {
            // Update
            $update = $conn->prepare("UPDATE Coupon_Code SET kode = ?, diskon_persen = ?, kuota = ?, tanggal_mulai = ?, tanggal_berakhir = ? WHERE id_coupon = ?");
            $update->bind_param("siissi", $kode, $diskon, $kuota, $tanggal_mulai, $tanggal_berakhir, $id);

            if ($update->execute()) {
                header("Location: coupon.php?msg=updated");
                exit;
            } else {
                $error = "Gagal mengupdate data: " . $update->error;
            }
            $update->close();
        }
        $check->close();
    }
}

// Set form value fallback
$formKode = htmlspecialchars($_POST['kode'] ?? $coupon['kode']);
$formDiskon = htmlspecialchars($_POST['diskon_persen'] ?? $coupon['diskon_persen']);
$formKuota = htmlspecialchars($_POST['kuota'] ?? $coupon['kuota']);
$formTanggalMulai = htmlspecialchars($_POST['tanggal_mulai'] ?? $coupon['tanggal_mulai']);
$formTanggalBerakhir = htmlspecialchars($_POST['tanggal_berakhir'] ?? $coupon['tanggal_berakhir']);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Coupon</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body { background: #fff; font-family: 'Segoe UI', sans-serif; }
    .form-container {
      max-width: 700px; margin: 50px auto; padding: 30px; background: white; border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .form-label { font-weight: 600; text-transform: uppercase; font-size: 0.85rem; }
    .form-control, .input-group-text { border-radius: 6px; border: 1px solid #ccc; }
    .btn-submit { background-color: #28a745; color: white; border-radius: 8px; font-weight: 500; padding: 10px 25px; border: none; }
    .btn-cancel { background-color: #f44336; color: white; border-radius: 8px; font-weight: 500; padding: 10px 25px; border: none; }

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

<div class="form-container">
  <h3 class="mb-4 text-center">Edit Coupon</h3>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form action="" method="POST" novalidate>
    <div class="mb-3">
      <label class="form-label">Kode Kupon</label>
      <input type="text" name="kode" class="form-control" required value="<?= htmlspecialchars($formKode) ?>" />
    </div>

    <div class="mb-3">
      <label class="form-label">Diskon (%)</label>
      <input type="number" name="diskon_persen" class="form-control" min="1" max="100" required value="<?= htmlspecialchars($formDiskon) ?>" />
    </div>

    <div class="mb-3">
      <label class="form-label">Kuota</label>
      <input type="number" name="kuota" class="form-control" min="1" required value="<?= htmlspecialchars($formKuota) ?>" />
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Mulai</label>
      <input type="date" name="tanggal_mulai" class="form-control" required value="<?= htmlspecialchars($formTanggalMulai) ?>" />
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Berakhir</label>
      <input type="date" name="tanggal_berakhir" class="form-control" required value="<?= htmlspecialchars($formTanggalBerakhir) ?>" />
    </div>

    <button type="submit" class="btn btn-submit me-2">Update Kupon</button>
    <a href="coupon.php" class="btn btn-cancel">Batal</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

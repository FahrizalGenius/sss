<?php
require '../koneksi.php';
session_start();

if (!isset($_GET['id'])) {
    die("ID pengiriman tidak ditemukan.");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT nama_jasa_pengiriman, estimasi, biaya FROM Pengiriman WHERE id_pengiriman = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($nama_jasa, $estimasi, $biaya);

if (!$stmt->fetch()) {
    $stmt->close();
    die("Data pengiriman tidak ditemukan.");
}
$stmt->close();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_jasa_baru = trim($_POST['nama_jasa_pengiriman']);
    $estimasi_baru = trim($_POST['estimasi']);
    $biaya_baru = trim($_POST['biaya']);

    if ($nama_jasa_baru === '' || $estimasi_baru === '' || $biaya_baru === '') {
        $error = "Semua field harus diisi.";
    } elseif (!is_numeric($biaya_baru)) {
        $error = "Biaya harus berupa angka.";
    } else {
        $update = $conn->prepare("UPDATE Pengiriman SET nama_jasa_pengiriman = ?, estimasi = ?, biaya = ? WHERE id_pengiriman = ?");
        $update->bind_param("ssdi", $nama_jasa_baru, $estimasi_baru, $biaya_baru, $id);
        if ($update->execute()) {
            $update->close();
            header("Location: pengiriman.php");
            exit;
        } else {
            $error = "Gagal memperbarui data pengiriman.";
            $update->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Edit Pengiriman - ENPEROR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
      animation: fadeIn 0.7s ease forwards;
      opacity: 0;
    }
    @keyframes fadeIn {
      to { opacity: 1; }
    }
    .form-wrapper {
      max-width: 600px;
      background: #fff;
      margin: 50px auto;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      animation: slideUpFade 0.7s ease forwards;
      opacity: 0;
      transform: translateY(20px);
    }
    @keyframes slideUpFade {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    h3 {
      font-weight: 700;
      margin-bottom: 25px;
      color: #3d40d8;
      text-align: center;
    }
    label {
      font-weight: 600;
      color: #444;
    }
    input[type="text"], input[type="number"] {
      border-radius: 8px;
      border: 1.8px solid #ccc;
      padding: 10px 12px;
      font-size: 1rem;
      transition: border-color 0.3s ease;
      width: 100%;
      box-sizing: border-box;
    }
    input[type="text"]:focus, input[type="number"]:focus {
      outline: none;
      border-color: #3d40d8;
      box-shadow: 0 0 8px #7f81ff6e;
    }
    .btn-save {
      background-color: #3d40d8;
      color: white;
      font-weight: 700;
      border: none;
      padding: 12px 24px;
      border-radius: 8px;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.15s ease;
      display: block;
      width: 100%;
      margin-top: 20px;
      user-select: none;
    }
    .btn-save:hover {
      background-color: #2b2ebf;
      transform: scale(1.05);
    }
    .btn-save:active {
      transform: scale(0.95);
    }
    .btn-cancel {
      margin-top: 12px;
      display: block;
      width: 100%;
      text-align: center;
      font-weight: 600;
      color: #555;
      text-decoration: none;
      user-select: none;
      transition: color 0.2s ease;
    }
    .btn-cancel:hover {
      color: #3d40d8;
    }
    .alert-error {
      background-color: #f8d7da;
      color: #842029;
      border-radius: 8px;
      padding: 10px 15px;
      margin-bottom: 20px;
      border: 1.5px solid #f5c2c7;
      animation: fadeInAlert 0.4s ease forwards;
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

<div class="form-wrapper shadow-sm">
  <h3>Edit Data Pengiriman</h3>

  <?php if ($error): ?>
    <div class="alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" action="">
    <div class="mb-3">
      <label for="nama_jasa_pengiriman">Nama Jasa Pengiriman</label>
      <input type="text" id="nama_jasa_pengiriman" name="nama_jasa_pengiriman" value="<?= htmlspecialchars($nama_jasa) ?>" required />
    </div>

    <div class="mb-3">
      <label for="estimasi">Estimasi</label>
      <input type="text" id="estimasi" name="estimasi" value="<?= htmlspecialchars($estimasi) ?>" required />
    </div>

    <div class="mb-3">
      <label for="biaya">Biaya (Rp)</label>
      <input type="number" id="biaya" name="biaya" value="<?= htmlspecialchars($biaya) ?>" min="0" step="0.01" required />
    </div>

    <button type="submit" class="btn-save">Simpan Perubahan</button>
    <a href="pengiriman.php" class="btn-cancel">Batal</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
require '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode'];
    $diskon = $_POST['diskon_persen'];
    $kuota = $_POST['kuota'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_berakhir = $_POST['tanggal_berakhir'];

    // Validasi tanggal: tanggal_berakhir harus >= tanggal_mulai
    if (strtotime($tanggal_berakhir) < strtotime($tanggal_mulai)) {
        $error = "Tanggal Berakhir harus sama atau lebih besar dari Tanggal Mulai.";
    } else {
        // Cek apakah kode sudah ada
        $check = $conn->prepare("SELECT id_coupon FROM Coupon_Code WHERE kode = ?");
        $check->bind_param("s", $kode);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Kode kupon '$kode' sudah digunakan, silakan gunakan kode lain.";
        } else {
            // Insert data jika kode belum ada dan tanggal valid
            $stmt = $conn->prepare("INSERT INTO Coupon_Code (kode, diskon_persen, tanggal_mulai, tanggal_berakhir, kuota) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sissi", $kode, $diskon, $tanggal_mulai, $tanggal_berakhir, $kuota);

            if ($stmt->execute()) {
                header("Location: coupon.php?msg=added");
                exit;
            } else {
                $error = "Error saat menyimpan data: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Tambah Coupon</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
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

<div class="form-container" data-aos="fade-up" data-aos-duration="1000">
  <h3 class="mb-4 text-center">Tambah Coupon Baru</h3>

  <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form id="couponForm" action="" method="POST" novalidate>
    <div class="mb-3">
      <label class="form-label">Kode Kupon</label>
      <input type="text" name="kode" class="form-control" required value="<?= isset($kode) ? htmlspecialchars($kode) : '' ?>" />
    </div>

    <div class="mb-3">
      <label class="form-label">Diskon (%)</label>
      <input type="number" name="diskon_persen" class="form-control" min="1" max="100" required value="<?= isset($diskon) ? htmlspecialchars($diskon) : '' ?>" />
    </div>

    <div class="mb-3">
      <label class="form-label">Kuota</label>
      <input type="number" name="kuota" class="form-control" min="1" required value="<?= isset($kuota) ? htmlspecialchars($kuota) : '' ?>" />
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Mulai</label>
      <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control" required value="<?= isset($tanggal_mulai) ? htmlspecialchars($tanggal_mulai) : '' ?>" />
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Berakhir</label>
      <input type="date" id="tanggal_berakhir" name="tanggal_berakhir" class="form-control" required value="<?= isset($tanggal_berakhir) ? htmlspecialchars($tanggal_berakhir) : '' ?>" />
    </div>

    <div id="dateError" class="alert alert-danger d-none"></div>

    <button type="submit" class="btn btn-submit me-2">Simpan Kupon</button>
    <a href="coupon.php" class="btn btn-cancel">Batal</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init();

  // Validasi tanggal di client side
  document.getElementById('couponForm').addEventListener('submit', function(e) {
    const mulai = document.getElementById('tanggal_mulai').value;
    const berakhir = document.getElementById('tanggal_berakhir').value;
    const errorDiv = document.getElementById('dateError');
    
    if (mulai && berakhir && (new Date(berakhir) < new Date(mulai))) {
      e.preventDefault();
      errorDiv.textContent = 'Tanggal Berakhir harus sama atau lebih besar dari Tanggal Mulai.';
      errorDiv.classList.remove('d-none');
    } else {
      errorDiv.classList.add('d-none');
    }
  });
</script>
</body>
</html>

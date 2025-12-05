<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Form Pengiriman - ENPEROR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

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
    .form-container {
      width: 100%;
      max-width: 900px;
      margin: auto;
      border-radius: 12px;
      padding: 30px;
      background-color: rgb(225, 228, 234);
    }
    .btn-primary {
      background-color: #3d40d8;
      border: none;
    }
    .btn-primary:hover {
      background-color: #2e30aa;
    }
    .btn-success {
      background-color: #28a745;
      border: none;
    }
    .btn-success:hover {
      background-color: #218838;
    }
    .form-label {
      font-weight: bold;
      text-transform: uppercase;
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
<!-- Judul dan Form -->
<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-12 col-lg-9">
      <h4 class="fw-bold text-uppercase mb-3 text-start">Pengiriman</h4>

      <div class="form-container shadow-sm">
        <form action="simpan_pengiriman.php" method="POST">
          <div class="mb-3">
            <label class="form-label">ID TRANSAKSI</label>
            <input type="text" name="id_transaksi" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">ID USER</label>
            <input type="text" name="id_user" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">EKSPEDISI</label>
            <select name="ekspedisi" class="form-select" required>
              <option value="">-- Pilih Ekspedisi --</option>
              <option value="JNT">JNT</option>
              <option value="JNE">JNE</option>
              <option value="SICEPAT">SICEPAT</option>
              <option value="POS">POS</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">NO RESI</label>
            <input type="text" name="no_resi" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">STATUS PENGIRIMAN</label>
            <input type="text" name="status_pengiriman" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">TANGGAL KIRIM</label>
            <input type="date" name="tanggal_kirim" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">TANGGAL TERIMA</label>
            <input type="date" name="tanggal_terima" class="form-control" required>
          </div>

          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success">SIMPAN</button>
            <a href="pengiriman.php" class="btn btn-primary">KEMBALI</a>
          </div>
        </form>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

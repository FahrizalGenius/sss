<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Navbar ENPEROR</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
 
 .navbar .dropdown-item {
    color: black !important;
  }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-primary px-4">
  <a class="navbar-brand fw-bold text-dark" href="#"><i class="bi bi-controller text-dark"></i> ENPEROR</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link text-dark" href="admin.php"><i class="bi bi-house text-dark"></i> Home</a></li>
      <li class="nav-item"><a class="nav-link text-dark" href="tambah_kategori.php"><i class="bi bi-list text-dark"></i> Kategori</a></li>
      <li class="nav-item"><a class="nav-link text-dark" href="tambah_produk.php"><i class="bi bi-box text-dark"></i> Produk</a></li>
      <li class="nav-item"><a class="nav-link text-dark" href="tambah_admin.php"><i class="bi bi-person-circle me-1 text-dark"></i> User</a></li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown">
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
          <li><a class="dropdown-item" href="brand.php"><i class="bi bi-layers me-2 text-dark"></i> Brand</a></li>
          <li><a class="dropdown-item" href="tambah_code_coupon.php"><i class="bi bi-ticket-perforated me-2 text-dark"></i> Coupon Code</a></li>
          <li><a class="dropdown-item" href="transaksi.php"><i class="bi bi-receipt me-2 text-dark"></i> Transaksi</a></li>
          <li><a class="dropdown-item" href="pengiriman.php"><i class="bi bi-truck me-2 text-dark"></i> Pengiriman</a></li>
          <li><a class="dropdown-item" href="profil_admin.php"><i class="bi bi-person me-2 text-dark"></i> My Account</a></li>
          <li><a class="dropdown-item" href="faq.php"><i class="bi bi-question-circle me-2 text-dark"></i> FAQ</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2 text-dark"></i> Logout</a></li>
        </ul>
      </li>
    </ul>
  </div>
</nav>

  <!-- Bootstrap JS Bundle (includes Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

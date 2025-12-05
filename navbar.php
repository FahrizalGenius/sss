
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Enperor Online Store</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      font-family: Arial, sans-serif;
    }

    .top-bar {
      background-color: #0d4c73;
      color: #fff;
      font-size: 14px;
      padding: 5px 20px;
    }

    .top-bar .social-icons i {
      margin-left: 10px;
      color: white;
    }

    .main-header {
      background-color: #1c6991;
      padding: 10px 20px;
    }

    .main-header .search-bar {
      position: relative;
      flex-grow: 1;
      margin: 0 20px;
    }

    .main-header .search-bar input {
      width: 100%;
      border-radius: 5px;
      padding: 8px 15px 8px 40px; /* left padding for icon */
      border: none;
    }

    .main-header .search-bar i.fa-search {
      position: absolute;
      top: 50%;
      left: 12px;
      transform: translateY(-50%);
      color: #888;
      font-size: 16px;
    }

    .main-header .btn {
      border-radius: 5px;
    }

    .nav-bar {
      background-color: #f8f9fa;
      padding: 10px 20px;
      font-size: 15px;
    }

    .nav-bar a {
      margin-right: 15px;
      color: #333;
      text-decoration: none;
    }

    .nav-bar a:hover {
      text-decoration: underline;
    }

    .nav-bar .phone {
      margin-left: auto;
      color: #333;
    }
    .nav-bar a { margin-right: 15px; color: #333; text-decoration: none; transition: all 0.3s ease; }
    .nav-bar a:hover { color: #ffc107; transform: translateY(-2px); }
  </style>
</head>
<body>

  <!-- Top Bar -->
  <div class="top-bar d-flex justify-content-between">
    <div>Welcome to Enperor online store</div>
    <div class="social-icons">
      Follow us:
      <a href="#"><i class="fab fa-twitter"></i></a>
      <a href="#"><i class="fab fa-facebook-f"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-youtube"></i></a>
      <a href="#"><i class="fab fa-pinterest-p"></i></a>
    </div>
  </div>

  <!-- Main Header -->
 <div class="main-header d-flex align-items-center justify-content-between flex-wrap">
  <div class="d-flex align-items-center">
    <i class="fas fa-gamepad fa-2x text-white me-2"></i>
    <h3 class="text-white m-0 fw-bold">ENPEROR</h3>
  </div>

 <div class="search-bar">
  <form action="search.php" method="GET" class="position-relative">
    <i class="fas fa-search"></i>
    <input type="text" name="q" class="form-control" placeholder="Cari di Enperor" required>
  </form>
</div>

  <div class="d-flex align-items-center">
    <a href="shopping_cart.php" class="text-white me-3"><i class="fas fa-shopping-cart fa-lg"></i></a>

    <?php if (!isset($_SESSION['user_id'])): ?>
      <a href="login.php" class="btn btn-outline-light me-2">MASUK</a>
      <a href="register.php" class="btn btn-light text-primary fw-bold">DAFTAR</a>
    <?php else: ?>
      <span class="text-white me-3 fw-bold">Halo, <?= htmlspecialchars($_SESSION['user_nama']) ?></span>
      <a href="logout.php" class="btn btn-danger btn-sm">LOGOUT</a>
    <?php endif; ?>
  </div>
</div>

  <!-- Navigation Bar -->
  <div class="nav-bar d-flex align-items-center flex-wrap">
    <a href="all_kategori.php"><strong>All Category</strong></a>
    <a href="beranda.php"><i class="fas fa-home"></i> Home</a>
    <a href="treck_order.php"><i class="fas fa-map-marker-alt"></i> Track Order</a>
    <a href="compare.php"><i class="fas fa-random"></i> Compare</a>
    <a href="about_us.php"><i class="fas fa-info-circle"></i> About us</a>
    <a href="my_akun.php"><i class="fas fa-user-circle"></i> My akun</a>
    <a href="wishlist.php"><i class="fas fa-heart"></i> Wis_list</a>
    <a href="faq.php"><i class="fas fa-question-circle"></i> FAQ</a>
    <div class="phone ms-auto"><i class="fas fa-phone-alt"></i> Enperor@gmail.com</div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

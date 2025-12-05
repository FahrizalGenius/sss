<?php
include 'koneksi.php';
session_start();

$query = "
  SELECT p.*, k.nama_kategori 
  FROM produk p
  LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
  ORDER BY p.created_at DESC
  LIMIT 12
";
$result = mysqli_query($conn, $query);

$terlaris_query = "
  SELECT p.*, SUM(dt.jumlah) AS total_terjual 
  FROM transaksi_detail dt
  JOIN produk p ON dt.id_produk = p.id_produk
  GROUP BY p.id_produk
  ORDER BY total_terjual DESC
  LIMIT 1
";

$terlaris_result = mysqli_query($conn, $terlaris_query);
$produk_terlaris = mysqli_fetch_assoc($terlaris_result);

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Emperor Online Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
  <style>
    .nav-bar a { margin-right: 15px; color: #333; text-decoration: none; transition: all 0.3s ease; }
    .nav-bar a:hover { color: #ffc107; transform: translateY(-2px); }
    .product-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .product-card:hover { transform: scale(1.02); box-shadow: 0 0 15px rgba(0,0,0,0.1); }
    .action-icons { position: absolute; top: 10px; right: 10px; display: flex; flex-direction: column; gap: 8px; }
    .action-icons a { color: #333; background: #fff; padding: 5px; border-radius: 50%; box-shadow: 0 0 5px rgba(0,0,0,0.1); transition: all 0.3s ease; }
    .action-icons a:hover { color: white; background-color: #ffc107; }
    .btn-category { text-align: center; padding: 15px; background: #fff; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.05); transition: all 0.3s ease; }
    .btn-category:hover { transform: translateY(-5px); background-color: #f1f1f1; }
    .btn-category img { max-height: 60px; margin-bottom: 10px; }
    .news-card { transition: transform 0.3s ease; }
    .news-card:hover { transform: scale(1.02); }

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

<!-- Banner -->
<?php if ($produk_terlaris): ?>
<div class="container my-5">
  <div class="terlaris-banner d-flex flex-column flex-md-row align-items-center p-4 p-md-5 rounded-4 shadow-lg bg-light gap-4 animate__animated animate__fadeIn">
    <div>
      <h6 class="text-primary">PRODUK TERLARIS</h6>
      <h2 class="fw-bold"><?= htmlspecialchars($produk_terlaris['nama_produk']) ?></h2>
      <p class="mb-2 text-muted"><?= substr(strip_tags($produk_terlaris['deskripsi']), 0, 100) ?>...</p>
      <a href="detail_produk.php?id=<?= $produk_terlaris['id_produk'] ?>" class="btn btn-warning mt-2">LIHAT PRODUK →</a>
    </div>
    <img src="img/<?= htmlspecialchars($produk_terlaris['gambar']) ?>" alt="<?= htmlspecialchars($produk_terlaris['nama_produk']) ?>" style="max-height: 200px;" />
  </div>
</div>
<?php endif; ?>

<!-- Daftar Produk -->
<div class="container">
  <div class="row g-4">
    <?php while ($p = mysqli_fetch_assoc($result)) { ?>
      <div class="col-md-6 col-lg-3">
        <div class="product-card card h-100 animate__animated animate__zoomIn">
          <div class="position-relative">
            <img src="img/<?= htmlspecialchars($p['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['nama_produk']) ?>">
            <div class="action-icons">
              <a href="tambah_wishlist.php?id=<?= $p['id_produk'] ?>" title="Add to Wishlist"><i class="fas fa-heart"></i></a>
              <a href="#" class="btn-add-compare" data-id="<?= $p['id_produk'] ?>" title="Add to Compare"><i class="fas fa-random"></i></a>
              <a href="detail_produk.php?id=<?= $p['id_produk'] ?>" title="View Detail"><i class="fas fa-eye"></i></a>
            </div>
          </div>
          <div class="card-body text-center">
            <h6 class="card-title"><?= htmlspecialchars($p['nama_produk']) ?></h6>
            <p class="card-text">
              <span class="text-primary fw-bold">Rp<?= number_format($p['harga'], 2, ',', '.') ?></span>
            </p>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<!-- Shop with Categories -->
<div class="container my-5">
  <h3 class="text-center mb-4 fw-bold">Shop with Categories</h3>
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
      <?php
      $kategori_query = "SELECT * FROM kategori ORDER BY created_at DESC limit 7";
      $kategori_result = mysqli_query($conn, $kategori_query);
      $default_icon = 'https://cdn-icons-png.flaticon.com/512/3696/3696504.png';
      while ($kategori = mysqli_fetch_assoc($kategori_result)) {
        $nama_kategori = htmlspecialchars($kategori['nama_kategori']);
        $kategori_id = $kategori['id_kategori'];
      ?>
        <div class="swiper-slide">
          <a href="produk_kategori.php?id=<?= $kategori_id ?>" class="text-decoration-none text-dark">
            <div class="btn-category">
              <img src="<?= $default_icon ?>" alt="<?= $nama_kategori ?>" />
              <span><?= $nama_kategori ?></span>
            </div>
          </a>
        </div>
      <?php } ?>
    </div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
  </div>
</div>

<!-- Latest News -->
<div class="container my-5">
  <h3 class="text-center mb-4 fw-bold">Latest News</h3>
  <div class="row">
    <div class="col-md-4 mb-4">
      <div class="card news-card">
        <img src="img/hp.jpg" class="card-img-top" alt="News 1">
        <div class="card-body">
          <h5 class="card-title">Rekomendasi Smartphone terbaik 2025</h5>
          <p class="card-text"><small class="text-muted">12 Mei 2025</small></p>
          <a href="https://kumparan.com/kabar-harian/14-rekomendasi-hp-2025-dengan-spesifikasi-terbaik-di-setiap-kelas-24ZgBZGi90x" class="btn btn-outline-primary btn-sm">Read More</a>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card news-card">
        <img src="img/laptop.jpeg" class="card-img-top" alt="News 2">
        <div class="card-body">
          <h5 class="card-title">Rekomendasi laptop  2025</h5>
          <p class="card-text"><small class="text-muted">10 Mei 2025</small></p>
          <a href="https://katadata.co.id/lifestyle/rekomendasi/683d46c7b677f/10-rekomendasi-laptop-untuk-kerja-yang-awet-di-2025-beserta-spesifikasinya" class="btn btn-outline-primary btn-sm">Read More</a>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card news-card">
        <img src="img/console.jpg" class="card-img-top" alt="News 3">
        <div class="card-body">
          <h5 class="card-title">Game console terbaik indonesia 2025</h5>
          <p class="card-text"><small class="text-muted">8 Mei 2025</small></p>
          <a href="https://productnation.co/id/4253/game-konsol-terbaik-indonesia/" class="btn btn-outline-primary btn-sm">Read More</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>

  document.addEventListener('DOMContentLoaded', function () {
  const compareButtons = document.querySelectorAll('.btn-add-compare');

  compareButtons.forEach(button => {
    button.addEventListener('click', function (e) {
      e.preventDefault();
      const productId = this.getAttribute('data-id');

      fetch('add_to_compare.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'product_id=' + encodeURIComponent(productId)
      })
      .then(response => response.json())
      .then(data => {
        alert(data.message);
      })
      .catch(err => {
        console.error('Error:', err);
        alert('Terjadi kesalahan saat menambahkan produk ke daftar compare.');
      });
    });
  });
});

  const swiper = new Swiper(".mySwiper", {
    slidesPerView: 2,
    spaceBetween: 20,
    breakpoints: {
      576: { slidesPerView: 3 },
      768: { slidesPerView: 4 },
      992: { slidesPerView: 5 },
      1200: { slidesPerView: 6 },
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
  });

  
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
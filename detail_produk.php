<?php
session_start();
include 'koneksi.php';
include 'navbar.php';

$id_produk = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = $_SESSION['user_id'];

// Ambil data produk dengan LEFT JOIN
$query = "SELECT p.*, b.nama_brand, k.nama_kategori 
          FROM produk p
          LEFT JOIN brand b ON p.id_brand = b.id_brand
          LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
          WHERE p.id_produk = $id_produk";
$result = mysqli_query($conn, $query);
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    echo "Produk tidak ditemukan.";
    exit;
}

// Pastikan stok tidak null
$stok = isset($produk['stok']) ? (int)$produk['stok'] : 0;

// Ambil spesifikasi
$spesifikasi_query = "SELECT * FROM spesifikasi_produk WHERE id_produk = $id_produk";
$spesifikasi_result = mysqli_query($conn, $spesifikasi_query);
$spesifikasi = mysqli_fetch_assoc($spesifikasi_result);

// Ambil ulasan
$review_query = "SELECT ru.*, u.nama_lengkap 
                 FROM rating_ulasan ru
                 JOIN user u ON ru.id_user = u.id_user
                 WHERE ru.id_produk = $id_produk AND ru.status_ulasan = 'Diterima'";
$review_result = mysqli_query($conn, $review_query);
$total_reviews = mysqli_num_rows($review_result);

// Rata-rata rating
$rating_avg_query = "SELECT AVG(rating) as avg_rating FROM rating_ulasan WHERE id_produk = $id_produk AND status_ulasan = 'Diterima'";
$rating_result = mysqli_query($conn, $rating_avg_query);
$rating_data = mysqli_fetch_assoc($rating_result);
$average_rating = isset($rating_data['avg_rating']) ? round((float)$rating_data['avg_rating'], 1) : 0;

// Total dibeli
$count_query = "SELECT SUM(jumlah) as total_dibeli 
                FROM transaksi_detail td
                JOIN transaksi t ON td.id_transaksi = t.id_transaksi
                WHERE td.id_produk = $id_produk AND t.status_pembayaran = 'sukses'";
$count_result = mysqli_query($conn, $count_query);
$count_data = mysqli_fetch_assoc($count_result);
$total_dibeli = $count_data['total_dibeli'] ?? 0;

// Cek pembelian user
$cek_pembelian = "SELECT COUNT(*) as sudah_beli 
                  FROM transaksi t
                  JOIN transaksi_detail td ON t.id_transaksi = td.id_transaksi
                  WHERE t.id_user = $id_user AND td.id_produk = $id_produk AND t.status_pembayaran = 'sukses'";
$cek_result = mysqli_query($conn, $cek_pembelian);
$cek_data = mysqli_fetch_assoc($cek_result);
$sudah_beli = $cek_data['sudah_beli'] > 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($produk['nama_produk']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet" />
  <style>
    body { background-color: #f8f9fa; }
    .main-image { width: 100%; max-height: 300px; object-fit: contain; border-radius: 10px; transition: transform .3s ease; }
    .main-image:hover { transform: scale(1.03); }
    .product-price { font-size: 1.5rem; color: #e67e22; font-weight: bold; }
    .btn-orange-outline { color: #fd7e14; border-color: #fd7e14; transition: .3s ease; }
    .btn-orange-outline:hover { background-color: #fd7e14; color: white; }
    .fade-in { animation: fadeIn 1s ease-in; }
    @keyframes fadeIn { from {opacity: 0;} to {opacity: 1;} }
    .rounded-card { border-radius: 12px; transition: transform .3s ease; }
    .rounded-card:hover { transform: translateY(-5px); box-shadow: 0 8px 16px rgba(0,0,0,0.1); }
  </style>
</head>
<body>
<div class="container my-5">
  <div class="row g-4 align-items-start">
    <div class="col-md-6 text-center" data-aos="zoom-in">
      <img id="mainImage" src="img/<?= htmlspecialchars($produk['gambar']) ?>" class="main-image shadow" alt="Gambar produk">
    </div>
    <div class="col-md-6 fade-in">
      <h5 class="text-warning">
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <i class="bi <?= $i <= floor($average_rating) ? 'bi-star-fill' : ($i - $average_rating <= 0.5 ? 'bi-star-half' : 'bi-star') ?>"></i>
        <?php endfor; ?>
        <?= $average_rating ?> / 5
      </h5>
      <h2><?= htmlspecialchars($produk['nama_produk']) ?></h2>
      <p><strong>Brand:</strong> <?= htmlspecialchars($produk['nama_brand']) ?> | <strong>Kategori:</strong> <?= htmlspecialchars($produk['nama_kategori']) ?></p>
      <div class="product-price">Rp <?= number_format($produk['harga'], 2, ',', '.') ?></div>
      <p class="text-muted mb-1">Stok: <strong><?= $stok ?></strong></p>

      <?php if ($stok > 0): ?>
        <span class="badge bg-success mb-3">Tersedia</span>
      <?php else: ?>
        <span class="badge bg-danger mb-3">Produk Habis</span>
      <?php endif; ?>

      <p class="text-muted">Telah dibeli <strong><?= $total_dibeli ?></strong> kali</p>

      <?php if ($spesifikasi): ?>
      <div class="row g-2 mb-3">
        <div class="col-6 col-md-3"><label class="form-label">Memory</label><input class="form-control" disabled value="<?= htmlspecialchars($spesifikasi['memory']) ?>"></div>
        <div class="col-6 col-md-3"><label class="form-label">Storage</label><input class="form-control" disabled value="<?= htmlspecialchars($spesifikasi['storage']) ?>"></div>
        <div class="col-6 col-md-3"><label class="form-label">Model</label><input class="form-control" disabled value="<?= htmlspecialchars($spesifikasi['model']) ?>"></div>
        <div class="col-6 col-md-3"><label class="form-label">Size</label><input class="form-control" disabled value="<?= htmlspecialchars($spesifikasi['size']) ?>"></div>
      </div>
      <?php endif; ?>

      <?php if ($stok > 0): ?>
      <form action="add_to_cart.php" method="post" class="d-flex align-items-center mb-3" id="cartForm">
        <input type="hidden" name="product_id" value="<?= $produk['id_produk'] ?>">
        <input type="number" name="quantity" class="form-control w-auto me-2" min="1" max="<?= $stok ?>" value="1" required>
        <button type="submit" class="btn btn-orange-outline">ADD TO CART</button>
      </form>

      <form method="get" action="checkout.php" class="d-flex align-items-center">
        <input type="hidden" name="buy_now" value="1">
        <input type="hidden" name="id_produk" value="<?= $produk['id_produk'] ?>">
        <input type="number" name="jumlah" value="1" min="1" max="<?= $stok ?>" class="form-control w-auto me-2">
        <button type="submit" class="btn btn-warning">Buy Now</button>
      </form>
      <?php else: ?>
      <div class="alert alert-danger mt-3">Produk ini sedang habis. Silakan cek kembali nanti.</div>
      <?php endif; ?>

      <div class="mt-3">
        <a href="tambah_wishlist.php?id=<?= $produk['id_produk'] ?>" class="text-decoration-none text-danger">
          <i class="bi bi-heart"></i> Tambahkan ke Wishlist
        </a>
      </div>
    </div>
  </div>

  <div class="mt-5 fade-in">
    <h4 class="border-bottom pb-2 mb-3">Deskripsi</h4>
    <p class="text-muted"><?= nl2br(htmlspecialchars($produk['deskripsi'])) ?></p>
  </div>
</div>

<div class="container mt-5">
  <h4 class="border-bottom pb-2 mb-3">Ulasan Produk (<?= $total_reviews ?>)</h4>

  <?php
    function formatTanggalIndonesia($tanggal) {
        $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli',
                  'Agustus','September','Oktober','November','Desember'];

        $timestamp = strtotime($tanggal);
        $hari_ind = $hari[date('w', $timestamp)];
        $tgl = date('j', $timestamp);
        $bln = $bulan[(int)date('n', $timestamp)];
        $thn = date('Y', $timestamp);
        $jam = date('H:i', $timestamp);

        return "$hari_ind, $tgl $bln $thn - $jam";
    }
  ?>

  <?php if ($total_reviews > 0): ?>
    <?php while($review = mysqli_fetch_assoc($review_result)): ?>
      <div class="p-3 mb-3 bg-white shadow rounded-card">
        <div class="d-flex justify-content-between">
          <div>
            <strong><?= htmlspecialchars($review['nama_lengkap']) ?></strong><br>
            <span class="text-success small">Verified Buyer</span><br>
            <span class="text-muted small"><?= formatTanggalIndonesia($review['tanggal_ulasan']) ?></span>
          </div>
          <div class="text-warning fs-5"><?= str_repeat('<i class="bi bi-star-fill"></i>', $review['rating']) ?></div>
        </div>
        <p class="mt-2"><?= htmlspecialchars($review['komentar']) ?></p>
        <?php if (!empty($review['foto_ulasan'])): ?>
          <img src="img/review/<?= htmlspecialchars($review['foto_ulasan']) ?>" class="rounded mt-2" width="150" alt="Foto ulasan">
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="text-muted">Belum ada ulasan untuk produk ini.</p>
  <?php endif; ?>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init();

  document.querySelector('#cartForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const formData = new FormData(form);

    fetch('add_to_cart.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      alert(data.message);
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Terjadi kesalahan. Silakan coba lagi.');
    });
  });
</script>

<?php include 'footer.php'; ?>
</body>
</html>

<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = $_SESSION['user_id'];

// Ambil daftar produk per transaksi_detail yang belum diulas
$query = "
    SELECT 
        td.id_transaksi_detail,
        p.id_produk, 
        p.nama_produk, 
        p.gambar, 
        p.harga, 
        td.jumlah AS total_dibeli,
        t.tanggal_transaksi
    FROM transaksi t
    JOIN transaksi_detail td ON t.id_transaksi = td.id_transaksi
    JOIN produk p ON td.id_produk = p.id_produk
    LEFT JOIN rating_ulasan ru ON ru.id_transaksi_detail = td.id_transaksi_detail
    WHERE t.id_user = ? 
      AND t.status_pembayaran = 'sukses'
      AND ru.id_ulasan IS NULL
    ORDER BY t.tanggal_transaksi DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Produk yang Belum Diulas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
        background-color: #f8f9fa;
    }

    .card-img-top {
        height: 220px;
        object-fit: cover;
        border-bottom: 1px solid #ddd;
    }

    .product-title {
        font-size: 1rem;
        font-weight: 600;
        color: #212529;
    }

    .btn-review {
        background-color: #fd7e14;
        color: white;
        transition: background-color 0.3s ease;
    }

    .btn-review:hover {
        background-color: #e86e05;
    }

    .card:hover {
        transform: translateY(-4px);
        transition: all 0.3s ease;
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1);
    }

    .section-title {
        font-weight: 700;
        margin-bottom: 1rem;
        border-bottom: 2px solid #343a40;
        display: inline-block;
        padding-bottom: 5px;
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">
  <div class="text-center mb-4">
    <h3 class="section-title">Produk yang Belum Diulas</h3>
    <p class="text-muted">Beri ulasan untuk setiap produk yang telah Anda beli.</p>
  </div>

  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($produk = $result->fetch_assoc()): ?>
          <div class="col">
            <div class="card h-100 shadow-sm border-0">
              <img src="img/<?= htmlspecialchars($produk['gambar']) ?>" 
                   class="card-img-top" 
                   alt="<?= htmlspecialchars($produk['nama_produk']) ?>"
                   onerror="this.onerror=null;this.src='img/default.png';">
              <div class="card-body d-flex flex-column">
                <h5 class="product-title"><?= htmlspecialchars($produk['nama_produk']) ?></h5>
                <p class="text-primary fw-semibold mb-1">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></p>
                <p class="text-muted small mb-3">Dibeli sebanyak <strong><?= $produk['total_dibeli'] ?></strong> unit</p>
                <div class="mt-auto d-flex flex-wrap gap-2">
                  <a href="detail_produk.php?id=<?= $produk['id_produk'] ?>" class="btn btn-sm btn-outline-secondary">Lihat</a>
                  <a href="rating_dan_ulasan.php?id_td=<?= $produk['id_transaksi_detail'] ?>" class="btn btn-sm btn-review">Beri Ulasan</a>
                </div>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
          <div class="alert alert-info text-center">
            Anda belum memiliki produk yang bisa diulas atau semua produk sudah diulas.
          </div>
        </div>
    <?php endif; ?>
  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>

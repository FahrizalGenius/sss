<?php
session_start();
include 'koneksi.php';

// Ambil keyword pencarian dari query string
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$produk = [];

// Inisialisasi session riwayat jika belum ada
if (!isset($_SESSION['search_history'])) {
    $_SESSION['search_history'] = [];
}

// Tambahkan keyword ke riwayat jika valid dan belum ada
if (!empty($keyword) && !in_array($keyword, $_SESSION['search_history'])) {
    $_SESSION['search_history'][] = $keyword;
}

// Hapus riwayat tertentu
if (isset($_GET['hapus_riwayat'])) {
    $hapus = $_GET['hapus_riwayat'];
    $_SESSION['search_history'] = array_filter($_SESSION['search_history'], fn($v) => $v !== $hapus);
    header('Location: search.php?q=' . urlencode($keyword));
    exit;
}

// Hapus semua riwayat
if (isset($_GET['clear_all'])) {
    unset($_SESSION['search_history']);
    header('Location: search.php');
    exit;
}

// Query pencarian jika ada keyword
if (!empty($keyword)) {
    $stmt = $conn->prepare("
        SELECT p.*, k.nama_kategori, b.nama_brand, s.model
        FROM produk p
        LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
        LEFT JOIN brand b ON p.id_brand = b.id_brand
        LEFT JOIN spesifikasi_produk s ON p.id_produk = s.id_produk
        WHERE
            p.nama_produk LIKE CONCAT('%', ?, '%')
            OR p.deskripsi LIKE CONCAT('%', ?, '%')
            OR k.nama_kategori LIKE CONCAT('%', ?, '%')
            OR b.nama_brand LIKE CONCAT('%', ?, '%')
            OR s.model LIKE CONCAT('%', ?, '%')
        ORDER BY p.created_at DESC
    ");
    $stmt->bind_param('sssss', $keyword, $keyword, $keyword, $keyword, $keyword);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $produk[] = $row;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Pencarian - Enperor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
    }
    .search-history {
      margin-top: 1.5rem;
    }
    .badge-history {
      font-size: 0.9rem;
      margin: 0.25rem;
    }
    .product-card {
      transition: 0.3s;
      border: none;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      background: #fff;
    }
    .product-card:hover {
      transform: translateY(-5px);
    }
    .card-img-wrapper {
      overflow: hidden;
      aspect-ratio: 1/1;
    }
    .card-img-top {
      object-fit: cover;
      width: 100%;
      height: 100%;
      transition: transform 0.4s ease;
    }
    .product-card:hover .card-img-top {
      transform: scale(1.08);
    }
    .card-title {
      min-height: 2.8em;
      font-size: 1rem;
      font-weight: 600;
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container my-5">
  <h3>Hasil pencarian untuk: <em><?= htmlspecialchars($keyword) ?></em></h3>

  <?php if (!empty($_SESSION['search_history'])): ?>
    <div class="search-history">
      <div class="d-flex justify-content-between align-items-center">
        <h6>Riwayat Pencarian:</h6>
        <a href="search.php?clear_all=1" class="btn btn-sm btn-outline-danger">Hapus Semua</a>
      </div>
      <div class="mt-2">
        <?php foreach (array_reverse($_SESSION['search_history']) as $term): ?>
          <a href="search.php?q=<?= urlencode($term) ?>" class="badge bg-primary text-white badge-history"><?= htmlspecialchars($term) ?></a>
          <a href="search.php?q=<?= urlencode($keyword) ?>&hapus_riwayat=<?= urlencode($term) ?>" class="text-danger text-decoration-none ms-1" title="Hapus riwayat">×</a>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <div class="row g-4 mt-4">
    <?php if (!empty($produk)): ?>
      <?php foreach ($produk as $p): ?>
        <div class="col-md-3">
          <div class="card product-card h-100">
            <div class="card-img-wrapper">
              <img src="img/<?= htmlspecialchars($p['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['nama_produk']) ?>">
            </div>
            <div class="card-body text-center">
              <h6 class="card-title"><?= htmlspecialchars($p['nama_produk']) ?></h6>
              <p class="card-text text-success fw-bold">Rp<?= number_format($p['harga'], 0, ',', '.') ?></p>
              <a href="detail_produk.php?id=<?= $p['id_produk'] ?>" class="btn btn-sm btn-primary">Lihat Detail</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="alert alert-warning mt-4">Tidak ditemukan produk yang sesuai.</div>
    <?php endif; ?>
  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>

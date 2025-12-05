<?php
include 'koneksi.php';
session_start();
include 'navbar.php';
$kategori_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query_kategori = "SELECT nama_kategori FROM kategori WHERE id_kategori = $kategori_id";
$result_kategori = mysqli_query($conn, $query_kategori);
$kategori = mysqli_fetch_assoc($result_kategori);

$query_produk = "
  SELECT * FROM produk 
  WHERE id_kategori = $kategori_id 
  ORDER BY created_at 
";
$result_produk = mysqli_query($conn, $query_produk);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Produk Kategori - <?= htmlspecialchars($kategori['nama_kategori']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5">
  <h3 class="fw-bold mb-4">Produk: <?= htmlspecialchars($kategori['nama_kategori']) ?></h3>
  <div class="row g-4">
    <?php while ($p = mysqli_fetch_assoc($result_produk)) { ?>
      <div class="col-md-3">
        <div class="card h-100">
          <img src="img/<?= htmlspecialchars($p['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['nama_produk']) ?>">
          <div class="card-body text-center">
            <h6 class="card-title"><?= htmlspecialchars($p['nama_produk']) ?></h6>
            <p class="text-primary fw-bold">Rp<?= number_format($p['harga'], 0, ',', '.') ?></p>
            <a href="detail_produk.php?id=<?= $p['id_produk'] ?>" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

</body>
</html>

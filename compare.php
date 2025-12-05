<?php
session_start();
require 'koneksi.php';
include 'navbar.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = (int) $_SESSION['user_id'];

$sql = "
SELECT 
  c.id_produk, 
  p.nama_produk, p.harga, p.stok, p.gambar, 
  b.nama_brand,
  sp.size, sp.memory, sp.storage, sp.model, sp.weight,
  IFNULL(r.avg_rating, 0) AS avg_rating,
  IFNULL(r.total_reviews, 0) AS total_reviews
FROM compare c
JOIN produk p ON c.id_produk = p.id_produk
LEFT JOIN brand b ON p.id_brand = b.id_brand
LEFT JOIN (
    SELECT id_produk, size, memory, storage, model, weight
    FROM spesifikasi_produk
) sp ON p.id_produk = sp.id_produk
LEFT JOIN (
    SELECT id_produk, ROUND(AVG(rating), 1) AS avg_rating, COUNT(id_ulasan) AS total_reviews
    FROM rating_ulasan
    WHERE status_ulasan = 'Diterima'
    GROUP BY id_produk
) r ON p.id_produk = r.id_produk
WHERE c.id_user = ?
ORDER BY c.tanggal_ditambahkan DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Compare Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to right, #f7f9fc, #ffffff);
      font-family: 'Segoe UI', sans-serif;
    }

    .product-card {
      background: #fff;
      border-radius: 1rem;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
      padding: 1rem;
      transition: transform 0.3s, box-shadow 0.3s;
      min-height: 400px;
      position: relative;
      animation: fadeInUp 0.5s ease forwards;
    }

    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .product-img {
      max-width: 100%;
      max-height: 150px;
      object-fit: contain;
      margin-bottom: 10px;
      animation: zoomIn 0.6s ease;
    }

    .product-title {
      font-size: 1.1rem;
      font-weight: 600;
      min-height: 2.8em;
      text-align: center;
      margin-bottom: 1rem;
    }

    .remove-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      color: #dc3545;
      font-size: 1.2rem;
      cursor: pointer;
    }

    .remove-btn:hover {
      color: #a71d2a;
    }

    .compare-table {
      overflow-x: auto;
    }

    .badge {
      font-size: 0.9rem;
    }

    .btn-sm {
      font-size: 0.85rem;
      border-radius: 10px;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes zoomIn {
      from {
        transform: scale(0.9);
        opacity: 0;
      }
      to {
        transform: scale(1);
        opacity: 1;
      }
    }

    @media (max-width: 768px) {
      .product-title {
        font-size: 0.95rem;
      }

      .product-card {
        min-height: 380px;
      }
    }
  </style>
</head>
<body>

<div class="container py-5">
  <h4 class="mb-4 fw-bold text-center">Perbandingan Produk</h4>

  <?php if (empty($products)): ?>
    <div class="alert alert-info text-center">Belum ada produk yang dibandingkan.</div>
  <?php else: ?>
  <div class="compare-table">
    <table class="table table-bordered text-center align-middle bg-white shadow-sm rounded">
      <thead class="table-light">
        <tr>
          <th style="min-width: 120px;">Atribut</th>
          <?php foreach ($products as $p): ?>
          <th style="min-width: 220px;">
            <div class="product-card">
              <div class="remove-btn" data-id="<?= $p['id_produk'] ?>" title="Hapus produk">
                <i class="bi bi-x-circle-fill"></i>
              </div>
              <img src="img/<?= htmlspecialchars($p['gambar']) ?>" alt="<?= htmlspecialchars($p['nama_produk']) ?>" class="product-img">
              <div class="product-title"><?= htmlspecialchars($p['nama_produk']) ?></div>
              <?php if ($p['stok'] > 0): ?>
                <button class="btn btn-sm btn-warning add-to-cart" data-id="<?= $p['id_produk'] ?>"><i class="bi bi-cart-plus"></i> Tambah</button>
              <?php else: ?>
                <button class="btn btn-sm btn-secondary" disabled><i class="bi bi-x-circle"></i> Stok Habis</button>
              <?php endif; ?>
              <a href="tambah_wishlist.php?id=<?= $p['id_produk'] ?>" class="btn btn-sm btn-outline-danger mt-2">
                <i class="bi bi-heart"></i> Wishlist
              </a>
            </div>
          </th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <tr><td>Ulasan</td><?php foreach ($products as $p): ?><td>⭐ <?= $p['avg_rating'] ?> (<?= $p['total_reviews'] ?>)</td><?php endforeach; ?></tr>
        <tr><td>Harga</td><?php foreach ($products as $p): ?><td class="text-primary">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td><?php endforeach; ?></tr>
        <tr><td>Brand</td><?php foreach ($products as $p): ?><td><?= $p['nama_brand'] ?: '-' ?></td><?php endforeach; ?></tr>
        <tr><td>Model</td><?php foreach ($products as $p): ?><td><?= $p['model'] ?: '-' ?></td><?php endforeach; ?></tr>
        <tr><td>Status</td><?php foreach ($products as $p): ?><td><?= $p['stok'] > 0 ? '<span class="badge bg-success">Tersedia</span>' : '<span class="badge bg-danger">Habis</span>' ?></td><?php endforeach; ?></tr>
        <tr><td>Ukuran</td><?php foreach ($products as $p): ?><td><?= $p['size'] ?: '-' ?></td><?php endforeach; ?></tr>
        <tr><td>Memory</td><?php foreach ($products as $p): ?><td><?= $p['memory'] ?: '-' ?></td><?php endforeach; ?></tr>
        <tr><td>Storage</td><?php foreach ($products as $p): ?><td><?= $p['storage'] ?: '-' ?></td><?php endforeach; ?></tr>
        <tr><td>Berat</td><?php foreach ($products as $p): ?><td><?= $p['weight'] ?: '-' ?></td><?php endforeach; ?></tr>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.querySelectorAll('.remove-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const idProduk = btn.getAttribute('data-id');
      if (confirm("Yakin ingin menghapus produk ini dari perbandingan?")) {
        fetch('remove_from_compare.php?id_produk=' + idProduk)
          .then(res => res.json())
          .then(data => {
            if (data.success) location.reload();
            else alert("Gagal menghapus produk.");
          });
      }
    });
  });

  document.querySelectorAll('.add-to-cart').forEach(btn => {
    btn.addEventListener('click', () => {
      const productId = btn.getAttribute('data-id');
      fetch('add_to_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `product_id=${productId}&quantity=1`
      })
      .then(res => res.json())
      .then(data => alert(data.message))
      .catch(err => alert("Gagal menambahkan ke keranjang."));
    });
  });

  // function updateCartCount() {
  //   fetch('get_cart_count.php')
  //     .then(response => response.json())
  //     .then(data => {
  //       const count = data.count;
  //       const badge = document.getElementById('cart-count');
  //       badge.textContent = count;
  //       badge.style.display = count > 0 ? 'inline-block' : 'none';
  //     });
  // }

  // // Panggil saat halaman dimuat
  // document.addEventListener('DOMContentLoaded', updateCartCount);

  // // Tambahkan pemanggilan ulang saat menambah ke keranjang
  // document.querySelectorAll('.add-to-cart').forEach(btn => {
  //   btn.addEventListener('click', () => {
  //     const productId = btn.getAttribute('data-id');
  //     fetch('add_to_cart.php', {
  //       method: 'POST',
  //       headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
  //       body: `product_id=${productId}&quantity=1`
  //     })
  //     .then(res => res.json())
  //     .then(data => {
  //       alert(data.message);
  //       updateCartCount(); // Perbarui tampilan keranjang
  //     })
  //     .catch(err => alert("Gagal menambahkan ke keranjang."));
  //   });
  // });
</script>

<?php include 'footer.php'; ?>
</body>
</html>

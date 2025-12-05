<?php
session_start();
include 'koneksi.php';
include 'navbar.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = (int) $_SESSION['user_id'];

$query = "SELECT p.*, w.id_wishlist 
          FROM wishlist w 
          JOIN produk p ON w.id_produk = p.id_produk 
          WHERE w.id_user = ?";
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
  <title>Wishlist</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      background: linear-gradient(to right, #fff6f2, #fefefe);
      font-family: 'Segoe UI', sans-serif;
    }

    h4 {
      font-weight: 700;
      text-align: center;
      margin-bottom: 30px;
      animation: fadeIn 0.6s ease-out;
    }

    .wishlist-card {
      border: none;
      border-radius: 16px;
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(4px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
      animation: fadeUp 0.5s ease;
    }

    .wishlist-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 24px rgba(0, 0, 0, 0.1);
    }

    .wishlist-img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .card-title {
      font-size: 1.1rem;
      font-weight: 600;
    }

    .btn-orange {
      background-color: #f57224;
      color: #fff;
      border-radius: 12px;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    .btn-orange:hover {
      background-color: #e65b0a;
    }

    .btn-orange-outline {
      border: 2px solid #f57224;
      color: #f57224;
      background-color: transparent;
      border-radius: 12px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-orange-outline:hover {
      background-color: #f57224;
      color: white;
    }

    .remove-btn {
      background: none;
      border: none;
      color: #aaa;
      font-size: 1.2rem;
      transition: color 0.3s ease;
    }

    .remove-btn:hover {
      color: red;
    }

    .stock-status {
      font-size: 0.9rem;
      font-weight: 500;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }
      to {
        opacity: 1;
      }
    }

    @media (max-width: 576px) {
      .wishlist-img {
        height: 150px;
      }
    }
  </style>
</head>
<body>

<div class="container py-5">
  <h4>Wishlist Anda</h4>

  <?php if ($result->num_rows > 0): ?>
    <div class="row g-4">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-lg-4 col-md-6">
          <div class="card wishlist-card h-100">
            <img src="img/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>" class="wishlist-img">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($row['nama_produk']) ?></h5>
              <p class="mb-1 text-primary fw-semibold">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
              <p class="stock-status <?= $row['stok'] > 0 ? 'text-success' : 'text-danger' ?>">
                <?= $row['stok'] > 0 ? 'Tersedia' : 'Stok Habis' ?>
              </p>
              <div class="mt-auto d-flex justify-content-between align-items-center">
                <?php if ($row['stok'] > 0): ?>
                  <button class="btn btn-sm btn-orange-outline add-to-cart-btn" data-product-id="<?= $row['id_produk'] ?>">
                    <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                  </button>
                <?php else: ?>
                  <button class="btn btn-sm btn-secondary" disabled>
                    <i class="bi bi-cart-x"></i> Stok Habis
                  </button>
                <?php endif; ?>
                <button class="remove-btn" onclick="confirmDelete(<?= $row['id_wishlist'] ?>)">
                  <i class="bi bi-trash3"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-info text-center">Wishlist Anda kosong.</div>
  <?php endif; ?>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="hapus_wishlist.php">
        <div class="modal-header">
          <h5 class="modal-title">Konfirmasi Hapus</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          Apakah Anda yakin ingin menghapus produk ini dari wishlist?
        </div>
        <div class="modal-footer">
          <input type="hidden" name="id_wishlist" id="deleteWishlistId">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function confirmDelete(id) {
    document.getElementById('deleteWishlistId').value = id;
    const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
    modal.show();
  }

  document.querySelectorAll('.add-to-cart-btn').forEach(button => {
    button.addEventListener('click', function () {
      const productId = this.getAttribute('data-product-id');
      fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'product_id=' + encodeURIComponent(productId) + '&quantity=1'
      })
      .then(res => res.json())
      .then(data => {
        alert(data.message);
      })
      .catch(err => {
        console.error(err);
        alert('Terjadi kesalahan. Silakan coba lagi.');
      });
    });
  });
</script>

<?php include 'footer.php'; ?>
</body>
</html>

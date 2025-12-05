<?php
session_start();
include 'koneksi.php';
include 'navbar.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

// Filter
$where = [];

// Kategori
if (!empty($_GET['category']) && is_numeric($_GET['category'])) {
    $where[] = "p.id_kategori = " . intval($_GET['category']);
}

// Brand
if (!empty($_GET['brand']) && is_array($_GET['brand'])) {
    $brand_ids = array_map('intval', $_GET['brand']);
    $where[] = "p.id_brand IN (" . implode(',', $brand_ids) . ")";
}

// Search
if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where[] = "(p.nama_produk LIKE '%$search%' OR p.deskripsi LIKE '%$search%')";
}

$where_sql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Pagination
$limit = 9;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Total
$count_query = "SELECT COUNT(DISTINCT p.id_produk) AS total FROM produk p LEFT JOIN rating_ulasan r ON p.id_produk = r.id_produk $where_sql";
$total_result = mysqli_query($conn, $count_query);
$total_data = mysqli_fetch_assoc($total_result);
$total_pages = ceil($total_data['total'] / $limit);
$current_page = $page;

// Fetch Kategori
$categories = [];
$kat_result = mysqli_query($conn, "SELECT id_kategori AS id, nama_kategori AS name FROM kategori");
while ($row = mysqli_fetch_assoc($kat_result)) {
    $categories[] = $row;
}

// Fetch Brand
$brands = [];
$brand_result = mysqli_query($conn, "SELECT id_brand AS id, nama_brand AS name FROM brand");
while ($row = mysqli_fetch_assoc($brand_result)) {
    $brands[] = $row;
}

// Produk
$query = "
    SELECT 
        p.id_produk AS id,
        p.nama_produk AS name,
        p.gambar AS image,
        p.harga AS price,
        AVG(r.rating) AS rating,
        COUNT(r.id_ulasan) AS reviews_count
    FROM produk p
    LEFT JOIN rating_ulasan r ON p.id_produk = r.id_produk
    $where_sql
    GROUP BY p.id_produk
    ORDER BY p.created_at DESC
    LIMIT $limit OFFSET $offset
";

$products = [];
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $row['label'] = ($row['rating'] >= 4.5) ? 'HOT' : '';
    $products[] = $row;
}

$tags = [['name' => 'Smartphone'], ['name' => 'Gaming'], ['name' => 'Promo']];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Explore Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to right, #f8f9fa, #eaf4f4);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .sidebar-section h5 {
      font-weight: 700;
      margin-bottom: 1rem;
    }
    .pagination {
      --bs-pagination-active-bg: #FF6B35;
      --bs-pagination-active-color: white;
      --bs-pagination-hover-bg: #FFA371;
      --bs-pagination-hover-color: white;
    }
    .page-link {
      color: #FF6B35;
      border: 1px solid #FF6B35;
      font-weight: 600;
      border-radius: 50% !important;
      width: 36px;
      height: 36px;
      text-align: center;
      padding: 0;
      line-height: 34px;
      margin: 0 4px;
    }
    .product-card {
      border-radius: 8px;
      box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease-in-out;
    }
    .product-card:hover {
      transform: translateY(-5px);
    }
    .product-card img {
      width: 100%;
      border-radius: 8px;
      height: 200px;
      object-fit: cover;
    }
    .product-title {
      font-weight: 600;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    .price {
      font-weight: 700;
      color: #FF6B35;
      font-size: 1.1rem;
    }
    .badge-custom {
      position: absolute;
      top: 8px;
      left: 8px;
      font-weight: 700;
      font-size: 0.75rem;
      padding: 0.25rem 0.5rem;
    }
    .search-input {
      max-width: 400px;
      margin-bottom: 1rem;
    }

    .product-icons {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
  align-items: flex-end;
  z-index: 10;
}

.product-icons a {
  background-color: white;
  border-radius: 50%;
  padding: 6px;
  width: 32px;
  height: 32px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
  transition: transform 0.3s ease, background-color 0.3s ease;
}

.product-icons a:hover {
  transform: scale(1.2);
  background-color: #FF6B35;
  color: white !important;
}

  </style>
</head>
<body>
<div class="container my-4">
  <div class="row">
    <div class="col-md-3">
      <div class="sidebar-section">
        <h5>Category</h5>
        <form method="GET">
          <?php foreach ($categories as $category): ?>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="category" id="cat<?= $category['id'] ?>" value="<?= $category['id'] ?>" <?= (isset($_GET['category']) && $_GET['category'] == $category['id']) ? 'checked' : '' ?> onchange="this.form.submit()">
              <label class="form-check-label" for="cat<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></label>
            </div>
          <?php endforeach; ?>
        </form>
      </div>
      <div class="sidebar-section">
        <h5>Brands</h5>
        <form method="GET">
          <?php foreach ($brands as $brand): ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="brand<?= $brand['id'] ?>" name="brand[]" value="<?= $brand['id'] ?>" <?= (isset($_GET['brand']) && in_array($brand['id'], $_GET['brand'])) ? 'checked' : '' ?> onchange="this.form.submit()">
              <label class="form-check-label" for="brand<?= $brand['id'] ?>"><?= htmlspecialchars($brand['name']) ?></label>
            </div>
          <?php endforeach; ?>
        </form>
      </div>
    </div>

    <div class="col-md-9">
      <form method="GET">
        <input type="search" class="form-control search-input" placeholder="Search..." name="search" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
      </form>

      <div class="row g-3">
        <?php foreach ($products as $product): ?>
  <div class="col-md-4">
    <!-- <a href="detail_produk.php?id=<?= $product['id'] ?>" class="text-decoration-none text-dark"> -->
      <div class="position-relative product-card p-2">
        
        <!-- Gambar Produk -->
        <img src="img/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">

        <!-- Label HOT -->
        <?php if (!empty($product['label'])): ?>
          <div class="badge bg-<?= $product['label'] === 'HOT' ? 'danger' : 'success' ?> badge-custom">
            <?= htmlspecialchars($product['label']) ?>
          </div>
        <?php endif; ?>

        <!-- Ikon Aksi -->
        <div class="product-icons position-absolute top-0 end-0 m-2">
              <a href="tambah_wishlist.php?id=<?= $product['id'] ?>" title="Add to Wishlist"><i class="fas fa-heart"></i></a>
              <a href="#" class="btn-add-compare" data-id="<?= $product['id'] ?>" title="Add to Compare"><i class="fas fa-random"></i></a>
              <a href="detail_produk.php?id=<?= $product['id'] ?>" title="View Detail"><i class="fas fa-eye"></i></a>
        </div>

        <!-- Informasi Produk -->
        <div class="mt-2">
          <div class="text-warning small">
            <?php
              $rating = $product['rating'] !== null ? round($product['rating']) : 0;
              echo str_repeat("★", $rating) . str_repeat("☆", 5 - $rating);
              echo " ({$product['reviews_count']})";
            ?>
          </div>
          <div class="product-title"><?= htmlspecialchars($product['name']) ?></div>
          <div class="price">Rp <?= number_format($product['price'], 0, ',', '.') ?></div>
        </div>

      </div>
    </a>
  </div>
<?php endforeach; ?>

      </div>

      <div class="mt-4">
        <nav>
          <ul class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
              <li class="page-item <?= ($i == $current_page) ? 'active' : '' ?>">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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



</script>
<?php include 'footer.php' ?>
</body>
</html>
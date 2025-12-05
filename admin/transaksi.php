<?php
require '../koneksi.php';

// Ambil semua transaksi beserta user dan kupon
$transaksi_query = "
  SELECT t.*, u.nama_lengkap, c.kode AS kode_kupon
  FROM transaksi t
  LEFT JOIN user u ON t.id_user = u.id_user
  LEFT JOIN coupon_code c ON t.id_coupon = c.id_coupon
  ORDER BY t.created_at DESC
";
$transaksi_result = mysqli_query($conn, $transaksi_query);

// Ambil semua detail transaksi
$detail_query = "
  SELECT td.*, p.nama_produk 
  FROM transaksi_detail td
  JOIN produk p ON td.id_produk = p.id_produk
";
$detail_result = mysqli_query($conn, $detail_query);

// Kelompokkan detail berdasarkan id_transaksi
$detail_map = [];
while ($detail = mysqli_fetch_assoc($detail_result)) {
    $detail_map[$detail['id_transaksi']][] = $detail;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Transaksi - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }
    .navbar {
      background-color: #3F48CC;
    }

    .navbar-brand, .nav-link, .dropdown-item {
      color: white !important;
    }

    .navbar-brand i {
      margin-right: 8px;
    }

    .dropdown-menu {
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      padding: 10px 0;
    }

    .dropdown-item {
      font-size: 14px;
      display: flex;
      align-items: center;
    }

    .dropdown-item i {
      width: 20px;
      text-align: center;
      margin-right: 8px;
    }

    .dropdown-item span {
      color: #000;
    }
  
    .table th {
      background-color: #e0e0ff;
      text-align: center;
    }
    .table td {
      vertical-align: middle;
      text-align: center;
    }
    .detail-row {
      display: none;
      background-color: #f4f6f9;
    }
    .toggle-btn {
      cursor: pointer;
      color: #0d6efd;
    }
  </style>
</head>
<body>

<!-- Navbar Start -->
  <nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand fw-bold me-auto" href="#"><i class="bi bi-controller"></i> ENPEROR</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="admin.php"><i class="bi bi-house"></i> HOME</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="daftar_kategori.php"><i class="bi bi-list"></i> KATEGORI</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="daftar_produk.php"><i class="bi bi-box"></i> PRODUK</a>
        </li>

        <!-- Dropdown User -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="profil_admin.php" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle me-1"></i> USER
          </a>
          <ul class="dropdown-menu dropdown-menu-end bg-white text-dark">
            <li><a class="dropdown-item" href="brand.php"><i class="bi bi-layers text-dark"></i><span> Brand</span></a></li>
            <li><a class="dropdown-item" href="coupon.php"><i class="bi bi-ticket-perforated text-dark"></i><span> Coupon Code</span></a></li>
            <li><a class="dropdown-item" href="transaksi.php"><i class="bi bi-receipt text-dark"></i><span> Transaksi</span></a></li>
            <li><a class="dropdown-item" href="pengiriman.php"><i class="bi bi-truck text-dark"></i><span> Pengiriman</span></a></li>
            <li><a class="dropdown-item" href="profil_admin.php"><i class="bi bi-person text-dark"></i><span> My Account</span></a></li>
            <li><a class="dropdown-item" href="faq.php"><i class="bi bi-question-circle text-dark"></i><span> Faq</span></a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right text-dark"></i><span> Log Out</span></a></li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>
  <!-- Navbar End -->
<!-- Table -->
<div class="container mt-5">
  <h4 class="mb-4 text-center">Daftar Transaksi</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama User</th>
          <th>Kupon</th>
          <th>Total</th>
          <th>Status</th>
          <th>Metode</th>
          <th>Bukti</th>
          <th>Created</th>
          <th>Updated</th>
          <th>Detail</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($transaksi_result)) : ?>
          <tr>
            <td><?= $row['id_transaksi'] ?></td>
            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
            <td><?= $row['kode_kupon'] ?? '-' ?></td>
            <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($row['status_pembayaran']) ?></td>
            <td><?= htmlspecialchars($row['metode_pembayaran']) ?></td>
            <td><?= isset($row['bukti_pembayaran']) && $row['bukti_pembayaran'] ? htmlspecialchars($row['bukti_pembayaran']) : '-' ?></td>
            <td><?= isset($row['created_at']) && $row['created_at'] ? date('d-m-Y', strtotime($row['created_at'])) : '-' ?></td>
            <td><?= isset($row['updated_at']) && $row['updated_at'] ? date('d-m-Y', strtotime($row['updated_at'])) : '-' ?></td>
            <td><i class="bi bi-eye-fill toggle-btn" onclick="toggleDetail('detail-<?= $row['id_transaksi'] ?>')"></i></td>
          </tr>
          <tr id="detail-<?= $row['id_transaksi'] ?>" class="detail-row">
            <td colspan="10">
              <?php if (isset($detail_map[$row['id_transaksi']])): ?>
                <ul class="list-group">
                  <?php foreach ($detail_map[$row['id_transaksi']] as $detail): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                      <?= htmlspecialchars($detail['nama_produk']) ?> - Qty: <?= $detail['jumlah'] ?> - Subtotal: Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php else: ?>
                <em>Tidak ada detail.</em>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function toggleDetail(id) {
    const row = document.getElementById(id);
    row.style.display = row.style.display === 'table-row' ? 'none' : 'table-row';
  }
</script>
</body>
</html>

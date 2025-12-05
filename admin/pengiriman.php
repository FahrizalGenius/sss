<?php
require '../koneksi.php'; // sesuaikan path jika perlu
session_start();

$query = "SELECT * FROM Pengiriman ORDER BY id_pengiriman DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pengiriman - ENPEROR</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      animation: fadeIn 0.5s ease-in-out;
      background-color: #f8f9fa;
    }
   
    .table-container {
      margin-top: 40px;
      animation: slideUp 0.6s ease-in-out;
    }
    .table th {
      background-color: #d9d9ff;
      font-weight: bold;
      text-align: center;
    }
    .btn-create {
      float: right;
    }
    .action-icons i {
      margin-right: 10px;
      cursor: pointer;
      font-size: 1.1rem;
    }
    .bi-trash-fill {
      color: red;
    }
    .bi-pencil-fill {
      color: #333;
    }
    .bi-plus {
      font-weight: bold;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideUp {
      from { transform: translateY(20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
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
          <a class="nav-link dropdown-toggle" href="daftar_admin.php" role="button" data-bs-toggle="dropdown">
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

<!-- Main Content -->
<div class="container table-container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold">DATA PENGIRIMAN</h5>
    <a href="tambah_jasapengirim.php" class="btn btn-primary btn-sm btn-create">
      <i class="bi bi-plus"></i> Tambah Pengiriman
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered text-center align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Jasa</th>
          <th>Estimasi</th>
          <th>Biaya</th>
          <th>Created At</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (mysqli_num_rows($result) > 0):
          while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
          <td><?= $row['id_pengiriman'] ?></td>
          <td><?= htmlspecialchars($row['nama_jasa_pengiriman']) ?></td>
          <td><?= htmlspecialchars($row['estimasi']) ?></td>
          <td>Rp<?= number_format($row['biaya'], 0, ',', '.') ?></td>
          <td><?= date('d-m-Y H:i', strtotime($row['created_at'])) ?></td>
          <td class="action-icons">
            <a href="edit_pengiriman.php?id=<?= $row['id_pengiriman'] ?>"><i class="bi bi-pencil-fill"></i></a>
            <i class="bi bi-trash-fill" data-bs-toggle="modal" data-bs-target="#hapusModal" data-id="<?= $row['id_pengiriman'] ?>"></i>
          </td>
        </tr>
        <?php endwhile; else: ?>
        <tr>
          <td colspan="6">Tidak ada data pengiriman.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="hapusModal" tabindex="-1" aria-labelledby="hapusModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="hapus_pengiriman.php" method="GET">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="hapusModalLabel">Konfirmasi Hapus</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          Yakin ingin menghapus pengiriman ini?
          <input type="hidden" name="id" id="hapusId">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Hapus</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const hapusModal = document.getElementById('hapusModal');
  hapusModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    document.getElementById('hapusId').value = id;
  });
</script>
</body>
</html>

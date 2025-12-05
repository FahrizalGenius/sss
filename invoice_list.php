<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = $_SESSION['user_id'];

// Ambil transaksi yang sudah dibayar dan pengiriman selesai
$query = "
    SELECT * 
    FROM transaksi 
    WHERE id_user = ? 
      AND status_pembayaran = 'sukses' 
      AND status_pengiriman = 'selesai'
    ORDER BY created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Daftar Invoice</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
      color: #343a40;
    }

    .table thead th {
      text-align: center;
      vertical-align: middle;
    }

    .table tbody td {
      vertical-align: middle;
      text-align: center;
    }

    h3 {
      font-weight: 600;
      border-bottom: 2px solid #6c757d;
      padding-bottom: 10px;
    }

    .btn-sm {
      font-size: 0.875rem;
      padding: 0.4rem 0.75rem;
    }

    @media (max-width: 576px) {
      h3 {
        font-size: 1.25rem;
      }
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
  <div class="text-center mb-4">
    <h3>Daftar Invoice Anda</h3>
    <p class="text-muted">Transaksi yang sudah berhasil dan dikirim</p>
  </div>

  <?php if ($result->num_rows > 0): ?>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>ID Transaksi</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>#<?= htmlspecialchars($row['id_transaksi']) ?></td>
              <td><?= date("d M Y H:i", strtotime($row['created_at'])) ?></td>
              <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
              <td><?= ucfirst($row['status_pembayaran']) ?> / <?= ucfirst($row['status_pengiriman']) ?></td>
              <td>
                <a href="invoice.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-primary" target="_blank">
                  <i class="bi bi-receipt"></i> Lihat
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-info text-center">Belum ada transaksi yang selesai dan berhasil dibayar.</div>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.js"></script>
</body>
</html>

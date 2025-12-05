<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = (int)$_SESSION['user_id'];
$id_transaksi = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id_transaksi) {
    echo "<script>alert('ID transaksi tidak valid.'); window.location.href='treck_order.php';</script>";
    exit;
}

$sql = "SELECT t.*, a.nama_penerima, a.no_telepon, a.alamat_lengkap, a.kota, a.kode_pos, a.provinsi 
        FROM transaksi t 
        LEFT JOIN alamat_pengiriman a ON t.id_alamat = a.id_alamat 
        WHERE t.id_transaksi = ? AND t.id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id_transaksi, $id_user);
$stmt->execute();
$transaksi = $stmt->get_result()->fetch_assoc();

if (!$transaksi) {
    echo "<script>alert('Transaksi tidak ditemukan atau bukan milik Anda.'); window.location.href='treck_order.php';</script>";
    exit;
}

$sql_detail = "SELECT td.jumlah, td.harga_satuan, p.nama_produk 
               FROM transaksi_detail td 
               JOIN produk p ON td.id_produk = p.id_produk 
               WHERE td.id_transaksi = ?";
$stmt_detail = $conn->prepare($sql_detail);
$stmt_detail->bind_param("i", $id_transaksi);
$stmt_detail->execute();
$details = $stmt_detail->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Invoice #<?= htmlspecialchars($transaksi['id_transaksi']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
      color: #343a40;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .invoice-header {
      border-bottom: 2px solid #6c757d;
      padding-bottom: 15px;
      margin-bottom: 30px;
    }

    .table th {
      background-color: #343a40;
      color: white;
    }

    h5 {
      border-bottom: 1px solid #ced4da;
      padding-bottom: 6px;
      margin-bottom: 12px;
    }

    .no-print {
      margin-top: 40px;
    }

    @media print {
      .no-print, .navbar, nav, footer {
        display: none !important;
      }
      body {
        background: white;
      }
      .table th {
        background-color: #000 !important;
        color: white !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>
<body>

<div class="no-print">
  <?php include 'navbar.php'; ?>
</div>

<div class="container py-4">
  <div class="invoice-header text-center">
    <h2>Invoice Pesanan</h2>
    <p><strong>No. Transaksi:</strong> <?= htmlspecialchars($transaksi['id_transaksi']) ?></p>
    <p><strong>Tanggal:</strong> <?= date('d M Y, H:i', strtotime($transaksi['tanggal_transaksi'])) ?></p>
  </div>

  <div class="row mb-4">
    <div class="col-md-6 mb-3">
      <h5>Alamat Pengiriman</h5>
      <p><strong><?= htmlspecialchars($transaksi['nama_penerima']) ?></strong></p>
      <p><?= htmlspecialchars($transaksi['alamat_lengkap']) ?></p>
      <p><?= htmlspecialchars($transaksi['kota']) ?>, <?= htmlspecialchars($transaksi['provinsi']) ?> <?= htmlspecialchars($transaksi['kode_pos']) ?></p>
      <p>No. Telepon: <?= htmlspecialchars($transaksi['no_telepon']) ?></p>
    </div>
    <div class="col-md-6 mb-3">
      <h5>Detail Pembayaran</h5>
      <p><strong>Metode:</strong> <?= strtoupper(htmlspecialchars($transaksi['metode_pembayaran'])) ?></p>
      <p><strong>Status:</strong> <?= ucfirst(htmlspecialchars($transaksi['status_pembayaran'])) ?></p>
      <p><strong>Pengiriman:</strong> <?= ucfirst(htmlspecialchars($transaksi['status_pengiriman'])) ?></p>
      <p><strong>No. Resi:</strong> <?= htmlspecialchars($transaksi['no_resi']) ?: '-' ?></p>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Produk</th>
          <th>Jumlah</th>
          <th>Harga Satuan</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $total_hitung = 0;
        while ($item = $details->fetch_assoc()):
          $subtotal = $item['jumlah'] * $item['harga_satuan'];
          $total_hitung += $subtotal;
        ?>
        <tr>
          <td><?= htmlspecialchars($item['nama_produk']) ?></td>
          <td><?= $item['jumlah'] ?></td>
          <td>Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
          <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="3" class="text-end">Total</th>
          <th>Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></th>
        </tr>
      </tfoot>
    </table>
  </div>

  <div class="text-center no-print">
    <button onclick="window.print()" class="btn btn-primary me-2 mt-3">Cetak Invoice</button>
    <a href="invoice_list.php" class="btn btn-secondary me-2 mt-3">Kembali</a>
    <a href="produk_yang_dibeli.php" class="btn btn-success mt-3">Beri Rating</a>
  </div>
</div>

<div class="no-print mt-5">
  <?php include 'footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

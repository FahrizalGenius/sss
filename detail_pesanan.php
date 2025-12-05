<?php
session_start();
require 'koneksi.php';
include 'navbar.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

if (!isset($_GET['id_transaksi'])) {
    echo "<script>alert('ID Transaksi tidak ditemukan.'); window.location.href='treck_order.php';</script>";
    exit;
}

$id_transaksi = (int)$_GET['id_transaksi'];
$id_user = (int)$_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM transaksi WHERE id_transaksi = ? AND id_user = ?");
$stmt->bind_param("ii", $id_transaksi, $id_user);
$stmt->execute();
$result = $stmt->get_result();
$transaksi = $result->fetch_assoc();

if (!$transaksi) {
    echo "<script>alert('Data transaksi tidak ditemukan.'); window.location.href='treck_order.php';</script>";
    exit;
}

$stmt_detail = $conn->prepare("
    SELECT td.*, p.nama_produk, p.harga, p.gambar 
    FROM transaksi_detail td 
    JOIN produk p ON td.id_produk = p.id_produk 
    WHERE td.id_transaksi = ?
");
$stmt_detail->bind_param("i", $id_transaksi);
$stmt_detail->execute();
$detail_result = $stmt_detail->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
        }
        .order-summary {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        .btn-success, .btn-secondary {
            border-radius: 30px;
            padding: 10px 20px;
            font-weight: 500;
        }
    </style>
</head>
<body>
<div class="container mt-5 animate__animated animate__fadeIn">
    <h2 class="mb-4 text-center">Detail Pesanan #<?= $transaksi['id_transaksi'] ?></h2>

    <div class="row justify-content-center">
        <div class="col-md-8 order-summary">
            <p><strong>Tanggal:</strong> <?= date('d M Y, H:i', strtotime($transaksi['created_at'])) ?></p>
            <p><strong>Total Harga:</strong> Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></p>
            <p><strong>Metode Pembayaran:</strong> <?= strtoupper($transaksi['metode_pembayaran']) ?></p>
            <p><strong>Status Pembayaran:</strong> <span class="badge bg-<?= $transaksi['status_pembayaran'] === 'sukses' ? 'success' : ($transaksi['status_pembayaran'] === 'gagal' ? 'danger' : 'warning') ?>"><?= ucfirst($transaksi['status_pembayaran']) ?></span></p>
            <p><strong>Status Pengiriman:</strong> <span class="badge bg-<?= $transaksi['status_pengiriman'] === 'selesai' ? 'primary' : ($transaksi['status_pengiriman'] === 'dikirim' ? 'info' : ($transaksi['status_pengiriman'] === 'dibatalkan' ? 'danger' : 'secondary')) ?>"><?= ucfirst($transaksi['status_pengiriman']) ?></span></p>
            <p><strong>No Resi:</strong> <?= $transaksi['no_resi'] ?? '-' ?></p>

            <?php if ($transaksi['metode_pembayaran'] === 'E-Wallet' && $transaksi['status_pembayaran'] === 'pending'): ?>
                <form action="proses_pembayaran.php" method="post" class="mt-3 text-center">
                    <input type="hidden" name="id_transaksi" value="<?= $transaksi['id_transaksi'] ?>">
                    <input type="hidden" name="ewallet_type" value="<?= $transaksi['ewallet_type'] ?>">
                    <button type="submit" class="btn btn-success">Bayar dengan <?= htmlspecialchars($transaksi['ewallet_type']) ?></button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-5">
        <h4 class="mb-3">Produk yang Dipesan:</h4>
        <div class="table-responsive">
            <?php if ($detail_result->num_rows > 0): ?>
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($detail = $detail_result->fetch_assoc()): ?>
                            <tr class="animate__animated animate__fadeInUp">
                                <td><img src="img/<?= $detail['gambar'] ?>" class="product-img" alt="Gambar Produk"></td>
                                <td><?= htmlspecialchars($detail['nama_produk']) ?></td>
                                <td>Rp <?= number_format($detail['harga'], 0, ',', '.') ?></td>
                                <td><?= $detail['jumlah'] ?></td>
                                <td>Rp <?= number_format($detail['harga'] * $detail['jumlah'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endwhile ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-warning text-center">Tidak ada detail produk dalam pesanan ini.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="treck_order.php" class="btn btn-secondary">Kembali ke Riwayat</a>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>

<?php
session_start();
require 'koneksi.php';
include 'navbar.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = (int)$_SESSION['user_id'];

$query = "SELECT id_transaksi, no_resi, created_at, total_harga, status_pembayaran, status_pengiriman, metode_pembayaran, ewallet_type 
          FROM transaksi WHERE id_user = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

if (isset($_GET['terima']) && is_numeric($_GET['terima'])) {
    $id_terima = (int)$_GET['terima'];
    $cek = $conn->prepare("SELECT * FROM transaksi WHERE id_transaksi = ? AND id_user = ? AND metode_pembayaran = 'cod'");
    $cek->bind_param("ii", $id_terima, $id_user);
    $cek->execute();
    $hasil = $cek->get_result()->fetch_assoc();

    if ($hasil) {
        $update = $conn->prepare("UPDATE transaksi SET status_pengiriman = 'selesai', status_pembayaran = 'sukses' WHERE id_transaksi = ?");
        $update->bind_param("i", $id_terima);
        $update->execute();
        echo "<script>alert('Pesanan telah dikonfirmasi selesai.'); window.location.href='invoice.php?id={$id_terima}';</script>";
        exit;
    }
}

if (isset($_GET['batal']) && is_numeric($_GET['batal'])) {
    $id_batal = (int)$_GET['batal'];
    $cek = $conn->prepare("SELECT * FROM transaksi WHERE id_transaksi = ? AND id_user = ? AND status_pengiriman = 'diproses'");
    $cek->bind_param("ii", $id_batal, $id_user);
    $cek->execute();
    $hasil = $cek->get_result()->fetch_assoc();

    if ($hasil) {
        $update = $conn->prepare("UPDATE transaksi SET status_pengiriman = 'dibatalkan', status_pembayaran = 'gagal' WHERE id_transaksi = ?");
        $update->bind_param("i", $id_batal);
        $update->execute();
        echo "<script>alert('Pesanan berhasil dibatalkan.'); window.location.href='treck_order.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .status-badge {
            padding: 0.4em 0.7em;
            border-radius: 0.5em;
            font-size: 0.9em;
        }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-paid { background-color: #28a745; color: #fff; }
        .status-shipped { background-color: #17a2b8; color: #fff; }
        .status-delivered { background-color: #007bff; color: #fff; }
        .status-cancelled { background-color: #dc3545; color: #fff; }
        .table-responsive { animation: fadeInUp 0.6s ease-in-out; }
        .btn { transition: all 0.2s ease-in-out; }
        .btn:hover { transform: scale(1.05); }
        .nav-bar a { margin-right: 15px; color: #333; text-decoration: none; transition: all 0.3s ease; }
        .nav-bar a:hover { color: #ffc107; transform: translateY(-2px); }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4 text-center animate__animated animate__fadeInDown">Riwayat Pesanan Anda</h2>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>No Resi</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Metode Pembayaran</th>
                    <th>Status Pembayaran</th>
                    <th>Status Pengiriman</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                    <?php
                        $metode = strtolower($row['metode_pembayaran']);
                        $status_bayar = $row['status_pembayaran'];
                        $status_kirim = $row['status_pengiriman'];
                        $ewallet_type = $row['ewallet_type'] ?? 'E-Wallet';
                    ?>
                    <tr class="<?= $metode === 'cod' ? 'cod-row' : '' ?>" data-id="<?= $row['id_transaksi'] ?>" data-status="<?= $status_kirim ?>">
                        <td><?= $no++ ?></td>
                        <td><?= $row['id_transaksi'] ?></td>
                        <td><?= $row['no_resi'] ?? '-' ?></td>
                        <td><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></td>
                        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                        <td><?= strtoupper($row['metode_pembayaran']) ?></td>
                        <td>
                            <span class="status-badge <?= $status_bayar === 'sukses' ? 'status-paid' : ($status_bayar === 'gagal' ? 'status-cancelled' : 'status-pending') ?>">
                                <?= ucfirst($status_bayar) ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge pengiriman-status <?= match ($status_kirim) {
                                'diproses' => 'status-pending',
                                'dikirim' => 'status-shipped',
                                'selesai' => 'status-delivered',
                                'dibatalkan' => 'status-cancelled',
                                default => 'status-pending',
                            } ?>">
                                <?= ucfirst($status_kirim) ?>
                            </span>
                        </td>
                        <td class="aksi-container">
                            <a href="detail_pesanan.php?id_transaksi=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-primary mb-1">Lihat</a>

                            <?php if ($status_kirim === 'diproses' && $status_bayar !== 'sukses'): ?>
                                <a href="?batal=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">Batalkan</a>
                            <?php endif; ?>

                            <?php if ($metode === 'e-wallet' && $status_bayar === 'pending'): ?>
                                <form action="proses_pembayaran.php" method="post" style="display:inline;">
                                    <input type="hidden" name="id_transaksi" value="<?= $row['id_transaksi'] ?>">
                                    <input type="hidden" name="ewallet_type" value="<?= htmlspecialchars($ewallet_type) ?>">
                                    <button type="submit" class="btn btn-sm btn-warning mb-1">Bayar dengan <?= htmlspecialchars($ewallet_type) ?></button>
                                </form>
                            <?php endif; ?>

                            <?php if ($metode === 'cod' && $status_kirim === 'selesai' && $status_bayar !== 'sukses'): ?>
                                <a href="?terima=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-success mb-1" onclick="return confirm('Konfirmasi bahwa Anda sudah menerima pesanan?')">Terima</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">Belum ada pesanan yang dilakukan.</div>
    <?php endif ?>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".cod-row").forEach(row => {
        const transaksiId = row.dataset.id;
        const status = row.dataset.status;
        const statusElem = row.querySelector(".pengiriman-status");
        const aksiContainer = row.querySelector(".aksi-container");

        if (status === "diproses") {
            setTimeout(() => {
                fetch(`update_status.php?id=${transaksiId}&status=dikirim`).then(() => {
                    statusElem.innerText = "Dikirim";
                    statusElem.className = "status-badge status-shipped";
                    row.dataset.status = "dikirim";

                    const batalBtn = aksiContainer.querySelector("a[href*='batal=']");
                    if (batalBtn) batalBtn.remove();

                    setTimeout(() => {
                        fetch(`update_status.php?id=${transaksiId}&status=selesai`).then(() => {
                            statusElem.innerText = "Selesai";
                            statusElem.className = "status-badge status-delivered";
                            row.dataset.status = "selesai";

                            const terimaBtn = document.createElement("a");
                            terimaBtn.href = `?terima=${transaksiId}`;
                            terimaBtn.className = "btn btn-sm btn-success mb-1";
                            terimaBtn.innerText = "Terima";
                            aksiContainer.appendChild(terimaBtn);
                        });
                    }, 2000);
                });
            }, 3000);
        }
    });

    function attachTerimaHandlers() {
    document.querySelectorAll(".btn-terima").forEach(button => {
        button.onclick = function (e) {
            e.preventDefault();
            const idTransaksi = this.dataset.id;
            if (!confirm("Konfirmasi bahwa Anda sudah menerima pesanan?")) return;

            fetch(`update_status.php?id=${idTransaksi}&status=selesai`)
                .then(response => response.json())
                .then(data => {
                    if (data.success === true) {
                        alert("Pesanan telah dikonfirmasi selesai.");
                        location.reload();
                    } else {
                        alert(data.message || "Gagal update status.");
                    }
                })
                .catch(() => alert("Terjadi kesalahan saat update status."));
        };
    });
}


    attachTerimaHandlers();

    // E-Wallet Payment Handler
        document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".btn-bayar-ewallet").forEach(button => {
            button.addEventListener("click", function () {
                const idTransaksi = this.dataset.id;
                const metode = this.dataset.metode;
                const total = this.dataset.total;

                if (!confirm(`Lanjutkan pembayaran melalui ${metode.toUpperCase()} sebesar Rp ${parseInt(total).toLocaleString()} ?`)) return;

                fetch("api/payment.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        id_transaksi: idTransaksi,
                        metode: metode,
                        jumlah: total
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert("Silakan lanjutkan pembayaran melalui tautan berikut.");
                        window.open(data.redirect_url, '_blank');
                    } else {
                        alert(data.message || "Gagal memproses pembayaran.");
                    }
                })
                .catch(() => {
                    alert("Terjadi kesalahan saat menghubungi server pembayaran.");
                });
            });
        });
    });
});
</script>

<?php include 'footer.php'; ?>
</body>
</html>

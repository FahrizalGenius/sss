<?php
session_start();
require_once 'vendor/autoload.php';
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user = (int)$_SESSION['user_id'];
    $id_transaksi = (int)$_POST['id_transaksi'];
    $ewallet_type = $_POST['ewallet_type']; // Contoh: gopay, shopeepay

    // Ambil user
    $user_stmt = $conn->prepare("SELECT nama_lengkap, email FROM user WHERE id_user = ?");
    $user_stmt->bind_param("i", $id_user);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $user_data = $user_result->fetch_assoc();

    $nama_lengkap = $user_data['nama_lengkap'] ?? 'Pelanggan';
    $email = $user_data['email'] ?? 'customer@example.com';

    // Validasi transaksi
    $stmt = $conn->prepare("SELECT * FROM transaksi WHERE id_transaksi = ? AND id_user = ? AND metode_pembayaran = 'e-wallet' AND status_pembayaran = 'pending'");
    $stmt->bind_param("ii", $id_transaksi, $id_user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "<script>alert('Transaksi tidak valid atau sudah diproses.'); window.location.href='treck_order.php';</script>";
        exit;
    }

    $transaksi = $result->fetch_assoc();
    $total = (int)$transaksi['total_harga'];

    if ($total < 100) {
        echo "<script>alert('Total pembayaran minimal Rp100.'); window.location.href='treck_order.php';</script>";
        exit;
    }

    // Konfigurasi Midtrans
    \Midtrans\Config::$serverKey = 'SB-Mid-server-2422un6Fyn-btkC8mn5TV3pi';
    \Midtrans\Config::$isProduction = false;
    \Midtrans\Config::$isSanitized = true;
    \Midtrans\Config::$is3ds = true;

    $transaction_details = [
        'order_id' => 'TRX-' . $id_transaksi . '-' . time(),
        'gross_amount' => $total,
    ];

    $item_details = [[
        'id' => $id_transaksi,
        'price' => $total,
        'quantity' => 1,
        'name' => "Pembayaran Pesanan #" . $id_transaksi
    ]];

    $customer_details = [
        'first_name' => $nama_lengkap,
        'email' => $email,
    ];

    $enabled_payments = [$ewallet_type];

    $params = [
        'transaction_details' => $transaction_details,
        'item_details' => $item_details,
        'customer_details' => $customer_details,
        'enabled_payments' => $enabled_payments
    ];

    try {
        $snapToken = \Midtrans\Snap::getSnapToken($params);
    } catch (Exception $e) {
        echo "<script>alert('Gagal mendapatkan Snap Token: {$e->getMessage()}'); window.location.href='treck_order.php';</script>";
        exit;
    }

    // Output JavaScript Snap & auto update status ke update_status.php
    echo "<script src='https://app.sandbox.midtrans.com/snap/snap.js' data-client-key='SB-Mid-client-MD31VjeyZkqyBufK'></script>
    <script>
        snap.pay('{$snapToken}', {
            onSuccess: function(result) {
                // Urutan update status: pembayaran -> pengiriman
                fetch('update_status.php?id={$id_transaksi}&status=sukses')
                .then(res => res.text().then(console.log))
                .then(() => fetch('update_status.php?id={$id_transaksi}&status=dikirim'))
                .then(res => res.text().then(console.log))
                .then(() => fetch('update_status.php?id={$id_transaksi}&status=selesai'))
                .then(res => res.text().then(console.log))
                .then(() => {
                    alert('Pembayaran berhasil. Status pesanan diperbarui.');
                    window.location.href = 'treck_order.php';
                });
            },
            onPending: function(result) {
                alert('Pembayaran masih pending. Silakan tunggu konfirmasi.');
                fetch('update_status.php?id={$id_transaksi}&status=pending')
                .then(() => window.location.href = 'treck_order.php');
            },
            onError: function(result) {
                alert('Terjadi kesalahan saat pembayaran.');
                fetch('update_status.php?id={$id_transaksi}&status=gagal')
                .then(() => window.location.href = 'treck_order.php');
            }
        });
    </script>";
}
?>

<?php
require 'koneksi.php';

if (isset($_GET['id'], $_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'];

    $status = strtolower($status); // Normalisasi huruf kecil semua

    // Jika status pembayaran
    $payment_status = ['sukses', 'pending', 'gagal'];
    if (in_array($status, $payment_status)) {
        $stmt = $conn->prepare("UPDATE transaksi SET status_pembayaran = ? WHERE id_transaksi = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "Status pembayaran diperbarui.";
        } else {
            http_response_code(404);
            echo "Transaksi tidak ditemukan atau tidak berubah.";
        }
        exit;
    }

    // Jika status pengiriman
    $shipping_status = ['diproses', 'dikirim', 'selesai'];
    if (in_array($status, $shipping_status)) {
        $stmt = $conn->prepare("UPDATE transaksi SET status_pengiriman = ?, 
            waktu_pengiriman = IF(? = 'dikirim', NOW(), waktu_pengiriman), 
            waktu_selesai = IF(? = 'selesai', NOW(), waktu_selesai)
            WHERE id_transaksi = ?");
        $stmt->bind_param("sssi", $status, $status, $status, $id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo "Status pengiriman diperbarui.";
        } else {
            http_response_code(404);
            echo "Transaksi tidak ditemukan atau tidak berubah.";
        }
        exit;
    }

    http_response_code(400);
    echo "Status tidak dikenali.";
} else {
    http_response_code(400);
    echo "Parameter tidak lengkap.";
}
?>

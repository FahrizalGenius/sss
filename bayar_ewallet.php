<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id_transaksi'])) {
    echo "<script>alert('Akses tidak valid.'); window.location.href='treck_order.php';</script>";
    exit;
}

$id_user = (int)$_SESSION['user_id'];
$id_transaksi = (int)$_GET['id_transaksi'];

// Simulasikan pembayaran sukses (di dunia nyata: redirect ke payment gateway)
$stmt = $conn->prepare("UPDATE transaksi SET status_pembayaran = 'sukses' WHERE id_transaksi = ? AND id_user = ?");
$stmt->bind_param("ii", $id_transaksi, $id_user);
$stmt->execute();

echo "<script>alert('Pembayaran berhasil melalui E-Wallet.'); window.location.href='treck_order.php';</script>";
exit;
?>

<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='login.php';</script>";
    exit;
}

$id_user = (int)$_SESSION['user_id'];

// Cek apakah ada ID alamat yang dikirim melalui GET
if (!isset($_GET['id'])) {
    echo "<script>alert('ID alamat tidak ditemukan.'); window.location.href='alamat.php';</script>";
    exit;
}

$id_alamat = (int)$_GET['id'];

// Pastikan alamat tersebut milik user yang sedang login
$stmt = $conn->prepare("SELECT * FROM alamat_pengiriman WHERE id_alamat = ? AND id_user = ?");
$stmt->bind_param("ii", $id_alamat, $id_user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Alamat tidak ditemukan atau bukan milik Anda.'); window.location.href='alamat.php';</script>";
    exit;
}

// Hapus alamat
$delete_stmt = $conn->prepare("DELETE FROM alamat_pengiriman WHERE id_alamat = ?");
$delete_stmt->bind_param("i", $id_alamat);
$delete_stmt->execute();

echo "<script>alert('Alamat berhasil dihapus.'); window.location.href='alamat.php';</script>";
exit;
?>

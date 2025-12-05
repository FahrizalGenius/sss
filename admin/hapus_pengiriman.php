<?php
require '../koneksi.php';
session_start();

if (!isset($_GET['id'])) {
    die("ID pengiriman tidak ditemukan.");
}

$id = intval($_GET['id']);

if ($id <= 0) {
    die("ID tidak valid.");
}

// Hapus data pengiriman
$stmt = $conn->prepare("DELETE FROM Pengiriman WHERE id_pengiriman = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    // Redirect kembali ke halaman pengiriman dengan pesan sukses via session
    $_SESSION['msg'] = "Data pengiriman berhasil dihapus.";
    header("Location: pengiriman.php");
    exit;
} else {
    $stmt->close();
    die("Gagal menghapus data pengiriman.");
}

<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
    exit;
}

if (!isset($_POST['id_produk'])) {
    echo json_encode(['status' => 'error', 'message' => 'ID produk tidak ditemukan.']);
    exit;
}

include 'koneksi.php';

$id_user = intval($_SESSION['user_id']);
$id_produk = intval($_POST['id_produk']);

// Hapus dari keranjang
$query = "DELETE FROM keranjang WHERE id_user = ? AND id_produk = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('ii', $id_user, $id_produk);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Produk berhasil dihapus dari keranjang.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus produk dari keranjang.']);
}
?>

<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Belum login']);
    exit;
}

$id_user = intval($_SESSION['user_id']);
$id_produk = isset($_POST['id_produk']) ? intval($_POST['id_produk']) : 0;
$jumlah = isset($_POST['jumlah']) ? intval($_POST['jumlah']) : 1;

if ($id_produk <= 0 || $jumlah < 1) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak valid']);
    exit;
}

$query = "UPDATE keranjang SET jumlah = ? WHERE id_user = ? AND id_produk = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("iii", $jumlah, $id_user, $id_produk);
$success = $stmt->execute();

if ($success) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate jumlah']);
}
?>

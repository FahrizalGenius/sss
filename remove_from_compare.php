<?php
session_start();
require 'koneksi.php'; // koneksi ke database

header('Content-Type: application/json');

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Belum login']);
    exit;
}

// Ambil id_user dari session
$id_user = (int) $_SESSION['user_id'];

// Ambil id_produk dari parameter GET
if (!isset($_GET['id_produk']) || !is_numeric($_GET['id_produk'])) {
    echo json_encode(['success' => false, 'message' => 'ID produk tidak valid']);
    exit;
}

$id_produk = (int) $_GET['id_produk'];

// Jalankan query DELETE
$sql = "DELETE FROM compare WHERE id_user = ? AND id_produk = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id_user, $id_produk);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus']);
}

$stmt->close();
$conn->close();
?>

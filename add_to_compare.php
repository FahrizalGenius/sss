<?php
session_start();
header('Content-Type: application/json');

include 'koneksi.php'; // koneksi database

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Request tidak valid']);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$product_id = intval($_POST['product_id']);

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID produk tidak valid']);
    exit;
}

// Cek apakah produk ada di database
$query = "SELECT id_produk FROM produk WHERE id_produk = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
    exit;
}

// Cek apakah produk sudah ada di daftar compare user
$query = "SELECT id_compare FROM compare WHERE id_user = ? AND id_produk = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('ii', $user_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Produk sudah ada di daftar compare']);
    exit;
}

// Insert produk ke tabel compare
$insert = "INSERT INTO compare (id_user, id_produk, tanggal_ditambahkan) VALUES (?, ?, NOW())";
$stmt_insert = $conn->prepare($insert);
$stmt_insert->bind_param('ii', $user_id, $product_id);
if ($stmt_insert->execute()) {
    // Update session compare supaya konsisten dengan DB
    if (!isset($_SESSION['compare'])) {
        $_SESSION['compare'] = [];
    }
    $_SESSION['compare'][$product_id] = true;

    echo json_encode(['success' => true, 'message' => 'Produk berhasil ditambahkan ke daftar compare']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menambahkan produk ke daftar compare']);
}

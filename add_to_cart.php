<?php
session_start();
header('Content-Type: application/json');
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
    exit;
}

// Cek request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Request tidak valid']);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

// Validasi input
if (!$product_id || $product_id <= 0 || !$quantity || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Input tidak valid']);
    exit;
}

// Cek stok produk
$query = "SELECT stok FROM produk WHERE id_produk = ?";
$stmt = $conn->prepare($query);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Query gagal disiapkan']);
    exit;
}
$stmt->bind_param('i', $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
    exit;
}

$row = $result->fetch_assoc();
$stok = intval($row['stok']);

if ($stok <= 0) {
    echo json_encode(['success' => false, 'message' => 'Stok produk habis']);
    exit;
}

// Cek apakah produk sudah ada di keranjang
$query = "SELECT jumlah FROM keranjang WHERE id_user = ? AND id_produk = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('ii', $user_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $jumlah_sebelumnya = intval($row['jumlah']);
    $jumlah_baru = $jumlah_sebelumnya + $quantity;

    if ($jumlah_baru > $stok) {
        echo json_encode(['success' => false, 'message' => 'Jumlah melebihi stok tersedia']);
        exit;
    }

    $update = "UPDATE keranjang SET jumlah = ?, tanggal_ditambahkan = NOW() WHERE id_user = ? AND id_produk = ?";
    $stmt_update = $conn->prepare($update);
    $stmt_update->bind_param('iii', $jumlah_baru, $user_id, $product_id);
    $stmt_update->execute();
} else {
    if ($quantity > $stok) {
        echo json_encode(['success' => false, 'message' => 'Jumlah melebihi stok tersedia']);
        exit;
    }

    $insert = "INSERT INTO keranjang (id_user, id_produk, jumlah, tanggal_ditambahkan) VALUES (?, ?, ?, NOW())";
    $stmt_insert = $conn->prepare($insert);
    $stmt_insert->bind_param('iii', $user_id, $product_id, $quantity);
    $stmt_insert->execute();
    $jumlah_baru = $quantity;
}

// Update session cart sinkron dengan database
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$_SESSION['cart'][$product_id] = $jumlah_baru;

echo json_encode([
    'success' => true,
    'message' => 'Produk berhasil ditambahkan ke keranjang',
    'jumlah' => $jumlah_baru
]);
